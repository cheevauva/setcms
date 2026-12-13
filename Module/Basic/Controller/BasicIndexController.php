<?php

declare(strict_types=1);

namespace Module\Basic\Controller;

use SetCMS\Controller\ControllerViaPSR7;
use SetCMS\Request\Mapper\RequestToIndexMapper;
use Module\Basic\DAO\BasicEntityRetrieveByCriteriaDAO;
use Module\Basic\View\BasicPrivateIndexView;

class BasicIndexController extends ControllerViaPSR7
{

    /**
     * @var RAD99Entity[]
     */
    protected array $entities = [];
    protected int $limit;
    protected int $offset;
    protected int $page;
    protected int $count;

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof BasicEntityRetrieveByCriteriaDAO) {
            $this->entities = $object->entities;
            $this->count = $object->count;
        }

        if ($object instanceof RequestToIndexMapper) {
            $this->limit = $object->limit;
            $this->offset = $object->offset;
            $this->page = $object->page;
        }
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof BasicPrivateIndexView) {
            $object->entities = $this->entities;
            $object->page = $this->page;
            $object->pages = (int) ceil($this->count / $this->limit);
        }

        if ($object instanceof BasicEntityRetrieveByCriteriaDAO) {
            $object->limit = $this->limit;
            $object->offset = $this->offset;
        }
    }
}
