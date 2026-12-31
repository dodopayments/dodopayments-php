<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions;

use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-type CheckoutSessionFlagsShape = array{
 *   allowCurrencySelection?: bool|null,
 *   allowCustomerEditingBusinessName?: bool|null,
 *   allowCustomerEditingCity?: bool|null,
 *   allowCustomerEditingCountry?: bool|null,
 *   allowCustomerEditingEmail?: bool|null,
 *   allowCustomerEditingName?: bool|null,
 *   allowCustomerEditingState?: bool|null,
 *   allowCustomerEditingStreet?: bool|null,
 *   allowCustomerEditingTaxID?: bool|null,
 *   allowCustomerEditingZipcode?: bool|null,
 *   allowDiscountCode?: bool|null,
 *   allowEditingAddons?: bool|null,
 *   allowPhoneNumberCollection?: bool|null,
 *   allowTaxID?: bool|null,
 *   allowUpsell?: bool|null,
 *   alwaysCreateNewCustomer?: bool|null,
 *   redirectImmediately?: bool|null,
 *   requireCardholderName?: bool|null,
 *   requirePhoneNumber?: bool|null,
 *   requireTaxID?: bool|null,
 *   requireTermsAcceptance?: bool|null,
 *   singlePage?: bool|null,
 * }
 */
final class CheckoutSessionFlags implements BaseModel
{
    /** @use SdkModel<CheckoutSessionFlagsShape> */
    use SdkModel;

    /**
     * if customer is allowed to change currency, set it to true.
     *
     * Default is true
     */
    #[Optional('allow_currency_selection')]
    public ?bool $allowCurrencySelection;

    /**
     * If true, the customer can supply or edit the business name associated
     * with the tax id during checkout. Works independently of
     * `allow_customer_editing_tax_id` — either flag (or `allow_tax_id`) is
     * sufficient to let the customer override the session's business name.
     * Typically set together with `allow_customer_editing_tax_id`.
     *
     * Default is false
     */
    #[Optional('allow_customer_editing_business_name')]
    public ?bool $allowCustomerEditingBusinessName;

    #[Optional('allow_customer_editing_city')]
    public ?bool $allowCustomerEditingCity;

    #[Optional('allow_customer_editing_country')]
    public ?bool $allowCustomerEditingCountry;

    #[Optional('allow_customer_editing_email')]
    public ?bool $allowCustomerEditingEmail;

    #[Optional('allow_customer_editing_name')]
    public ?bool $allowCustomerEditingName;

    #[Optional('allow_customer_editing_state')]
    public ?bool $allowCustomerEditingState;

    #[Optional('allow_customer_editing_street')]
    public ?bool $allowCustomerEditingStreet;

    #[Optional('allow_customer_editing_tax_id')]
    public ?bool $allowCustomerEditingTaxID;

    #[Optional('allow_customer_editing_zipcode')]
    public ?bool $allowCustomerEditingZipcode;

    /**
     * If the customer is allowed to apply discount code, set it to true.
     *
     * If this flag is false, the customer cannot change the discount codes.
     * The discount codes that you give when you create the session still apply.
     *
     * Default is true
     */
    #[Optional('allow_discount_code')]
    public ?bool $allowDiscountCode;

    /**
     * If true, the customer can add or remove addons on a subscription product
     * during checkout.
     *
     * Default is false
     */
    #[Optional('allow_editing_addons')]
    public ?bool $allowEditingAddons;

    /**
     * If phone number is collected from customer, set it to rue.
     *
     * Default is true
     */
    #[Optional('allow_phone_number_collection')]
    public ?bool $allowPhoneNumberCollection;

    /**
     * If the customer is allowed to add tax id, set it to true.
     *
     * Default is true
     */
    #[Optional('allow_tax_id')]
    public ?bool $allowTaxID;

    /**
     * If false, the customer gets no upsell offers after this purchase.
     *
     * The offers come from the live upsell funnel of a product in the cart.
     *
     * Default is true
     */
    #[Optional('allow_upsell')]
    public ?bool $allowUpsell;

    /**
     * Set to true if a new customer object should be created.
     * By default email is used to find an existing customer to attach the session to.
     *
     * Default is false
     */
    #[Optional('always_create_new_customer')]
    public ?bool $alwaysCreateNewCustomer;

