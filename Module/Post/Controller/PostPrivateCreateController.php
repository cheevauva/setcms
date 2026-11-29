<?php

declare(strict_types=1);

namespace Module\Post\Controller;

use SetCMS\Controller\ControllerViaPSR7;
use Module\Post\Entity\PostEntity;
use Module\Post\Servant\PostSaveServant;
use Module\Post\View\PostPrivateCreateView;
use Module\Post\Mapper\PostFromRequestMapper;
use Module\User\Entity\UserEntity;
use Module\User\Mapper\UserCurrentFromRequestMapper;
use Module\Post\Exception\PostAlreadyExistsBySlugException;

class PostPrivateCreateController extends ControllerViaPSR7
{

    protected PostEntity $entity;
    protected UserEntity $user;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            UserCurrentFromRequestMapper::class,
            PostFromRequestMapper::class,
            PostSaveServant::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            PostPrivateCreateView::class,
        ];
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof PostSaveServant) {
            $object->entity = $this->entity;
            $object->entity->createdBy = $this->user->id;
            $object->entity->modifiedBy = $this->user->id;
        }

        if ($object instanceof PostPrivateCreateView) {
            $object->entity = $this->entity;
        }
    }

    #[\Override]
    protected function catch(\Throwable $object): void
    {
        parent::catch($object);

        if ($object instanceof PostAlreadyExistsBySlugException) {
            $this->messages[$object] = 'entity.slug';
        }
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof UserCurrentFromRequestMapper) {
            $this->user = $object->user;
        }

        if ($object instanceof PostFromRequestMapper) {
            $this->entity = $object->entity;
        }
    }
}
