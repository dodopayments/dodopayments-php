<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions;

use Dodopayments\CheckoutSessions\CheckoutSessionCustomization\CheckoutVariant;
use Dodopayments\CheckoutSessions\CheckoutSessionCustomization\GooglePayButtonStyle;
use Dodopayments\CheckoutSessions\CheckoutSessionCustomization\PaymentMethodLayout;
use Dodopayments\CheckoutSessions\CheckoutSessionCustomization\Theme;
use Dodopayments\Core\Attributes\Optional;
use Dodopayments\Core\Concerns\SdkModel;
use Dodopayments\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ThemeConfigShape from \Dodopayments\CheckoutSessions\ThemeConfig
 *
 * @phpstan-type CheckoutSessionCustomizationShape = array{
 *   checkoutVariant?: null|CheckoutVariant|value-of<CheckoutVariant>,
 *   forceLanguage?: string|null,
 *   googlePayButtonStyle?: null|GooglePayButtonStyle|value-of<GooglePayButtonStyle>,
 *   paymentMethodLayout?: null|PaymentMethodLayout|value-of<PaymentMethodLayout>,
 *   showInlineDiscountInput?: bool|null,
 *   showNonExpressPaymentMethods?: bool|null,
 *   showOnDemandTag?: bool|null,
 *   showOrderDetails?: bool|null,
 *   theme?: null|Theme|value-of<Theme>,
 *   themeConfig?: null|ThemeConfig|ThemeConfigShape,
 * }
 */
final class CheckoutSessionCustomization implements BaseModel
{
    /** @use SdkModel<CheckoutSessionCustomizationShape> */
    use SdkModel;

    /**
     * Which checkout the buyer sees. `express` always uses the single-page checkout,
     * whatever the value of `feature_flags.single_page`.
     *
     * Default is `standard`
     *
     * @var value-of<CheckoutVariant>|null $checkoutVariant
     */
    #[Optional('checkout_variant', enum: CheckoutVariant::class)]
    public ?string $checkoutVariant;

    /**
     * Force the checkout interface to render in a specific language (e.g. `en`, `es`).
     */
    #[Optional('force_language', nullable: true)]
    public ?string $forceLanguage;

    /**
     * How the Google Pay button looks in a single-page checkout. `logo_only` hides the saved
     * cards that Google can show on the button. It does not change the payment.
     *
     * Default is `standard`
     *
     * @var value-of<GooglePayButtonStyle>|null $googlePayButtonStyle
     */
    #[Optional('google_pay_button_style', enum: GooglePayButtonStyle::class)]
    public ?string $googlePayButtonStyle;

