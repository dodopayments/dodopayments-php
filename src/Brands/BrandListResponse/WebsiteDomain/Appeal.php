<?php

declare(strict_types=1);

namespace Dodopayments\Brands\BrandListResponse\WebsiteDomain;

use Dodopayments\Brands\BrandListResponse\WebsiteDomain\Appeal\Status;
use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * The last appeal of the domain. Null when the domain has no appeal, and after a reviewer
 * reopened the domain.
 *
 * @phpstan-type AppealShape = array{
 *   note: string,
 *   sentAt: \DateTimeInterface,
 *   status: \Dodopayments\Brands\BrandListResponse\WebsiteDomain\Appeal\Status|value-of<\Dodopayments\Brands\BrandListResponse\WebsiteDomain\Appeal\Status>,
 *   decidedAt?: \DateTimeInterface|null,
 *   url?: string|null,
 * }
 */
final class Appeal implements BaseModel
{
    /** @use SdkModel<AppealShape> */
    use SdkModel;

    /**
     * What the merchant changed after the failed review.
     */
    #[Required]
    public string $note;

    #[Required('sent_at')]
    public \DateTimeInterface $sentAt;

    /**
     * @var value-of<Status> $status
     */
    #[Required(
        enum: Status::class,
    )]
    public string $status;

    /**
     * Null while the appeal waits for a review.
     */
    #[Optional('decided_at', nullable: true)]
    public ?\DateTimeInterface $decidedAt;

    /**
     * A page of the domain that shows the change.
     */
    #[Optional(nullable: true)]
    public ?string $url;

    /**
     * `new Appeal()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Appeal::with(note: ..., sentAt: ..., status: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Appeal)->withNote(...)->withSentAt(...)->withStatus(...)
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
     * @param Status|value-of<Status> $status
     */
    public static function with(
        string $note,
        \DateTimeInterface $sentAt,
        Status|string $status,
        ?\DateTimeInterface $decidedAt = null,
        ?string $url = null,
    ): self {
        $self = new self;

        $self['note'] = $note;
        $self['sentAt'] = $sentAt;
        $self['status'] = $status;

        null !== $decidedAt && $self['decidedAt'] = $decidedAt;
        null !== $url && $self['url'] = $url;

        return $self;
    }

    /**
     * What the merchant changed after the failed review.
     */
    public function withNote(string $note): self
    {
        $self = clone $this;
        $self['note'] = $note;

        return $self;
    }

    public function withSentAt(\DateTimeInterface $sentAt): self
    {
        $self = clone $this;
        $self['sentAt'] = $sentAt;

        return $self;
    }

    /**
     * @param Status|value-of<Status> $status
     */
    public function withStatus(
        Status|string $status,
    ): self {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Null while the appeal waits for a review.
     */
    public function withDecidedAt(?\DateTimeInterface $decidedAt): self
    {
        $self = clone $this;
        $self['decidedAt'] = $decidedAt;

        return $self;
    }

    /**
     * A page of the domain that shows the change.
     */
    public function withURL(?string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
