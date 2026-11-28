<?php

declare(strict_types=1);

namespace Module\Post\Controller;

use SetCMS\Controller\ControllerViaPSR7;
use SetCMS\UUID;
use Module\Post\Entity\PostEntity;
use Module\Post\DAO\PostGetByIdDAO;
use Module\Post\Servant\PostSaveServant;
use Module\Post\View\PostPrivateUpdateView;
use Module\Post\Mapper\PostFromRequestMapper;
use Module\Post\Exception\PostAlreadyExistsException;
use Module\User\Mapper\UserCurrentFromRequestMapper;
use Module\User\Entity\UserEntity;
use SetCMS\Request\Mapper\RequestToIdMapper;

class PostPrivateUpdateController extends ControllerViaPSR7
{

    protected UUID $id;
    protected PostEntity $entity;
    protected PostEntity $newEntity;
    protected UserEntity $user;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            UserCurrentFromRequestMapper::class,
            RequestToIdMapper::class,
            PostGetByIdDAO::class,
            PostFromRequestMapper::class,
            PostSaveServant::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            PostPrivateUpdateView::class,
        ];
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof PostGetByIdDAO) {
            $object->id = $this->id;
        }

        if ($object instanceof PostSaveServant) {
            $object->entity = $this->entity;
            $object->entity->slug = $this->newEntity->slug;
            $object->entity->title = $this->newEntity->title;
            $object->entity->message = $this->newEntity->message;
            $object->entity->modifiedBy = $this->user->id;
            $object->entity->dateModified = new \DateTimeImmutable;
        }

        if ($object instanceof PostPrivateUpdateView) {
            $object->entity = $this->entity;
        }
    }

    #[\Override]
    protected function catch(\Throwable $object): void
    {
        parent::catch($object);

        if ($object instanceof PostAlreadyExistsException) {
            $this->messages[$object] = 'entity.slug';
        }
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof PostFromRequestMapper) {
            $this->newEntity = $object->entity;
        }

        if ($object instanceof UserCurrentFromRequestMapper) {
            $this->user = $object->user;
        }

        if ($object instanceof RequestToIdMapper) {
            $this->id = $object->id;
        }

        if ($object instanceof PostGetByIdDAO) {
            $this->entity = $object->entity;
        }
    }
}
