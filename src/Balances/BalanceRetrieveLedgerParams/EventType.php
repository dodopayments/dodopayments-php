<?php

declare(strict_types=1);

namespace Dodopayments\Balances\BalanceRetrieveLedgerParams;

/**
 * Filter by Ledger Event Type.
 */
enum EventType: string
{
    case PAYMENT = 'payment';

    case REFUND = 'refund';

    case REFUND_REVERSAL = 'refund_reversal';

    case DISPUTE = 'dispute';

    case DISPUTE_REVERSAL = 'dispute_reversal';

    case TAX = 'tax';

    case TAX_REVERSAL = 'tax_reversal';

    case PAYMENT_FEES = 'payment_fees';

    case REFUND_FEES = 'refund_fees';

    case REFUND_FEES_REVERSAL = 'refund_fees_reversal';

    case DISPUTE_FEES = 'dispute_fees';

    case PAYOUT = 'payout';

    case PAYOUT_FEES = 'payout_fees';

    case PAYOUT_REVERSAL = 'payout_reversal';

    case PAYOUT_FEES_REVERSAL = 'payout_fees_reversal';

    case DODO_CREDITS = 'dodo_credits';

    case ADJUSTMENT = 'adjustment';

    case CURRENCY_CONVERSION = 'currency_conversion';

    case ABANDONED_CART_RECOVERY_FEE = 'abandoned_cart_recovery_fee';

    case DUNNING_FEES = 'dunning_fees';

    case PAYMENT_RETRY_FEE = 'payment_retry_fee';

    case BYOP_FEE = 'byop_fee';

    case ETHOCA_FEES = 'ethoca_fees';

    case ETHOCA_FEES_REVERSAL = 'ethoca_fees_reversal';

    case VISA_RDR_FEE = 'visa_rdr_fee';

    case DISPUTE_FEES_REVERSAL = 'dispute_fees_reversal';

    case DEFLECTION_FEES = 'deflection_fees';

    case DEFLECTION_FEES_REVERSAL = 'deflection_fees_reversal';

    case RESERVE_HOLD = 'reserve_hold';

    case RESERVE_RELEASE = 'reserve_release';

    case MODERATION_FEES = 'moderation_fees';

    case DODO_FIXED_FEE = 'dodo_fixed_fee';

    case INTERCHANGE_FEE = 'interchange_fee';

    case SCHEME_FEE = 'scheme_fee';

    case OPENING_BALANCE = 'opening_balance';

    case FEE_CREDIT = 'fee_credit';

    case CONNECTED_ACCOUNT_TRANSFER = 'connected_account_transfer';

    case CONNECTED_ACCOUNT_TRANSFER_REVERSAL = 'connected_account_transfer_reversal';

    case CONNECTED_ACCOUNT_FEE = 'connected_account_fee';

    case CONNECTED_ACCOUNT_FEE_REVERSAL = 'connected_account_fee_reversal';

    case CONNECTED_ACCOUNT_ONBOARDING_FEE = 'connected_account_onboarding_fee';
}
