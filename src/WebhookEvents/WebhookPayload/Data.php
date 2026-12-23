<?php

declare(strict_types=1);

namespace Dodopayments\WebhookEvents\WebhookPayload;

use Dodopayments\Core\Concerns\SdkUnion;
use Dodopayments\Core\Conversion\Contracts\Converter;
use Dodopayments\Core\Conversion\Contracts\ConverterSource;
use Dodopayments\WebhookEvents\WebhookPayload\Data\AbandonedCheckout;
use Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSession;
use Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSessionBlocked;
use Dodopayments\WebhookEvents\WebhookPayload\Data\CreditAutoTopUp;
use Dodopayments\WebhookEvents\WebhookPayload\Data\CreditBalanceLow;
use Dodopayments\WebhookEvents\WebhookPayload\Data\CreditLedgerEntry;
use Dodopayments\WebhookEvents\WebhookPayload\Data\Customer;
use Dodopayments\WebhookEvents\WebhookPayload\Data\Discount;
use Dodopayments\WebhookEvents\WebhookPayload\Data\Dispute;
use Dodopayments\WebhookEvents\WebhookPayload\Data\DunningAttempt;
use Dodopayments\WebhookEvents\WebhookPayload\Data\EntitlementGrant;
use Dodopayments\WebhookEvents\WebhookPayload\Data\Invoice;
use Dodopayments\WebhookEvents\WebhookPayload\Data\LicenseKey;
use Dodopayments\WebhookEvents\WebhookPayload\Data\Payment;
use Dodopayments\WebhookEvents\WebhookPayload\Data\Payout;
use Dodopayments\WebhookEvents\WebhookPayload\Data\Product;
use Dodopayments\WebhookEvents\WebhookPayload\Data\Refund;
use Dodopayments\WebhookEvents\WebhookPayload\Data\Subscription;

/**
 * The latest data at the time of delivery attempt.
 *
 * @phpstan-import-type PaymentShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\Payment
 * @phpstan-import-type SubscriptionShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\Subscription
 * @phpstan-import-type RefundShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\Refund
 * @phpstan-import-type DisputeShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\Dispute
 * @phpstan-import-type LicenseKeyShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\LicenseKey
 * @phpstan-import-type PayoutShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\Payout
 * @phpstan-import-type CreditLedgerEntryShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\CreditLedgerEntry
 * @phpstan-import-type CreditBalanceLowShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\CreditBalanceLow
 * @phpstan-import-type CreditAutoTopUpShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\CreditAutoTopUp
 * @phpstan-import-type AbandonedCheckoutShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\AbandonedCheckout
 * @phpstan-import-type DunningAttemptShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\DunningAttempt
 * @phpstan-import-type EntitlementGrantShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\EntitlementGrant
 * @phpstan-import-type InvoiceShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\Invoice
 * @phpstan-import-type CheckoutSessionBlockedShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSessionBlocked
 * @phpstan-import-type CheckoutSessionShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSession
 * @phpstan-import-type CustomerShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\Customer
 * @phpstan-import-type ProductShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\Product
 * @phpstan-import-type DiscountShape from \Dodopayments\WebhookEvents\WebhookPayload\Data\Discount
 *
 * @phpstan-type DataVariants = Payment|Subscription|Refund|Dispute|LicenseKey|Payout|CreditLedgerEntry|CreditBalanceLow|CreditAutoTopUp|AbandonedCheckout|DunningAttempt|EntitlementGrant|Invoice|CheckoutSessionBlocked|CheckoutSession|Customer|Product|Discount
 * @phpstan-type DataShape = DataVariants|PaymentShape|SubscriptionShape|RefundShape|DisputeShape|LicenseKeyShape|PayoutShape|CreditLedgerEntryShape|CreditBalanceLowShape|CreditAutoTopUpShape|AbandonedCheckoutShape|DunningAttemptShape|EntitlementGrantShape|InvoiceShape|CheckoutSessionBlockedShape|CheckoutSessionShape|CustomerShape|ProductShape|DiscountShape
 */
final class Data implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'payloadType';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'Payment' => Payment::class,
            'Subscription' => Subscription::class,
            'Refund' => Refund::class,
            'Dispute' => Dispute::class,
            'LicenseKey' => LicenseKey::class,
            'Payout' => Payout::class,
            'CreditLedgerEntry' => CreditLedgerEntry::class,
            'CreditBalanceLow' => CreditBalanceLow::class,
            'CreditAutoTopUp' => CreditAutoTopUp::class,
            'AbandonedCheckout' => AbandonedCheckout::class,
            'DunningAttempt' => DunningAttempt::class,
            'EntitlementGrant' => EntitlementGrant::class,
            'Invoice' => Invoice::class,
            'CheckoutSessionBlocked' => CheckoutSessionBlocked::class,
            'CheckoutSession' => CheckoutSession::class,
            'Customer' => Customer::class,
            'Product' => Product::class,
            'Discount' => Discount::class,
        ];
    }
}
