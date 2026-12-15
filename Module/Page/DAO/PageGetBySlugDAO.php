<?php

declare(strict_types=1);

namespace Module\Page\DAO;

use Module\Page\DAO\PageRetrieveManyByCriteriaDAO;
use Module\Page\Entity\PageEntity;

class PageGetBySlugDAO extends \UUA\DAO
{

    public string $slug;
    public protected(set) PageEntity $entity;

    #[\Override]
    protected function run(): void
    {
        $getBySlug = PageRetrieveManyByCriteriaDAO::new($this);
        $getBySlug->slug = $this->slug;
        $getBySlug->limit = 1;
        $getBySlug->serve();

        $this->entity = $getBySlug->entityOne;
    }
}
