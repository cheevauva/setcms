<?php

declare(strict_types=1);

namespace Module\Page\Controller;

use Module\Page\Mapper\PageIndexFromRequestMapper;
use Module\Page\DAO\PageRetrieveManyByCriteriaDAO;
use Module\Page\View\PagePrivateIndexView;
use Module\Page\Entity\PageEntity;
use Module\Basic\Controller\BasicIndexController;

class PagePrivateIndexController extends BasicIndexController
{

    public ?string $slug;
    public ?string $title;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            PageIndexFromRequestMapper::class,
            PageRetrieveManyByCriteriaDAO::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            PagePrivateIndexView::class,
        ];
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof PageIndexFromRequestMapper) {
            $this->slug = $object->slug;
            $this->title = $object->title;
        }
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);


        if ($object instanceof PageRetrieveManyByCriteriaDAO) {
            $object->slug = $this->slug;
            $object->title = $this->title;
        }
    }
}
