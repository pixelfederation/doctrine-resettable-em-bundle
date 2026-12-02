<?php

declare(strict_types=1);

namespace PixelFederation\DoctrineResettableEmBundle\Tests\Unit\Redis\Cluster\Connection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use PixelFederation\DoctrineResettableEmBundle\Redis\Cluster\Connection\PingingRedisClusterAliveKeeper;
use Psr\Log\LoggerInterface;
use RedisCluster;

#[CoversClass(PingingRedisClusterAliveKeeper::class)]
final class PingingRedisClusterAliveKeeperTest extends TestCase
{
    public function testKeepAliveWriterWithoutReconnect(): void
    {
        $loggerMock = $this->createStub(LoggerInterface::class);
        $clusterMock = $this->createMock(RedisCluster::class);
        $clusterMock->expects($this->atLeast(1))
            ->method('ping')
            ->with('hello')
            ->willReturn('hello');
        $aliveKeeper = new PingingRedisClusterAliveKeeper(
            ['session', ['localhost:6379'], 2.0, 2.0, false, null],
            $loggerMock,
        );
        $aliveKeeper->keepAlive($clusterMock, 'default');
    }

    public function testKeepAliveWithReconnectOnFailedPing(): void
    {
        $constructorParameters = [
            'session',
            ['localhost:6379'],
            2.0,
            2.0,
            false,
            null,
        ];

        $clusterSpy = new RedisClusterSpy(...$constructorParameters);
        $loggerMock = $this->createMock(LoggerInterface::class);
        $loggerMock->expects($this->atLeast(1))
            ->method('info')
            ->with("Exceptional reconnect for redis cluster connection 'default'");

        $aliveKeeper = new PingingRedisClusterAliveKeeper($constructorParameters, $loggerMock);
        $aliveKeeper->keepAlive($clusterSpy, 'default');

        self::assertTrue($clusterSpy->wasConstructorCalled());
        self::assertSame($constructorParameters, $clusterSpy->getConstructorParametersSecond());
    }
}
