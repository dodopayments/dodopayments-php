<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\CreditEntitlements\AutoTopUpResponse;
use Dodopayments\CreditEntitlements\CbbOverageBehavior;

/**
 * Response struct representing credit entitlement cart details for a subscription.
 *
 * @phpstan-import-type AutoTopUpResponseShape from \Dodopayments\CreditEntitlements\AutoTopUpResponse
 *
 * @phpstan-type CreditEntitlementCartResponseShape = array{
 *   autoTopUp: AutoTopUpResponse|AutoTopUpResponseShape,
 *   creditEntitlementID: string,
 *   creditEntitlementName: string,
 *   creditsAmount: string,
 *   expiresAtRenewal: bool,
 *   overageBalance: string,
 *   overageBehavior: CbbOverageBehavior|value-of<CbbOverageBehavior>,
 *   overageEnabled: bool,
 *   productID: string,
 *   remainingBalance: string,
 *   rolloverEnabled: bool,
 *   unit: string,
 *   autoTopUpPaused?: bool|null,
 *   autoTopUpRefillsThisPeriod?: int|null,
 *   expiresAfterDays?: int|null,
 *   lowBalanceThresholdPercent?: int|null,
 *   maxRolloverCount?: int|null,
 *   overageLimit?: string|null,
 *   rolloverPercentage?: int|null,
 *   rolloverTimeframeCount?: int|null,
 *   rolloverTimeframeInterval?: null|TimeInterval|value-of<TimeInterval>,
 * }
 */
final class CreditEntitlementCartResponse implements BaseModel
{
    /** @use SdkModel<CreditEntitlementCartResponseShape> */
    use SdkModel;

    /**
     * Auto top-up settings of this credit entitlement on the subscription.
     */
    #[Required('auto_top_up')]
    public AutoTopUpResponse $autoTopUp;

    #[Required('credit_entitlement_id')]
    public string $creditEntitlementID;

    #[Required('credit_entitlement_name')]
    public string $creditEntitlementName;

    #[Required('credits_amount')]
    public string $creditsAmount;

    /**
     * Whether the unused credits expire at the next renewal or plan change.
     */
    #[Required('expires_at_renewal')]
    public bool $expiresAtRenewal;

    /**
     * Customer's current overage balance for this entitlement.
     */
    #[Required('overage_balance')]
    public string $overageBalance;

    /**
     * Controls how overage is handled at the end of a billing cycle.
     *
     * | Preset                  | Charge at billing | Credits reduce overage | Preserve overage at reset |
     * |-------------------------|:-----------------:|:---------------------:|:-------------------------:|
     * | `forgive_at_reset`      | No                | No                    | No                        |
     * | `invoice_at_billing`    | Yes               | No                    | No                        |
     * | `carry_deficit`         | No                | No                    | Yes                       |
     * | `carry_deficit_auto_repay` | No             | Yes                   | Yes                       |
     *
     * @var value-of<CbbOverageBehavior> $overageBehavior
     */
    #[Required('overage_behavior', enum: CbbOverageBehavior::class)]
    public string $overageBehavior;

    #[Required('overage_enabled')]
    public bool $overageEnabled;

    #[Required('product_id')]
    public string $productID;

    /**
     * Customer's current remaining credit balance for this entitlement.
     */
    #[Required('remaining_balance')]
    public string $remainingBalance;

    #[Required('rollover_enabled')]
    public bool $rolloverEnabled;

    /**
     * Unit label for the credit entitlement (e.g., "API Calls", "Tokens").
     */
    #[Required]
    public string $unit;

    /**
     * True after 3 failed auto top-up refills in sequence. A new payment method or a turn on
     * ends the pause. Only `GET /subscriptions/{subscription_id}` returns it.
     */
    #[Optional('auto_top_up_paused', nullable: true)]
    public ?bool $autoTopUpPaused;

    /**
     * The auto top-up refills of the current billing period that count toward the cap.
     * Only `GET /subscriptions/{subscription_id}` returns it.
     */
    #[Optional('auto_top_up_refills_this_period', nullable: true)]
    public ?int $autoTopUpRefillsThisPeriod;

    #[Optional('expires_after_days', nullable: true)]
    public ?int $expiresAfterDays;

    #[Optional('low_balance_threshold_percent', nullable: true)]
    public ?int $lowBalanceThresholdPercent;

    #[Optional('max_rollover_count', nullable: true)]
    public ?int $maxRolloverCount;

    #[Optional('overage_limit', nullable: true)]
    public ?string $overageLimit;

    #[Optional('rollover_percentage', nullable: true)]
    public ?int $rolloverPercentage;

    #[Optional('rollover_timeframe_count', nullable: true)]
    public ?int $rolloverTimeframeCount;

