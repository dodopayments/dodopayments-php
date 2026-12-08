<?php

namespace Tests\Services\Brands;

use Dodopayments\Brands\Policies\BrandPolicies;
use Dodopayments\Client;
use Dodopayments\Core\Util;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class PoliciesTest extends TestCase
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
    public function testRetrieve(): void
    {
        $result = $this->client->brands->policies->retrieve(
            'brnd_8dFiAW42v28JzhlVSocjq'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BrandPolicies::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->brands->policies->update(
            'brnd_8dFiAW42v28JzhlVSocjq',
            termsOfService: 'terms_of_service'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BrandPolicies::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        $result = $this->client->brands->policies->update(
            'brnd_8dFiAW42v28JzhlVSocjq',
            termsOfService: 'terms_of_service',
            privacyPolicy: 'privacy_policy',
            refundPolicy: 'refund_policy',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BrandPolicies::class, $result);
    }
}
