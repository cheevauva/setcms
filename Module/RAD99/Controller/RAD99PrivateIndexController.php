<?php

declare(strict_types=1);

namespace Module\RAD99\Controller;

use Module\Basic\Controller\BasicIndexController;
use Module\RAD99\Mapper\RAD99IndexFromRequestMapper;
use Module\RAD99\DAO\RAD99RetrieveManyByCriteriaDAO;
use Module\RAD99\View\RAD99PrivateIndexView;
use Module\RAD99\Entity\RAD99Entity;

/**
 * @extends BasicIndexController<RAD99Entity>
 */
class RAD99PrivateIndexController extends BasicIndexController
{

    protected ?string $field99;

    #[\Override]
    protected function domainUnits(): array
    {
        return [
            RAD99IndexFromRequestMapper::class,
            RAD99RetrieveManyByCriteriaDAO::class,
        ];
    }

    #[\Override]
    protected function viewUnits(): array
    {
        return [
            RAD99PrivateIndexView::class,
        ];
    }

    #[\Override]
    public function from(object $object): void
    {
        parent::from($object);

        if ($object instanceof RAD99IndexFromRequestMapper) {
            $this->field99 = $object->field99;
        }
    }

    #[\Override]
    public function to(object $object): void
    {
        parent::to($object);

        if ($object instanceof RAD99RetrieveManyByCriteriaDAO) {
            $object->field99 = $this->field99;
        }
    }
}
