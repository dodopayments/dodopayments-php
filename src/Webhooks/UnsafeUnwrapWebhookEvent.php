<?php

declare(strict_types=1);

namespace Dodopayments\Webhooks;

use Dodopayments\Core\Concerns\SdkUnion;
use Dodopayments\Core\Conversion\Contracts\Converter;
use Dodopayments\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type AbandonedCheckoutDetectedWebhookEventShape from \Dodopayments\Webhooks\AbandonedCheckoutDetectedWebhookEvent
 * @phpstan-import-type AbandonedCheckoutRecoveredWebhookEventShape from \Dodopayments\Webhooks\AbandonedCheckoutRecoveredWebhookEvent
 * @phpstan-import-type CheckoutSessionBlockedWebhookEventShape from \Dodopayments\Webhooks\CheckoutSessionBlockedWebhookEvent
 * @phpstan-import-type CheckoutSessionCreatedWebhookEventShape from \Dodopayments\Webhooks\CheckoutSessionCreatedWebhookEvent
 * @phpstan-import-type CheckoutSessionExpiredWebhookEventShape from \Dodopayments\Webhooks\CheckoutSessionExpiredWebhookEvent
 * @phpstan-import-type CheckoutSessionUpdatedWebhookEventShape from \Dodopayments\Webhooks\CheckoutSessionUpdatedWebhookEvent
 * @phpstan-import-type CreditAddedWebhookEventShape from \Dodopayments\Webhooks\CreditAddedWebhookEvent
 * @phpstan-import-type CreditAutoTopUpFailedWebhookEventShape from \Dodopayments\Webhooks\CreditAutoTopUpFailedWebhookEvent
 * @phpstan-import-type CreditAutoTopUpSucceededWebhookEventShape from \Dodopayments\Webhooks\CreditAutoTopUpSucceededWebhookEvent
 * @phpstan-import-type CreditBalanceLowWebhookEventShape from \Dodopayments\Webhooks\CreditBalanceLowWebhookEvent
 * @phpstan-import-type CreditDeductedWebhookEventShape from \Dodopayments\Webhooks\CreditDeductedWebhookEvent
 * @phpstan-import-type CreditExpiredWebhookEventShape from \Dodopayments\Webhooks\CreditExpiredWebhookEvent
 * @phpstan-import-type CreditManualAdjustmentWebhookEventShape from \Dodopayments\Webhooks\CreditManualAdjustmentWebhookEvent
 * @phpstan-import-type CreditOverageChargedWebhookEventShape from \Dodopayments\Webhooks\CreditOverageChargedWebhookEvent
 * @phpstan-import-type CreditOverageResetWebhookEventShape from \Dodopayments\Webhooks\CreditOverageResetWebhookEvent
 * @phpstan-import-type CreditRolledOverWebhookEventShape from \Dodopayments\Webhooks\CreditRolledOverWebhookEvent
 * @phpstan-import-type CreditRolloverForfeitedWebhookEventShape from \Dodopayments\Webhooks\CreditRolloverForfeitedWebhookEvent
 * @phpstan-import-type CustomerCreatedWebhookEventShape from \Dodopayments\Webhooks\CustomerCreatedWebhookEvent
 * @phpstan-import-type CustomerUpdatedWebhookEventShape from \Dodopayments\Webhooks\CustomerUpdatedWebhookEvent
 * @phpstan-import-type DiscountCreatedWebhookEventShape from \Dodopayments\Webhooks\DiscountCreatedWebhookEvent
 * @phpstan-import-type DiscountDeletedWebhookEventShape from \Dodopayments\Webhooks\DiscountDeletedWebhookEvent
 * @phpstan-import-type DiscountUpdatedWebhookEventShape from \Dodopayments\Webhooks\DiscountUpdatedWebhookEvent
 * @phpstan-import-type DisputeAcceptedWebhookEventShape from \Dodopayments\Webhooks\DisputeAcceptedWebhookEvent
 * @phpstan-import-type DisputeCancelledWebhookEventShape from \Dodopayments\Webhooks\DisputeCancelledWebhookEvent
 * @phpstan-import-type DisputeChallengedWebhookEventShape from \Dodopayments\Webhooks\DisputeChallengedWebhookEvent
 * @phpstan-import-type DisputeExpiredWebhookEventShape from \Dodopayments\Webhooks\DisputeExpiredWebhookEvent
 * @phpstan-import-type DisputeLostWebhookEventShape from \Dodopayments\Webhooks\DisputeLostWebhookEvent
 * @phpstan-import-type DisputeOpenedWebhookEventShape from \Dodopayments\Webhooks\DisputeOpenedWebhookEvent
 * @phpstan-import-type DisputeWonWebhookEventShape from \Dodopayments\Webhooks\DisputeWonWebhookEvent
 * @phpstan-import-type DunningRecoveredWebhookEventShape from \Dodopayments\Webhooks\DunningRecoveredWebhookEvent
 * @phpstan-import-type DunningStartedWebhookEventShape from \Dodopayments\Webhooks\DunningStartedWebhookEvent
 * @phpstan-import-type EntitlementGrantCreatedWebhookEventShape from \Dodopayments\Webhooks\EntitlementGrantCreatedWebhookEvent
 * @phpstan-import-type EntitlementGrantDeliveredWebhookEventShape from \Dodopayments\Webhooks\EntitlementGrantDeliveredWebhookEvent
 * @phpstan-import-type EntitlementGrantFailedWebhookEventShape from \Dodopayments\Webhooks\EntitlementGrantFailedWebhookEvent
 * @phpstan-import-type EntitlementGrantRevokedWebhookEventShape from \Dodopayments\Webhooks\EntitlementGrantRevokedWebhookEvent
 * @phpstan-import-type InvoiceFinalizedWebhookEventShape from \Dodopayments\Webhooks\InvoiceFinalizedWebhookEvent
 * @phpstan-import-type InvoiceMarkedUncollectableWebhookEventShape from \Dodopayments\Webhooks\InvoiceMarkedUncollectableWebhookEvent
 * @phpstan-import-type InvoicePaidWebhookEventShape from \Dodopayments\Webhooks\InvoicePaidWebhookEvent
 * @phpstan-import-type InvoicePastDueWebhookEventShape from \Dodopayments\Webhooks\InvoicePastDueWebhookEvent
 * @phpstan-import-type InvoicePaymentFailedWebhookEventShape from \Dodopayments\Webhooks\InvoicePaymentFailedWebhookEvent
 * @phpstan-import-type InvoiceReopenedWebhookEventShape from \Dodopayments\Webhooks\InvoiceReopenedWebhookEvent
 * @phpstan-import-type InvoiceSentWebhookEventShape from \Dodopayments\Webhooks\InvoiceSentWebhookEvent
 * @phpstan-import-type InvoiceVoidedWebhookEventShape from \Dodopayments\Webhooks\InvoiceVoidedWebhookEvent
 * @phpstan-import-type LicenseKeyCreatedWebhookEventShape from \Dodopayments\Webhooks\LicenseKeyCreatedWebhookEvent
 * @phpstan-import-type PaymentCancelledWebhookEventShape from \Dodopayments\Webhooks\PaymentCancelledWebhookEvent
 * @phpstan-import-type PaymentFailedWebhookEventShape from \Dodopayments\Webhooks\PaymentFailedWebhookEvent
 * @phpstan-import-type PaymentProcessingWebhookEventShape from \Dodopayments\Webhooks\PaymentProcessingWebhookEvent
 * @phpstan-import-type PaymentSucceededWebhookEventShape from \Dodopayments\Webhooks\PaymentSucceededWebhookEvent
 * @phpstan-import-type PayoutCreatedWebhookEventShape from \Dodopayments\Webhooks\PayoutCreatedWebhookEvent
 * @phpstan-import-type PayoutFailedWebhookEventShape from \Dodopayments\Webhooks\PayoutFailedWebhookEvent
 * @phpstan-import-type PayoutInProgressWebhookEventShape from \Dodopayments\Webhooks\PayoutInProgressWebhookEvent
 * @phpstan-import-type PayoutOnHoldWebhookEventShape from \Dodopayments\Webhooks\PayoutOnHoldWebhookEvent
 * @phpstan-import-type PayoutSuccessWebhookEventShape from \Dodopayments\Webhooks\PayoutSuccessWebhookEvent
 * @phpstan-import-type ProductCreatedWebhookEventShape from \Dodopayments\Webhooks\ProductCreatedWebhookEvent
 * @phpstan-import-type ProductUpdatedWebhookEventShape from \Dodopayments\Webhooks\ProductUpdatedWebhookEvent
 * @phpstan-import-type RefundFailedWebhookEventShape from \Dodopayments\Webhooks\RefundFailedWebhookEvent
 * @phpstan-import-type RefundSucceededWebhookEventShape from \Dodopayments\Webhooks\RefundSucceededWebhookEvent
 * @phpstan-import-type SubscriptionActiveWebhookEventShape from \Dodopayments\Webhooks\SubscriptionActiveWebhookEvent
 * @phpstan-import-type SubscriptionCancelledWebhookEventShape from \Dodopayments\Webhooks\SubscriptionCancelledWebhookEvent
 * @phpstan-import-type SubscriptionExpiredWebhookEventShape from \Dodopayments\Webhooks\SubscriptionExpiredWebhookEvent
 * @phpstan-import-type SubscriptionFailedWebhookEventShape from \Dodopayments\Webhooks\SubscriptionFailedWebhookEvent
 * @phpstan-import-type SubscriptionOnHoldWebhookEventShape from \Dodopayments\Webhooks\SubscriptionOnHoldWebhookEvent
 * @phpstan-import-type SubscriptionPastDueWebhookEventShape from \Dodopayments\Webhooks\SubscriptionPastDueWebhookEvent
 * @phpstan-import-type SubscriptionPausedWebhookEventShape from \Dodopayments\Webhooks\SubscriptionPausedWebhookEvent
 * @phpstan-import-type SubscriptionPaymentMethodInactiveWebhookEventShape from \Dodopayments\Webhooks\SubscriptionPaymentMethodInactiveWebhookEvent
 * @phpstan-import-type SubscriptionPlanChangedWebhookEventShape from \Dodopayments\Webhooks\SubscriptionPlanChangedWebhookEvent
 * @phpstan-import-type SubscriptionReactivatedWebhookEventShape from \Dodopayments\Webhooks\SubscriptionReactivatedWebhookEvent
 * @phpstan-import-type SubscriptionRenewedWebhookEventShape from \Dodopayments\Webhooks\SubscriptionRenewedWebhookEvent
 * @phpstan-import-type SubscriptionUnpausedWebhookEventShape from \Dodopayments\Webhooks\SubscriptionUnpausedWebhookEvent
 * @phpstan-import-type SubscriptionUpcomingResumeWebhookEventShape from \Dodopayments\Webhooks\SubscriptionUpcomingResumeWebhookEvent
 * @phpstan-import-type SubscriptionUpdatePaymentMethodWebhookEventShape from \Dodopayments\Webhooks\SubscriptionUpdatePaymentMethodWebhookEvent
 * @phpstan-import-type SubscriptionUpdatedWebhookEventShape from \Dodopayments\Webhooks\SubscriptionUpdatedWebhookEvent
 *
 * @phpstan-type UnsafeUnwrapWebhookEventVariants = AbandonedCheckoutDetectedWebhookEvent|AbandonedCheckoutRecoveredWebhookEvent|CheckoutSessionBlockedWebhookEvent|CheckoutSessionCreatedWebhookEvent|CheckoutSessionExpiredWebhookEvent|CheckoutSessionUpdatedWebhookEvent|CreditAddedWebhookEvent|CreditAutoTopUpFailedWebhookEvent|CreditAutoTopUpSucceededWebhookEvent|CreditBalanceLowWebhookEvent|CreditDeductedWebhookEvent|CreditExpiredWebhookEvent|CreditManualAdjustmentWebhookEvent|CreditOverageChargedWebhookEvent|CreditOverageResetWebhookEvent|CreditRolledOverWebhookEvent|CreditRolloverForfeitedWebhookEvent|CustomerCreatedWebhookEvent|CustomerUpdatedWebhookEvent|DiscountCreatedWebhookEvent|DiscountDeletedWebhookEvent|DiscountUpdatedWebhookEvent|DisputeAcceptedWebhookEvent|DisputeCancelledWebhookEvent|DisputeChallengedWebhookEvent|DisputeExpiredWebhookEvent|DisputeLostWebhookEvent|DisputeOpenedWebhookEvent|DisputeWonWebhookEvent|DunningRecoveredWebhookEvent|DunningStartedWebhookEvent|EntitlementGrantCreatedWebhookEvent|EntitlementGrantDeliveredWebhookEvent|EntitlementGrantFailedWebhookEvent|EntitlementGrantRevokedWebhookEvent|InvoiceFinalizedWebhookEvent|InvoiceMarkedUncollectableWebhookEvent|InvoicePaidWebhookEvent|InvoicePastDueWebhookEvent|InvoicePaymentFailedWebhookEvent|InvoiceReopenedWebhookEvent|InvoiceSentWebhookEvent|InvoiceVoidedWebhookEvent|LicenseKeyCreatedWebhookEvent|PaymentCancelledWebhookEvent|PaymentFailedWebhookEvent|PaymentProcessingWebhookEvent|PaymentSucceededWebhookEvent|PayoutCreatedWebhookEvent|PayoutFailedWebhookEvent|PayoutInProgressWebhookEvent|PayoutOnHoldWebhookEvent|PayoutSuccessWebhookEvent|ProductCreatedWebhookEvent|ProductUpdatedWebhookEvent|RefundFailedWebhookEvent|RefundSucceededWebhookEvent|SubscriptionActiveWebhookEvent|SubscriptionCancelledWebhookEvent|SubscriptionExpiredWebhookEvent|SubscriptionFailedWebhookEvent|SubscriptionOnHoldWebhookEvent|SubscriptionPastDueWebhookEvent|SubscriptionPausedWebhookEvent|SubscriptionPaymentMethodInactiveWebhookEvent|SubscriptionPlanChangedWebhookEvent|SubscriptionReactivatedWebhookEvent|SubscriptionRenewedWebhookEvent|SubscriptionUnpausedWebhookEvent|SubscriptionUpcomingResumeWebhookEvent|SubscriptionUpdatePaymentMethodWebhookEvent|SubscriptionUpdatedWebhookEvent
 * @phpstan-type UnsafeUnwrapWebhookEventShape = UnsafeUnwrapWebhookEventVariants|AbandonedCheckoutDetectedWebhookEventShape|AbandonedCheckoutRecoveredWebhookEventShape|CheckoutSessionBlockedWebhookEventShape|CheckoutSessionCreatedWebhookEventShape|CheckoutSessionExpiredWebhookEventShape|CheckoutSessionUpdatedWebhookEventShape|CreditAddedWebhookEventShape|CreditAutoTopUpFailedWebhookEventShape|CreditAutoTopUpSucceededWebhookEventShape|CreditBalanceLowWebhookEventShape|CreditDeductedWebhookEventShape|CreditExpiredWebhookEventShape|CreditManualAdjustmentWebhookEventShape|CreditOverageChargedWebhookEventShape|CreditOverageResetWebhookEventShape|CreditRolledOverWebhookEventShape|CreditRolloverForfeitedWebhookEventShape|CustomerCreatedWebhookEventShape|CustomerUpdatedWebhookEventShape|DiscountCreatedWebhookEventShape|DiscountDeletedWebhookEventShape|DiscountUpdatedWebhookEventShape|DisputeAcceptedWebhookEventShape|DisputeCancelledWebhookEventShape|DisputeChallengedWebhookEventShape|DisputeExpiredWebhookEventShape|DisputeLostWebhookEventShape|DisputeOpenedWebhookEventShape|DisputeWonWebhookEventShape|DunningRecoveredWebhookEventShape|DunningStartedWebhookEventShape|EntitlementGrantCreatedWebhookEventShape|EntitlementGrantDeliveredWebhookEventShape|EntitlementGrantFailedWebhookEventShape|EntitlementGrantRevokedWebhookEventShape|InvoiceFinalizedWebhookEventShape|InvoiceMarkedUncollectableWebhookEventShape|InvoicePaidWebhookEventShape|InvoicePastDueWebhookEventShape|InvoicePaymentFailedWebhookEventShape|InvoiceReopenedWebhookEventShape|InvoiceSentWebhookEventShape|InvoiceVoidedWebhookEventShape|LicenseKeyCreatedWebhookEventShape|PaymentCancelledWebhookEventShape|PaymentFailedWebhookEventShape|PaymentProcessingWebhookEventShape|PaymentSucceededWebhookEventShape|PayoutCreatedWebhookEventShape|PayoutFailedWebhookEventShape|PayoutInProgressWebhookEventShape|PayoutOnHoldWebhookEventShape|PayoutSuccessWebhookEventShape|ProductCreatedWebhookEventShape|ProductUpdatedWebhookEventShape|RefundFailedWebhookEventShape|RefundSucceededWebhookEventShape|SubscriptionActiveWebhookEventShape|SubscriptionCancelledWebhookEventShape|SubscriptionExpiredWebhookEventShape|SubscriptionFailedWebhookEventShape|SubscriptionOnHoldWebhookEventShape|SubscriptionPastDueWebhookEventShape|SubscriptionPausedWebhookEventShape|SubscriptionPaymentMethodInactiveWebhookEventShape|SubscriptionPlanChangedWebhookEventShape|SubscriptionReactivatedWebhookEventShape|SubscriptionRenewedWebhookEventShape|SubscriptionUnpausedWebhookEventShape|SubscriptionUpcomingResumeWebhookEventShape|SubscriptionUpdatePaymentMethodWebhookEventShape|SubscriptionUpdatedWebhookEventShape
 */
