<?php

declare(strict_types=1);

namespace SetCMS\Validation\Exception;

class ValidationNotEmptyException extends ValidationException
{

    /**
     * @var string
     */
    protected $message = 'Поле должно быть заполнено';
}
