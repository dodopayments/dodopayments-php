<?php

declare(strict_types=1);

namespace Dodopayments\Entitlements\IntegrationConfigResponse\DigitalFilesConfig\DigitalFiles\File;

/**
 * The type of the file. Use it to select the route that reads the file.
 */
enum Source: string
{
    case LEGACY = 'legacy';

    case DIGITAL = 'digital';
}
