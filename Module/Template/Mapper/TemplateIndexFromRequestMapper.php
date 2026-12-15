<?php

declare(strict_types=1);

namespace Module\Template\Mapper;

class TemplateIndexFromRequestMapper extends \SetCMS\Request\Mapper\RequestToIndexMapper
{

    public ?string $slug;
    public ?string $title;

    #[\Override]
    protected function limit(): int
    {
        return intval($this->env()['TEMPLATE_LIMIT_INDEX_DEFAULT'] ?? parent::limit());
    }

    #[\Override]
    protected function run(): void
    {
        parent::run();

        $this->slug = $this->data()->string('slug')->default('%')->valOrNull();
        $this->title = $this->data()->string('title')->default('%')->valOrNull();
    }
}
