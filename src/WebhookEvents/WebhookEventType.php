<?php

declare(strict_types=1);

namespace Dodopayments\WebhookEvents;

/**
 * Event types for Dodo events.
 */
enum WebhookEventType: string
{
    case PAYMENT_SUCCEEDED = 'payment.succeeded';

    case PAYMENT_FAILED = 'payment.failed';

    case PAYMENT_PROCESSING = 'payment.processing';

    case PAYMENT_CANCELLED = 'payment.cancelled';

    case REFUND_SUCCEEDED = 'refund.succeeded';

    case REFUND_FAILED = 'refund.failed';

    case DISPUTE_OPENED = 'dispute.opened';

    case DISPUTE_EXPIRED = 'dispute.expired';

    case DISPUTE_ACCEPTED = 'dispute.accepted';

    case DISPUTE_CANCELLED = 'dispute.cancelled';

    case DISPUTE_CHALLENGED = 'dispute.challenged';

    case DISPUTE_WON = 'dispute.won';

    case DISPUTE_LOST = 'dispute.lost';

    case SUBSCRIPTION_ACTIVE = 'subscription.active';

    case SUBSCRIPTION_RENEWED = 'subscription.renewed';

    case SUBSCRIPTION_ON_HOLD = 'subscription.on_hold';

    case SUBSCRIPTION_PAST_DUE = 'subscription.past_due';

    case SUBSCRIPTION_PAUSED = 'subscription.paused';

    case SUBSCRIPTION_UNPAUSED = 'subscription.unpaused';

    case SUBSCRIPTION_CANCELLED = 'subscription.cancelled';

    case SUBSCRIPTION_FAILED = 'subscription.failed';

    case SUBSCRIPTION_EXPIRED = 'subscription.expired';

    case SUBSCRIPTION_PLAN_CHANGED = 'subscription.plan_changed';

    case SUBSCRIPTION_UPDATED = 'subscription.updated';

    case SUBSCRIPTION_UPDATE_PAYMENT_METHOD = 'subscription.update_payment_method';

    case SUBSCRIPTION_PAYMENT_METHOD_INACTIVE = 'subscription.payment_method_inactive';

    case SUBSCRIPTION_UPCOMING_RESUME = 'subscription.upcoming_resume';

    case INVOICE_FINALIZED = 'invoice.finalized';

    case INVOICE_SENT = 'invoice.sent';

    case INVOICE_PAID = 'invoice.paid';

    case INVOICE_PAYMENT_FAILED = 'invoice.payment_failed';

    case INVOICE_PAST_DUE = 'invoice.past_due';

    case INVOICE_REOPENED = 'invoice.reopened';

    case INVOICE_VOIDED = 'invoice.voided';

    case INVOICE_MARKED_UNCOLLECTABLE = 'invoice.marked_uncollectable';

    case LICENSE_KEY_CREATED = 'license_key.created';

    case PAYOUT_CREATED = 'payout.created';

    case PAYOUT_ON_HOLD = 'payout.on_hold';

    case PAYOUT_IN_PROGRESS = 'payout.in_progress';

    case PAYOUT_FAILED = 'payout.failed';

    case PAYOUT_SUCCESS = 'payout.success';

    case CREDIT_ADDED = 'credit.added';

    case CREDIT_DEDUCTED = 'credit.deducted';

    case CREDIT_EXPIRED = 'credit.expired';

    case CREDIT_ROLLED_OVER = 'credit.rolled_over';

    case CREDIT_ROLLOVER_FORFEITED = 'credit.rollover_forfeited';

    case CREDIT_OVERAGE_CHARGED = 'credit.overage_charged';

    case CREDIT_OVERAGE_RESET = 'credit.overage_reset';

    case CREDIT_MANUAL_ADJUSTMENT = 'credit.manual_adjustment';

    case CREDIT_BALANCE_LOW = 'credit.balance_low';

    case CREDIT_AUTO_TOP_UP_SUCCEEDED = 'credit.auto_top_up.succeeded';

    case CREDIT_AUTO_TOP_UP_FAILED = 'credit.auto_top_up.failed';

    case ABANDONED_CHECKOUT_DETECTED = 'abandoned_checkout.detected';

    case ABANDONED_CHECKOUT_RECOVERED = 'abandoned_checkout.recovered';

    case CHECKOUT_SESSION_BLOCKED = 'checkout_session.blocked';

    case CHECKOUT_SESSION_CREATED = 'checkout_session.created';

    case CHECKOUT_SESSION_UPDATED = 'checkout_session.updated';

    case CHECKOUT_SESSION_EXPIRED = 'checkout_session.expired';

    case CUSTOMER_CREATED = 'customer.created';

    case CUSTOMER_UPDATED = 'customer.updated';

    case PRODUCT_CREATED = 'product.created';

    case PRODUCT_UPDATED = 'product.updated';

    case DISCOUNT_CREATED = 'discount.created';

    case DISCOUNT_UPDATED = 'discount.updated';

    case DISCOUNT_DELETED = 'discount.deleted';

    case SUBSCRIPTION_REACTIVATED = 'subscription.reactivated';

    case DUNNING_STARTED = 'dunning.started';

    case DUNNING_RECOVERED = 'dunning.recovered';

    case ENTITLEMENT_GRANT_CREATED = 'entitlement_grant.created';

    case ENTITLEMENT_GRANT_DELIVERED = 'entitlement_grant.delivered';

    case ENTITLEMENT_GRANT_FAILED = 'entitlement_grant.failed';

    case ENTITLEMENT_GRANT_REVOKED = 'entitlement_grant.revoked';
}
