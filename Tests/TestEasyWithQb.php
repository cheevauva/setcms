<?php

declare(strict_types=1);

namespace Tests;

use Doctrine\DBAL\Query\QueryBuilder;

abstract class TestEasyWithQb extends TestEasy
{

    public static ?QueryBuilder $qb;

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        self::$qb = null;
    }

    abstract public function testMain(): void;
}
