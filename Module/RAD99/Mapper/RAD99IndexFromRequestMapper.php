<?php

declare(strict_types=1);

namespace Module\RAD99\Mapper;

class RAD99IndexFromRequestMapper extends \SetCMS\Request\Mapper\RequestToIndexMapper
{

    public ?string $field99;

    #[\Override]
    protected function limit(): int
    {
        return intval($this->env()['RAD99_LIMIT_INDEX_DEFAULT'] ?? parent::limit());
    }

    #[\Override]
    protected function run(): void
    {
        parent::run();

        $this->field99 = $this->data()->string('field99')->default('%')->valOrNull();
    }
}
