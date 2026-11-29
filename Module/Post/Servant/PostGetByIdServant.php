<?php

declare(strict_types=1);

namespace Module\Post\Servant;

use Module\Post\Entity\PostEntity;
use Module\Post\DAO\PostRetrieveManyByCriteriaDAO;
use Module\Basic\Servant\BasicEntityGetByIdServant;

/**
 * @extends BasicEntityGetByIdServant<PostEntity>
 */
class PostGetByIdServant extends BasicEntityGetByIdServant
{

    #[\Override]
    protected function manyByCriteria(): PostRetrieveManyByCriteriaDAO
    {
        return PostRetrieveManyByCriteriaDAO::new($this);
    }
}

