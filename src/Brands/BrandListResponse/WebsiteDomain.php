<?php

declare(strict_types=1);

namespace Dodopayments\Brands\BrandListResponse;

use Dodopayments\Brands\BrandListResponse\WebsiteDomain\Appeal;
use Dodopayments\Brands\BrandListResponse\WebsiteDomain\Status;
use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type AppealShape from \Dodopayments\Brands\BrandListResponse\WebsiteDomain\Appeal
 *
 * @phpstan-type WebsiteDomainShape = array{
 *   appealAllowed: bool,
 *   brandID: string,
 *   canAppeal: bool,
 *   canResubmit: bool,
 *   createdAt: \DateTimeInterface,
 *   domainName: string,
 *   sharedHost: bool,
 *   status: Status|value-of<Status>,
 *   submittedURLs: list<string>,
 *   websiteDomainID: string,
 *   appeal?: null|Appeal|AppealShape,
 *   failureReason?: string|null,
 *   holdReason?: string|null,
 * }
 */
final class WebsiteDomain implements BaseModel
{
    /** @use SdkModel<WebsiteDomainShape> */
    use SdkModel;

    /**
     * False when the reviewer failed the domain with no appeal.
     */
    #[Required('appeal_allowed')]
    public bool $appealAllowed;

    /**
     * The brand of the domain. The business id is the primary brand.
     */
    #[Required('brand_id')]
    public string $brandID;

    /**
     * True when the merchant can send an appeal now. A domain gets one appeal.
     */
    #[Required('can_appeal')]
    public bool $canAppeal;

    /**
     * True when the reviewer lets the merchant change this on hold or failed domain and submit
     * it again. The merchant deletes it and adds the changed domain, which gets a new review.
     */
    #[Required('can_resubmit')]
    public bool $canResubmit;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The normalized name, for example `cakecoco.com`.
     */
    #[Required('domain_name')]
    public string $domainName;

    /**
     * True when a shared host, for example `vercel.app`, gives the domain. The approval
     * applies only to this host.
     */
    #[Required('shared_host')]
    public bool $sharedHost;

    /**
     * The review state of a website domain. The order matches the Postgres enum.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * The pages that the merchant sent, the oldest first, for example
     * `https://cakecoco.com/pricing`. The review is for the full host. Empty for a domain that
     * Dodo Payments found in earlier payments, and for a domain that is older than this field.
     *
     * @var list<string> $submittedURLs
     */
    #[Required('submitted_urls', list: 'string')]
    public array $submittedURLs;

    #[Required('website_domain_id')]
    public string $websiteDomainID;

    /**
     * The last appeal of the domain. Null when the domain has no appeal, and after a reviewer
     * reopened the domain.
     */
    #[Optional(nullable: true)]
    public ?Appeal $appeal;

    /**
     * The reason of a failed review.
     */
    #[Optional('failure_reason', nullable: true)]
    public ?string $failureReason;

    /**
     * The reason of an on hold domain. The merchant answers the request for information.
     */
    #[Optional('hold_reason', nullable: true)]
    public ?string $holdReason;

