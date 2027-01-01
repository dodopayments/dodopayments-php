<?php

declare(strict_types=1);

namespace Dodopayments\ServiceContracts;

use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Exceptions\WebhookException;
use Dodopayments\CursorPagePagination;
use Dodopayments\RequestOptions;
use Dodopayments\WebhookEvents\WebhookEventType;
use Dodopayments\Webhooks\AbandonedCheckoutDetectedWebhookEvent;
use Dodopayments\Webhooks\AbandonedCheckoutRecoveredWebhookEvent;
use Dodopayments\Webhooks\CheckoutSessionBlockedWebhookEvent;
use Dodopayments\Webhooks\CheckoutSessionCreatedWebhookEvent;
use Dodopayments\Webhooks\CheckoutSessionExpiredWebhookEvent;
use Dodopayments\Webhooks\CheckoutSessionUpdatedWebhookEvent;
use Dodopayments\Webhooks\CreditAddedWebhookEvent;
use Dodopayments\Webhooks\CreditAutoTopUpFailedWebhookEvent;
use Dodopayments\Webhooks\CreditAutoTopUpSucceededWebhookEvent;
use Dodopayments\Webhooks\CreditBalanceLowWebhookEvent;
use Dodopayments\Webhooks\CreditDeductedWebhookEvent;
use Dodopayments\Webhooks\CreditExpiredWebhookEvent;
use Dodopayments\Webhooks\CreditManualAdjustmentWebhookEvent;
use Dodopayments\Webhooks\CreditOverageChargedWebhookEvent;
use Dodopayments\Webhooks\CreditOverageResetWebhookEvent;
use Dodopayments\Webhooks\CreditRolledOverWebhookEvent;
use Dodopayments\Webhooks\CreditRolloverForfeitedWebhookEvent;
use Dodopayments\Webhooks\CustomerCreatedWebhookEvent;
use Dodopayments\Webhooks\CustomerUpdatedWebhookEvent;
use Dodopayments\Webhooks\DiscountCreatedWebhookEvent;
use Dodopayments\Webhooks\DiscountDeletedWebhookEvent;
use Dodopayments\Webhooks\DiscountUpdatedWebhookEvent;
use Dodopayments\Webhooks\DisputeAcceptedWebhookEvent;
use Dodopayments\Webhooks\DisputeCancelledWebhookEvent;
use Dodopayments\Webhooks\DisputeChallengedWebhookEvent;
use Dodopayments\Webhooks\DisputeExpiredWebhookEvent;
use Dodopayments\Webhooks\DisputeLostWebhookEvent;
use Dodopayments\Webhooks\DisputeOpenedWebhookEvent;
use Dodopayments\Webhooks\DisputeWonWebhookEvent;
use Dodopayments\Webhooks\DunningRecoveredWebhookEvent;
use Dodopayments\Webhooks\DunningStartedWebhookEvent;
use Dodopayments\Webhooks\EntitlementGrantCreatedWebhookEvent;
use Dodopayments\Webhooks\EntitlementGrantDeliveredWebhookEvent;
use Dodopayments\Webhooks\EntitlementGrantFailedWebhookEvent;
use Dodopayments\Webhooks\EntitlementGrantRevokedWebhookEvent;
use Dodopayments\Webhooks\InvoiceFinalizedWebhookEvent;
use Dodopayments\Webhooks\InvoiceMarkedUncollectableWebhookEvent;
use Dodopayments\Webhooks\InvoicePaidWebhookEvent;
use Dodopayments\Webhooks\InvoicePastDueWebhookEvent;
use Dodopayments\Webhooks\InvoicePaymentFailedWebhookEvent;
use Dodopayments\Webhooks\InvoiceReopenedWebhookEvent;
use Dodopayments\Webhooks\InvoiceSentWebhookEvent;
use Dodopayments\Webhooks\InvoiceVoidedWebhookEvent;
use Dodopayments\Webhooks\LicenseKeyCreatedWebhookEvent;
use Dodopayments\Webhooks\PaymentCancelledWebhookEvent;
use Dodopayments\Webhooks\PaymentFailedWebhookEvent;
use Dodopayments\Webhooks\PaymentProcessingWebhookEvent;
use Dodopayments\Webhooks\PaymentSucceededWebhookEvent;
use Dodopayments\Webhooks\PayoutCreatedWebhookEvent;
use Dodopayments\Webhooks\PayoutFailedWebhookEvent;
use Dodopayments\Webhooks\PayoutInProgressWebhookEvent;
use Dodopayments\Webhooks\PayoutOnHoldWebhookEvent;
use Dodopayments\Webhooks\PayoutSuccessWebhookEvent;
use Dodopayments\Webhooks\ProductCreatedWebhookEvent;
use Dodopayments\Webhooks\ProductUpdatedWebhookEvent;
use Dodopayments\Webhooks\RefundFailedWebhookEvent;
use Dodopayments\Webhooks\RefundSucceededWebhookEvent;
use Dodopayments\Webhooks\SubscriptionActiveWebhookEvent;
use Dodopayments\Webhooks\SubscriptionCancelledWebhookEvent;
use Dodopayments\Webhooks\SubscriptionExpiredWebhookEvent;
use Dodopayments\Webhooks\SubscriptionFailedWebhookEvent;
use Dodopayments\Webhooks\SubscriptionOnHoldWebhookEvent;
use Dodopayments\Webhooks\SubscriptionPastDueWebhookEvent;
use Dodopayments\Webhooks\SubscriptionPausedWebhookEvent;
use Dodopayments\Webhooks\SubscriptionPaymentMethodInactiveWebhookEvent;
use Dodopayments\Webhooks\SubscriptionPlanChangedWebhookEvent;
use Dodopayments\Webhooks\SubscriptionReactivatedWebhookEvent;
use Dodopayments\Webhooks\SubscriptionRenewedWebhookEvent;
use Dodopayments\Webhooks\SubscriptionUnpausedWebhookEvent;
use Dodopayments\Webhooks\SubscriptionUpcomingResumeWebhookEvent;
use Dodopayments\Webhooks\SubscriptionUpdatedWebhookEvent;
use Dodopayments\Webhooks\SubscriptionUpdatePaymentMethodWebhookEvent;
use Dodopayments\Webhooks\UnknownWebhookEvent;
use Dodopayments\Webhooks\WebhookDetails;
use Dodopayments\Webhooks\WebhookGetSecretResponse;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
interface WebhooksContract
{
    /**
     * @api
     *
     * @param string $url Url of the webhook
     * @param bool|null $disabled Create the webhook in a disabled state.
     *
     * Default is false
     * @param list<WebhookEventType|value-of<WebhookEventType>> $filterTypes Filter events to the webhook.
     *
     * Webhook event will only be sent for events in the list.
     * @param array<string,string>|null $headers Custom headers to be passed
     * @param string|null $idempotencyKey The request's idempotency key
     * @param array<string,string>|null $metadata Metadata to be passed to the webhook
     * Defaut is {}
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $url,
        ?string $description = null,
        ?bool $disabled = null,
        ?array $filterTypes = null,
        ?array $headers = null,
        ?string $idempotencyKey = null,
        ?array $metadata = null,
        ?int $rateLimit = null,
        RequestOptions|array|null $requestOptions = null,
    ): WebhookDetails;

    /**
     * @api
     *
     * @param string $webhookID Webhook ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $webhookID,
        RequestOptions|array|null $requestOptions = null
    ): WebhookDetails;

    /**
     * @api
     *
     * @param string $webhookID Webhook ID
     * @param string|null $description Description of the webhook
     * @param bool|null $disabled to Disable the endpoint, set it to true
     * @param list<WebhookEventType|value-of<WebhookEventType>>|null $filterTypes Filter events to the endpoint.
     *
     * Webhook event will only be sent for events in the list.
     * @param array<string,string>|null $metadata Metadata
     * @param int|null $rateLimit Rate limit
     * @param string|null $url Url endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $webhookID,
        ?string $description = null,
        ?bool $disabled = null,
        ?array $filterTypes = null,
        ?array $metadata = null,
        ?int $rateLimit = null,
        ?string $url = null,
        RequestOptions|array|null $requestOptions = null,
    ): WebhookDetails;

    /**
     * @api
     *
     * @param string|null $iterator The iterator returned from a prior invocation
     * @param int|null $limit Limit the number of returned items
     * @param RequestOpts|null $requestOptions
     *
     * @return CursorPagePagination<WebhookDetails>
     *
     * @throws APIException
     */
    public function list(
        ?string $iterator = null,
        ?int $limit = null,
        RequestOptions|array|null $requestOptions = null,
    ): CursorPagePagination;