    /**
     * How a single-page checkout shows the payment methods. Set it only with
     * `feature_flags.single_page: true`. Otherwise, Dodo Payments can ignore it or
     * refuse the request.
     *
     * If you do not set it, Dodo Payments selects the layout.
     *
     * @var value-of<PaymentMethodLayout>|null $paymentMethodLayout
     */
    #[Optional(
        'payment_method_layout',
        enum: PaymentMethodLayout::class,
        nullable: true
    )]
    public ?string $paymentMethodLayout;

    /**
     * Show a discount code field in an inline single-page checkout. Inline checkouts
     * have no order summary, so the field is off unless you enable it here. It has
     * no effect when `feature_flags.allow_discount_code` is false, or outside an
     * inline single-page checkout.
     *
     * Default is false
     */
    #[Optional('show_inline_discount_input')]
    public ?bool $showInlineDiscountInput;

    /**
     * Show the payment methods that are not express (wallet) methods in an express
     * checkout. It has no effect when `checkout_variant` is `standard`.
     *
     * Default is true
     */
    #[Optional('show_non_express_payment_methods')]
    public ?bool $showNonExpressPaymentMethods;

    /**
     * Show on demand tag.
     *
     * This field has no effect, because the checkout does not show the on-demand tag.
     *
     * Default is true
     */
    #[Optional('show_on_demand_tag')]
    public ?bool $showOnDemandTag;

    /**
     * Show order details by default.
     *
     * Default is true
     */
    #[Optional('show_order_details')]
    public ?bool $showOrderDetails;

    /**
     * Theme of the page (determines which mode - light/dark/system - to use).
     *
     * If not provided, uses the business-configured theme from business_themes table.
     *
     * @var value-of<Theme>|null $theme
     */
    #[Optional(enum: Theme::class, nullable: true)]
    public ?string $theme;

    /**
     * Optional custom theme configuration with colors for light and dark modes.
     */
    #[Optional('theme_config', nullable: true)]
    public ?ThemeConfig $themeConfig;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param CheckoutVariant|value-of<CheckoutVariant>|null $checkoutVariant
     * @param GooglePayButtonStyle|value-of<GooglePayButtonStyle>|null $googlePayButtonStyle
     * @param PaymentMethodLayout|value-of<PaymentMethodLayout>|null $paymentMethodLayout
     * @param Theme|value-of<Theme>|null $theme
     * @param ThemeConfig|ThemeConfigShape|null $themeConfig
     */
    public static function with(
        CheckoutVariant|string|null $checkoutVariant = null,
        ?string $forceLanguage = null,
        GooglePayButtonStyle|string|null $googlePayButtonStyle = null,
        PaymentMethodLayout|string|null $paymentMethodLayout = null,
        ?bool $showInlineDiscountInput = null,
        ?bool $showNonExpressPaymentMethods = null,
        ?bool $showOnDemandTag = null,
        ?bool $showOrderDetails = null,
        Theme|string|null $theme = null,
        ThemeConfig|array|null $themeConfig = null,
    ): self {
        $self = new self;

        null !== $checkoutVariant && $self['checkoutVariant'] = $checkoutVariant;
        null !== $forceLanguage && $self['forceLanguage'] = $forceLanguage;
        null !== $googlePayButtonStyle && $self['googlePayButtonStyle'] = $googlePayButtonStyle;
        null !== $paymentMethodLayout && $self['paymentMethodLayout'] = $paymentMethodLayout;
        null !== $showInlineDiscountInput && $self['showInlineDiscountInput'] = $showInlineDiscountInput;
        null !== $showNonExpressPaymentMethods && $self['showNonExpressPaymentMethods'] = $showNonExpressPaymentMethods;
        null !== $showOnDemandTag && $self['showOnDemandTag'] = $showOnDemandTag;
        null !== $showOrderDetails && $self['showOrderDetails'] = $showOrderDetails;
        null !== $theme && $self['theme'] = $theme;
        null !== $themeConfig && $self['themeConfig'] = $themeConfig;

        return $self;
    }

    /**
     * Which checkout the buyer sees. `express` always uses the single-page checkout,
     * whatever the value of `feature_flags.single_page`.
     *
     * Default is `standard`
     *
     * @param CheckoutVariant|value-of<CheckoutVariant> $checkoutVariant
     */
    public function withCheckoutVariant(
        CheckoutVariant|string $checkoutVariant
    ): self {
        $self = clone $this;
        $self['checkoutVariant'] = $checkoutVariant;

        return $self;
    }

    /**
     * Force the checkout interface to render in a specific language (e.g. `en`, `es`).
     */
    public function withForceLanguage(?string $forceLanguage): self
    {
        $self = clone $this;
        $self['forceLanguage'] = $forceLanguage;

        return $self;
    }

    /**
     * How the Google Pay button looks in a single-page checkout. `logo_only` hides the saved
     * cards that Google can show on the button. It does not change the payment.
     *
     * Default is `standard`
     *
     * @param GooglePayButtonStyle|value-of<GooglePayButtonStyle> $googlePayButtonStyle
     */
    public function withGooglePayButtonStyle(
        GooglePayButtonStyle|string $googlePayButtonStyle
    ): self {
        $self = clone $this;
        $self['googlePayButtonStyle'] = $googlePayButtonStyle;

        return $self;
    }

    /**
     * How a single-page checkout shows the payment methods. Set it only with
     * `feature_flags.single_page: true`. Otherwise, Dodo Payments can ignore it or
     * refuse the request.
     *
     * If you do not set it, Dodo Payments selects the layout.
     *
     * @param PaymentMethodLayout|value-of<PaymentMethodLayout>|null $paymentMethodLayout
     */
    public function withPaymentMethodLayout(
        PaymentMethodLayout|string|null $paymentMethodLayout
    ): self {
        $self = clone $this;
        $self['paymentMethodLayout'] = $paymentMethodLayout;

        return $self;
    }

    /**
     * Show a discount code field in an inline single-page checkout. Inline checkouts
     * have no order summary, so the field is off unless you enable it here. It has
     * no effect when `feature_flags.allow_discount_code` is false, or outside an
     * inline single-page checkout.
     *
     * Default is false
     */
    public function withShowInlineDiscountInput(
        bool $showInlineDiscountInput
    ): self {
        $self = clone $this;
        $self['showInlineDiscountInput'] = $showInlineDiscountInput;

        return $self;
    }

    /**
     * Show the payment methods that are not express (wallet) methods in an express
     * checkout. It has no effect when `checkout_variant` is `standard`.
     *
     * Default is true
     */
    public function withShowNonExpressPaymentMethods(
        bool $showNonExpressPaymentMethods
    ): self {
        $self = clone $this;
        $self['showNonExpressPaymentMethods'] = $showNonExpressPaymentMethods;

        return $self;
    }

    /**
     * Show on demand tag.
     *
     * This field has no effect, because the checkout does not show the on-demand tag.
     *
     * Default is true
     */
    public function withShowOnDemandTag(bool $showOnDemandTag): self
    {
        $self = clone $this;
        $self['showOnDemandTag'] = $showOnDemandTag;

        return $self;
    }

    /**
     * Show order details by default.
     *
     * Default is true
     */
    public function withShowOrderDetails(bool $showOrderDetails): self
    {
        $self = clone $this;
        $self['showOrderDetails'] = $showOrderDetails;

        return $self;
    }

    /**
     * Theme of the page (determines which mode - light/dark/system - to use).
     *
     * If not provided, uses the business-configured theme from business_themes table.
     *
     * @param Theme|value-of<Theme>|null $theme
     */
    public function withTheme(Theme|string|null $theme): self
    {
        $self = clone $this;
        $self['theme'] = $theme;

        return $self;
    }

    /**
     * Optional custom theme configuration with colors for light and dark modes.
     *
     * @param ThemeConfig|ThemeConfigShape|null $themeConfig
     */
    public function withThemeConfig(ThemeConfig|array|null $themeConfig): self
    {
        $self = clone $this;
        $self['themeConfig'] = $themeConfig;

        return $self;
    }
}
