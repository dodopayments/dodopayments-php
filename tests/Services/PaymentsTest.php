<?php

namespace Tests\Services;

use Dodopayments\Client;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Misc\CountryCode;
use Dodopayments\Misc\Currency;
use Dodopayments\Payments\ManualRetry;
use Dodopayments\Payments\ManualRetryState;
use Dodopayments\Payments\Payment;
use Dodopayments\Payments\PaymentGetLineItemsResponse;
use Dodopayments\Payments\PaymentListResponse;
use Dodopayments\Payments\PaymentMethodTypes;
use Dodopayments\Payments\PaymentNewResponse;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class PaymentsTest extends TestCase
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
        $result = $this->client->payments->create(
            billing: ['country' => CountryCode::AF],
            customer: ['customerID' => 'customer_id'],
            productCart: [['productID' => 'product_id', 'quantity' => 0]],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PaymentNewResponse::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->payments->create(
            billing: [
                'country' => CountryCode::AF,
                'city' => 'city',
                'state' => 'state',
                'street' => 'street',
                'zipcode' => 'zipcode',
            ],
            customer: ['customerID' => 'customer_id'],
            productCart: [
                [
                    'productID' => 'product_id',
                    'quantity' => 0,
                    'addons' => [['addonID' => 'addon_id', 'quantity' => 0]],
                    'amount' => 0,
                ],
            ],
            adaptiveCurrencyFeesInclusive: true,
            allowUpsell: true,
            allowedPaymentMethodTypes: [PaymentMethodTypes::ACH],
            billingCurrency: Currency::AED,
            customerBusinessName: 'customer_business_name',
            discountCode: 'discount_code',
            discountCodes: ['string'],
            force3DS: true,
            metadata: ['foo' => 'string'],
            paymentLink: true,
            paymentMethodID: 'payment_method_id',
            redirectImmediately: true,
            requirePhoneNumber: true,
            returnURL: 'return_url',
            shortLink: true,
            showSavedPaymentMethods: true,
            taxID: 'tax_id',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PaymentNewResponse::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this->client->payments->retrieve('pay_gr4RizvMOXFJ6xca3y2tU');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Payment::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->payments->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultPageNumberPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(PaymentListResponse::class, $item);
        }
    }

    #[Test]
    public function testCancel(): void
    {
        $result = $this->client->payments->cancel('payment_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Payment::class, $result);
    }

    #[Test]
    public function testRetrieveLineItems(): void
    {
        $result = $this->client->payments->retrieveLineItems(
            'pay_gr4RizvMOXFJ6xca3y2tU'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PaymentGetLineItemsResponse::class, $result);
    }

    #[Test]
    public function testRetrieveRetryState(): void
    {
        $result = $this->client->payments->retrieveRetryState('payment_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManualRetryState::class, $result);
    }

    #[Test]
    public function testRetry(): void
    {
        $result = $this->client->payments->retry('payment_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ManualRetry::class, $result);
    }
}
