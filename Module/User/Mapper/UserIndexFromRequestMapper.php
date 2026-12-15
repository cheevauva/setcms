<?php

declare(strict_types=1);

namespace Module\User\Mapper;

class UserIndexFromRequestMapper extends \SetCMS\Request\Mapper\RequestToIndexMapper
{

    public ?string $username;
    public ?string $email;

    #[\Override]
    protected function limit(): int
    {
        return intval($this->env()['USER_LIMIT_INDEX_DEFAULT'] ?? parent::limit());
    }

    #[\Override]
    protected function run(): void
    {
        parent::run();

        $data = $this->data();

        $this->username = $data->string('username')->default('%')->valOrNull();
        $this->email = $data->string('email')->default('%')->valOrNull();
    }
}
