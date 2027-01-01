const { _n } = wp.i18n;

/**
 * Shows the payment form submitted successfully message and executes the afterAlertHook after the countdown.
 *
 * If it's impossible to show the message, the afterAlertHook will be executed immediately.
 *
 * @since 4.21.3
 *
 * @param {string} afterAlertHook - The hook to call after the message is shown.
 *
 * @return {void}
 */
function amrLmsPaymentsShowFormSubmittedSuccessfullyMessage(afterAlertHook) {
	const modernRegistrationAfterElement = jQuery(
		'.al-registration-order__heading'
	);
	const modernRegistrationParentElement = jQuery('.al-registration-order');
	const classicRegistrationAfterElement = jQuery('.order-heading');
	const classicRegistrationParentElement = jQuery(
		'#amrlms-registration-wrapper'
	);

	let countdown = amrlms_payments.payment_form_redirect_alert_countdown;
	let afterElement = null;
	let parentElement = null;

	if (modernRegistrationAfterElement.length > 0) {
		afterElement = modernRegistrationAfterElement;
		parentElement = modernRegistrationParentElement;
	} else if (classicRegistrationAfterElement.length > 0) {
		afterElement = classicRegistrationAfterElement;
		parentElement = classicRegistrationParentElement;
	} else {
		// If it's impossible to find the after element to insert the alert, execute the afterAlertHook immediately.
		afterAlertHook();

		return;
	}

	afterElement.after(amrlms_payments.payment_form_submitted_alert).focus();

	const countdownValueElement = jQuery(
		'#al-payments-redirect-alert-countdown-value'
	);
	const countdownUnitLabelElement = jQuery(
		'#al-payments-redirect-alert-countdown-unit-label'
	);

	countdownValueElement.text(countdown);
	countdownUnitLabelElement.text(
		_n('second', 'seconds', countdown, 'amrlms')
	);

	const countdownInterval = setInterval(() => {
		countdown--;

		countdownValueElement.text(countdown);
		countdownUnitLabelElement.text(
			_n('second', 'seconds', countdown, 'amrlms')
		);

		if (countdown <= 0) {
			clearInterval(countdownInterval);

			// Remove the alert.
			parentElement.find('.al-alert').remove();

			// Execute the afterAlertHook.
			afterAlertHook();
		}
	}, 1000);
}

jQuery(document).ready(function ($) {
	'use strict';

	// PayPal.

	$('.amrlms-payment-gateway-form-paypal').on(
		'submit.paypal',
		function (e) {
			e.preventDefault();

			// Remove the event handler after first submission to avoid infinite loop.
			$(this).off('submit.paypal');

			amrLmsPaymentsShowFormSubmittedSuccessfullyMessage(function () {
				$('#btn-join').click();
			});
		}
	);

	// Razorpay.

	$('.amrlms-payment-gateway-form-razorpay').on(
		'submit.razorpay',
		function (e) {
			e.preventDefault();

			const $form = $(this);
			const $button = $(this).find('button[type="submit"]');

			$form.addClass('al-loading');
			$button.attr('disabled', true);

			$.ajax({
				type: 'POST',
				url: amrlms_payments.ajaxurl,
				dataType: 'json',
				data: $(this).data(),
			}).done(function (response) {
				$form.removeClass('al-loading');
				$button.removeAttr('disabled');

				if (response.success) {
					const afterAlertHook = function () {
						const options = response.data.options;

						options.handler = function () {
							alert(
								amrlms_payments.messages
									.successful_transaction
							);

							window.location.replace(response.data.redirect_url);
						};

						const razorpay = new Razorpay(options);

						razorpay.on('payment.failed', function (response) {
							alert(response.error.description);
						});

						razorpay.open();
					};

					amrLmsPaymentsShowFormSubmittedSuccessfullyMessage(
						afterAlertHook
					);
				} else {
					alert(response.data.message);
				}
			});
		}
	);
});
