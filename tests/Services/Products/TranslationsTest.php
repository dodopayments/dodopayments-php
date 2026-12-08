<?php

namespace Tests\Services\Products;

use Dodopayments\Client;
use Dodopayments\Core\Util;
use Dodopayments\Misc\Locale;
use Dodopayments\Products\Translations\ProductTranslation;
use Dodopayments\Products\Translations\ProductTranslationsListResponse;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class TranslationsTest extends TestCase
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
    public function testUpdate(): void
    {
        $result = $this->client->products->translations->update(
            Locale::AR,
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ProductTranslation::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        $result = $this->client->products->translations->update(
            Locale::AR,
            id: 'id',
            description: 'description',
            name: 'name',
            receiptNote: 'receipt_note',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ProductTranslation::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $result = $this->client->products->translations->list('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ProductTranslationsListResponse::class, $result);
    }

    #[Test]
    public function testDelete(): void
    {
        $result = $this->client->products->translations->delete(
            Locale::AR,
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testDeleteWithOptionalParams(): void
    {
        $result = $this->client->products->translations->delete(
            Locale::AR,
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }
}
