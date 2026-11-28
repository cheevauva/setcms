<?php

declare(strict_types=1);

namespace Module\User\Controller;

use SetCMS\UUID;
use Module\User\DAO\UserRetrieveManyByCriteriaDAO;
use Module\User\Servant\UserGetByIdServant;
use Module\User\Servant\UserSaveServant;
use Module\User\Entity\UserEntity;
use Module\User\View\UserPrivateUpdateView;
use Module\User\Mapper\UserFromRequestMapper;
use SetCMS\Request\Mapper\RequestToIdMapper;

class UserPrivateUpdateController extends UserPrivateController
{

    public UUID $id;
    protected UserEntity $entity;
    protected UserEntity $newEntity;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            RequestToIdMapper::class,
            UserFromRequestMapper::class,
            UserGetByIdServant::class,
            UserSaveServant::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            UserPrivateUpdateView::class,
        ];
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof UserGetByIdServant) {
            $object->id = $this->id;
        }

        if ($object instanceof UserPrivateUpdateView) {
            $object->entity = $this->entity;
        }

        if ($object instanceof UserSaveServant) {
            $user = $object->entity = $this->entity;
            $user->role = $this->newEntity->role;
        }
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof RequestToIdMapper) {
            $this->id = $object->id;
        }

        if ($object instanceof UserGetByIdServant) {
            $this->entity = $object->entity;
        }

        if ($object instanceof UserFromRequestMapper) {
            $this->newEntity = $object->user;
        }
    }
}