    /**
     * `new WebsiteDomain()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * WebsiteDomain::with(
     *   appealAllowed: ...,
     *   brandID: ...,
     *   canAppeal: ...,
     *   canResubmit: ...,
     *   createdAt: ...,
     *   domainName: ...,
     *   sharedHost: ...,
     *   status: ...,
     *   submittedURLs: ...,
     *   websiteDomainID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new WebsiteDomain)
     *   ->withAppealAllowed(...)
     *   ->withBrandID(...)
     *   ->withCanAppeal(...)
     *   ->withCanResubmit(...)
     *   ->withCreatedAt(...)
     *   ->withDomainName(...)
     *   ->withSharedHost(...)
     *   ->withStatus(...)
     *   ->withSubmittedURLs(...)
     *   ->withWebsiteDomainID(...)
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
     * @param list<string> $submittedURLs
     * @param Appeal|AppealShape|null $appeal
     */
    public static function with(
        bool $appealAllowed,
        string $brandID,
        bool $canAppeal,
        bool $canResubmit,
        \DateTimeInterface $createdAt,
        string $domainName,
        bool $sharedHost,
        Status|string $status,
        array $submittedURLs,
        string $websiteDomainID,
        Appeal|array|null $appeal = null,
        ?string $failureReason = null,
        ?string $holdReason = null,
    ): self {
        $self = new self;

        $self['appealAllowed'] = $appealAllowed;
        $self['brandID'] = $brandID;
        $self['canAppeal'] = $canAppeal;
        $self['canResubmit'] = $canResubmit;
        $self['createdAt'] = $createdAt;
        $self['domainName'] = $domainName;
        $self['sharedHost'] = $sharedHost;
        $self['status'] = $status;
        $self['submittedURLs'] = $submittedURLs;
        $self['websiteDomainID'] = $websiteDomainID;

        null !== $appeal && $self['appeal'] = $appeal;
        null !== $failureReason && $self['failureReason'] = $failureReason;
        null !== $holdReason && $self['holdReason'] = $holdReason;

        return $self;
    }

    /**
     * False when the reviewer failed the domain with no appeal.
     */
    public function withAppealAllowed(bool $appealAllowed): self
    {
        $self = clone $this;
        $self['appealAllowed'] = $appealAllowed;

        return $self;
    }

    /**
     * The brand of the domain. The business id is the primary brand.
     */
    public function withBrandID(string $brandID): self
    {
        $self = clone $this;
        $self['brandID'] = $brandID;

        return $self;
    }

    /**
     * True when the merchant can send an appeal now. A domain gets one appeal.
     */
    public function withCanAppeal(bool $canAppeal): self
    {
        $self = clone $this;
        $self['canAppeal'] = $canAppeal;

        return $self;
    }

    /**
     * True when the reviewer lets the merchant change this on hold or failed domain and submit
     * it again. The merchant deletes it and adds the changed domain, which gets a new review.
     */
    public function withCanResubmit(bool $canResubmit): self
    {
        $self = clone $this;
        $self['canResubmit'] = $canResubmit;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The normalized name, for example `cakecoco.com`.
     */
    public function withDomainName(string $domainName): self
    {
        $self = clone $this;
        $self['domainName'] = $domainName;

        return $self;
    }

    /**
     * True when a shared host, for example `vercel.app`, gives the domain. The approval
     * applies only to this host.
     */
    public function withSharedHost(bool $sharedHost): self
    {
        $self = clone $this;
        $self['sharedHost'] = $sharedHost;

        return $self;
    }

    /**
     * The review state of a website domain. The order matches the Postgres enum.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * The pages that the merchant sent, the oldest first, for example
     * `https://cakecoco.com/pricing`. The review is for the full host. Empty for a domain that
     * Dodo Payments found in earlier payments, and for a domain that is older than this field.
     *
     * @param list<string> $submittedURLs
     */
    public function withSubmittedURLs(array $submittedURLs): self
    {
        $self = clone $this;
        $self['submittedURLs'] = $submittedURLs;

        return $self;
    }

    public function withWebsiteDomainID(string $websiteDomainID): self
    {
        $self = clone $this;
        $self['websiteDomainID'] = $websiteDomainID;

        return $self;
    }

    /**
     * The last appeal of the domain. Null when the domain has no appeal, and after a reviewer
     * reopened the domain.
     *
     * @param Appeal|AppealShape|null $appeal
     */
    public function withAppeal(Appeal|array|null $appeal): self
    {
        $self = clone $this;
        $self['appeal'] = $appeal;

        return $self;
    }

    /**
     * The reason of a failed review.
     */
    public function withFailureReason(?string $failureReason): self
    {
        $self = clone $this;
        $self['failureReason'] = $failureReason;

        return $self;
    }

    /**
     * The reason of an on hold domain. The merchant answers the request for information.
     */
    public function withHoldReason(?string $holdReason): self
    {
        $self = clone $this;
        $self['holdReason'] = $holdReason;

        return $self;
    }
}
