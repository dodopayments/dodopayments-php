<?php

declare(strict_types=1);

namespace Dodopayments\Customers\CustomerGetPaymentMethodsResponse;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Customers\CustomerGetPaymentMethodsResponse\Item\Card;
use Dodopayments\Customers\CustomerGetPaymentMethodsResponse\Item\PaymentMethod;
use Dodopayments\Payments\PaymentMethodTypes;

/**
 * @phpstan-import-type CardShape from \Dodopayments\Customers\CustomerGetPaymentMethodsResponse\Item\Card
 *
 * @phpstan-type ItemShape = array{
 *   paymentMethod: PaymentMethod|value-of<PaymentMethod>,
 *   paymentMethodID: string,
 *   vaultStored: bool,
 *   card?: null|Card|CardShape,
 *   lastUsedAt?: \DateTimeInterface|null,
 *   paymentMethodType?: null|PaymentMethodTypes|value-of<PaymentMethodTypes>,
 *   recurringEnabled?: bool|null,
 * }
 */
final class Item implements BaseModel
{
    /** @use SdkModel<ItemShape> */
    use SdkModel;

    /** @var value-of<PaymentMethod> $paymentMethod */
    #[Required('payment_method', enum: PaymentMethod::class)]
    public string $paymentMethod;

    #[Required('payment_method_id')]
    public string $paymentMethodID;

    /**
     * False for a card that is saved without its card number, only with its mandate (RBI
     * card-on-file rules for cards issued in India). Renewals and other merchant-initiated
     * charges can use it. A payment that the customer starts cannot: the customer must enter
     * the card details again. True for every other saved payment method.
     */
    #[Required('vault_stored')]
    public bool $vaultStored;

    /**
     * The card behind a payment method, as a succeeded payment recorded it.
     */
    #[Optional(nullable: true)]
    public ?Card $card;

    #[Optional('last_used_at', nullable: true)]
    public ?\DateTimeInterface $lastUsedAt;

    /**
     * All supported payment method types.
     *
     * Used for disabled-payment-methods filtering and validation.
     *
     * @var value-of<PaymentMethodTypes>|null $paymentMethodType
     */
    #[Optional(
        'payment_method_type',
        enum: PaymentMethodTypes::class,
        nullable: true
    )]
    public ?string $paymentMethodType;

    #[Optional('recurring_enabled', nullable: true)]
    public ?bool $recurringEnabled;

    /**
     * `new Item()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Item::with(paymentMethod: ..., paymentMethodID: ..., vaultStored: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Item)
     *   ->withPaymentMethod(...)
     *   ->withPaymentMethodID(...)
     *   ->withVaultStored(...)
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
     * @param PaymentMethod|value-of<PaymentMethod> $paymentMethod
     * @param Card|CardShape|null $card
     * @param PaymentMethodTypes|value-of<PaymentMethodTypes>|null $paymentMethodType
     */
    public static function with(
        PaymentMethod|string $paymentMethod,
        string $paymentMethodID,
        bool $vaultStored,
        Card|array|null $card = null,
        ?\DateTimeInterface $lastUsedAt = null,
        PaymentMethodTypes|string|null $paymentMethodType = null,
        ?bool $recurringEnabled = null,
    ): self {
        $self = new self;

        $self['paymentMethod'] = $paymentMethod;
        $self['paymentMethodID'] = $paymentMethodID;
        $self['vaultStored'] = $vaultStored;

        null !== $card && $self['card'] = $card;
        null !== $lastUsedAt && $self['lastUsedAt'] = $lastUsedAt;
        null !== $paymentMethodType && $self['paymentMethodType'] = $paymentMethodType;
        null !== $recurringEnabled && $self['recurringEnabled'] = $recurringEnabled;

        return $self;
    }

    /**
     * @param PaymentMethod|value-of<PaymentMethod> $paymentMethod
     */
    public function withPaymentMethod(PaymentMethod|string $paymentMethod): self
    {
        $self = clone $this;
        $self['paymentMethod'] = $paymentMethod;

        return $self;
    }

    public function withPaymentMethodID(string $paymentMethodID): self
    {
        $self = clone $this;
        $self['paymentMethodID'] = $paymentMethodID;

        return $self;
    }

    /**
     * False for a card that is saved without its card number, only with its mandate (RBI
     * card-on-file rules for cards issued in India). Renewals and other merchant-initiated
     * charges can use it. A payment that the customer starts cannot: the customer must enter
     * the card details again. True for every other saved payment method.
     */
    public function withVaultStored(bool $vaultStored): self
    {
        $self = clone $this;
        $self['vaultStored'] = $vaultStored;

        return $self;
    }

    /**
     * The card behind a payment method, as a succeeded payment recorded it.
     *
     * @param Card|CardShape|null $card
     */
    public function withCard(Card|array|null $card): self
    {
        $self = clone $this;
        $self['card'] = $card;

        return $self;
    }

    public function withLastUsedAt(?\DateTimeInterface $lastUsedAt): self
    {
        $self = clone $this;
        $self['lastUsedAt'] = $lastUsedAt;

        return $self;
    }

    /**
     * All supported payment method types.
     *
     * Used for disabled-payment-methods filtering and validation.
     *
     * @param PaymentMethodTypes|value-of<PaymentMethodTypes>|null $paymentMethodType
     */
    public function withPaymentMethodType(
        PaymentMethodTypes|string|null $paymentMethodType
    ): self {
        $self = clone $this;
        $self['paymentMethodType'] = $paymentMethodType;

        return $self;
    }

    public function withRecurringEnabled(?bool $recurringEnabled): self
    {
        $self = clone $this;
        $self['recurringEnabled'] = $recurringEnabled;

        return $self;
    }
}
