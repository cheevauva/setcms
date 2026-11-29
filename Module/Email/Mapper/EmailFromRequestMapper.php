<?php

declare(strict_types=1);

namespace Module\Email\Mapper;

use Module\Email\Entity\EmailEntity;

class EmailFromRequestMapper extends \SetCMS\Request\Mapper\RequestMapper
{

    public protected(set) EmailEntity $entity;

    #[\Override]
    protected function run(): void
    {
        $body = $this->validationBody();
        $body->array('entity')->notEmpty()->validate();

        $this->entity = new EmailEntity();
        $this->entity->subject = $body->string('entity.subject')->notEmpty()->val();
        $this->entity->body = $body->string('entity.body')->notEmpty()->val();
        $this->entity->from = $body->string('entity.from')->notEmpty()->val();
        $this->entity->to = $body->string('entity.to')->notEmpty()->val();
    }
}
