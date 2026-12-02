<?php

declare(strict_types=1);

namespace PixelFederation\DoctrineResettableEmBundle\Tests\Functional\app\HttpRequestLifecycleTest;

use Doctrine\DBAL\Cache\QueryCacheProfile;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Result;

final class ConnectionMock extends Connection
{
    private ?string $query = null;

    /**
     * @inheritDoc
     */
    public function executeQuery(
        string $sql,
        array $params = [],
        $types = [],
        ?QueryCacheProfile $qcp = null,
    ): Result {
        $this->query = $sql;

        return new class extends Result {
            public function __construct()
            {
            }

            public function fetchOne(): string
            {
                return '1';
            }

            /**
             * @return list<int>
             */
            public function fetchNumeric(): array
            {
                return [1];
            }
        };
    }

    public function getQuery(): ?string
    {
        return $this->query;
    }
}
