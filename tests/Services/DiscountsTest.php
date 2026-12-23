<?php

namespace Tests\Services;

use Dodopayments\Client;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Discounts\Discount;
use Dodopayments\Discounts\DiscountGetReservationsResponse;
use Dodopayments\Discounts\DiscountType;
use Dodopayments\Misc\Currency;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class DiscountsTest extends TestCase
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
        $result = $this->client->discounts->create(
            amount: 0,
            type: DiscountType::FLAT
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Discount::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->discounts->create(
            amount: 0,
            type: DiscountType::FLAT,
            code: 'code',
            currencyOptions: [
                [
                    'currency' => Currency::AED,
                    'isDefault' => true,
                    'maxAmountPossible' => 0,
                    'minimumSubtotal' => 0,
                ],
            ],
            customerEligibility: 'any',
            expiresAt: new \DateTimeImmutable('2019-12-27T18:11:19.117Z'),
            metadata: ['foo' => 'string'],
            name: 'name',
            perCustomerUsageLimit: 0,
            preserveOnPlanChange: true,
            restrictedTo: ['string'],
            startsAt: new \DateTimeImmutable('2019-12-27T18:11:19.117Z'),
            subscriptionCycles: 0,
            usageLimit: 0,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Discount::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this->client->discounts->retrieve('dsc_qxxEmg5PuM1uNTE0LgkP9');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Discount::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->discounts->update('dsc_qxxEmg5PuM1uNTE0LgkP9');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Discount::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->discounts->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultPageNumberPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(Discount::class, $item);
        }
    }

    #[Test]
    public function testDelete(): void
    {
        $result = $this->client->discounts->delete('dsc_qxxEmg5PuM1uNTE0LgkP9');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testRetrieveByCode(): void
    {
        $result = $this->client->discounts->retrieveByCode('code');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Discount::class, $result);
    }

    #[Test]
    public function testRetrieveReservations(): void
    {
        $result = $this->client->discounts->retrieveReservations(
            'dsc_qxxEmg5PuM1uNTE0LgkP9'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DiscountGetReservationsResponse::class, $result);
    }
}
