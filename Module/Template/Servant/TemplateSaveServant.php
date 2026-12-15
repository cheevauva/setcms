<?php

declare(strict_types=1);

namespace Module\Template\Servant;

use Module\Template\Entity\TemplateEntity;
use Module\Template\DAO\TemplateHasByIdDAO;
use Module\Template\DAO\TemplateUpdateDAO;
use Module\Template\DAO\TemplateCreateDAO;

class TemplateSaveServant extends \UUA\Servant
{

    use \SetCMS\Entity\Traits\EntityCallTrait;

    #[\Override]
    protected function run(): void
    {
        $entity = TemplateEntity::as($this->entity);

        if (TemplateHasByIdDAO::call($this, $entity->id)->isExists) {
            TemplateUpdateDAO::call($this, $entity);
        } else {
            TemplateCreateDAO::call($this, $entity);
        }
    }
}
