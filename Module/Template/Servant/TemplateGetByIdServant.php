<?php

declare(strict_types=1);

namespace Module\Template\Servant;

use SetCMS\Entity\Servant\EntityGetByIdServant;
use Module\Template\DAO\TemplateRetrieveManyByCriteriaDAO;
use Module\Template\Entity\TemplateEntity;

/**
 * @extends EntityGetByIdServant<TemplateEntity>
 */
class TemplateGetByIdServant extends EntityGetByIdServant
{

    #[\Override]
    protected function manyByCriteria(): TemplateRetrieveManyByCriteriaDAO
    {
        return TemplateRetrieveManyByCriteriaDAO::new($this);
    }
}
