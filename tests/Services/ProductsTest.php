<?php

namespace Tests\Services;

use Dodopayments\Client;
use Dodopayments\Core\Util;
use Dodopayments\CreditEntitlements\CbbOverageBehavior;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Misc\Currency;
use Dodopayments\Misc\TaxCategory;
use Dodopayments\Products\CbbProrationBehavior;
use Dodopayments\Products\LocalizedPrices\PricingMode;
use Dodopayments\Products\Product;
use Dodopayments\Products\ProductListResponse;
use Dodopayments\Products\ProductUpdateFilesResponse;
use Dodopayments\Subscriptions\TimeInterval;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class ProductsTest extends TestCase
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
        $result = $this->client->products->create(
            name: 'name',
            price: [
                'currency' => Currency::AED, 'price' => 0, 'type' => 'one_time_price',
            ],
            taxCategory: TaxCategory::DIGITAL_PRODUCTS,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Product::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->products->create(
            name: 'name',
            price: [
                'currency' => Currency::AED,
                'price' => 0,
                'type' => 'one_time_price',
                'discount' => 0,
                'discountBps' => 0,
                'payWhatYouWant' => true,
                'purchasingPowerParity' => true,
                'suggestedPrice' => 0,
                'taxInclusive' => true,
            ],
            taxCategory: TaxCategory::DIGITAL_PRODUCTS,
            addons: ['string'],
            brandID: 'brand_id',
            creditEntitlements: [
                [
                    'creditEntitlementID' => 'credit_entitlement_id',
                    'creditsAmount' => 'credits_amount',
                    'autoTopUp' => [
                        'enabled' => true,
                        'credits' => 'credits',
                        'maxRefillsPerPeriod' => 0,
                        'threshold' => 'threshold',
                    ],
                    'currency' => Currency::AED,
                    'expiresAfterDays' => 0,
                    'expiresAtRenewal' => true,
                    'lowBalanceThresholdPercent' => 0,
                    'maxRolloverCount' => 0,
                    'overageBehavior' => CbbOverageBehavior::FORGIVE_AT_RESET,
                    'overageEnabled' => true,
                    'overageLimit' => 'overage_limit',
                    'pricePerUnit' => 'price_per_unit',
                    'prorationBehavior' => CbbProrationBehavior::PRORATE,
                    'rolloverEnabled' => true,
                    'rolloverPercentage' => 0,
                    'rolloverTimeframeCount' => 0,
                    'rolloverTimeframeInterval' => TimeInterval::DAY,
                    'trialCredits' => 'trial_credits',
                    'trialCreditsExpireAfterTrial' => true,
                ],
            ],
            description: 'description',
            digitalProductDelivery: [
                'externalURL' => 'external_url', 'instructions' => 'instructions',
            ],
            entitlements: [['entitlementID' => 'entitlement_id']],
            licenseKeyActivationMessage: 'license_key_activation_message',
            licenseKeyActivationsLimit: 0,
            licenseKeyDuration: ['count' => 0, 'interval' => TimeInterval::DAY],
            licenseKeyEnabled: true,
            metadata: ['foo' => 'string'],
            pricingMode: PricingMode::BY_CURRENCY,
            receiptNote: 'receipt_note',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Product::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this->client->products->retrieve('pdt_R8AWMPiV8RyJElcCKvAID');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Product::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->products->update('pdt_R8AWMPiV8RyJElcCKvAID');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->products->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultPageNumberPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(ProductListResponse::class, $item);
        }
    }

    #[Test]
    public function testArchive(): void
    {
        $result = $this->client->products->archive('pdt_R8AWMPiV8RyJElcCKvAID');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testUnarchive(): void
    {
        $result = $this->client->products->unarchive('pdt_R8AWMPiV8RyJElcCKvAID');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testUpdateFiles(): void
    {
        $result = $this->client->products->updateFiles(
            'pdt_R8AWMPiV8RyJElcCKvAID',
            fileName: 'file_name'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ProductUpdateFilesResponse::class, $result);
    }

    #[Test]
    public function testUpdateFilesWithOptionalParams(): void
    {
        $result = $this->client->products->updateFiles(
            'pdt_R8AWMPiV8RyJElcCKvAID',
            fileName: 'file_name'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ProductUpdateFilesResponse::class, $result);
    }
}
