<?php

declare(strict_types=1);

namespace Dodopayments\WebhookEvents\WebhookPayload\Data;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Currency;

/**
 * @phpstan-type CreditAutoTopUpShape = array{
 *   brandID: string,
 *   creditEntitlementID: string,
 *   creditEntitlementName: string,
 *   customerID: string,
 *   payloadType: 'CreditAutoTopUp',
 *   subscriptionID: string,
 *   amount?: int|null,
 *   credits?: string|null,
 *   currency?: null|Currency|value-of<Currency>,
 *   failureReason?: string|null,
 *   invoiceID?: string|null,
 *   paymentID?: string|null,
 * }
 */
final class CreditAutoTopUp implements BaseModel
{
    /** @use SdkModel<CreditAutoTopUpShape> */
    use SdkModel;

    /** @var 'CreditAutoTopUp' $payloadType */
    #[Required('payload_type')]
    public string $payloadType = 'CreditAutoTopUp';

    /**
     * Brand id of the subscription.
     */
    #[Required('brand_id')]
    public string $brandID;

    #[Required('credit_entitlement_id')]
    public string $creditEntitlementID;

    #[Required('credit_entitlement_name')]
    public string $creditEntitlementName;

    #[Required('customer_id')]
    public string $customerID;

    #[Required('subscription_id')]
    public string $subscriptionID;

    /**
     * The charged amount in minor units of `currency`.
     */
    #[Optional(nullable: true)]
    public ?int $amount;

    /**
     * The credits of the refill. Null when no charge was written.
     */
    #[Optional(nullable: true)]
    public ?string $credits;

    /** @var value-of<Currency>|null $currency */
    #[Optional(enum: Currency::class, nullable: true)]
    public ?string $currency;

    /**
     * The reason of the processor for a failed charge.
     */
    #[Optional('failure_reason', nullable: true)]
    public ?string $failureReason;

    #[Optional('invoice_id', nullable: true)]
    public ?string $invoiceID;

    #[Optional('payment_id', nullable: true)]
    public ?string $paymentID;

    /**
     * `new CreditAutoTopUp()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CreditAutoTopUp::with(
     *   brandID: ...,
     *   creditEntitlementID: ...,
     *   creditEntitlementName: ...,
     *   customerID: ...,
     *   subscriptionID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CreditAutoTopUp)
     *   ->withBrandID(...)
     *   ->withCreditEntitlementID(...)
     *   ->withCreditEntitlementName(...)
     *   ->withCustomerID(...)
     *   ->withSubscriptionID(...)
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
     * @param Currency|value-of<Currency>|null $currency
     */
    public static function with(
        string $brandID,
        string $creditEntitlementID,
        string $creditEntitlementName,
        string $customerID,
        string $subscriptionID,
        ?int $amount = null,
        ?string $credits = null,
        Currency|string|null $currency = null,
        ?string $failureReason = null,
        ?string $invoiceID = null,
        ?string $paymentID = null,
    ): self {
        $self = new self;

        $self['brandID'] = $brandID;
        $self['creditEntitlementID'] = $creditEntitlementID;
        $self['creditEntitlementName'] = $creditEntitlementName;
        $self['customerID'] = $customerID;
        $self['subscriptionID'] = $subscriptionID;

        null !== $amount && $self['amount'] = $amount;
        null !== $credits && $self['credits'] = $credits;
        null !== $currency && $self['currency'] = $currency;
        null !== $failureReason && $self['failureReason'] = $failureReason;
        null !== $invoiceID && $self['invoiceID'] = $invoiceID;
        null !== $paymentID && $self['paymentID'] = $paymentID;

        return $self;
    }

    /**
     * Brand id of the subscription.
     */
    public function withBrandID(string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    public function withCreditEntitlementID(string $creditEntitlementID): self
    {
        $self = clone $this;
        $self['creditEntitlementID'] = $creditEntitlementID;

        return $self;
    }

    public function withCreditEntitlementName(
        string $creditEntitlementName
    ): self {
        $self = clone $this;
        $self['creditEntitlementName'] = $creditEntitlementName;

        return $self;
    }

    public function withCustomerID(string $customerID): self
    {
        $self = clone $this;
        $self['customerID'] = $customerID;

        return $self;
    }

    /**
     * @param 'CreditAutoTopUp' $payloadType
     */
    public function withPayloadType(string $payloadType): self
    {
        $self = clone $this;
        $self['payloadType'] = $payloadType;

        return $self;
    }

    public function withSubscriptionID(string $subscriptionID): self
    {
        $self = clone $this;
        $self['subscriptionID'] = $subscriptionID;

        return $self;
    }

    /**
     * The charged amount in minor units of `currency`.
     */
    public function withAmount(?int $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    /**
     * The credits of the refill. Null when no charge was written.
     */
    public function withCredits(?string $credits): self
    {
        $self = clone $this;
        $self['credits'] = $credits;

        return $self;
    }

    /**
     * @param Currency|value-of<Currency>|null $currency
     */
    public function withCurrency(Currency|string|null $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * The reason of the processor for a failed charge.
     */
    public function withFailureReason(?string $failureReason): self
    {
        $self = clone $this;
        $self['failureReason'] = $failureReason;

        return $self;
    }

    public function withInvoiceID(?string $invoiceID): self
    {
        $self = clone $this;
        $self['invoiceID'] = $invoiceID;

        return $self;
    }

    public function withPaymentID(?string $paymentID): self
    {
        $self = clone $this;
        $self['paymentID'] = $paymentID;

        return $self;
    }
}
