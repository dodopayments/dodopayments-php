<?php

declare(strict_types=1);

namespace Dodopayments\Webhooks;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Customers\Customer;

/**
 * @phpstan-import-type CustomerShape from \Dodopayments\Customers\Customer
 *
 * @phpstan-type CustomerUpdatedWebhookEventShape = array{
 *   businessID: string,
 *   data: Customer|CustomerShape,
 *   timestamp: \DateTimeInterface,
 *   type: 'customer.updated',
 * }
 */
final class CustomerUpdatedWebhookEvent implements BaseModel
{
    /** @use SdkModel<CustomerUpdatedWebhookEventShape> */
    use SdkModel;

    /**
     * The event type.
     *
     * @var 'customer.updated' $type
     */
    #[Required]
    public string $type = 'customer.updated';

    /**
     * The business identifier.
     */
    #[Required('business_id')]
    public string $businessID;

    #[Required]
    public Customer $data;

    /**
     * The timestamp of when the event occurred.
     */
    #[Required]
    public \DateTimeInterface $timestamp;

    /**
     * `new CustomerUpdatedWebhookEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CustomerUpdatedWebhookEvent::with(businessID: ..., data: ..., timestamp: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CustomerUpdatedWebhookEvent)
     *   ->withBusinessID(...)
     *   ->withData(...)
     *   ->withTimestamp(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Customer|CustomerShape $data
     */
    public static function with(
        string $businessID,
        Customer|array $data,
        \DateTimeInterface $timestamp
    ): self {
        $self = new self;

        $self['businessID'] = $businessID;
        $self['data'] = $data;
        $self['timestamp'] = $timestamp;

        return $self;
    }

    /**
     * The business identifier.
     */
    public function withBusinessID(string $businessID): self
    {
        $self = clone $this;
        $self['businessID'] = $businessID;

        return $self;
    }

    /**
     * @param Customer|CustomerShape $data
     */
    public function withData(Customer|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    /**
     * The timestamp of when the event occurred.
     */
    public function withTimestamp(\DateTimeInterface $timestamp): self
    {
        $self = clone $this;
        $self['timestamp'] = $timestamp;

        return $self;
    }

    /**
     * The event type.
     *
     * @param 'customer.updated' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
