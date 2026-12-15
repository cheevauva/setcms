<?php

declare(strict_types=1);

namespace Module\Page\Controller;

use SetCMS\Controller\ControllerViaPSR7;
use Module\Page\Entity\PageEntity;
use Module\Page\Servant\PageSaveServant;
use Module\Page\View\PagePrivateCreateView;
use Module\Page\Mapper\PageFromRequestMapper;
use Module\User\Entity\UserEntity;
use Module\User\Mapper\UserCurrentFromRequestMapper;
use Module\Page\Exception\PageAlreadyExistsBySlugException;

class PagePrivateCreateController extends ControllerViaPSR7
{

    public UserEntity $user;
    private PageEntity $entity;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            UserCurrentFromRequestMapper::class,
            PageFromRequestMapper::class,
            PageSaveServant::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            PagePrivateCreateView::class,
        ];
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof PageSaveServant) {
            $page = $object->entity = $this->entity;
            $page->createdBy = $this->user->id;
            $page->modifiedBy = $this->user->id;
        }

        if ($object instanceof PagePrivateCreateView) {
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

        if ($object instanceof PageFromRequestMapper) {
            $this->entity = $object->entity;
        }

        if ($object instanceof UserCurrentFromRequestMapper) {
            $this->user = $object->user;
        }
    }
}
