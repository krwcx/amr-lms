<?php

// File generated from our OpenAPI spec

namespace StellarWP\AmrLms\Stripe;

/**
 * PaymentMethod objects represent your customer's payment instruments.
 * You can use them with <a href="https://stripe.com/docs/payments/payment-intents">PaymentIntents</a> to collect payments or save them to
 * Customer objects to store instrument details for future payments.
 *
 * Related guides: <a href="https://stripe.com/docs/payments/payment-methods">Payment Methods</a> and <a href="https://stripe.com/docs/payments/more-payment-scenarios">More Payment Scenarios</a>.
 *
 * @property string $id Unique identifier for the object.
 * @property string $object String representing the object's type. Objects of the same type share the same value.
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $acss_debit
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $affirm
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $afterpay_clearpay
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $alipay
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $au_becs_debit
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $bacs_debit
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $bancontact
 * @property \StellarWP\AmrLms\Stripe\StripeObject $billing_details
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $blik
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $boleto
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $card
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $card_present
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $cashapp
 * @property int $created Time at which the object was created. Measured in seconds since the Unix epoch.
 * @property null|string|\StellarWP\AmrLms\Stripe\Customer $customer The ID of the Customer to which this PaymentMethod is saved. This will not be set when the PaymentMethod has not been saved to a Customer.
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $customer_balance
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $eps
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $fpx
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $giropay
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $grabpay
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $ideal
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $interac_present
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $klarna
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $konbini
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $link
 * @property bool $livemode Has the value <code>true</code> if the object exists in live mode or the value <code>false</code> if the object exists in test mode.
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $metadata Set of <a href="https://stripe.com/docs/api/metadata">key-value pairs</a> that you can attach to an object. This can be useful for storing additional information about the object in a structured format.
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $mobilepay
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $oxxo
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $p24
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $paynow
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $paypal
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $pix
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $promptpay
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $radar_options Options to configure Radar. See <a href="https://stripe.com/docs/radar/radar-session">Radar Session</a> for more information.
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $revolut_pay
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $sepa_debit
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $sofort
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $swish
 * @property string $type The type of the PaymentMethod. An additional hash is included on the PaymentMethod with a name matching this value. It contains additional information specific to the PaymentMethod type.
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $us_bank_account
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $wechat_pay
 * @property null|\StellarWP\AmrLms\Stripe\StripeObject $zip
 */
class PaymentMethod extends ApiResource
{
    const OBJECT_NAME = 'payment_method';

    use ApiOperations\All;
    use ApiOperations\Create;
    use ApiOperations\Retrieve;
    use ApiOperations\Update;

    const TYPE_ACSS_DEBIT = 'acss_debit';
    const TYPE_AFFIRM = 'affirm';
    const TYPE_AFTERPAY_CLEARPAY = 'afterpay_clearpay';
    const TYPE_ALIPAY = 'alipay';
    const TYPE_AU_BECS_DEBIT = 'au_becs_debit';
    const TYPE_BACS_DEBIT = 'bacs_debit';
    const TYPE_BANCONTACT = 'bancontact';
    const TYPE_BLIK = 'blik';
    const TYPE_BOLETO = 'boleto';
    const TYPE_CARD = 'card';
    const TYPE_CARD_PRESENT = 'card_present';
    const TYPE_CASHAPP = 'cashapp';
    const TYPE_CUSTOMER_BALANCE = 'customer_balance';
    const TYPE_EPS = 'eps';
    const TYPE_FPX = 'fpx';
    const TYPE_GIROPAY = 'giropay';
    const TYPE_GRABPAY = 'grabpay';
    const TYPE_IDEAL = 'ideal';
    const TYPE_INTERAC_PRESENT = 'interac_present';
    const TYPE_KLARNA = 'klarna';
    const TYPE_KONBINI = 'konbini';
    const TYPE_LINK = 'link';
    const TYPE_MOBILEPAY = 'mobilepay';
    const TYPE_OXXO = 'oxxo';
    const TYPE_P24 = 'p24';
    const TYPE_PAYNOW = 'paynow';
    const TYPE_PAYPAL = 'paypal';
    const TYPE_PIX = 'pix';
    const TYPE_PROMPTPAY = 'promptpay';
    const TYPE_REVOLUT_PAY = 'revolut_pay';
    const TYPE_SEPA_DEBIT = 'sepa_debit';
    const TYPE_SOFORT = 'sofort';
    const TYPE_SWISH = 'swish';
    const TYPE_US_BANK_ACCOUNT = 'us_bank_account';
    const TYPE_WECHAT_PAY = 'wechat_pay';
    const TYPE_ZIP = 'zip';

    /**
     * @param null|array $params
     * @param null|array|string $opts
     *
     * @throws \StellarWP\AmrLms\Stripe\Exception\ApiErrorException if the request fails
     *
     * @return \StellarWP\AmrLms\Stripe\PaymentMethod the attached payment method
     */
    public function attach($params = null, $opts = null)
    {
        $url = $this->instanceUrl() . '/attach';
        list($response, $opts) = $this->_request('post', $url, $params, $opts);
        $this->refreshFrom($response, $opts);

        return $this;
    }

    /**
     * @param null|array $params
     * @param null|array|string $opts
     *
     * @throws \StellarWP\AmrLms\Stripe\Exception\ApiErrorException if the request fails
     *
     * @return \StellarWP\AmrLms\Stripe\PaymentMethod the detached payment method
     */
    public function detach($params = null, $opts = null)
    {
        $url = $this->instanceUrl() . '/detach';
        list($response, $opts) = $this->_request('post', $url, $params, $opts);
        $this->refreshFrom($response, $opts);

        return $this;
    }
}
