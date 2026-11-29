<?php

declare(strict_types=1);

namespace Module\Email\Controller;

use SetCMS\Controller\ControllerViaPSR7;
use Module\Email\Entity\EmailEntity;
use Module\Email\Servant\EmailSaveServant;
use Module\Email\View\EmailPrivateCreateView;
use Module\Email\Mapper\EmailFromRequestMapper;
use Module\User\Mapper\UserCurrentFromRequestMapper;

class EmailPrivateCreateController extends ControllerViaPSR7
{

    protected EmailEntity $entity;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            EmailFromRequestMapper::class,
            UserCurrentFromRequestMapper::class,
            EmailSaveServant::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            EmailPrivateCreateView::class,
        ];
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof EmailSaveServant) {
            $object->entity = $this->entity;
        }

        if ($object instanceof EmailPrivateCreateView) {
            $object->entity = $this->entity;
        }
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof EmailFromRequestMapper) {
            $this->entity = $object->entity;
        }
    }
}
