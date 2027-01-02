<?php

namespace Tests\Services\Discounts;

use Dodopayments\Client;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Discounts\Customers\CustomerAttachResponse;
use Dodopayments\Discounts\Customers\DiscountCustomer;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class CustomersTest extends TestCase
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
    public function testList(): void
    {
        $page = $this->client->discounts->customers->list('discount_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultPageNumberPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(DiscountCustomer::class, $item);
        }
    }

    #[Test]
    public function testAttach(): void
    {
        $result = $this->client->discounts->customers->attach(
            'discount_id',
            customerIDs: ['string']
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(CustomerAttachResponse::class, $result);
    }

    #[Test]
    public function testAttachWithOptionalParams(): void
    {
        $result = $this->client->discounts->customers->attach(
            'discount_id',
            customerIDs: ['string']
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(CustomerAttachResponse::class, $result);
    }

    #[Test]
    public function testDetach(): void
    {
        $result = $this->client->discounts->customers->detach(
            'customer_id',
            discountID: 'discount_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testDetachWithOptionalParams(): void
    {
        $result = $this->client->discounts->customers->detach(
            'customer_id',
            discountID: 'discount_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }
}
