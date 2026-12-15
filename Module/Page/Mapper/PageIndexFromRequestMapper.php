<?php

declare(strict_types=1);

namespace Module\Page\Mapper;

class PageIndexFromRequestMapper extends \SetCMS\Request\Mapper\RequestToIndexMapper
{

    public ?string $title;
    public ?string $slug;

    #[\Override]
    protected function limit(): int
    {
        return intval($this->env()['PAGE_LIMIT_INDEX_DEFAULT'] ?? parent::limit());
    }

    #[\Override]
    protected function run(): void
    {
        parent::run();

        $data = $this->data();

        $this->title = $data->string('title')->default('%')->valOrNull();
        $this->slug = $data->string('slug')->default('%')->valOrNull();
    }
}
