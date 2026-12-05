<?php

declare(strict_types=1);

namespace SetCMS\Request\Mapper;

use SetCMS\Validation\Validation;
use SetCMS\Validation\Exception\ValidationException;

class RequestToIndexMapper extends RequestMapper
{

    use \UUA\Traits\EnvTrait;

    public protected(set) int $page;
    public protected(set) int $limit;
    public protected(set) int $offset;

    protected const LIMIT_INDEX_ENV = 'LIMIT_INDEX_DEFAULT';

    #[\Override]
    protected function init(): void
    {
        parent::init();

        $this->limit = $this->limit();
    }

    #[\Override]
    protected function run(): void
    {
        $data = $this->data();

        $this->page = $data->int('page')->default(1)->val();
        $this->limit = $data->int('limit')->default($this->limit)->val();
        $this->offset = abs($this->page - 1) * $this->limit;
    }

    protected function limit(): int
    {
        return (int) $this->env()['LIMIT_INDEX_DEFAULT'];
    }

    protected function data(): Validation
    {
        $method = $this->request->getMethod();

        return match ($method) {
            'POST' => $this->validationBody(),
            'GET' => $this->validationQuery(),
            default => throw new ValidationException(sprintf('Метод %s не поддерживается', $method)),
        };
    }
}