    /**
     * @api
     *
     * @param string $webhookID Webhook ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $webhookID,
        RequestOptions|array|null $requestOptions = null
    ): mixed;

    /**
     * @api
     *
     * @param string $webhookID Webhook ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveSecret(
        string $webhookID,
        RequestOptions|array|null $requestOptions = null
    ): WebhookGetSecretResponse;

    /**
     * @api
     *
     * Unwraps a webhook event from its JSON representation, without verifying its signature.
     *
     * @throws WebhookException
     */
    public function unsafeUnwrap(
        string $body
    ): AbandonedCheckoutDetectedWebhookEvent|AbandonedCheckoutRecoveredWebhookEvent|CheckoutSessionBlockedWebhookEvent|CheckoutSessionCreatedWebhookEvent|CheckoutSessionExpiredWebhookEvent|CheckoutSessionUpdatedWebhookEvent|CreditAddedWebhookEvent|CreditAutoTopUpFailedWebhookEvent|CreditAutoTopUpSucceededWebhookEvent|CreditBalanceLowWebhookEvent|CreditDeductedWebhookEvent|CreditExpiredWebhookEvent|CreditManualAdjustmentWebhookEvent|CreditOverageChargedWebhookEvent|CreditOverageResetWebhookEvent|CreditRolledOverWebhookEvent|CreditRolloverForfeitedWebhookEvent|CustomerCreatedWebhookEvent|CustomerUpdatedWebhookEvent|DiscountCreatedWebhookEvent|DiscountDeletedWebhookEvent|DiscountUpdatedWebhookEvent|DisputeAcceptedWebhookEvent|DisputeCancelledWebhookEvent|DisputeChallengedWebhookEvent|DisputeExpiredWebhookEvent|DisputeLostWebhookEvent|DisputeOpenedWebhookEvent|DisputeWonWebhookEvent|DunningRecoveredWebhookEvent|DunningStartedWebhookEvent|EntitlementGrantCreatedWebhookEvent|EntitlementGrantDeliveredWebhookEvent|EntitlementGrantFailedWebhookEvent|EntitlementGrantRevokedWebhookEvent|InvoiceFinalizedWebhookEvent|InvoiceMarkedUncollectableWebhookEvent|InvoicePaidWebhookEvent|InvoicePastDueWebhookEvent|InvoicePaymentFailedWebhookEvent|InvoiceReopenedWebhookEvent|InvoiceSentWebhookEvent|InvoiceVoidedWebhookEvent|LicenseKeyCreatedWebhookEvent|PaymentCancelledWebhookEvent|PaymentFailedWebhookEvent|PaymentProcessingWebhookEvent|PaymentSucceededWebhookEvent|PayoutCreatedWebhookEvent|PayoutFailedWebhookEvent|PayoutInProgressWebhookEvent|PayoutOnHoldWebhookEvent|PayoutSuccessWebhookEvent|ProductCreatedWebhookEvent|ProductUpdatedWebhookEvent|RefundFailedWebhookEvent|RefundSucceededWebhookEvent|SubscriptionActiveWebhookEvent|SubscriptionCancelledWebhookEvent|SubscriptionExpiredWebhookEvent|SubscriptionFailedWebhookEvent|SubscriptionOnHoldWebhookEvent|SubscriptionPastDueWebhookEvent|SubscriptionPausedWebhookEvent|SubscriptionPaymentMethodInactiveWebhookEvent|SubscriptionPlanChangedWebhookEvent|SubscriptionReactivatedWebhookEvent|SubscriptionRenewedWebhookEvent|SubscriptionUnpausedWebhookEvent|SubscriptionUpcomingResumeWebhookEvent|SubscriptionUpdatePaymentMethodWebhookEvent|SubscriptionUpdatedWebhookEvent|UnknownWebhookEvent;

