# Doctrine resettable entity manager bundle

This bundle should be used with workloads where Symfony doesn't get initialized on each request, but stays in memory
and the same instance handles multiple requests, one after another (e.g. when using 
[Swoole Bundle](https://github.com/pixelfederation/swoole-bundle)).
Another use case would be message queue consuming (e.g. Symfony messenger), where it is needed
to clear (and possibly reset) the entity manager after processing a message. 

The best feature of this bundle is, that it wraps all configured entity managers 
into a `ResettableEntityManager` instance, which
is able to reset the entity manager when it gets stuck on an exception.
After each request the entity manager gets cleared or reset, if an exception occurred during request handling.

Also, another feature is that on each request start the entity manager connection gets pinged, so the connection
won't get closed after some period of time.

## Installation

`composer require pixelfederation/doctrine-resettable-em-bundle`

## SETUP

```php
// config/bundles.php
return [
    //...
    \PixelFederation\DoctrineResettableEmBundle\PixelFederationDoctrineResettableEmBundle::class => ['all' => true]
    //...
];
```

```yaml
pixel_federation_doctrine_resettable_em:
  exclude_from_processing:
    # these entity managers won't be wrapped by the resettable entity manager:
    entity_managers:
        - readonly
    connections:
        # these dbal connections won't be assigned to the keep alive handler
        dbal:
            - readonly
        # these redis cluster connections won't be assigned to the keep alive handler
        redis_cluster:
            - default
  # default 0 - if set, the connection ping operation will be executed each X seconds 
  # (instead of at the beginning of each request) 
  ping_interval: 10 
  # default false - if set to true, the app will check if there is an active transaction
  # in the processed connection, and it will rollback the transaction
  check_active_transactions: true
  # for reader writer connections, each has to be defined as 'reader' or 'writer' to be able for the symfony
  # app to reconnect after db failover. currently only AWS Aurora is supported.
  failover_connections:  
    default: writer
  # redis clusters which need to be failed over should be registered here
  # it's really important to set default timeouts to a low value, e.g. 2 seconds, so the app won't block for too long
  redis_cluster_connections:
    default: 'RedisCluster' # connection name (can be literally anything) => redis cluster service id
```

If you have `php-fpm` you need only handle RedisCluster on message queue consuming.
So you need to disable Initializers and disable processing for all dbal connections.

```yaml
pixel_federation_doctrine_resettable_em:
  disable_request_initializers: true
  exclude_from_processing:
      connections:
          dbal:
            - default
            - definition
```

To enable ping on entity managers during message queue consuming, you can add `doctrine_ping_connection` middleware: https://symfony.com/doc/current/messenger.html#middleware-for-doctrine

## Development

All tooling runs in Docker (`USER_ID=$(id -u) USER_GROUP_ID=$(id -g) docker compose up -d --build`, so `www-data` in the image
has your UID/GID, or set them in `.env`, see `.env.dist`), always as `www-data`, e.g.
`docker exec -u www-data doctrine-resettable-em-bundle-php85 vendor/bin/grumphp run --testsuite=php8.5`.

`composer.json` must always set `extra.symfony.require` to the **lowest** supported Symfony version (currently `8.1.*`),
so the committed dev setup and QA run against the minimum supported Symfony. Also test newer supported versions,
e.g. `docker exec -u www-data -e SYMFONY_REQUIRE='8.2.*' doctrine-resettable-em-bundle-php85 composer update 'symfony/*' -W`,
then run the QA suite.

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## Migration guides

### Migration from v11 to v12

- rm support for php 8.4, the bundle requires php 8.5
- rm support for symfony 7.4 and 8.0, the bundle requires symfony 8.1 or newer
- add support for php 8.6
- add support for symfony 8.2
- no changes in the bundle configuration or public API

### Migration from v10 to v11

- rm support for php 8.3
- rm support for symfony 7.3
- add support for symfony 7.4 and 8.0
- require doctrine bundle 3.2+ and doctrine orm 3.6+
- `symfony/proxy-manager-bridge` is no longer required, lazy connections are detected via Symfony's `LazyObjectInterface`

### Migration from v9 to v10

- rm support for php 8.2 and symfony lower than 7.3
- change usages of `PixelFederation\DoctrineResettableEmBundle\DependencyInjection\Parameters` and the constants of
  `PixelFederation\DoctrineResettableEmBundle\DependencyInjection\CompilerPass\AliveKeeperPass` to
  `PixelFederation\DoctrineResettableEmBundle\DependencyInjection\PixelFederationDoctrineResettableEmExtension`
- `PixelFederation\DoctrineResettableEmBundle\DBAL\Connection\FailoverAware\ConnectionType` is an enum now

### Migration from v5 to v6

- change all usages of `PixelFederation\DoctrineResettableEmBundle\RequestCycle\InitializerInterface` to
  `PixelFederation\DoctrineResettableEmBundle\RequestCycle\Initializer`
