<?php

declare(strict_types=1);

namespace Module\Page\Servant;

use Module\Page\DAO\PageHasByIdDAO;
use Module\Page\DAO\PageCreateDAO;
use Module\Page\DAO\PageUpdateDAO;
use Module\Page\DAO\PageRetrieveManyByCriteriaDAO;
use Module\Page\Exception\PageAlreadyExistsBySlugException;
use Module\Page\Entity\PageEntity;

class PageSaveServant extends \UUA\Servant
{

    use \SetCMS\Entity\Traits\EntityCallTrait;

    #[\Override]
    protected function run(): void
    {
        $page = PageEntity::as($this->entity);

        $pageBySlug = PageRetrieveManyByCriteriaDAO::new($this);
        $pageBySlug->slug = $page->slug;
        $pageBySlug->serve();

        if (PageHasByIdDAO::call($this, $this->entity->id)->isExists) {
            if ($pageBySlug->entityOrNull && $pageBySlug->entity->id != $page->id) {
                throw new PageAlreadyExistsBySlugException(sprintf('Запись с псевдонимом "%s" уже существует', $page->slug));
            }

            PageUpdateDAO::call($this, $this->entity);
        } else {
            if ($pageBySlug->entityOrNull) {
                throw new PageAlreadyExistsBySlugException(sprintf('Запись с псевдонимом "%s" уже существует', $page->slug));
            }

            PageCreateDAO::call($this, $this->entity);
        }
    }
}
