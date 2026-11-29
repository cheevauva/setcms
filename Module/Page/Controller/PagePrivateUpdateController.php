<?php

declare(strict_types=1);

namespace Module\Page\Controller;

use SetCMS\Controller\ControllerViaPSR7;
use SetCMS\UUID;
use Module\Page\Entity\PageEntity;
use Module\Page\Servant\PageGetByIdServant;
use Module\Page\Servant\PageSaveServant;
use Module\Page\View\PagePrivateUpdateView;
use Module\Page\Mapper\PageFromRequestMapper;
use Module\Page\Exception\PageAlreadyExistsBySlugException;
use SetCMS\Request\Mapper\RequestToIdMapper;
use Module\User\Mapper\UserCurrentFromRequestMapper;
use Module\User\Entity\UserEntity;

class PagePrivateUpdateController extends ControllerViaPSR7
{

    public UUID $id;
    public PageEntity $entity;
    public PageEntity $newEntity;
    public UserEntity $user;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            RequestToIdMapper::class,
            PageFromRequestMapper::class,
            UserCurrentFromRequestMapper::class,
            PageGetByIdServant::class,
            PageSaveServant::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            PagePrivateUpdateView::class,
        ];
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof PageGetByIdServant) {
            $object->id = $this->id;
        }

        if ($object instanceof PageSaveServant) {
            $entity = $object->entity = $this->entity;
            $entity->slug = $this->newEntity->slug;
            $entity->title = $this->newEntity->title;
            $entity->content = $this->newEntity->content;
            $entity->modifiedBy = $this->user->id;
            $entity->dateModified = new \DateTimeImmutable;
        }

        if ($object instanceof PagePrivateUpdateView) {
            $object->entity = $this->entity;
        }
    }

    #[\Override]
    protected function catch(\Throwable $object): void
    {
        parent::catch($object);

        if ($object instanceof PageAlreadyExistsBySlugException) {
            $this->messages[$object] = 'entity.slug';
        }
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof PageGetByIdServant) {
            $this->entity = $object->entity;
        }

        if ($object instanceof PageFromRequestMapper) {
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
