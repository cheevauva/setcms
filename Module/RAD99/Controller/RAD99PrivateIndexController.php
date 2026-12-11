<?php

declare(strict_types=1);

namespace Module\RAD99\Controller;

use SetCMS\Controller\ControllerViaPSR7;
use Module\RAD99\Mapper\RAD99IndexFromRequestMapper;
use Module\RAD99\DAO\RAD99RetrieveManyByCriteriaDAO;
use Module\RAD99\View\RAD99PrivateIndexView;
use Module\RAD99\Entity\RAD99Entity;

class RAD99PrivateIndexController extends ControllerViaPSR7
{

    /**
     * @var RAD99Entity[]
     */
    protected array $entities = [];
    protected int $limit;
    protected int $offset;
    protected int $page;
    protected int $count;
    protected ?string $field99;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            RAD99IndexFromRequestMapper::class,
            RAD99RetrieveManyByCriteriaDAO::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            RAD99PrivateIndexView::class,
        ];
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof RAD99RetrieveManyByCriteriaDAO) {
            $this->entities = $object->entities;
            $this->count = $object->count;
        }

        if ($object instanceof RAD99IndexFromRequestMapper) {
            $this->limit = $object->limit;
            $this->offset = $object->offset;
            $this->page = $object->page;
            $this->field99 = $object->field99;
        }
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof RAD99PrivateIndexView) {
            $object->entities = $this->entities;
            $object->page = $this->page;
            $object->pages = (int) ceil($this->count / $this->limit);
        }

        if ($object instanceof RAD99RetrieveManyByCriteriaDAO) {
            $object->limit = $this->limit;
            $object->offset = $this->offset;
            $object->field99 = $this->field99;
        }
    }
}