    /**
     * If true, redirects the customer immediately after payment completion.
     *
     * Default is false
     */
    #[Optional('redirect_immediately')]
    public ?bool $redirectImmediately;

    /**
     * If true, the customer must give the name on the card to pay by card.
     * Apple Pay and Google Pay also collect the payer name, and the payment
     * stores it as the card holder name. The checkout page enforces this.
     * Other payment methods ignore it.
     *
     * Default is false
     */
    #[Optional('require_cardholder_name')]
    public ?bool $requireCardholderName;

    /**
     * If true, the customer must provide a phone number to complete checkout.
     * Requires `allow_phone_number_collection` to also be true.
     *
     * Default is false
     */
    #[Optional('require_phone_number')]
    public ?bool $requirePhoneNumber;

    /**
     * If true, the customer must give a tax id to check out as a business.
     * A tax id is the GST number in India, or the VAT number in the EU.
     * You must also set `allow_tax_id` to true.
     *
     * On the checkout page, this field does not change checkout for a customer
     * who buys as an individual.
     *
     * A `confirm: true` request skips the checkout page. The request must
     * contain `tax_id`.
     *
     * Default is false
     */
    #[Optional('require_tax_id')]
    public ?bool $requireTaxID;

    /**
     * If true, the checkout page shows a checkbox for each brand of the purchase with policy
     * links. Set the links with `PUT /brands/{id}/policies`. The customer must tick each
     * checkbox before the payment. Dodo records each acceptance with the payment.
     *
     * A minimum of one brand of the checkout must have policy links. You cannot use this flag
     * with `confirm: true`.
     *
     * Default is false
     */
    #[Optional('require_terms_acceptance')]
    public ?bool $requireTermsAcceptance;

