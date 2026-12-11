<?php

declare(strict_types=1);

namespace SetCMS\Entity\DAO;

use SetCMS\UUID;
use SetCMS\Database\DatabaseQueryBuilder;
use SetCMS\Database\Database;
use SetCMS\Entity\Entity;
use SetCMS\Entity\Exception\EntitiesNotFoundException;
use SetCMS\Entity\Exception\EntityExpectOneButReceivedTooMuchException;
use SetCMS\Entity\Exception\EntityNotFoundException;

/**
 * @template T of Entity
 */
abstract class EntityRetrieveByCriteriaDAO extends \UUA\DAO
{

    use \UUA\Traits\WrappingTrait;

    public ?int $limit = null;
    public int $offset = 0;
    public UUID $id;
    public bool $sortIdAsc;
    public int $count {
        get => $this->createQbCount()->fetchOne();
    }

    /**
     * @var array<string, mixed>
     */
    protected array $criteria = [];

    /**
     * @var T[]
     */
    public array $entities;

    /**
     * @var T
     */
    public Entity $entity {
        get => $this->entities[0] ?? throw $this->entityNotFoundException();
    }

    /**
     * @var T|null
     */
    public ?Entity $entityOrNull {
        get => $this->entities[0] ?? null;
    }

    /**
     * @var T
     */
    public Entity $entityOne {
        get => count($this->entities) > 1 ? throw $this->entityExpectOneButReceivedTooMuchException() : ($this->entities[0] ?? throw $this->entityNotFoundException());
    }

    /**
     * @var T|null
     */
    public ?Entity $entityOneOrNull {
        get => count($this->entities) > 1 ? throw $this->entityExpectOneButReceivedTooMuchException() : $this->entities[0] ?? null;
    }

    /**
     * @var T[]
     */
    public array $entitiesNotEmpty {
        get => empty($this->entities) ? throw $this->entitiesNotFoundException() : $this->entities;
    }

    protected function entitiesNotFoundException(): \Throwable
    {
        return new EntitiesNotFoundException;
    }

    protected function entityExpectOneButReceivedTooMuchException(): EntityExpectOneButReceivedTooMuchException
    {
        return new EntityExpectOneButReceivedTooMuchException;
    }

    protected function entityNotFoundException(): EntityNotFoundException
    {
        return new EntityNotFoundException(sprintf('Запись не найдена (%s)', $this->table()));
    }

    #[\Override]
    protected function run(): void
    {
        $this->entities = array_map($this->rowToEntity(...), $this->rows());
    }

    /**
     * @return array<int,array<string, mixed>>
     */
    protected function rows(): array
    {
        return $this->createQb()->fetchAllAssociative();
    }

    /**
     * @param array<string, mixed> $row
     * @return T
     */
    abstract protected function rowToEntity(array $row): Entity;

    abstract protected function table(): string;

    abstract protected function db(): Database;

    protected function createQbCount(): DatabaseQueryBuilder
    {
        $qb = $this->createQb();
        $qb->select('COUNT(*)');
        $qb->resetGroupBy();
        $qb->resetOrderBy();
        $qb->setFirstResult(0);
        
        return $qb;
    }
    
    protected function createQb(): DatabaseQueryBuilder
    {
        $qb = $this->db()->createQueryBuilder();
        $qb->select('t.*');
        $qb->from($this->table(), 't');
        $qb->setMaxResults($this->limit);
        $qb->setFirstResult($this->offset);

        if (isset($this->id)) {
            $qb->andWhere('id = :id');
            $qb->setParameter('id', $this->id->uuid);
        }

        if (isset($this->sortIdAsc)) {
            $qb->addOrderBy('id', $this->sortIdAsc ? 'ASC' : 'DESC');
        }

        return $qb;
    }
}
