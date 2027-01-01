<?php

declare(strict_types=1);

namespace Dodopayments\Moderation\ModerationGetUsageResponse;

use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * Your real test-mode screens for this week. Null in live mode, and when test mode has no
 * real screens at this time.
 *
 * @phpstan-type TestScreensShape = array{
 *   remaining: int, resetsAt: \DateTimeInterface, used: int, weeklyLimit: int
 * }
 */
final class TestScreens implements BaseModel
{
    /** @use SdkModel<TestScreensShape> */
    use SdkModel;

    /**
     * The real test-mode screens that remain this week.
     */
    #[Required]
    public int $remaining;

    /**
     * The start of the next week, Monday at 00:00 UTC. `used` then starts at 0 again.
     */
    #[Required('resets_at')]
    public \DateTimeInterface $resetsAt;

    /**
     * The real test-mode screens that you used this week. A screen in progress also counts. A
     * screen that returns an error does not count.
     */
    #[Required]
    public int $used;

    /**
     * The number of real test-mode screens for each week.
     */
    #[Required('weekly_limit')]
    public int $weeklyLimit;

    /**
     * `new TestScreens()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TestScreens::with(remaining: ..., resetsAt: ..., used: ..., weeklyLimit: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TestScreens)
     *   ->withRemaining(...)
     *   ->withResetsAt(...)
     *   ->withUsed(...)
     *   ->withWeeklyLimit(...)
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
     */
    public static function with(
        int $remaining,
        \DateTimeInterface $resetsAt,
        int $used,
        int $weeklyLimit
    ): self {
        $self = new self;

        $self['remaining'] = $remaining;
        $self['resetsAt'] = $resetsAt;
        $self['used'] = $used;
        $self['weeklyLimit'] = $weeklyLimit;

        return $self;
    }

    /**
     * The real test-mode screens that remain this week.
     */
    public function withRemaining(int $remaining): self
    {
        $self = clone $this;
        $self['remaining'] = $remaining;

        return $self;
    }

    /**
     * The start of the next week, Monday at 00:00 UTC. `used` then starts at 0 again.
     */
    public function withResetsAt(\DateTimeInterface $resetsAt): self
    {
        $self = clone $this;
        $self['resetsAt'] = $resetsAt;

        return $self;
    }

    /**
     * The real test-mode screens that you used this week. A screen in progress also counts. A
     * screen that returns an error does not count.
     */
    public function withUsed(int $used): self
    {
        $self = clone $this;
        $self['used'] = $used;

        return $self;
    }

    /**
     * The number of real test-mode screens for each week.
     */
    public function withWeeklyLimit(int $weeklyLimit): self
    {
        $self = clone $this;
        $self['weeklyLimit'] = $weeklyLimit;

        return $self;
    }
}
