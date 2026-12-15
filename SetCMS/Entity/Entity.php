<?php

declare(strict_types=1);

namespace SetCMS\Entity;

use SetCMS\UUID;

class Entity
{

    use \UUA\Traits\AsTrait;
    use \UUA\Traits\AttributesTrait;

    public UUID $id;
    public bool $reconstituted = false;

    public function __construct()
    {
        $this->id = new UUID;
    }
}
