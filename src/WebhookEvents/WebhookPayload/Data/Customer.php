<?php

declare(strict_types=1);

namespace Dodopayments\WebhookEvents\WebhookPayload\Data;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Locale;
use Dodopayments\Misc\MetadataItem;

/**
 * @phpstan-import-type MetadataItemVariants from \Dodopayments\Misc\MetadataItem
 * @phpstan-import-type MetadataItemShape from \Dodopayments\Misc\MetadataItem
 *
 * @phpstan-type CustomerShape = array{
 *   businessID: string,
 *   createdAt: \DateTimeInterface,
 *   customerID: string,
 *   email: string,
 *   name: string,
 *   blockedAt?: \DateTimeInterface|null,
 *   blocklistEntryID?: string|null,
 *   metadata?: array<string,MetadataItemShape>|null,
 *   phoneNumber?: string|null,
 *   preferredLocale?: null|Locale|value-of<Locale>,
 *   payloadType: 'Customer',
 * }
 */
final class Customer implements BaseModel
{
    /** @use SdkModel<CustomerShape> */
    use SdkModel;

    /** @var 'Customer' $payloadType */
    #[Required('payload_type')]
    public string $payloadType = 'Customer';

    #[Required('business_id')]
    public string $businessID;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    #[Required('customer_id')]
    public string $customerID;

    #[Required]
    public string $email;

    #[Required]
    public string $name;

    /**
     * When the merchant blocked this customer. The dashboard shows the
     * "Blocked" badge and the unblock action from it. The list route leaves it
     * empty; only the single-customer route resolves it.
     */
    #[Optional('blocked_at', nullable: true)]
    public ?\DateTimeInterface $blockedAt;

    /**
     * Blocklist entry behind `blocked_at`, so the dashboard can link to it.
     */
    #[Optional('blocklist_entry_id', nullable: true)]
    public ?string $blocklistEntryID;

    /**
     * Arbitrary key-value metadata. Values can be string, integer, number, or boolean.
     *
     * @var array<string,MetadataItemVariants>|null $metadata
     */
    #[Optional(map: MetadataItem::class)]
    public ?array $metadata;

    #[Optional('phone_number', nullable: true)]
    public ?string $phoneNumber;

    /**
     * A locale that the checkout and the customer portal can show.
     *
     * The codes are a copy of the checkout locales. `GET /locales` lists them.
     *
     * @var value-of<Locale>|null $preferredLocale
     */
    #[Optional('preferred_locale', enum: Locale::class)]
    public ?string $preferredLocale;

    /**
     * `new Customer()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Customer::with(
     *   businessID: ..., createdAt: ..., customerID: ..., email: ..., name: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Customer)
     *   ->withBusinessID(...)
     *   ->withCreatedAt(...)
     *   ->withCustomerID(...)
     *   ->withEmail(...)
     *   ->withName(...)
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
     * @param array<string,MetadataItemShape>|null $metadata
     * @param Locale|value-of<Locale>|null $preferredLocale
     */
    public static function with(
        string $businessID,
        \DateTimeInterface $createdAt,
        string $customerID,
        string $email,
        string $name,
        ?\DateTimeInterface $blockedAt = null,
        ?string $blocklistEntryID = null,
        ?array $metadata = null,
        ?string $phoneNumber = null,
        Locale|string|null $preferredLocale = null,
    ): self {
        $self = new self;

        $self['businessID'] = $businessID;
        $self['createdAt'] = $createdAt;
        $self['customerID'] = $customerID;
        $self['email'] = $email;
        $self['name'] = $name;

        null !== $blockedAt && $self['blockedAt'] = $blockedAt;
        null !== $blocklistEntryID && $self['blocklistEntryID'] = $blocklistEntryID;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $phoneNumber && $self['phoneNumber'] = $phoneNumber;
        null !== $preferredLocale && $self['preferredLocale'] = $preferredLocale;

        return $self;
    }

    public function withBusinessID(string $businessID): self
    {
        $self = clone $this;
        $self['businessID'] = $businessID;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    public function withCustomerID(string $customerID): self
    {
        $self = clone $this;
        $self['customerID'] = $customerID;

        return $self;
    }

    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * When the merchant blocked this customer. The dashboard shows the
     * "Blocked" badge and the unblock action from it. The list route leaves it
     * empty; only the single-customer route resolves it.
     */
    public function withBlockedAt(?\DateTimeInterface $blockedAt): self
    {
        $self = clone $this;
        $self['blockedAt'] = $blockedAt;

        return $self;
    }

    /**
     * Blocklist entry behind `blocked_at`, so the dashboard can link to it.
     */
    public function withBlocklistEntryID(?string $blocklistEntryID): self
    {
        $self = clone $this;
        $self['blocklistEntryID'] = $blocklistEntryID;

        return $self;
    }

    /**
     * Arbitrary key-value metadata. Values can be string, integer, number, or boolean.
     *
     * @param array<string,MetadataItemShape> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    public function withPhoneNumber(?string $phoneNumber): self
    {
        $self = clone $this;
        $self['phoneNumber'] = $phoneNumber;

        return $self;
    }

    /**
     * A locale that the checkout and the customer portal can show.
     *
     * The codes are a copy of the checkout locales. `GET /locales` lists them.
     *
     * @param Locale|value-of<Locale> $preferredLocale
     */
    public function withPreferredLocale(Locale|string $preferredLocale): self
    {
        $self = clone $this;
        $self['preferredLocale'] = $preferredLocale;

        return $self;
    }

    /**
     * @param 'Customer' $payloadType
     */
    public function withPayloadType(string $payloadType): self
    {
        $self = clone $this;
        $self['payloadType'] = $payloadType;

        return $self;
    }
}
