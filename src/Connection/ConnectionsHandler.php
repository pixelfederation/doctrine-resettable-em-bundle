<?php

declare(strict_types=1);

namespace PixelFederation\DoctrineResettableEmBundle\Connection;

use Override;
use PixelFederation\DoctrineResettableEmBundle\RequestCycle\Initializer;

final readonly class ConnectionsHandler implements Initializer
{
    /**
     * @param array<PlatformAliveKeeper> $aliveKeepers
     */
    public function __construct(
        private array $aliveKeepers,
    ) {
    }

    #[Override]
    public function initialize(): void
    {
        foreach ($this->aliveKeepers as $aliveKeeper) {
            $aliveKeeper->keepAlive();
        }
    }
}
