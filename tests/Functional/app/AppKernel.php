<?php

declare(strict_types=1);

namespace PixelFederation\DoctrineResettableEmBundle\Tests\Functional\app;

use InvalidArgumentException;
use Override;
use RuntimeException;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpKernel\Bundle\BundleInterface;
use Symfony\Component\HttpKernel\Kernel;

final class AppKernel extends Kernel
{
    private readonly string $rootConfig;

    /**
     * @throws InvalidArgumentException
     */
    public function __construct(
        private readonly string $testCase,
        string $rootConfig,
        string $environment,
        bool $debug,
    ) {
        if (!is_dir(__DIR__ . '/' . $testCase)) {
            throw new InvalidArgumentException(sprintf('The test case "%s" does not exist.', $testCase));
        }

        $filesystem = new Filesystem();
        if (!$filesystem->isAbsolutePath($rootConfig)) {
            $rootConfig = __DIR__ . '/' . $testCase . '/' . $rootConfig;
        }
        if (!is_file($rootConfig)) {
            throw new InvalidArgumentException(sprintf('The root config "%s" does not exist.', $rootConfig));
        }
        $this->rootConfig = $rootConfig;

        parent::__construct($environment, $debug);
    }

    #[Override]
    public function getProjectDir(): string
    {
        return __DIR__;
    }

    /**
     * @inheritDoc
     */
    #[Override]
    public function registerBundles(): iterable
    {
        $filename = $this->getRootDir() . '/config/bundles.php';
        if (!is_file($filename)) {
            throw new RuntimeException(sprintf('The bundles file "%s" does not exist.', $filename));
        }

        /** @var array<class-string<BundleInterface>, array<string, bool>> $bundles */
        $bundles = include $filename;
        foreach ($bundles as $class => $environments) {
            if (!(($environments[$this->environment] ?? $environments['all'] ?? false) === true)) {
                continue;
            }

            yield new $class();
        }
    }

    public function getRootDir(): string
    {
        return __DIR__;
    }

    /**
     * Each root config gets its own cache dir, so test cases with several root configs never share a container.
     * tests/bootstrap.php removes tests/var/cache/test before every test run.
     */
    #[Override]
    public function getCacheDir(): string
    {
        return sprintf(
            '%s/var/cache/test/%s/%s/%s',
            dirname(__DIR__, 2),
            $this->testCase,
            pathinfo($this->rootConfig, PATHINFO_FILENAME),
            $this->environment,
        );
    }

    #[Override]
    public function getLogDir(): string
    {
        return dirname(__DIR__, 2) . '/var/log';
    }

    #[Override]
    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        $loader->load($this->rootConfig);
    }

    /**
     * @return array<string, mixed>
     */
    #[Override]
    protected function getKernelParameters(): array
    {
        /** @var array<string, mixed> $parameters */
        $parameters = parent::getKernelParameters();
        $parameters['kernel.test_case'] = $this->testCase;

        return $parameters;
    }
}
