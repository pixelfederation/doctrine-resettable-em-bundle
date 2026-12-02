<?php

declare(strict_types=1);

namespace PixelFederation\DoctrineResettableEmBundle\Tests\Functional;

use InvalidArgumentException;
use Override;
use PixelFederation\DoctrineResettableEmBundle\Tests\Functional\app\AppKernel;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpKernel\KernelInterface;

abstract class TestCase extends KernelTestCase
{
    abstract protected static function getTestCase(): string;

    #[Override]
    protected static function getKernelClass(): string
    {
        return AppKernel::class;
    }

    /**
     * @param array<string, mixed> $options
     * @throws InvalidArgumentException
     */
    #[Override]
    protected static function createKernel(array $options = []): KernelInterface
    {
        $testCase = $options['test_case'] ?? null;
        if (!is_string($testCase)) {
            throw new InvalidArgumentException('The option "test_case" must be set.');
        }

        $rootConfig = $options['root_config'] ?? 'config.yml';
        if (!is_string($rootConfig)) {
            throw new InvalidArgumentException('The option "root_config" must be a string.');
        }

        // APP_DEBUG comes from phpunit.dist.xml, read the same way as in KernelTestCase::createKernel()
        // phpcs:ignore SlevomatCodingStandard.Variables.DisallowSuperGlobalVariable
        $appDebug = $_ENV['APP_DEBUG'] ?? $_SERVER['APP_DEBUG'] ?? true;
        $debug = $options['debug'] ?? filter_var($appDebug, FILTER_VALIDATE_BOOL);

        return new AppKernel(
            $testCase,
            $rootConfig,
            strtolower($testCase),
            (bool) $debug,
        );
    }

    /**
     * Creates a Client.
     *
     * @param array<string, mixed> $server An array of server parameters
     */
    protected static function createClient(
        array $server = [],
        string $rootConfig = 'configs/config.yaml',
    ): KernelBrowser {
        static::bootTestKernel($rootConfig);

        $client = self::getContainer()->get('test.client');
        if (!$client instanceof KernelBrowser) {
            throw new InvalidArgumentException('The "test.client" service must be a KernelBrowser.');
        }
        $client->setServerParameters($server);

        return $client;
    }

    protected static function bootTestKernel(string $rootConfig = 'configs/config.yaml'): void
    {
        self::bootKernel(['test_case' => static::getTestCase(), 'root_config' => $rootConfig]);
    }
}
