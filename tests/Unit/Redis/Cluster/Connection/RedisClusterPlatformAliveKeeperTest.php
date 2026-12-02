<?php

declare(strict_types=1);

namespace PixelFederation\DoctrineResettableEmBundle\Tests\Unit\Redis\Cluster\Connection;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use PixelFederation\DoctrineResettableEmBundle\Redis\Cluster\Connection\RedisClusterAliveKeeper;
use PixelFederation\DoctrineResettableEmBundle\Redis\Cluster\Connection\RedisClusterPlatformAliveKeeper;
use RedisCluster;

#[CoversClass(RedisClusterPlatformAliveKeeper::class)]
final class RedisClusterPlatformAliveKeeperTest extends TestCase
{
    public function testKeepAlive(): void
    {
        $cName1 = 'default';
        $cMock1 = $this->createStub(RedisCluster::class);
        $cName2 = 'other';
        $cMock2 = $this->createStub(RedisCluster::class);

        $keeper1 = $this->createMock(RedisClusterAliveKeeper::class);
        $keeper1->expects($this->once())
            ->method('keepAlive')
            ->with($cMock1, $cName1);
        $keeper2 = $this->createMock(RedisClusterAliveKeeper::class);
        $keeper2->expects($this->once())
            ->method('keepAlive')
            ->with($cMock2, $cName2);

        $platformKeeper = new RedisClusterPlatformAliveKeeper(
            [
                $cName1 => $cMock1,
                $cName2 => $cMock2,
            ],
            [
                $cName1 => $keeper1,
                $cName2 => $keeper2,
            ],
        );
        $platformKeeper->keepAlive();
    }
}
