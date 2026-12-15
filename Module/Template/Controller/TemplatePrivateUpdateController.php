<?php

declare(strict_types=1);

namespace Module\Template\Controller;

use SetCMS\UUID;
use SetCMS\Controller\ControllerViaPSR7;
use SetCMS\Request\Mapper\RequestToIdMapper;
use Module\Template\Entity\TemplateEntity;
use Module\Template\Servant\TemplateGetByIdServant;
use Module\Template\Servant\TemplateSaveServant;
use Module\Template\View\TemplatePrivateUpdateView;
use Module\Template\Mapper\TemplateFromRequestMapper;

class TemplatePrivateUpdateController extends ControllerViaPSR7
{

    protected UUID $id;
    protected TemplateEntity $entity;
    protected TemplateEntity $newtemplate;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            RequestToIdMapper::class,
            TemplateFromRequestMapper::class,
            TemplateGetByIdServant::class,
            TemplateSaveServant::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            TemplatePrivateUpdateView::class,
        ];
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof TemplateGetByIdServant) {
            $object->id = $this->id;
        }

        if ($object instanceof TemplateSaveServant) {
            $entity = $object->entity = $this->entity;
            $entity->template = $this->newtemplate->template;
            $entity->title = $this->newtemplate->title;
            $entity->slug = $this->newtemplate->slug;
        }

        if ($object instanceof TemplatePrivateUpdateView) {
            $object->entity = $this->entity;
        }
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof TemplateGetByIdServant) {
            $this->entity = $object->entity;
        }

        if ($object instanceof TemplateFromRequestMapper) {
            $this->newtemplate = $object->entity;
        }

        if ($object instanceof RequestToIdMapper) {
            $this->id = $object->id;
        }
    }
}
