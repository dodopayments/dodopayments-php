<?php

declare(strict_types=1);

namespace Dodopayments\Me;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type MeCredentialShape from \Dodopayments\Me\MeCredential
 *
 * @phpstan-type MeResponseShape = array{
 *   businessID: string,
 *   credential: MeCredential|MeCredentialShape,
 *   liveMode: bool,
 *   businessName?: string|null,
 * }
 */
final class MeResponse implements BaseModel
{
    /** @use SdkModel<MeResponseShape> */
    use SdkModel;

    #[Required('business_id')]
    public string $businessID;

    #[Required]
    public MeCredential $credential;

    /**
     * True when the request is in live mode.
     */
    #[Required('live_mode')]
    public bool $liveMode;

    #[Optional('business_name', nullable: true)]
    public ?string $businessName;

    /**
     * `new MeResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MeResponse::with(businessID: ..., credential: ..., liveMode: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MeResponse)->withBusinessID(...)->withCredential(...)->withLiveMode(...)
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
     * @param MeCredential|MeCredentialShape $credential
     */
    public static function with(
        string $businessID,
        MeCredential|array $credential,
        bool $liveMode,
        ?string $businessName = null,
    ): self {
        $self = new self;

        $self['businessID'] = $businessID;
        $self['credential'] = $credential;
        $self['liveMode'] = $liveMode;

        null !== $businessName && $self['businessName'] = $businessName;

        return $self;
    }

    public function withBusinessID(string $businessID): self
    {
        $self = clone $this;
        $self['businessID'] = $businessID;

        return $self;
    }

    /**
     * @param MeCredential|MeCredentialShape $credential
     */
    public function withCredential(MeCredential|array $credential): self
    {
        $self = clone $this;
        $self['credential'] = $credential;

        return $self;
    }

    /**
     * True when the request is in live mode.
     */
    public function withLiveMode(bool $liveMode): self
    {
        $self = clone $this;
        $self['liveMode'] = $liveMode;

        return $self;
    }

    public function withBusinessName(?string $businessName): self
    {
        $self = clone $this;
        $self['businessName'] = $businessName;

        return $self;
    }
}
