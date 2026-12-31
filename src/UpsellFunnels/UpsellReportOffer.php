<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\UpsellFunnels\UpsellOfferCondition\CountryIn;
use Dodopayments\UpsellFunnels\UpsellOfferCondition\OneClickAvailable;
use Dodopayments\UpsellFunnels\UpsellOfferCondition\ProductBoughtIn;

/**
 * @phpstan-import-type UpsellOfferConditionVariants from \Dodopayments\UpsellFunnels\UpsellOfferCondition
 * @phpstan-import-type UpsellReportRevenueShape from \Dodopayments\UpsellFunnels\UpsellReportRevenue
 * @phpstan-import-type UpsellOfferConditionShape from \Dodopayments\UpsellFunnels\UpsellOfferCondition
 *
 * @phpstan-type UpsellReportOfferShape = array{
 *   accepted: int,
 *   declined: int,
 *   failed: int,
 *   kind: UpsellOfferKind|value-of<UpsellOfferKind>,
 *   offerID: string,
 *   open: int,
 *   productID: string,
 *   revenue: list<UpsellReportRevenue|UpsellReportRevenueShape>,
 *   shown: int,
 *   skipped: int,
 *   timedOut: int,
 *   condition?: UpsellOfferConditionShape|null,
 *   productName?: string|null,
 *   takeRate?: float|null,
 * }
 */
final class UpsellReportOffer implements BaseModel
{
    /** @use SdkModel<UpsellReportOfferShape> */
    use SdkModel;

    #[Required]
    public int $accepted;

    /**
     * How many customers selected "No thanks".
     */
    #[Required]
    public int $declined;

    #[Required]
    public int $failed;

    /**
     * `purchase` sells one more product. `upgrade` replaces the subscription of the first payment.
     *
     * @var value-of<UpsellOfferKind> $kind
     */
    #[Required(enum: UpsellOfferKind::class)]
    public string $kind;

    #[Required('offer_id')]
    public string $offerID;

    /**
     * The offers with no result at this time.
     */
    #[Required]
    public int $open;

    #[Required('product_id')]
    public string $productID;

    /**
     * One item for each currency.
     *
     * @var list<UpsellReportRevenue> $revenue
     */
    #[Required(list: UpsellReportRevenue::class)]
    public array $revenue;

    /**
     * How many customers saw the offer. It includes each result other than `skipped`.
     */
    #[Required]
    public int $shown;

    #[Required]
    public int $skipped;

    #[Required('timed_out')]
    public int $timedOut;

    /**
     * A customer who does not match the condition skips the offer.
     *
     * @var UpsellOfferConditionVariants|null $condition
     */
    #[Optional(union: UpsellOfferCondition::class, nullable: true)]
    public OneClickAvailable|CountryIn|ProductBoughtIn|null $condition;

    #[Optional('product_name', nullable: true)]
    public ?string $productName;

    /**
     * `accepted` divided by `shown`, from 0 to 1. `null` when no customer saw the offer.
     */
    #[Optional('take_rate', nullable: true)]
    public ?float $takeRate;

