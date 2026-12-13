<?php

declare(strict_types=1);

namespace Module\Post\Controller;

use Module\Basic\Controller\BasicIndexController;
use Module\Post\DAO\PostRetrieveManyByCriteriaDAO;
use Module\Post\Mapper\PostIndexFromRequestMapper;
use Module\Post\View\PostPrivateIndexView;
use Module\Post\Entity\PostEntity;

/**
 * @extends BasicIndexController<PostEntity>
 */
class PostPrivateIndexController extends BasicIndexController
{

    public ?string $slug;
    public ?string $title;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            PostIndexFromRequestMapper::class,
            PostRetrieveManyByCriteriaDAO::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            PostPrivateIndexView::class,
        ];
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof PostIndexFromRequestMapper) {
            $this->slug = $object->slug;
            $this->title = $object->title;
        }
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof PostRetrieveManyByCriteriaDAO) {
            $object->slug = $this->slug;
            $object->title = $this->title;
        }
    }
}
