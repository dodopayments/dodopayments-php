<?php

namespace Tests\Services;

use Dodopayments\Client;
use Dodopayments\Core\Util;
use Dodopayments\DefaultPageNumberPagination;
use Dodopayments\Invoices\CollectionMethod;
use Dodopayments\Invoices\Invoice;
use Dodopayments\Misc\CountryCode;
use Dodopayments\Misc\Currency;
use Dodopayments\Payments\PaymentMethodTypes;
use Dodopayments\Subscriptions\Subscription;
use Dodopayments\Subscriptions\SubscriptionChangePlanResponse;
use Dodopayments\Subscriptions\SubscriptionChargeResponse;
use Dodopayments\Subscriptions\SubscriptionGetCreditUsageResponse;
use Dodopayments\Subscriptions\SubscriptionGetUsageHistoryResponse;
use Dodopayments\Subscriptions\SubscriptionListResponse;
use Dodopayments\Subscriptions\SubscriptionNewResponse;
use Dodopayments\Subscriptions\SubscriptionPreviewChangePlanResponse;
use Dodopayments\Subscriptions\SubscriptionStartTrialResponse;
use Dodopayments\Subscriptions\SubscriptionUpdatePaymentMethodResponse;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class SubscriptionsTest extends TestCase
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
        $result = $this->client->subscriptions->create(
            billing: ['country' => CountryCode::AF],
            customer: ['customerID' => 'customer_id'],
            productID: 'product_id',
            quantity: 0,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SubscriptionNewResponse::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        $result = $this->client->subscriptions->create(
            billing: [
                'country' => CountryCode::AF,
                'city' => 'city',
                'state' => 'state',
                'street' => 'street',
                'zipcode' => 'zipcode',
            ],
            customer: ['customerID' => 'customer_id'],
            productID: 'product_id',
            quantity: 0,
            addons: [['addonID' => 'addon_id', 'quantity' => 0]],
            allowUpsell: true,
            allowedPaymentMethodTypes: [PaymentMethodTypes::ACH],
            billingCurrency: Currency::AED,
            customerBusinessName: 'customer_business_name',
            discountCode: 'discount_code',
            discountCodes: ['string'],
            force3DS: true,
            mandateMinAmountInrPaise: 0,
            metadata: ['foo' => 'string'],
            onDemand: [
                'mandateOnly' => true,
                'adaptiveCurrencyFeesInclusive' => true,
                'productCurrency' => Currency::AED,
                'productDescription' => 'product_description',
                'productPrice' => 0,
            ],
            oneTimeProductCart: [
                [
                    'productID' => 'product_id',
                    'quantity' => 0,
                    'addons' => [['addonID' => 'addon_id', 'quantity' => 0]],
                    'amount' => 0,
                ],
            ],
            paymentLink: true,
            paymentMethodID: 'payment_method_id',
            redirectImmediately: true,
            requirePhoneNumber: true,
            returnURL: 'return_url',
            shortLink: true,
            showSavedPaymentMethods: true,
            taxID: 'tax_id',
            trialPeriodDays: 0,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SubscriptionNewResponse::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        $result = $this->client->subscriptions->retrieve(
            'sub_Iuaq622bbmmfOGrVTqdXv'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Subscription::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        $result = $this->client->subscriptions->update('sub_Iuaq622bbmmfOGrVTqdXv');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Subscription::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        $page = $this->client->subscriptions->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultPageNumberPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(SubscriptionListResponse::class, $item);
        }
    }

    #[Test]
    public function testCancelChangePlan(): void
    {
        $result = $this->client->subscriptions->cancelChangePlan(
            'sub_Iuaq622bbmmfOGrVTqdXv'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testChangePlan(): void
    {
        $result = $this->client->subscriptions->changePlan(
            'sub_Iuaq622bbmmfOGrVTqdXv',
            productID: 'product_id',
            prorationBillingMode: 'prorated_immediately',
            quantity: 0,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SubscriptionChangePlanResponse::class, $result);
    }

    #[Test]
    public function testChangePlanWithOptionalParams(): void
    {
        $result = $this->client->subscriptions->changePlan(
            'sub_Iuaq622bbmmfOGrVTqdXv',
            productID: 'product_id',
            prorationBillingMode: 'prorated_immediately',
            quantity: 0,
            adaptiveCurrencyFeesInclusive: true,
            addons: [['addonID' => 'addon_id', 'quantity' => 0]],
            cancelOlderPaymentLink: true,
            cancelScheduledChangePlan: true,
            collectViaPaymentLink: true,
            credit: 'customer_balance',
            discountCode: 'discount_code',
            discountCodes: ['string'],
            effectiveAt: 'immediately',
            invoice: [
                'collectionMethod' => CollectionMethod::AUTO_CHARGE,
                'finalize' => true,
                'paymentTerms' => ['type' => 'due_on_receipt'],
            ],
            metadata: ['foo' => 'string'],
            onPaymentFailure: 'prevent_change',
            returnURL: 'return_url',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SubscriptionChangePlanResponse::class, $result);
    }

    #[Test]
    public function testCharge(): void
    {
        $result = $this->client->subscriptions->charge(
            'sub_Iuaq622bbmmfOGrVTqdXv',
            productPrice: 0
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SubscriptionChargeResponse::class, $result);
    }

    #[Test]
    public function testChargeWithOptionalParams(): void
    {
        $result = $this->client->subscriptions->charge(
            'sub_Iuaq622bbmmfOGrVTqdXv',
            productPrice: 0,
            adaptiveCurrencyFeesInclusive: true,
            customerBalanceConfig: [
                'allowCustomerCreditsPurchase' => true,
                'allowCustomerCreditsUsage' => true,
            ],
            metadata: ['foo' => 'string'],
            productCurrency: Currency::AED,
            productDescription: 'product_description',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SubscriptionChargeResponse::class, $result);
    }

    #[Test]
    public function testPreviewChangePlan(): void
    {
        $result = $this->client->subscriptions->previewChangePlan(
            'sub_Iuaq622bbmmfOGrVTqdXv',
            productID: 'product_id',
            prorationBillingMode: 'prorated_immediately',
            quantity: 0,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            SubscriptionPreviewChangePlanResponse::class,
            $result
        );
    }

    #[Test]
    public function testPreviewChangePlanWithOptionalParams(): void
    {
        $result = $this->client->subscriptions->previewChangePlan(
            'sub_Iuaq622bbmmfOGrVTqdXv',
            productID: 'product_id',
            prorationBillingMode: 'prorated_immediately',
            quantity: 0,
            adaptiveCurrencyFeesInclusive: true,
            addons: [['addonID' => 'addon_id', 'quantity' => 0]],
            cancelOlderPaymentLink: true,
            cancelScheduledChangePlan: true,
            collectViaPaymentLink: true,
            credit: 'customer_balance',
            discountCode: 'discount_code',
            discountCodes: ['string'],
            effectiveAt: 'immediately',
            invoice: [
                'collectionMethod' => CollectionMethod::AUTO_CHARGE,
                'finalize' => true,
                'paymentTerms' => ['type' => 'due_on_receipt'],
            ],
            metadata: ['foo' => 'string'],
            onPaymentFailure: 'prevent_change',
            returnURL: 'return_url',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            SubscriptionPreviewChangePlanResponse::class,
            $result
        );
    }

    #[Test]
    public function testRetrieveCreditUsage(): void
    {
        $result = $this->client->subscriptions->retrieveCreditUsage(
            'sub_Iuaq622bbmmfOGrVTqdXv'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SubscriptionGetCreditUsageResponse::class, $result);
    }

    #[Test]
    public function testRetrieveUpcomingInvoice(): void
    {
        $result = $this->client->subscriptions->retrieveUpcomingInvoice(
            'subscription_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Invoice::class, $result);
    }

    #[Test]
    public function testRetrieveUsageHistory(): void
    {
        $page = $this->client->subscriptions->retrieveUsageHistory(
            'sub_Iuaq622bbmmfOGrVTqdXv'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(DefaultPageNumberPagination::class, $page);

        if ($item = $page->getItems()[0] ?? null) {
            // @phpstan-ignore-next-line method.alreadyNarrowedType
            $this->assertInstanceOf(
                SubscriptionGetUsageHistoryResponse::class,
                $item
            );
        }
    }

    #[Test]
    public function testStartTrial(): void
    {
        $result = $this->client->subscriptions->startTrial(
            collectionMethod: CollectionMethod::AUTO_CHARGE,
            currency: Currency::AED,
            customerID: 'customer_id',
            productID: 'product_id',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SubscriptionStartTrialResponse::class, $result);
    }

    #[Test]
    public function testStartTrialWithOptionalParams(): void
    {
        $result = $this->client->subscriptions->startTrial(
            collectionMethod: CollectionMethod::AUTO_CHARGE,
            currency: Currency::AED,
            customerID: 'customer_id',
            productID: 'product_id',
            billingAddress: [
                'country' => CountryCode::AF,
                'city' => 'city',
                'state' => 'state',
                'street' => 'street',
                'zipcode' => 'zipcode',
            ],
            paymentMethodID: 'payment_method_id',
            paymentTerms: ['type' => 'due_on_receipt'],
            quantity: 0,
            reviewRequired: true,
            taxID: 'tax_id',
            trialPeriodDays: 0,
            idempotencyKey: 'Idempotency-Key',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(SubscriptionStartTrialResponse::class, $result);
    }

    #[Test]
    public function testUpdatePaymentMethod(): void
    {
        $result = $this->client->subscriptions->updatePaymentMethod(
            'sub_Iuaq622bbmmfOGrVTqdXv',
            paymentMethod: ['type' => 'new']
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            SubscriptionUpdatePaymentMethodResponse::class,
            $result
        );
    }

    #[Test]
    public function testUpdatePaymentMethodWithOptionalParams(): void
    {
        $result = $this->client->subscriptions->updatePaymentMethod(
            'sub_Iuaq622bbmmfOGrVTqdXv',
            paymentMethod: [
                'type' => 'new',
                'allowedPaymentMethodTypes' => [PaymentMethodTypes::ACH],
                'returnURL' => 'return_url',
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            SubscriptionUpdatePaymentMethodResponse::class,
            $result
        );
    }
}
