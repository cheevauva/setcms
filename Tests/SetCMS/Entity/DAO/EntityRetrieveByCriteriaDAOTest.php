<?php

declare(strict_types=1);

namespace Tests\SetCMS\Entity\DAO;

use Psr\Container\ContainerInterface;
use SetCMS\UUID;
use SetCMS\Entity\Entity;
use SetCMS\Database\DatabaseQueryBuilder;
use SetCMS\Entity\DAO\EntityRetrieveByCriteriaDAO;
use SetCMS\Entity\Exception\EntityExpectOneButReceivedTooMuchException;
use SetCMS\Entity\Exception\EntityNotFoundException;
use SetCMS\Entity\Exception\EntitiesNotFoundException;

class EntityRetrieveByCriteriaDAOTest extends \Tests\TestEasyWithQb
{

    /**
     * @var Entity[]
     */
    public static array $entities;

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        self::$entities = [];
    }

    #[\Override]
    public function testMain(): void
    {
        $unit = EntityRetrieveByCriteriaDAO::new(self::$container);
        $unit->limit = 10;
        $unit->offset = 10;
        $unit->id = new UUID('774f3d03-8f46-4247-8489-1f9100fcba06');
        $unit->sortIdAsc = true;
        $unit->serve();

        self::assertEquals('SELECT t.* FROM table t WHERE id = :id ORDER BY id ASC LIMIT 10 OFFSET 10', self::$qb?->getSQL());
        self::assertEquals([
            'id' => '774f3d03-8f46-4247-8489-1f9100fcba06',
        ], self::$qb?->getParameters());
    }

    public function testEntityRetrieveByCriteriaDAOWithEntities(): void
    {
        self::$entities = [
            new Entity,
            new Entity,
        ];

        $unit = EntityRetrieveByCriteriaDAO::new(self::$container);
        $unit->serve();

        self::assertNotEmpty($unit->entities);
        self::assertCount(2, $unit->entities);
        self::assertInstanceOf(Entity::class, $unit->entities[0]);
        self::assertInstanceOf(Entity::class, $unit->entities[1]);
        self::assertEquals($unit->entities, $unit->entitiesNotEmpty);
    }

    public function testEntityRetrieveByCriteriaDAOWithoutEntities(): void
    {
        self::$entities = [];

        $unit = EntityRetrieveByCriteriaDAO::new(self::$container);
        $unit->serve();

        self::assertEmpty($unit->entities);
        self::assertEmpty($unit->entityOrNull);
        self::assertEmpty($unit->entityOneOrNull);
    }

    public function testEntityRetrieveByCriteriaDAOWithOneEntity(): void
    {
        self::$entities = [
            new Entity,
        ];

        $unit = EntityRetrieveByCriteriaDAO::new(self::$container);
        $unit->serve();

        self::assertCount(1, $unit->entities);
        self::assertCount(1, $unit->entitiesNotEmpty);
        self::assertNotEmpty($unit->entity);
        self::assertNotEmpty($unit->entityOrNull);
        self::assertNotEmpty($unit->entityOne);
        self::assertNotEmpty($unit->entityOneOrNull);
    }

    public function testExpectOneButReceivedTooMuch(): void
    {
        $this->expectException(EntityExpectOneButReceivedTooMuchException::class);

        self::$entities = [
            new Entity,
            new Entity,
        ];

        $findOne = EntityRetrieveByCriteriaDAO::new(self::$container);
        $findOne->serve();

        $entity = $findOne->entityOne;
    }

    public function testExpectOneButNotFound(): void
    {
        $this->expectException(EntityNotFoundException::class);

        $getOne = EntityRetrieveByCriteriaDAO::new(self::$container);
        $getOne->serve();

        $entity = $getOne->entityOne;
    }

    public function testExpectOneOrMoreButNotFound(): void
    {
        $this->expectException(EntityNotFoundException::class);

        $getOne = EntityRetrieveByCriteriaDAO::new(self::$container);
        $getOne->serve();

        $entity = $getOne->entity;
    }

    public function testExpectManyButNotFound(): void
    {
        $this->expectException(EntitiesNotFoundException::class);

        $getMany = EntityRetrieveByCriteriaDAO::new(self::$container);
        $getMany->serve();

        $entities = $getMany->entitiesNotEmpty;
    }

    #[\Override]
    protected function mocks(ContainerInterface $c): array
    {
        return [
            EntityRetrieveByCriteriaDAO::class => fn() => new class($c) extends EntityRetrieveByCriteriaDAO {

                use \Tests\TestDatabaseConnectionTrait;

                #[\Override]
                protected function rowToEntity(array $row): Entity
                {
                    return new Entity;
                }

                #[\Override]
                protected function table(): string
                {
                    return 'table';
                }

                #[\Override]
                protected function createQb(): DatabaseQueryBuilder
                {
                    EntityRetrieveByCriteriaDAOTest::$qb = parent::createQb();

                    return $this->db()->createQueryBuilder()->select('1');
                }

                #[\Override]
                public function serve(): void
                {
                    parent::serve();

                    $this->entities = EntityRetrieveByCriteriaDAOTest::$entities;
                }
            },
        ];
    }
}
