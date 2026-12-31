<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

use Dodopayments\Core\Concerns\SdkUnion;
use Dodopayments\Core\Conversion\Contracts\Converter;
use Dodopayments\Core\Conversion\Contracts\ConverterSource;
use Dodopayments\UpsellFunnels\UpsellOfferCondition\CountryIn;
use Dodopayments\UpsellFunnels\UpsellOfferCondition\OneClickAvailable;
use Dodopayments\UpsellFunnels\UpsellOfferCondition\ProductBoughtIn;

/**
 * A customer who does not match the condition skips the offer.
 *
 * @phpstan-import-type OneClickAvailableShape from \Dodopayments\UpsellFunnels\UpsellOfferCondition\OneClickAvailable
 * @phpstan-import-type CountryInShape from \Dodopayments\UpsellFunnels\UpsellOfferCondition\CountryIn
 * @phpstan-import-type ProductBoughtInShape from \Dodopayments\UpsellFunnels\UpsellOfferCondition\ProductBoughtIn
 *
 * @phpstan-type UpsellOfferConditionVariants = OneClickAvailable|CountryIn|ProductBoughtIn
 * @phpstan-type UpsellOfferConditionShape = UpsellOfferConditionVariants|OneClickAvailableShape|CountryInShape|ProductBoughtInShape
 */
final class UpsellOfferCondition implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'kind';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'one_click_available' => OneClickAvailable::class,
            'country_in' => CountryIn::class,
            'product_bought_in' => ProductBoughtIn::class,
        ];
    }
}
