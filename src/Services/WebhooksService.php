<?php

declare(strict_types=1);

namespace Dodopayments\Services;

use Dodopayments\Clear;
use Dodopayments\Client;
use Dodopayments\Core\Conversion;
use Dodopayments\Core\Exceptions\APIException;
use Dodopayments\Core\Exceptions\WebhookException;
use Dodopayments\Core\Util;
use Dodopayments\CursorPagePagination;
use Dodopayments\RequestOptions;
use Dodopayments\ServiceContracts\WebhooksContract;
use Dodopayments\Services\Webhooks\HeadersService;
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
use Dodopayments\Webhooks\UnsafeUnwrapWebhookEvent;
use Dodopayments\Webhooks\UnwrapWebhookEvent;
use Dodopayments\Webhooks\WebhookDetails;
use Dodopayments\Webhooks\WebhookGetSecretResponse;
use StandardWebhooks\Exception\WebhookVerificationException;
use StandardWebhooks\Webhook;

/**
 * @phpstan-import-type RequestOpts from \Dodopayments\RequestOptions
 */
final class WebhooksService implements WebhooksContract
{
    /**
     * @api
     */
    public WebhooksRawService $raw;

    /**
     * @api
     */
    public HeadersService $headers;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new WebhooksRawService($client);
        $this->headers = new HeadersService($client);
    }

    /**
     * @api
     *
     * Create a new webhook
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
    ): WebhookDetails {
        $params = Util::removeNulls(
            [
                'url' => $url,
                'description' => $description,
                'disabled' => $disabled,
                'filterTypes' => $filterTypes,
                'headers' => $headers,
                'idempotencyKey' => $idempotencyKey,
                'metadata' => $metadata,
                'rateLimit' => $rateLimit,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Get a webhook by id
     *
     * @param string $webhookID Webhook ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $webhookID,
        RequestOptions|array|null $requestOptions = null
    ): WebhookDetails {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($webhookID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Patch a webhook by id
     *
     * @param string $webhookID Webhook ID
     * @param string|Clear|null $description Description of the webhook
     * @param bool|Clear|null $disabled to Disable the endpoint, set it to true
     * @param list<WebhookEventType|value-of<WebhookEventType>>|Clear|null $filterTypes Filter events to the endpoint.
     *
     * Webhook event will only be sent for events in the list.
     * @param Clear|array<string,string>|null $metadata Metadata
     * @param int|Clear|null $rateLimit Rate limit
     * @param string|Clear|null $url Url endpoint
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $webhookID,
        string|Clear|null $description = null,
        bool|Clear|null $disabled = null,
        array|Clear|null $filterTypes = null,
        Clear|array|null $metadata = null,
        int|Clear|null $rateLimit = null,
        string|Clear|null $url = null,
        RequestOptions|array|null $requestOptions = null,
    ): WebhookDetails {
        $params = Util::removeNulls(
            [
                'description' => $description,
                'disabled' => $disabled,
                'filterTypes' => $filterTypes,
                'metadata' => $metadata,
                'rateLimit' => $rateLimit,
                'url' => $url,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($webhookID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List all webhooks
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
    ): CursorPagePagination {
        $params = Util::removeNulls(['iterator' => $iterator, 'limit' => $limit]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a webhook by id
     *
     * @param string $webhookID Webhook ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $webhookID,
        RequestOptions|array|null $requestOptions = null
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($webhookID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Get webhook secret by id
     *
     * @param string $webhookID Webhook ID
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveSecret(
        string $webhookID,
        RequestOptions|array|null $requestOptions = null
    ): WebhookGetSecretResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveSecret($webhookID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Unwraps a webhook event from its JSON representation, without verifying its signature.
     *
     * @throws WebhookException
     */
    public function unsafeUnwrap(
        string $body
    ): AbandonedCheckoutDetectedWebhookEvent|AbandonedCheckoutRecoveredWebhookEvent|CheckoutSessionBlockedWebhookEvent|CheckoutSessionCreatedWebhookEvent|CheckoutSessionExpiredWebhookEvent|CheckoutSessionUpdatedWebhookEvent|CreditAddedWebhookEvent|CreditAutoTopUpFailedWebhookEvent|CreditAutoTopUpSucceededWebhookEvent|CreditBalanceLowWebhookEvent|CreditDeductedWebhookEvent|CreditExpiredWebhookEvent|CreditManualAdjustmentWebhookEvent|CreditOverageChargedWebhookEvent|CreditOverageResetWebhookEvent|CreditRolledOverWebhookEvent|CreditRolloverForfeitedWebhookEvent|CustomerCreatedWebhookEvent|CustomerUpdatedWebhookEvent|DiscountCreatedWebhookEvent|DiscountDeletedWebhookEvent|DiscountUpdatedWebhookEvent|DisputeAcceptedWebhookEvent|DisputeCancelledWebhookEvent|DisputeChallengedWebhookEvent|DisputeExpiredWebhookEvent|DisputeLostWebhookEvent|DisputeOpenedWebhookEvent|DisputeWonWebhookEvent|DunningRecoveredWebhookEvent|DunningStartedWebhookEvent|EntitlementGrantCreatedWebhookEvent|EntitlementGrantDeliveredWebhookEvent|EntitlementGrantFailedWebhookEvent|EntitlementGrantRevokedWebhookEvent|InvoiceFinalizedWebhookEvent|InvoiceMarkedUncollectableWebhookEvent|InvoicePaidWebhookEvent|InvoicePastDueWebhookEvent|InvoicePaymentFailedWebhookEvent|InvoiceReopenedWebhookEvent|InvoiceSentWebhookEvent|InvoiceVoidedWebhookEvent|LicenseKeyCreatedWebhookEvent|PaymentCancelledWebhookEvent|PaymentFailedWebhookEvent|PaymentProcessingWebhookEvent|PaymentSucceededWebhookEvent|PayoutCreatedWebhookEvent|PayoutFailedWebhookEvent|PayoutInProgressWebhookEvent|PayoutOnHoldWebhookEvent|PayoutSuccessWebhookEvent|ProductCreatedWebhookEvent|ProductUpdatedWebhookEvent|RefundFailedWebhookEvent|RefundSucceededWebhookEvent|SubscriptionActiveWebhookEvent|SubscriptionCancelledWebhookEvent|SubscriptionExpiredWebhookEvent|SubscriptionFailedWebhookEvent|SubscriptionOnHoldWebhookEvent|SubscriptionPastDueWebhookEvent|SubscriptionPausedWebhookEvent|SubscriptionPaymentMethodInactiveWebhookEvent|SubscriptionPlanChangedWebhookEvent|SubscriptionReactivatedWebhookEvent|SubscriptionRenewedWebhookEvent|SubscriptionUnpausedWebhookEvent|SubscriptionUpcomingResumeWebhookEvent|SubscriptionUpdatePaymentMethodWebhookEvent|SubscriptionUpdatedWebhookEvent|UnknownWebhookEvent {
        try {
            $decoded = Util::decodeJson($body);
            $type = is_array($decoded) ? $decoded['type'] ?? null : null;
            $isKnown = is_string($type) && array_key_exists($type, UnsafeUnwrapWebhookEvent::variants());

            // @phpstan-ignore return.type
            return Conversion::coerce($isKnown ? UnsafeUnwrapWebhookEvent::class : UnknownWebhookEvent::class, value: $decoded);
        } catch (\Throwable $e) {
            throw new WebhookException('Error parsing webhook body', previous: $e);
        }
    }

    /**
     * @api
     *
     * Verifies the signature of a webhook event, then unwraps the event from its JSON representation.
     *
     * @param iterable<array-key,mixed>|null $headers the HTTP headers of the request: an array such as `getallheaders()`, `$_SERVER` or `getHeaders()` of a PSR-7 request, or the header object of a web framework
     *
     * @throws WebhookException
     */
    public function unwrap(
        string $body,
        ?iterable $headers = null,
        #[\SensitiveParameter]
        ?string $secret = null,
    ): AbandonedCheckoutDetectedWebhookEvent|AbandonedCheckoutRecoveredWebhookEvent|CheckoutSessionBlockedWebhookEvent|CheckoutSessionCreatedWebhookEvent|CheckoutSessionExpiredWebhookEvent|CheckoutSessionUpdatedWebhookEvent|CreditAddedWebhookEvent|CreditAutoTopUpFailedWebhookEvent|CreditAutoTopUpSucceededWebhookEvent|CreditBalanceLowWebhookEvent|CreditDeductedWebhookEvent|CreditExpiredWebhookEvent|CreditManualAdjustmentWebhookEvent|CreditOverageChargedWebhookEvent|CreditOverageResetWebhookEvent|CreditRolledOverWebhookEvent|CreditRolloverForfeitedWebhookEvent|CustomerCreatedWebhookEvent|CustomerUpdatedWebhookEvent|DiscountCreatedWebhookEvent|DiscountDeletedWebhookEvent|DiscountUpdatedWebhookEvent|DisputeAcceptedWebhookEvent|DisputeCancelledWebhookEvent|DisputeChallengedWebhookEvent|DisputeExpiredWebhookEvent|DisputeLostWebhookEvent|DisputeOpenedWebhookEvent|DisputeWonWebhookEvent|DunningRecoveredWebhookEvent|DunningStartedWebhookEvent|EntitlementGrantCreatedWebhookEvent|EntitlementGrantDeliveredWebhookEvent|EntitlementGrantFailedWebhookEvent|EntitlementGrantRevokedWebhookEvent|InvoiceFinalizedWebhookEvent|InvoiceMarkedUncollectableWebhookEvent|InvoicePaidWebhookEvent|InvoicePastDueWebhookEvent|InvoicePaymentFailedWebhookEvent|InvoiceReopenedWebhookEvent|InvoiceSentWebhookEvent|InvoiceVoidedWebhookEvent|LicenseKeyCreatedWebhookEvent|PaymentCancelledWebhookEvent|PaymentFailedWebhookEvent|PaymentProcessingWebhookEvent|PaymentSucceededWebhookEvent|PayoutCreatedWebhookEvent|PayoutFailedWebhookEvent|PayoutInProgressWebhookEvent|PayoutOnHoldWebhookEvent|PayoutSuccessWebhookEvent|ProductCreatedWebhookEvent|ProductUpdatedWebhookEvent|RefundFailedWebhookEvent|RefundSucceededWebhookEvent|SubscriptionActiveWebhookEvent|SubscriptionCancelledWebhookEvent|SubscriptionExpiredWebhookEvent|SubscriptionFailedWebhookEvent|SubscriptionOnHoldWebhookEvent|SubscriptionPastDueWebhookEvent|SubscriptionPausedWebhookEvent|SubscriptionPaymentMethodInactiveWebhookEvent|SubscriptionPlanChangedWebhookEvent|SubscriptionReactivatedWebhookEvent|SubscriptionRenewedWebhookEvent|SubscriptionUnpausedWebhookEvent|SubscriptionUpcomingResumeWebhookEvent|SubscriptionUpdatePaymentMethodWebhookEvent|SubscriptionUpdatedWebhookEvent|UnknownWebhookEvent {
        if (!$headers) {
            throw new WebhookException('Webhook headers are required in order to unwrap');
        }

        $secret ??= $this->client->webhookKey;
        if ('' === base64_decode(str_replace('whsec_', '', $secret))) {
            throw new WebhookException('Webhook key must not be null or empty in order to unwrap');
        }

        // A name can have any casing, or look like HTTP_WEBHOOK_ID in $_SERVER. A header can have more than one value.
        $values = ['webhook-id' => [], 'webhook-timestamp' => [], 'webhook-signature' => []];
        foreach ($headers as $name => $value) {
            $name = strtr(strtolower((string) $name), '_', '-');
            $name = str_starts_with($name, 'http-') ? substr($name, 5) : $name;
            if (isset($values[$name])) {
                array_push($values[$name], ...array_filter(array_values((array) $value), is_scalar(...)));
            }
        }

        // A proxy can join the signatures with commas. The lookbehind keeps the time linear for a long header.
        $signatures = preg_replace('/(?<!\s)\s*,\s*(?=v\d+[a-z]*,)/', ' ', implode(' ', $values['webhook-signature']));
        $signedHeaders = [
            'webhook-id' => $values['webhook-id'][0] ?? null,
            'webhook-timestamp' => $values['webhook-timestamp'][0] ?? null,
            'webhook-signature' => $signatures ?: null,
        ];

        try {
            $webhook = new Webhook($secret);
            $webhook->verify($body, $signedHeaders);
        } catch (WebhookVerificationException $e) {
            throw new WebhookException('Could not verify webhook event signature', previous: $e);
        }

        try {
            $decoded = Util::decodeJson($body);
            $type = is_array($decoded) ? $decoded['type'] ?? null : null;
            $isKnown = is_string($type) && array_key_exists($type, UnwrapWebhookEvent::variants());

            // @phpstan-ignore return.type
            return Conversion::coerce($isKnown ? UnwrapWebhookEvent::class : UnknownWebhookEvent::class, value: $decoded);
        } catch (\Throwable $e) {
            throw new WebhookException('Error parsing webhook body', previous: $e);
        }
    }
}
