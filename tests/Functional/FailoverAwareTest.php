<?php

declare(strict_types=1);

namespace PixelFederation\DoctrineResettableEmBundle\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PixelFederation\DoctrineResettableEmBundle\DBAL\Connection\FailoverAware\FailoverAwareDBALAliveKeeper;
use PixelFederation\DoctrineResettableEmBundle\DependencyInjection\CompilerPass\AliveKeeperPass;
use PixelFederation\DoctrineResettableEmBundle\DependencyInjection\Configuration;
use PixelFederation\DoctrineResettableEmBundle\DependencyInjection\PixelFederationDoctrineResettableEmExtension;
use PixelFederation\DoctrineResettableEmBundle\Tests\Functional\app\FailoverAwareTest\ConnectionMock;

#[CoversClass(PixelFederationDoctrineResettableEmExtension::class)]
#[CoversClass(Configuration::class)]
#[CoversClass(AliveKeeperPass::class)]
#[CoversClass(FailoverAwareDBALAliveKeeper::class)]
final class FailoverAwareTest extends TestCase
{
    public function testFailoverAliveKeeperOnRequestStartIsNotActivatedIfConnectionIsNotOpen(): void
    {
        $client = self::createClient();

        $em = self::getContainer()->get('doctrine.orm.default_entity_manager');
        self::assertInstanceOf(EntityManagerInterface::class, $em);
        $connection = $em->getConnection();
        self::assertInstanceOf(ConnectionMock::class, $connection);

        self::assertFalse($connection->isConnected());
        $client->request('GET', '/dummy'); // this action does nothing with the database
        self::assertFalse($connection->isConnected());
    }

    public function testFailoverAliveKeeperOnRequestStart(): void
    {
        $client = self::createClient();

        $em = self::getContainer()->get('doctrine.orm.default_entity_manager');
        self::assertInstanceOf(EntityManagerInterface::class, $em);
        $connection = $em->getConnection();
        self::assertInstanceOf(ConnectionMock::class, $connection);

        self::assertFalse($connection->isConnected());
        $connection->beginTransaction();
        self::assertTrue($connection->isTransactionActive());
        $client->request('GET', '/dummy'); // this action does nothing with the database
        self::assertTrue($connection->isConnected());
        self::assertSame('SELECT @@global.innodb_read_only;', $connection->getQuery());
        self::assertFalse($connection->isTransactionActive());
    }

    protected static function getTestCase(): string
    {
        return 'FailoverAwareTest';
    }

    #[Override]
    protected function setUp(): void
    {
        self::bootTestKernel();
        self::runCommand('cache:clear', ['--no-warmup' => true]);
        self::runCommand('cache:warmup');
        self::runCommand('doctrine:database:drop', ['--force' => true, '--connection' => 'default']);
        self::runCommand('doctrine:schema:create', ['--em' => 'default']);
    }
}
