<?php

declare(strict_types=1);

namespace SetCMS\DTO;

class RootContextDTO extends \UUA\DTO
{

    public string $path;

    /**
     * @var array<mixed, mixed>
     */
    public array $queryParams = [];
}
