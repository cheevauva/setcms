<?php

declare(strict_types=1);

namespace Module\Email\Servant;

use Module\Email\Entity\EmailEntity;
use Module\Email\DAO\EmailRetrieveManyByCriteriaDAO;
use SetCMS\Entity\Servant\EntityGetByIdServant;

/**
 * @extends EntityGetByIdServant<EmailEntity>
 */
class EmailGetByIdServant extends EntityGetByIdServant
{

    #[\Override]
    protected function manyByCriteria(): EmailRetrieveManyByCriteriaDAO
    {
        return EmailRetrieveManyByCriteriaDAO::new($this);
    }
}

