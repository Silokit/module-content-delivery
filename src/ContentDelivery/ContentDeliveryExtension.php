<?php

declare(strict_types=1);

namespace SiloKit\ContentDelivery;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the content-delivery module: `$kit->extension('content-delivery')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class ContentDeliveryExtension implements Extension
{
    public static function name(): string
    {
        return 'content-delivery';
    }
}
