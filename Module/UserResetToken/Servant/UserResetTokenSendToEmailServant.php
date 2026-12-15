<?php

declare(strict_types=1);

namespace Module\UserResetToken\Servant;

use Module\UserResetToken\Servant\UserResetTokenSendToUserServant;
use Module\User\DAO\UserRetrieveManyByCriteriaDAO;

class UserResetTokenSendToEmailServant extends \UUA\Servant
{

    public string $email;
    public protected(set) bool $success = false;

    #[\Override]
    protected function run(): void
    {
        $retrieveUser = UserRetrieveManyByCriteriaDAO::new($this);
        $retrieveUser->email = $this->email;
        $retrieveUser->limit = 1;
        $retrieveUser->serve();

        if (empty($retrieveUser->entityOneOrNull)) {
            return;
        }

        $sendToUser = UserResetTokenSendToUserServant::new($this);
        $sendToUser->user = $retrieveUser->entityOne;
        $sendToUser->serve();

        $this->success = true;
    }
}