final class UnsafeUnwrapWebhookEvent implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'abandoned_checkout.detected' => AbandonedCheckoutDetectedWebhookEvent::class,
            'abandoned_checkout.recovered' => AbandonedCheckoutRecoveredWebhookEvent::class,
            'checkout_session.blocked' => CheckoutSessionBlockedWebhookEvent::class,
            'checkout_session.created' => CheckoutSessionCreatedWebhookEvent::class,
            'checkout_session.expired' => CheckoutSessionExpiredWebhookEvent::class,
            'checkout_session.updated' => CheckoutSessionUpdatedWebhookEvent::class,
            'credit.added' => CreditAddedWebhookEvent::class,
            'credit.auto_top_up.failed' => CreditAutoTopUpFailedWebhookEvent::class,
            'credit.auto_top_up.succeeded' => CreditAutoTopUpSucceededWebhookEvent::class,
            'credit.balance_low' => CreditBalanceLowWebhookEvent::class,
            'credit.deducted' => CreditDeductedWebhookEvent::class,
            'credit.expired' => CreditExpiredWebhookEvent::class,
            'credit.manual_adjustment' => CreditManualAdjustmentWebhookEvent::class,
            'credit.overage_charged' => CreditOverageChargedWebhookEvent::class,
            'credit.overage_reset' => CreditOverageResetWebhookEvent::class,
            'credit.rolled_over' => CreditRolledOverWebhookEvent::class,
            'credit.rollover_forfeited' => CreditRolloverForfeitedWebhookEvent::class,
            'customer.created' => CustomerCreatedWebhookEvent::class,
            'customer.updated' => CustomerUpdatedWebhookEvent::class,
            'discount.created' => DiscountCreatedWebhookEvent::class,
            'discount.deleted' => DiscountDeletedWebhookEvent::class,
            'discount.updated' => DiscountUpdatedWebhookEvent::class,
            'dispute.accepted' => DisputeAcceptedWebhookEvent::class,
            'dispute.cancelled' => DisputeCancelledWebhookEvent::class,
            'dispute.challenged' => DisputeChallengedWebhookEvent::class,
            'dispute.expired' => DisputeExpiredWebhookEvent::class,
            'dispute.lost' => DisputeLostWebhookEvent::class,
            'dispute.opened' => DisputeOpenedWebhookEvent::class,
            'dispute.won' => DisputeWonWebhookEvent::class,
            'dunning.recovered' => DunningRecoveredWebhookEvent::class,
            'dunning.started' => DunningStartedWebhookEvent::class,
            'entitlement_grant.created' => EntitlementGrantCreatedWebhookEvent::class,
            'entitlement_grant.delivered' => EntitlementGrantDeliveredWebhookEvent::class,
            'entitlement_grant.failed' => EntitlementGrantFailedWebhookEvent::class,
            'entitlement_grant.revoked' => EntitlementGrantRevokedWebhookEvent::class,
            'invoice.finalized' => InvoiceFinalizedWebhookEvent::class,
            'invoice.marked_uncollectable' => InvoiceMarkedUncollectableWebhookEvent::class,
            'invoice.paid' => InvoicePaidWebhookEvent::class,
            'invoice.past_due' => InvoicePastDueWebhookEvent::class,
            'invoice.payment_failed' => InvoicePaymentFailedWebhookEvent::class,
            'invoice.reopened' => InvoiceReopenedWebhookEvent::class,
            'invoice.sent' => InvoiceSentWebhookEvent::class,
            'invoice.voided' => InvoiceVoidedWebhookEvent::class,
            'license_key.created' => LicenseKeyCreatedWebhookEvent::class,
            'payment.cancelled' => PaymentCancelledWebhookEvent::class,
            'payment.failed' => PaymentFailedWebhookEvent::class,
            'payment.processing' => PaymentProcessingWebhookEvent::class,
            'payment.succeeded' => PaymentSucceededWebhookEvent::class,
            'payout.created' => PayoutCreatedWebhookEvent::class,
            'payout.failed' => PayoutFailedWebhookEvent::class,
            'payout.in_progress' => PayoutInProgressWebhookEvent::class,
            'payout.on_hold' => PayoutOnHoldWebhookEvent::class,
            'payout.success' => PayoutSuccessWebhookEvent::class,
            'product.created' => ProductCreatedWebhookEvent::class,
            'product.updated' => ProductUpdatedWebhookEvent::class,
            'refund.failed' => RefundFailedWebhookEvent::class,
            'refund.succeeded' => RefundSucceededWebhookEvent::class,
            'subscription.active' => SubscriptionActiveWebhookEvent::class,
            'subscription.cancelled' => SubscriptionCancelledWebhookEvent::class,
            'subscription.expired' => SubscriptionExpiredWebhookEvent::class,
            'subscription.failed' => SubscriptionFailedWebhookEvent::class,
            'subscription.on_hold' => SubscriptionOnHoldWebhookEvent::class,
            'subscription.past_due' => SubscriptionPastDueWebhookEvent::class,
            'subscription.paused' => SubscriptionPausedWebhookEvent::class,
            'subscription.payment_method_inactive' => SubscriptionPaymentMethodInactiveWebhookEvent::class,
            'subscription.plan_changed' => SubscriptionPlanChangedWebhookEvent::class,
            'subscription.reactivated' => SubscriptionReactivatedWebhookEvent::class,
            'subscription.renewed' => SubscriptionRenewedWebhookEvent::class,
            'subscription.unpaused' => SubscriptionUnpausedWebhookEvent::class,
            'subscription.upcoming_resume' => SubscriptionUpcomingResumeWebhookEvent::class,
            'subscription.update_payment_method' => SubscriptionUpdatePaymentMethodWebhookEvent::class,
            'subscription.updated' => SubscriptionUpdatedWebhookEvent::class,
        ];
    }
}