    /**
     * @api
     *
     * Verifies the signature of a webhook event, then unwraps the event from its JSON representation.
     *
     * @param array<string,string|list<string>>|null $headers
     *
     * @throws WebhookException
     */
    public function unwrap(
        string $body,
        ?array $headers = null,
        #[\SensitiveParameter]
        ?string $secret = null,
    ): AbandonedCheckoutDetectedWebhookEvent|AbandonedCheckoutRecoveredWebhookEvent|CheckoutSessionBlockedWebhookEvent|CheckoutSessionCreatedWebhookEvent|CheckoutSessionExpiredWebhookEvent|CheckoutSessionUpdatedWebhookEvent|CreditAddedWebhookEvent|CreditAutoTopUpFailedWebhookEvent|CreditAutoTopUpSucceededWebhookEvent|CreditBalanceLowWebhookEvent|CreditDeductedWebhookEvent|CreditExpiredWebhookEvent|CreditManualAdjustmentWebhookEvent|CreditOverageChargedWebhookEvent|CreditOverageResetWebhookEvent|CreditRolledOverWebhookEvent|CreditRolloverForfeitedWebhookEvent|CustomerCreatedWebhookEvent|CustomerUpdatedWebhookEvent|DiscountCreatedWebhookEvent|DiscountDeletedWebhookEvent|DiscountUpdatedWebhookEvent|DisputeAcceptedWebhookEvent|DisputeCancelledWebhookEvent|DisputeChallengedWebhookEvent|DisputeExpiredWebhookEvent|DisputeLostWebhookEvent|DisputeOpenedWebhookEvent|DisputeWonWebhookEvent|DunningRecoveredWebhookEvent|DunningStartedWebhookEvent|EntitlementGrantCreatedWebhookEvent|EntitlementGrantDeliveredWebhookEvent|EntitlementGrantFailedWebhookEvent|EntitlementGrantRevokedWebhookEvent|InvoiceFinalizedWebhookEvent|InvoiceMarkedUncollectableWebhookEvent|InvoicePaidWebhookEvent|InvoicePastDueWebhookEvent|InvoicePaymentFailedWebhookEvent|InvoiceReopenedWebhookEvent|InvoiceSentWebhookEvent|InvoiceVoidedWebhookEvent|LicenseKeyCreatedWebhookEvent|PaymentCancelledWebhookEvent|PaymentFailedWebhookEvent|PaymentProcessingWebhookEvent|PaymentSucceededWebhookEvent|PayoutCreatedWebhookEvent|PayoutFailedWebhookEvent|PayoutInProgressWebhookEvent|PayoutOnHoldWebhookEvent|PayoutSuccessWebhookEvent|ProductCreatedWebhookEvent|ProductUpdatedWebhookEvent|RefundFailedWebhookEvent|RefundSucceededWebhookEvent|SubscriptionActiveWebhookEvent|SubscriptionCancelledWebhookEvent|SubscriptionExpiredWebhookEvent|SubscriptionFailedWebhookEvent|SubscriptionOnHoldWebhookEvent|SubscriptionPastDueWebhookEvent|SubscriptionPausedWebhookEvent|SubscriptionPaymentMethodInactiveWebhookEvent|SubscriptionPlanChangedWebhookEvent|SubscriptionReactivatedWebhookEvent|SubscriptionRenewedWebhookEvent|SubscriptionUnpausedWebhookEvent|SubscriptionUpcomingResumeWebhookEvent|SubscriptionUpdatePaymentMethodWebhookEvent|SubscriptionUpdatedWebhookEvent|UnknownWebhookEvent;
}