    /**
     * `new UpsellReportOffer()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UpsellReportOffer::with(
     *   accepted: ...,
     *   declined: ...,
     *   failed: ...,
     *   kind: ...,
     *   offerID: ...,
     *   open: ...,
     *   productID: ...,
     *   revenue: ...,
     *   shown: ...,
     *   skipped: ...,
     *   timedOut: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UpsellReportOffer)
     *   ->withAccepted(...)
     *   ->withDeclined(...)
     *   ->withFailed(...)
     *   ->withKind(...)
     *   ->withOfferID(...)
     *   ->withOpen(...)
     *   ->withProductID(...)
     *   ->withRevenue(...)
     *   ->withShown(...)
     *   ->withSkipped(...)
     *   ->withTimedOut(...)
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
     * @param UpsellOfferKind|value-of<UpsellOfferKind> $kind
     * @param list<UpsellReportRevenue|UpsellReportRevenueShape> $revenue
     * @param UpsellOfferConditionShape|null $condition
     */
    public static function with(
        int $accepted,
        int $declined,
        int $failed,
        UpsellOfferKind|string $kind,
        string $offerID,
        int $open,
        string $productID,
        array $revenue,
        int $shown,
        int $skipped,
        int $timedOut,
        OneClickAvailable|array|CountryIn|ProductBoughtIn|null $condition = null,
        ?string $productName = null,
        ?float $takeRate = null,
    ): self {
        $self = new self;

        $self['accepted'] = $accepted;
        $self['declined'] = $declined;
        $self['failed'] = $failed;
        $self['kind'] = $kind;
        $self['offerID'] = $offerID;
        $self['open'] = $open;
        $self['productID'] = $productID;
        $self['revenue'] = $revenue;
        $self['shown'] = $shown;
        $self['skipped'] = $skipped;
        $self['timedOut'] = $timedOut;

        null !== $condition && $self['condition'] = $condition;
        null !== $productName && $self['productName'] = $productName;
        null !== $takeRate && $self['takeRate'] = $takeRate;

        return $self;
    }

    public function withAccepted(int $accepted): self
    {
        $self = clone $this;
        $self['accepted'] = $accepted;

        return $self;
    }

    /**
     * How many customers selected "No thanks".
     */
    public function withDeclined(int $declined): self
    {
        $self = clone $this;
        $self['declined'] = $declined;

        return $self;
    }

    public function withFailed(int $failed): self
    {
        $self = clone $this;
        $self['failed'] = $failed;

        return $self;
    }

    /**
     * `purchase` sells one more product. `upgrade` replaces the subscription of the first payment.
     *
     * @param UpsellOfferKind|value-of<UpsellOfferKind> $kind
     */
    public function withKind(UpsellOfferKind|string $kind): self
    {
        $self = clone $this;
        $self['kind'] = $kind;

        return $self;
    }

    public function withOfferID(string $offerID): self
    {
        $self = clone $this;
        $self['offerID'] = $offerID;

        return $self;
    }

    /**
     * The offers with no result at this time.
     */
    public function withOpen(int $open): self
    {
        $self = clone $this;
        $self['open'] = $open;

        return $self;
    }

    public function withProductID(string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

        return $self;
    }

    /**
     * One item for each currency.
     *
     * @param list<UpsellReportRevenue|UpsellReportRevenueShape> $revenue
     */
    public function withRevenue(array $revenue): self
    {
        $self = clone $this;
        $self['revenue'] = $revenue;

        return $self;
    }

    /**
     * How many customers saw the offer. It includes each result other than `skipped`.
     */
    public function withShown(int $shown): self
    {
        $self = clone $this;
        $self['shown'] = $shown;

        return $self;
    }

    public function withSkipped(int $skipped): self
    {
        $self = clone $this;
        $self['skipped'] = $skipped;

        return $self;
    }

    public function withTimedOut(int $timedOut): self
    {
        $self = clone $this;
        $self['timedOut'] = $timedOut;

        return $self;
    }

    /**
     * A customer who does not match the condition skips the offer.
     *
     * @param UpsellOfferConditionShape|null $condition
     */
    public function withCondition(
        OneClickAvailable|array|CountryIn|ProductBoughtIn|null $condition
    ): self {
        $self = clone $this;
        $self['condition'] = $condition;

        return $self;
    }

    public function withProductName(?string $productName): self
    {
        $self = clone $this;
        $self['productName'] = $productName;

        return $self;
    }

    /**
     * `accepted` divided by `shown`, from 0 to 1. `null` when no customer saw the offer.
     */
    public function withTakeRate(?float $takeRate): self
    {
        $self = clone $this;
        $self['takeRate'] = $takeRate;

        return $self;
    }
}
