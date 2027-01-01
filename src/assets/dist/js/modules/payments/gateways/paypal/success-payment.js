amrlms.paypal_checkout=amrlms.paypal_checkout||{},((a,n,e,t)=>{t.init=()=>{const n=e.__("Your payment has been received!","amrlms")+"\n\n"+e.sprintf(
// translators: %s: payment type.
e.__("Payment Type: %s","amrlms"),t.payment_type)+"\n"+e.sprintf(
// translators: %s: transaction ID.
e.__("Transaction ID: %s","amrlms"),t.transaction_id);a.alert(n)},t.init()})(window,document,window.wp.i18n,amrlms.paypal_checkout.success_payment);