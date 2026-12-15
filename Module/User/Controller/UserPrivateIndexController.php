<?php

declare(strict_types=1);

namespace Module\User\Controller;

use Module\Basic\Controller\BasicIndexController;
use Module\User\DAO\UserRetrieveManyByCriteriaDAO;
use Module\User\Mapper\UserIndexFromRequestMapper;
use Module\User\Entity\UserEntity;
use Module\User\View\UserPrivateIndexView;

class UserPrivateIndexController extends BasicIndexController
{

    public ?string $email;
    public ?string $username;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            UserIndexFromRequestMapper::class,
            UserRetrieveManyByCriteriaDAO::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            UserPrivateIndexView::class,
        ];
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof UserRetrieveManyByCriteriaDAO) {
            $object->username = $this->username;
            $object->email = $this->email;
        }
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof UserIndexFromRequestMapper) {
            $this->username = $object->username;
            $this->email = $object->email;
        }
    }
}
