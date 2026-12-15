<?php

declare(strict_types=1);

namespace Module\Email\Controller;

use SetCMS\Controller\ControllerViaPSR7;
use SetCMS\UUID;
use Module\Email\Entity\EmailEntity;
use Module\Email\Servant\EmailGetByIdServant;
use Module\Email\Servant\EmailSaveServant;
use Module\Email\View\EmailPrivateUpdateView;
use Module\Email\Mapper\EmailFromRequestMapper;
use Module\User\Entity\UserEntity;
use Module\User\Mapper\UserCurrentFromRequestMapper;
use SetCMS\Request\Mapper\RequestToIdMapper;

class EmailPrivateUpdateController extends ControllerViaPSR7
{

    protected UUID $id;
    protected EmailEntity $entity;
    protected EmailEntity $newEntity;
    protected UserEntity $user;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            RequestToIdMapper::class,
            EmailFromRequestMapper::class,
            UserCurrentFromRequestMapper::class,
            EmailGetByIdServant::class,
            EmailSaveServant::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            EmailPrivateUpdateView::class,
        ];
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof EmailGetByIdServant) {
            $object->id = $this->id;
        }

        if ($object instanceof EmailSaveServant) {
            $entity = $object->entity = $this->entity;
            $entity->subject = $this->newEntity->subject;
            $entity->body = $this->newEntity->body;
            $entity->from = $this->newEntity->from;
            $entity->to = $this->newEntity->to;
        }

        if ($object instanceof EmailPrivateUpdateView) {
            $object->entity = $this->entity;
        }
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof EmailGetByIdServant) {
            $this->entity = $object->entity;
        }

        if ($object instanceof EmailFromRequestMapper) {
            $this->newEntity = $object->entity;
        }

        if ($object instanceof UserCurrentFromRequestMapper) {
            $this->user = $object->user;
        }

        if ($object instanceof RequestToIdMapper) {
            $this->id = $object->id;
        }
    }
}
