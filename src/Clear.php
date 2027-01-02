<?php

declare(strict_types=1);

namespace Dodopayments;

/**
 * Clears a field in an update. A parameter that is `null` is not sent, and the field keeps its value.
 */
enum Clear
{
    case Field;
}
