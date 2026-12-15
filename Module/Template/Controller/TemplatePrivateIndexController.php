<?php

declare(strict_types=1);

namespace Module\Template\Controller;

use Module\Basic\Controller\BasicIndexController;
use Module\Template\Mapper\TemplateIndexFromRequestMapper;
use Module\Template\DAO\TemplateRetrieveManyByCriteriaDAO;
use Module\Template\View\TemplatePrivateIndexView;
use Module\Template\Entity\TemplateEntity;

/**
 * @extends BasicIndexController<TemplateEntity>
 */
class TemplatePrivateIndexController extends BasicIndexController
{

    public ?string $slug;
    public ?string $title;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            TemplateIndexFromRequestMapper::class,
            TemplateRetrieveManyByCriteriaDAO::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            TemplatePrivateIndexView::class,
        ];
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof TemplateIndexFromRequestMapper) {
            $this->title = $object->title;
            $this->slug = $object->slug;
        }
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);
        
        if ($object instanceof TemplateRetrieveManyByCriteriaDAO) {
            $object->title = $this->title;
            $object->slug = $this->slug;
        }
    }
}
