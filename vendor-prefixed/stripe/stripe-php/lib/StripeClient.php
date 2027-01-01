<?php

namespace StellarWP\AmrLms\Stripe;

/**
 * Client used to send requests to Stripe's API.
 *
 * @property \StellarWP\AmrLms\Stripe\Service\OAuthService $oauth
 * // The beginning of the section generated from our OpenAPI spec
 * @property \StellarWP\AmrLms\Stripe\Service\AccountLinkService $accountLinks
 * @property \StellarWP\AmrLms\Stripe\Service\AccountService $accounts
 * @property \StellarWP\AmrLms\Stripe\Service\AccountSessionService $accountSessions
 * @property \StellarWP\AmrLms\Stripe\Service\ApplePayDomainService $applePayDomains
 * @property \StellarWP\AmrLms\Stripe\Service\ApplicationFeeService $applicationFees
 * @property \StellarWP\AmrLms\Stripe\Service\Apps\AppsServiceFactory $apps
 * @property \StellarWP\AmrLms\Stripe\Service\BalanceService $balance
 * @property \StellarWP\AmrLms\Stripe\Service\BalanceTransactionService $balanceTransactions
 * @property \StellarWP\AmrLms\Stripe\Service\Billing\BillingServiceFactory $billing
 * @property \StellarWP\AmrLms\Stripe\Service\BillingPortal\BillingPortalServiceFactory $billingPortal
 * @property \StellarWP\AmrLms\Stripe\Service\ChargeService $charges
 * @property \StellarWP\AmrLms\Stripe\Service\Checkout\CheckoutServiceFactory $checkout
 * @property \StellarWP\AmrLms\Stripe\Service\Climate\ClimateServiceFactory $climate
 * @property \StellarWP\AmrLms\Stripe\Service\ConfirmationTokenService $confirmationTokens
 * @property \StellarWP\AmrLms\Stripe\Service\CountrySpecService $countrySpecs
 * @property \StellarWP\AmrLms\Stripe\Service\CouponService $coupons
 * @property \StellarWP\AmrLms\Stripe\Service\CreditNoteService $creditNotes
 * @property \StellarWP\AmrLms\Stripe\Service\CustomerService $customers
 * @property \StellarWP\AmrLms\Stripe\Service\CustomerSessionService $customerSessions
 * @property \StellarWP\AmrLms\Stripe\Service\DisputeService $disputes
 * @property \StellarWP\AmrLms\Stripe\Service\Entitlements\EntitlementsServiceFactory $entitlements
 * @property \StellarWP\AmrLms\Stripe\Service\EphemeralKeyService $ephemeralKeys
 * @property \StellarWP\AmrLms\Stripe\Service\EventService $events
 * @property \StellarWP\AmrLms\Stripe\Service\ExchangeRateService $exchangeRates
 * @property \StellarWP\AmrLms\Stripe\Service\FileLinkService $fileLinks
 * @property \StellarWP\AmrLms\Stripe\Service\FileService $files
 * @property \StellarWP\AmrLms\Stripe\Service\FinancialConnections\FinancialConnectionsServiceFactory $financialConnections
 * @property \StellarWP\AmrLms\Stripe\Service\Forwarding\ForwardingServiceFactory $forwarding
 * @property \StellarWP\AmrLms\Stripe\Service\Identity\IdentityServiceFactory $identity
 * @property \StellarWP\AmrLms\Stripe\Service\InvoiceItemService $invoiceItems
 * @property \StellarWP\AmrLms\Stripe\Service\InvoiceService $invoices
 * @property \StellarWP\AmrLms\Stripe\Service\Issuing\IssuingServiceFactory $issuing
 * @property \StellarWP\AmrLms\Stripe\Service\MandateService $mandates
 * @property \StellarWP\AmrLms\Stripe\Service\PaymentIntentService $paymentIntents
 * @property \StellarWP\AmrLms\Stripe\Service\PaymentLinkService $paymentLinks
 * @property \StellarWP\AmrLms\Stripe\Service\PaymentMethodConfigurationService $paymentMethodConfigurations
 * @property \StellarWP\AmrLms\Stripe\Service\PaymentMethodDomainService $paymentMethodDomains
 * @property \StellarWP\AmrLms\Stripe\Service\PaymentMethodService $paymentMethods
 * @property \StellarWP\AmrLms\Stripe\Service\PayoutService $payouts
 * @property \StellarWP\AmrLms\Stripe\Service\PlanService $plans
 * @property \StellarWP\AmrLms\Stripe\Service\PriceService $prices
 * @property \StellarWP\AmrLms\Stripe\Service\ProductService $products
 * @property \StellarWP\AmrLms\Stripe\Service\PromotionCodeService $promotionCodes
 * @property \StellarWP\AmrLms\Stripe\Service\QuoteService $quotes
 * @property \StellarWP\AmrLms\Stripe\Service\Radar\RadarServiceFactory $radar
 * @property \StellarWP\AmrLms\Stripe\Service\RefundService $refunds
 * @property \StellarWP\AmrLms\Stripe\Service\Reporting\ReportingServiceFactory $reporting
 * @property \StellarWP\AmrLms\Stripe\Service\ReviewService $reviews
 * @property \StellarWP\AmrLms\Stripe\Service\SetupAttemptService $setupAttempts
 * @property \StellarWP\AmrLms\Stripe\Service\SetupIntentService $setupIntents
 * @property \StellarWP\AmrLms\Stripe\Service\ShippingRateService $shippingRates
 * @property \StellarWP\AmrLms\Stripe\Service\Sigma\SigmaServiceFactory $sigma
 * @property \StellarWP\AmrLms\Stripe\Service\SourceService $sources
 * @property \StellarWP\AmrLms\Stripe\Service\SubscriptionItemService $subscriptionItems
 * @property \StellarWP\AmrLms\Stripe\Service\SubscriptionService $subscriptions
 * @property \StellarWP\AmrLms\Stripe\Service\SubscriptionScheduleService $subscriptionSchedules
 * @property \StellarWP\AmrLms\Stripe\Service\Tax\TaxServiceFactory $tax
 * @property \StellarWP\AmrLms\Stripe\Service\TaxCodeService $taxCodes
 * @property \StellarWP\AmrLms\Stripe\Service\TaxIdService $taxIds
 * @property \StellarWP\AmrLms\Stripe\Service\TaxRateService $taxRates
 * @property \StellarWP\AmrLms\Stripe\Service\Terminal\TerminalServiceFactory $terminal
 * @property \StellarWP\AmrLms\Stripe\Service\TestHelpers\TestHelpersServiceFactory $testHelpers
 * @property \StellarWP\AmrLms\Stripe\Service\TokenService $tokens
 * @property \StellarWP\AmrLms\Stripe\Service\TopupService $topups
 * @property \StellarWP\AmrLms\Stripe\Service\TransferService $transfers
 * @property \StellarWP\AmrLms\Stripe\Service\Treasury\TreasuryServiceFactory $treasury
 * @property \StellarWP\AmrLms\Stripe\Service\WebhookEndpointService $webhookEndpoints
 * // The end of the section generated from our OpenAPI spec
 */
class StripeClient extends BaseStripeClient
{
    /**
     * @var \StellarWP\AmrLms\Stripe\Service\CoreServiceFactory
     */
    private $coreServiceFactory;

    public function __get($name)
    {
        return $this->getService($name);
    }

    public function getService($name)
    {
        if (null === $this->coreServiceFactory) {
            $this->coreServiceFactory = new \StellarWP\AmrLms\Stripe\Service\CoreServiceFactory($this);
        }

        return $this->coreServiceFactory->getService($name);
    }
}
