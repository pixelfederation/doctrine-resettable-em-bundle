# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).
Upgrade instructions for major versions are in the [migration guides](README.md#migration-guides).

## [Unreleased]

## [12.0.0] - 2026-12-02

See the [migration guide from v11 to v12](README.md#migration-from-v11-to-v12).

### Added

- Support for PHP 8.6.
- Support for Symfony 8.2.
- `extra.symfony.require` in `composer.json`, set to the lowest supported Symfony version (`8.1.*`).

### Changed

- phpcs now uses the PHP 8.5 ruleset of `pixelfederation/coding-standards` and also checks `config/` and `tests/`.
- Updated `pixelfederation/coding-standards` to 6.4 and Psalm to 7.24.
- `ConnectionsHandler`, `Initializers`, `FailoverAwareDBALAliveKeeper`, `PassiveIgnoringDBALAliveKeeper`,
  `TransactionDiscardingDBALAliveKeeper`, `PassiveIgnoringRedisClusterAliveKeeper` and `PingingRedisClusterAliveKeeper`
  are now `readonly` classes.
- Reworked GrumPHP configuration (`grumphp.yml` renamed to `grumphp.yaml`):
  - tasks run in priority waves (lint → static analysis → tests),
  - the git hooks run through `bin/grumphp_hooks/exec` (`docker compose exec`) and stop after the first failing wave,
  - the commit-msg hook enforces Conventional Commits,
  - PHPStan and the phpparser checks now also cover `tests/`.
- Reworked PHPUnit (`phpunit.xml` renamed to `phpunit.dist.xml`), phpcs (`phpcs.dist.xml`), php-cs-fixer
  (`.php-cs-fixer.dist.php`), PHPStan (`phpstan.dist.neon`), Psalm (`psalm.dist.xml`), `.gitignore` and `.gitattributes`
  configuration. The dist archive now contains only `src/`, `config/`, `composer.json`, `LICENSE`, `README.md` and
  `CHANGELOG.md`. PHPUnit now fails on deprecations and requires `#[CoversClass]` on every test.
- The functional test kernel runs with `APP_DEBUG=0` and keeps its cache in `tests/var/cache/test`, which
  `tests/bootstrap.php` removes before every test run.
- The CI workflow runs on PHP 8.5 and 8.6 against Symfony 8.1 and 8.2.
- The `www-data` user in the development Docker image has the host user's UID/GID (`USER_ID`/`USER_GROUP_ID` build args,
  detected by the git hooks, default 1000) and owns its home directory.
- The development Docker image installs phpredis with a pinned PIE instead of pecl and no longer installs Xdebug.

### Removed

- Support for PHP 8.4, the bundle now requires PHP 8.5.
- Support for Symfony 7.4 and 8.0, the bundle now requires Symfony 8.1 or newer.
- The `php84` development container (replaced by `php86`).
- Unused `.allowed-licenses` and `.gitconfig` files.

## [11.1.1] - 2026-11-04

### Fixed

- `TransactionDiscardingDBALAliveKeeper` rolls back all transaction nesting levels instead of only the innermost one.
- `TransactionDiscardingDBALAliveKeeper` closes the connection when it still believes it is in a transaction after
  discarding it (e.g. MySQL dropped all savepoints on a deadlock and DBAL leaked its nesting level), so the next request
  starts a real transaction instead of autocommitting under a phantom one; the rollback-only mark is cleared afterwards,
  also with auto-commit turned off.
- Connections with auto-commit turned off are not closed after a clean discard.

## [11.1.0] - 2026-08-03

### Added

- Support for Symfony 8.1.

### Changed

- Upgraded the test suite to PHPUnit 13 and made the functional test infrastructure compatible with Symfony 7.4
  through 8.1.
- Upgraded and extended the CI and code-quality tooling.

## [11.0.0] - 2026-01-14

### Added

- Support for Symfony 7.4 and 8.0.

### Changed

- The bundle requires PHP 8.4 or newer.
- The bundle requires Doctrine Bundle 3.2 or newer and Doctrine ORM 3.6 or newer.
- Symfony's `LazyObjectInterface` replaces ProxyManager's `VirtualProxyInterface` when detecting uninitialized lazy
  DBAL and Redis connections.
- Updated `ResettableEntityManager` method signatures for Doctrine ORM 3.6.

### Removed

- Support for PHP 8.3.
- Support for Symfony 7.3.
- The `symfony/proxy-manager-bridge` dependency.

## [10.0.0] - 2025-12-02

### Added

- Support for PHP 8.4 and 8.5.
- Support for Symfony 7.3.
- `disable_request_initializers` option to disable the request initializers.

### Changed

- Constants of `PixelFederation\DoctrineResettableEmBundle\DependencyInjection\Parameters` and
  `PixelFederation\DoctrineResettableEmBundle\DependencyInjection\CompilerPass\AliveKeeperPass` moved to
  `PixelFederation\DoctrineResettableEmBundle\DependencyInjection\PixelFederationDoctrineResettableEmExtension`.
- `PixelFederation\DoctrineResettableEmBundle\DBAL\Connection\FailoverAware\ConnectionType` changed from a value object
  to an enum.

### Removed

- Support for PHP 8.2.
- Support for Symfony 6.4, 7.0, 7.1 and 7.2.
- `PixelFederation\DoctrineResettableEmBundle\DependencyInjection\Parameters`.

## [6.0.0] - 2021-11-04

### Changed

- `PixelFederation\DoctrineResettableEmBundle\RequestCycle\InitializerInterface` was renamed to
  `PixelFederation\DoctrineResettableEmBundle\RequestCycle\Initializer`, change all its usages.

[Unreleased]: https://github.com/pixelfederation/doctrine-resettable-em-bundle/compare/12.0.0...HEAD
[12.0.0]: https://github.com/pixelfederation/doctrine-resettable-em-bundle/compare/11.1.1...12.0.0
[11.1.1]: https://github.com/pixelfederation/doctrine-resettable-em-bundle/compare/11.1.0...11.1.1
[11.1.0]: https://github.com/pixelfederation/doctrine-resettable-em-bundle/compare/11.0.0...11.1.0
[11.0.0]: https://github.com/pixelfederation/doctrine-resettable-em-bundle/compare/10.0.0...11.0.0
[10.0.0]: https://github.com/pixelfederation/doctrine-resettable-em-bundle/compare/9.0.0...10.0.0
[6.0.0]: https://github.com/pixelfederation/doctrine-resettable-em-bundle/compare/5.1.0...6.0.0
