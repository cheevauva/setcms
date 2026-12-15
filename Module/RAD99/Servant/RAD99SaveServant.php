<?php

declare(strict_types=1);

namespace Module\RAD99\Servant;

use Module\RAD99\Entity\RAD99Entity;
use Module\RAD99\DAO\RAD99HasByIdDAO;
use Module\RAD99\DAO\RAD99UpdateDAO;
use Module\RAD99\DAO\RAD99CreateDAO;

class RAD99SaveServant extends \UUA\Servant
{

    use \SetCMS\Entity\Traits\EntityCallTrait;

    #[\Override]
    protected function run(): void
    {
        $entity = RAD99Entity::as($this->entity);

        if (RAD99HasByIdDAO::call($this, $entity->id)->isExists) {
            RAD99UpdateDAO::call($this, $entity);
        } else {
            RAD99CreateDAO::call($this, $entity);
        }
    }
}
