<?php

declare(strict_types=1);

namespace Module\RAD99\DAO;

use Module\RAD99\DAO\RAD99RetrieveManyByCriteriaDAO;
use Module\RAD99\Entity\RAD99Entity;

class RAD99GetByIdDAO extends \UUA\DAO
{

    use \SetCMS\Traits\TraitsCallWithUUID;

    public protected(set) RAD99Entity $entity;

    #[\Override]
    protected function run(): void
    {
        $getOne = RAD99RetrieveManyByCriteriaDAO::new($this);
        $getOne->id = $this->id;
        $getOne->deleted = false;
        $getOne->serve();

        $this->entity = $getOne->entityOne;
    }
}
