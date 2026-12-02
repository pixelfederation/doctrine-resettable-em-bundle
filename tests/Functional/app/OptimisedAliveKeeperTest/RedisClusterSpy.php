<?php

declare(strict_types=1);

namespace PixelFederation\DoctrineResettableEmBundle\Tests\Functional\app\OptimisedAliveKeeperTest;

use Override;
use RedisCluster;
use SensitiveParameter;

/**
 * @final
 */
// phpcs:ignore SlevomatCodingStandard.Classes.RequireAbstractOrFinal.ClassNeitherAbstractNorFinal
class RedisClusterSpy extends RedisCluster
{
    private int $constructorCalls = 0;

    private int $pingCount = 0;

    /**
     * @var array<mixed>
     */
    private array $lastConstructorArguments = [];

    /**
     * The signature mirrors RedisCluster::__construct(), func_get_args() records the passed arguments.
     *
     * @param array<string>|null $seeds
     * @param array<mixed>|null $context
     */
    public function __construct(
        ?string $name,
        ?array $seeds,
        int|float $timeout = 0,
        int|float $readTimeout = 0,
        bool $persistent = false,
        #[SensitiveParameter]
        mixed $auth = null,
        ?array $context = null,
    ) {
        $this->constructorCalls++;
        $this->lastConstructorArguments = func_get_args();
    }

    /**
     * @return array<mixed>
     */
    public function getLastConstructorArguments(): array
    {
        return $this->lastConstructorArguments;
    }

    public function getConstructorCalls(): int
    {
        return $this->constructorCalls;
    }

    /**
     * @param array<mixed>|string $key_or_address
     */
    #[Override]
    // phpcs:ignore Squiz.NamingConventions.ValidVariableName.NotCamelCaps
    public function ping(array|string $key_or_address, ?string $message = null): mixed
    {
        return $this->pingCount++;
    }

    public function getPingCount(): int
    {
        return $this->pingCount;
    }
}
