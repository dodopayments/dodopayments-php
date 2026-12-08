<?php

declare(strict_types=1);

namespace Dodopayments\Products\Translations;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Attributes\Required;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;
use Dodopayments\Misc\Locale;

/**
 * The translation of a product in one locale.
 *
 * @phpstan-type ProductTranslationShape = array{
 *   locale: Locale|value-of<Locale>,
 *   updatedAt: \DateTimeInterface,
 *   description?: string|null,
 *   name?: string|null,
 *   receiptNote?: string|null,
 * }
 */
final class ProductTranslation implements BaseModel
{
    /** @use SdkModel<ProductTranslationShape> */
    use SdkModel;

    /**
     * The locale of the translation.
     *
     * @var value-of<Locale> $locale
     */
    #[Required(enum: Locale::class)]
    public string $locale;

    /**
     * The time of the last change.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * The translated description. `null` shows that the description has no translation.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * The translated name. `null` shows that the name has no translation.
     */
    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * The translated receipt note. `null` shows that the receipt note has no translation.
     */
    #[Optional('receipt_note', nullable: true)]
    public ?string $receiptNote;

    /**
     * `new ProductTranslation()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ProductTranslation::with(locale: ..., updatedAt: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ProductTranslation)->withLocale(...)->withUpdatedAt(...)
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
     * @param Locale|value-of<Locale> $locale
     */
    public static function with(
        Locale|string $locale,
        \DateTimeInterface $updatedAt,
        ?string $description = null,
        ?string $name = null,
        ?string $receiptNote = null,
    ): self {
        $self = new self;

        $self['locale'] = $locale;
        $self['updatedAt'] = $updatedAt;

        null !== $description && $self['description'] = $description;
        null !== $name && $self['name'] = $name;
        null !== $receiptNote && $self['receiptNote'] = $receiptNote;

        return $self;
    }

    /**
     * The locale of the translation.
     *
     * @param Locale|value-of<Locale> $locale
     */
    public function withLocale(Locale|string $locale): self
    {
        $self = clone $this;
        $self['locale'] = $locale;

        return $self;
    }

    /**
     * The time of the last change.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The translated description. `null` shows that the description has no translation.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * The translated name. `null` shows that the name has no translation.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The translated receipt note. `null` shows that the receipt note has no translation.
     */
    public function withReceiptNote(?string $receiptNote): self
    {
        $self = clone $this;
        $self['receiptNote'] = $receiptNote;

        return $self;
    }
}
