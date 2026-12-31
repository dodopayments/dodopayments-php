<?php

namespace Tests\Services;

use Dodopayments\Client;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\UpsellFunnels\UpsellFunnel;
use Dodopayments\UpsellFunnels\UpsellFunnelListItem;
use Dodopayments\UpsellFunnels\UpsellOfferKind;
use Dodopayments\UpsellFunnels\UpsellProductOptions;
use Dodopayments\UpsellFunnels\UpsellReport;
use Dodopayments\UpsellFunnels\UpsellTriggerScope;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class UpsellFunnelsTest extends TestCase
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
        $result = $this->client->upsellFunnels->create(name: 'name');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellFunnel::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->upsellFunnels->create(name: 'name');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellFunnel::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this->client->upsellFunnels->retrieve('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellFunnel::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->upsellFunnels->update('id', name: 'name');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellFunnel::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        $result = $this->client->upsellFunnels->update('id', name: 'name');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellFunnel::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->upsellFunnels->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultPageNumberPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(UpsellFunnelListItem::class, $item);
        }
    }

    #[Test]
    public function testArchive(): void
    {
        $result = $this->client->upsellFunnels->archive('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellFunnel::class, $result);
    }

    #[Test]
    public function testPublish(): void
    {
        $result = $this->client->upsellFunnels->publish('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellFunnel::class, $result);
    }

    #[Test]
    public function testRestore(): void
    {
        $result = $this->client->upsellFunnels->restore('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellFunnel::class, $result);
    }

    #[Test]
    public function testRetrieveProductOptions(): void
    {
        $result = $this->client->upsellFunnels->retrieveProductOptions();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellProductOptions::class, $result);
    }

    #[Test]
    public function testRetrieveReport(): void
    {
        $result = $this->client->upsellFunnels->retrieveReport('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellReport::class, $result);
    }

    #[Test]
    public function testUnpublish(): void
    {
        $result = $this->client->upsellFunnels->unpublish('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellFunnel::class, $result);
    }

    #[Test]
    public function testUpdateDraft(): void
    {
        $result = $this->client->upsellFunnels->updateDraft(
            'id',
            offers: [
                [
                    'key' => 'key',
                    'kind' => UpsellOfferKind::PURCHASE,
                    'productID' => 'product_id',
                ],
            ],
            triggers: [['refID' => 'ref_id', 'scope' => UpsellTriggerScope::PRODUCT]],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellFunnel::class, $result);
    }

    #[Test]
    public function testUpdateDraftWithOptionalParams(): void
    {
        $result = $this->client->upsellFunnels->updateDraft(
            'id',
            offers: [
                [
                    'key' => 'key',
                    'kind' => UpsellOfferKind::PURCHASE,
                    'productID' => 'product_id',
                    'accepted' => 'accepted',
                    'addons' => [
                        [
                            'addonID' => 'addon_id',
                            'defaultQuantity' => 0,
                            'maxQuantity' => 0,
                        ],
                    ],
                    'condition' => [
                        'kind' => 'one_click_available', 'params' => (object) [],
                    ],
                    'declined' => 'declined',
                    'discountID' => 'discount_id',
                    'headline' => 'headline',
                    'timerSeconds' => 0,
                ],
            ],
            triggers: [['refID' => 'ref_id', 'scope' => UpsellTriggerScope::PRODUCT]],
            firstOffer: 'first_offer',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(UpsellFunnel::class, $result);
    }
}