    /**
     * Unit of a duration count (e.g. license-key validity period).
     *
     * @var value-of<TimeInterval>|null $rolloverTimeframeInterval
     */
    #[Optional(
        'rollover_timeframe_interval',
        enum: TimeInterval::class,
        nullable: true
    )]
    public ?string $rolloverTimeframeInterval;

    /**
     * `new CreditEntitlementCartResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CreditEntitlementCartResponse::with(
     *   autoTopUp: ...,
     *   creditEntitlementID: ...,
     *   creditEntitlementName: ...,
     *   creditsAmount: ...,
     *   expiresAtRenewal: ...,
     *   overageBalance: ...,
     *   overageBehavior: ...,
     *   overageEnabled: ...,
     *   productID: ...,
     *   remainingBalance: ...,
     *   rolloverEnabled: ...,
     *   unit: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CreditEntitlementCartResponse)
     *   ->withAutoTopUp(...)
     *   ->withCreditEntitlementID(...)
     *   ->withCreditEntitlementName(...)
     *   ->withCreditsAmount(...)
     *   ->withExpiresAtRenewal(...)
     *   ->withOverageBalance(...)
     *   ->withOverageBehavior(...)
     *   ->withOverageEnabled(...)
     *   ->withProductID(...)
     *   ->withRemainingBalance(...)
     *   ->withRolloverEnabled(...)
     *   ->withUnit(...)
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
     * @param AutoTopUpResponse|AutoTopUpResponseShape $autoTopUp
     * @param CbbOverageBehavior|value-of<CbbOverageBehavior> $overageBehavior
     * @param TimeInterval|value-of<TimeInterval>|null $rolloverTimeframeInterval
     */
    public static function with(
        AutoTopUpResponse|array $autoTopUp,
        string $creditEntitlementID,
        string $creditEntitlementName,
        string $creditsAmount,
        bool $expiresAtRenewal,
        string $overageBalance,
        CbbOverageBehavior|string $overageBehavior,
        bool $overageEnabled,
        string $productID,
        string $remainingBalance,
        bool $rolloverEnabled,
        string $unit,
        ?bool $autoTopUpPaused = null,
        ?int $autoTopUpRefillsThisPeriod = null,
        ?int $expiresAfterDays = null,
        ?int $lowBalanceThresholdPercent = null,
        ?int $maxRolloverCount = null,
        ?string $overageLimit = null,
        ?int $rolloverPercentage = null,
        ?int $rolloverTimeframeCount = null,
        TimeInterval|string|null $rolloverTimeframeInterval = null,
    ): self {
        $self = new self;

        $self['autoTopUp'] = $autoTopUp;
        $self['creditEntitlementID'] = $creditEntitlementID;
        $self['creditEntitlementName'] = $creditEntitlementName;
        $self['creditsAmount'] = $creditsAmount;
        $self['expiresAtRenewal'] = $expiresAtRenewal;
        $self['overageBalance'] = $overageBalance;
        $self['overageBehavior'] = $overageBehavior;
        $self['overageEnabled'] = $overageEnabled;
        $self['productID'] = $productID;
        $self['remainingBalance'] = $remainingBalance;
        $self['rolloverEnabled'] = $rolloverEnabled;
        $self['unit'] = $unit;

        null !== $autoTopUpPaused && $self['autoTopUpPaused'] = $autoTopUpPaused;
        null !== $autoTopUpRefillsThisPeriod && $self['autoTopUpRefillsThisPeriod'] = $autoTopUpRefillsThisPeriod;
        null !== $expiresAfterDays && $self['expiresAfterDays'] = $expiresAfterDays;
        null !== $lowBalanceThresholdPercent && $self['lowBalanceThresholdPercent'] = $lowBalanceThresholdPercent;
        null !== $maxRolloverCount && $self['maxRolloverCount'] = $maxRolloverCount;
        null !== $overageLimit && $self['overageLimit'] = $overageLimit;
        null !== $rolloverPercentage && $self['rolloverPercentage'] = $rolloverPercentage;
        null !== $rolloverTimeframeCount && $self['rolloverTimeframeCount'] = $rolloverTimeframeCount;
        null !== $rolloverTimeframeInterval && $self['rolloverTimeframeInterval'] = $rolloverTimeframeInterval;

        return $self;
    }

    /**
     * Auto top-up settings of this credit entitlement on the subscription.
     *
     * @param AutoTopUpResponse|AutoTopUpResponseShape $autoTopUp
     */
    public function withAutoTopUp(AutoTopUpResponse|array $autoTopUp): self
    {
        $self = clone $this;
        $self['autoTopUp'] = $autoTopUp;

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

    public function withCreditsAmount(string $creditsAmount): self
    {
        $self = clone $this;
        $self['creditsAmount'] = $creditsAmount;

        return $self;
    }

    /**
     * Whether the unused credits expire at the next renewal or plan change.
     */
    public function withExpiresAtRenewal(bool $expiresAtRenewal): self
    {
        $self = clone $this;
        $self['expiresAtRenewal'] = $expiresAtRenewal;

        return $self;
    }

    /**
     * Customer's current overage balance for this entitlement.
     */
    public function withOverageBalance(string $overageBalance): self
    {
        $self = clone $this;
        $self['overageBalance'] = $overageBalance;

        return $self;
    }

    /**
     * Controls how overage is handled at the end of a billing cycle.
     *
     * | Preset                  | Charge at billing | Credits reduce overage | Preserve overage at reset |
     * |-------------------------|:-----------------:|:---------------------:|:-------------------------:|
     * | `forgive_at_reset`      | No                | No                    | No                        |
     * | `invoice_at_billing`    | Yes               | No                    | No                        |
     * | `carry_deficit`         | No                | No                    | Yes                       |
     * | `carry_deficit_auto_repay` | No             | Yes                   | Yes                       |
     *
     * @param CbbOverageBehavior|value-of<CbbOverageBehavior> $overageBehavior
     */
    public function withOverageBehavior(
        CbbOverageBehavior|string $overageBehavior
    ): self {
        $self = clone $this;
        $self['overageBehavior'] = $overageBehavior;

        return $self;
    }

    public function withOverageEnabled(bool $overageEnabled): self
    {
        $self = clone $this;
        $self['overageEnabled'] = $overageEnabled;

        return $self;
    }

    public function withProductID(string $productID): self
    {
        $self = clone $this;
        $self['productID'] = $productID;

        return $self;
    }

    /**
     * Customer's current remaining credit balance for this entitlement.
     */
    public function withRemainingBalance(string $remainingBalance): self
    {
        $self = clone $this;
        $self['remainingBalance'] = $remainingBalance;

        return $self;
    }

    public function withRolloverEnabled(bool $rolloverEnabled): self
    {
        $self = clone $this;
        $self['rolloverEnabled'] = $rolloverEnabled;

        return $self;
    }

    /**
     * Unit label for the credit entitlement (e.g., "API Calls", "Tokens").
     */
    public function withUnit(string $unit): self
    {
        $self = clone $this;
        $self['unit'] = $unit;

        return $self;
    }

    /**
     * True after 3 failed auto top-up refills in sequence. A new payment method or a turn on
     * ends the pause. Only `GET /subscriptions/{subscription_id}` returns it.
     */
    public function withAutoTopUpPaused(?bool $autoTopUpPaused): self
    {
        $self = clone $this;
        $self['autoTopUpPaused'] = $autoTopUpPaused;

        return $self;
    }

    /**
     * The auto top-up refills of the current billing period that count toward the cap.
     * Only `GET /subscriptions/{subscription_id}` returns it.
     */
    public function withAutoTopUpRefillsThisPeriod(
        ?int $autoTopUpRefillsThisPeriod
    ): self {
        $self = clone $this;
        $self['autoTopUpRefillsThisPeriod'] = $autoTopUpRefillsThisPeriod;

        return $self;
    }

    public function withExpiresAfterDays(?int $expiresAfterDays): self
    {
        $self = clone $this;
        $self['expiresAfterDays'] = $expiresAfterDays;

        return $self;
    }

    public function withLowBalanceThresholdPercent(
        ?int $lowBalanceThresholdPercent
    ): self {
        $self = clone $this;
        $self['lowBalanceThresholdPercent'] = $lowBalanceThresholdPercent;

        return $self;
    }

    public function withMaxRolloverCount(?int $maxRolloverCount): self
    {
        $self = clone $this;
        $self['maxRolloverCount'] = $maxRolloverCount;

        return $self;
    }

    public function withOverageLimit(?string $overageLimit): self
    {
        $self = clone $this;
        $self['overageLimit'] = $overageLimit;

        return $self;
    }

    public function withRolloverPercentage(?int $rolloverPercentage): self
    {
        $self = clone $this;
        $self['rolloverPercentage'] = $rolloverPercentage;

        return $self;
    }

    public function withRolloverTimeframeCount(
        ?int $rolloverTimeframeCount
    ): self {
        $self = clone $this;
        $self['rolloverTimeframeCount'] = $rolloverTimeframeCount;

        return $self;
    }

    /**
     * Unit of a duration count (e.g. license-key validity period).
     *
     * @param TimeInterval|value-of<TimeInterval>|null $rolloverTimeframeInterval
     */
    public function withRolloverTimeframeInterval(
        TimeInterval|string|null $rolloverTimeframeInterval
    ): self {
        $self = clone $this;
        $self['rolloverTimeframeInterval'] = $rolloverTimeframeInterval;

        return $self;
    }
}