    /**
     * If true, the session uses the single-page checkout flow. The page
     * initializes the payment at load time and confirms it in place, with no
     * separate payment page.
     *
     * If false, the session uses the two-page flow.
     *
     * If you do not set it, Dodo Payments selects the flow for the session.
     */
    #[Optional('single_page')]
    public ?bool $singlePage;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        ?bool $allowCurrencySelection = null,
        ?bool $allowCustomerEditingBusinessName = null,
        ?bool $allowCustomerEditingCity = null,
        ?bool $allowCustomerEditingCountry = null,
        ?bool $allowCustomerEditingEmail = null,
        ?bool $allowCustomerEditingName = null,
        ?bool $allowCustomerEditingState = null,
        ?bool $allowCustomerEditingStreet = null,
        ?bool $allowCustomerEditingTaxID = null,
        ?bool $allowCustomerEditingZipcode = null,
        ?bool $allowDiscountCode = null,
        ?bool $allowEditingAddons = null,
        ?bool $allowPhoneNumberCollection = null,
        ?bool $allowTaxID = null,
        ?bool $allowUpsell = null,
        ?bool $alwaysCreateNewCustomer = null,
        ?bool $redirectImmediately = null,
        ?bool $requireCardholderName = null,
        ?bool $requirePhoneNumber = null,
        ?bool $requireTaxID = null,
        ?bool $requireTermsAcceptance = null,
        ?bool $singlePage = null,
    ): self {
        $self = new self;

        null !== $allowCurrencySelection && $self['allowCurrencySelection'] = $allowCurrencySelection;
        null !== $allowCustomerEditingBusinessName && $self['allowCustomerEditingBusinessName'] = $allowCustomerEditingBusinessName;
        null !== $allowCustomerEditingCity && $self['allowCustomerEditingCity'] = $allowCustomerEditingCity;
        null !== $allowCustomerEditingCountry && $self['allowCustomerEditingCountry'] = $allowCustomerEditingCountry;
        null !== $allowCustomerEditingEmail && $self['allowCustomerEditingEmail'] = $allowCustomerEditingEmail;
        null !== $allowCustomerEditingName && $self['allowCustomerEditingName'] = $allowCustomerEditingName;
        null !== $allowCustomerEditingState && $self['allowCustomerEditingState'] = $allowCustomerEditingState;
        null !== $allowCustomerEditingStreet && $self['allowCustomerEditingStreet'] = $allowCustomerEditingStreet;
        null !== $allowCustomerEditingTaxID && $self['allowCustomerEditingTaxID'] = $allowCustomerEditingTaxID;
        null !== $allowCustomerEditingZipcode && $self['allowCustomerEditingZipcode'] = $allowCustomerEditingZipcode;
        null !== $allowDiscountCode && $self['allowDiscountCode'] = $allowDiscountCode;
        null !== $allowEditingAddons && $self['allowEditingAddons'] = $allowEditingAddons;
        null !== $allowPhoneNumberCollection && $self['allowPhoneNumberCollection'] = $allowPhoneNumberCollection;
        null !== $allowTaxID && $self['allowTaxID'] = $allowTaxID;
        null !== $allowUpsell && $self['allowUpsell'] = $allowUpsell;
        null !== $alwaysCreateNewCustomer && $self['alwaysCreateNewCustomer'] = $alwaysCreateNewCustomer;
        null !== $redirectImmediately && $self['redirectImmediately'] = $redirectImmediately;
        null !== $requireCardholderName && $self['requireCardholderName'] = $requireCardholderName;
        null !== $requirePhoneNumber && $self['requirePhoneNumber'] = $requirePhoneNumber;
        null !== $requireTaxID && $self['requireTaxID'] = $requireTaxID;
        null !== $requireTermsAcceptance && $self['requireTermsAcceptance'] = $requireTermsAcceptance;
        null !== $singlePage && $self['singlePage'] = $singlePage;

        return $self;
    }

    /**
     * if customer is allowed to change currency, set it to true.
     *
     * Default is true
     */
    public function withAllowCurrencySelection(
        bool $allowCurrencySelection
    ): self {
        $self = clone $this;
        $self['allowCurrencySelection'] = $allowCurrencySelection;

        return $self;
    }

    /**
     * If true, the customer can supply or edit the business name associated
     * with the tax id during checkout. Works independently of
     * `allow_customer_editing_tax_id` — either flag (or `allow_tax_id`) is
     * sufficient to let the customer override the session's business name.
     * Typically set together with `allow_customer_editing_tax_id`.
     *
     * Default is false
     */
    public function withAllowCustomerEditingBusinessName(
        bool $allowCustomerEditingBusinessName
    ): self {
        $self = clone $this;
        $self['allowCustomerEditingBusinessName'] = $allowCustomerEditingBusinessName;

        return $self;
    }

    public function withAllowCustomerEditingCity(
        bool $allowCustomerEditingCity
    ): self {
        $self = clone $this;
        $self['allowCustomerEditingCity'] = $allowCustomerEditingCity;

        return $self;
    }

    public function withAllowCustomerEditingCountry(
        bool $allowCustomerEditingCountry
    ): self {
        $self = clone $this;
        $self['allowCustomerEditingCountry'] = $allowCustomerEditingCountry;

        return $self;
    }

    public function withAllowCustomerEditingEmail(
        bool $allowCustomerEditingEmail
    ): self {
        $self = clone $this;
        $self['allowCustomerEditingEmail'] = $allowCustomerEditingEmail;

        return $self;
    }

    public function withAllowCustomerEditingName(
        bool $allowCustomerEditingName
    ): self {
        $self = clone $this;
        $self['allowCustomerEditingName'] = $allowCustomerEditingName;

        return $self;
    }

    public function withAllowCustomerEditingState(
        bool $allowCustomerEditingState
    ): self {
        $self = clone $this;
        $self['allowCustomerEditingState'] = $allowCustomerEditingState;

        return $self;
    }

    public function withAllowCustomerEditingStreet(
        bool $allowCustomerEditingStreet
    ): self {
        $self = clone $this;
        $self['allowCustomerEditingStreet'] = $allowCustomerEditingStreet;

        return $self;
    }

    public function withAllowCustomerEditingTaxID(
        bool $allowCustomerEditingTaxID
    ): self {
        $self = clone $this;
        $self['allowCustomerEditingTaxID'] = $allowCustomerEditingTaxID;

        return $self;
    }

    public function withAllowCustomerEditingZipcode(
        bool $allowCustomerEditingZipcode
    ): self {
        $self = clone $this;
        $self['allowCustomerEditingZipcode'] = $allowCustomerEditingZipcode;

        return $self;
    }

    /**
     * If the customer is allowed to apply discount code, set it to true.
     *
     * If this flag is false, the customer cannot change the discount codes.
     * The discount codes that you give when you create the session still apply.
     *
     * Default is true
     */
    public function withAllowDiscountCode(bool $allowDiscountCode): self
    {
        $self = clone $this;
        $self['allowDiscountCode'] = $allowDiscountCode;

        return $self;
    }

    /**
     * If true, the customer can add or remove addons on a subscription product
     * during checkout.
     *
     * Default is false
     */
    public function withAllowEditingAddons(bool $allowEditingAddons): self
    {
        $self = clone $this;
        $self['allowEditingAddons'] = $allowEditingAddons;

        return $self;
    }

    /**
     * If phone number is collected from customer, set it to rue.
     *
     * Default is true
     */
    public function withAllowPhoneNumberCollection(
        bool $allowPhoneNumberCollection
    ): self {
        $self = clone $this;
        $self['allowPhoneNumberCollection'] = $allowPhoneNumberCollection;

        return $self;
    }

    /**
     * If the customer is allowed to add tax id, set it to true.
     *
     * Default is true
     */
    public function withAllowTaxID(bool $allowTaxID): self
    {
        $self = clone $this;
        $self['allowTaxID'] = $allowTaxID;

        return $self;
    }

    /**
     * If false, the customer gets no upsell offers after this purchase.
     *
     * The offers come from the live upsell funnel of a product in the cart.
     *
     * Default is true
     */
    public function withAllowUpsell(bool $allowUpsell): self
    {
        $self = clone $this;
        $self['allowUpsell'] = $allowUpsell;

        return $self;
    }

    /**
     * Set to true if a new customer object should be created.
     * By default email is used to find an existing customer to attach the session to.
     *
     * Default is false
     */
    public function withAlwaysCreateNewCustomer(
        bool $alwaysCreateNewCustomer
    ): self {
        $self = clone $this;
        $self['alwaysCreateNewCustomer'] = $alwaysCreateNewCustomer;

        return $self;
    }

    /**
     * If true, redirects the customer immediately after payment completion.
     *
     * Default is false
     */
    public function withRedirectImmediately(bool $redirectImmediately): self
    {
        $self = clone $this;
        $self['redirectImmediately'] = $redirectImmediately;

        return $self;
    }

    /**
     * If true, the customer must give the name on the card to pay by card.
     * Apple Pay and Google Pay also collect the payer name, and the payment
     * stores it as the card holder name. The checkout page enforces this.
     * Other payment methods ignore it.
     *
     * Default is false
     */
    public function withRequireCardholderName(bool $requireCardholderName): self
    {
        $self = clone $this;
        $self['requireCardholderName'] = $requireCardholderName;

        return $self;
    }

    /**
     * If true, the customer must provide a phone number to complete checkout.
     * Requires `allow_phone_number_collection` to also be true.
     *
     * Default is false
     */
    public function withRequirePhoneNumber(bool $requirePhoneNumber): self
    {
        $self = clone $this;
        $self['requirePhoneNumber'] = $requirePhoneNumber;

        return $self;
    }

    /**
     * If true, the customer must give a tax id to check out as a business.
     * A tax id is the GST number in India, or the VAT number in the EU.
     * You must also set `allow_tax_id` to true.
     *
     * On the checkout page, this field does not change checkout for a customer
     * who buys as an individual.
     *
     * A `confirm: true` request skips the checkout page. The request must
     * contain `tax_id`.
     *
     * Default is false
     */
    public function withRequireTaxID(bool $requireTaxID): self
    {
        $self = clone $this;
        $self['requireTaxID'] = $requireTaxID;

        return $self;
    }

    /**
     * If true, the checkout page shows a checkbox for each brand of the purchase with policy
     * links. Set the links with `PUT /brands/{id}/policies`. The customer must tick each
     * checkbox before the payment. Dodo records each acceptance with the payment.
     *
     * A minimum of one brand of the checkout must have policy links. You cannot use this flag
     * with `confirm: true`.
     *
     * Default is false
     */
    public function withRequireTermsAcceptance(
        bool $requireTermsAcceptance
    ): self {
        $self = clone $this;
        $self['requireTermsAcceptance'] = $requireTermsAcceptance;

        return $self;
    }

    /**
     * If true, the session uses the single-page checkout flow. The page
     * initializes the payment at load time and confirms it in place, with no
     * separate payment page.
     *
     * If false, the session uses the two-page flow.
     *
     * If you do not set it, Dodo Payments selects the flow for the session.
     */
    public function withSinglePage(bool $singlePage): self
    {
        $self = clone $this;
        $self['singlePage'] = $singlePage;

        return $self;
    }
}
