<?php

declare(strict_types=1);

namespace Module\RAD99\View;

use SetCMS\View\ViewTwig;
use Module\RAD99\Entity\RAD99Entity;

class RAD99PrivateIndexView extends ViewTwig
{

    /**
     * @var RAD99Entity[]
     */
    public array $entities;
    public int $page = 1;
    public int $pages;

    #[\Override]
    protected function run(): void
    {
        $this->assign('page', $this->page);

        match ($this->request->getMethod()) {
            'POST' => $this->assign('layout', 'layout_content.twig'),
            default => null,
        };

        
        match ($this->request->getMethod()) {
            'POST' => $this->assign('requestData', $this->request->getParsedBody()),
            default => $this->assign('requestData', $this->request->getQueryParams()),
        };

        parent::run();
    }
}
