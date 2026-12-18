<?php

namespace Tests\Services;

use Dodopayments\Addons\AddonPricingModel;
use Dodopayments\Addons\AddonResponse;
use Dodopayments\Addons\AddonTrialBilling;
use Dodopayments\Addons\AddonUpdateImagesResponse;
use Dodopayments\Client;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\TaxCategory;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class AddonsTest extends TestCase
{
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $testUrl = Util::getenv('TEST_API_BASE_URL') ?: 'http://127.0.0.1:4010';
        $client = new Client(bearerToken: 'My Bearer Token', baseUrl: $testUrl);

        $this->client = $client;
    }

    #[Test]
    public function testCreate(): void
    {
        $result = $this->client->addons->create(
            currency: Currency::AED,
            name: 'name',
            taxCategory: TaxCategory::DIGITAL_PRODUCTS,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AddonResponse::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->addons->create(
            currency: Currency::AED,
            name: 'name',
            taxCategory: TaxCategory::DIGITAL_PRODUCTS,
            description: 'description',
            maxQuantity: 0,
            minQuantity: 0,
            price: 0,
            priceTiers: [['min' => 0, 'unitPrice' => 0, 'max' => 0]],
            pricingModel: AddonPricingModel::FLAT,
            trialBilling: AddonTrialBilling::AT_TRIAL_END,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AddonResponse::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this->client->addons->retrieve('adn_NX1zdqW4Hbivsqz8vI9dc');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AddonResponse::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->addons->update('adn_NX1zdqW4Hbivsqz8vI9dc');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AddonResponse::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->addons->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultPageNumberPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(AddonResponse::class, $item);
        }
    }

    #[Test]
    public function testDelete(): void
    {
        $result = $this->client->addons->delete('adn_NX1zdqW4Hbivsqz8vI9dc');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testUnarchive(): void
    {
        $result = $this->client->addons->unarchive('adn_NX1zdqW4Hbivsqz8vI9dc');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testUpdateImages(): void
    {
        $result = $this->client->addons->updateImages('adn_NX1zdqW4Hbivsqz8vI9dc');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AddonUpdateImagesResponse::class, $result);
    }
}
