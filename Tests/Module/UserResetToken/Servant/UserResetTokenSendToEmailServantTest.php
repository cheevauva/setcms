<?php

declare(strict_types=1);

namespace Tests\Module\UserResetToken\Servant;

use Psr\Container\ContainerInterface;
use PHPUnit\Framework\Attributes\Group;
use Module\UserResetToken\Servant\UserResetTokenSendToEmailServant;
use Module\UserResetToken\Servant\UserResetTokenSendToUserServant;
use Module\User\DAO\UserRetrieveManyByCriteriaDAO;
use Module\User\Entity\UserEntity;
use Module\UserResetToken\Entity\UserResetTokenEntity;

#[Group('User')]
#[Group('UserServant')]
class UserResetTokenSendToEmailServantTest extends \Tests\TestEasy
{

    /**
     * @var UserEntity[]
     */
    public static array $users;
    public static UserResetTokenEntity $userResetToken;

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        self::$users = [];
        self::$env['EMAIL_ADDRESS_FOR_SENDING_SERVICE_MESSAGES'] = '';

        $user = self::$users[] = new UserEntity;

        $userResetToken = self::$userResetToken = new UserResetTokenEntity();
        $userResetToken->userId = $user->id;
    }

    public function testExistUser(): void
    {
        $sendToEmail = UserResetTokenSendToEmailServant::new(self::$container);
        $sendToEmail->email = 'admin1@admin';
        $sendToEmail->serve();

        self::assertTrue($sendToEmail->success);
    }

    public function testNotExistUser(): void
    {
        self::$users = [];

        $sendToEmail = UserResetTokenSendToEmailServant::new(self::$container);
        $sendToEmail->email = 'admin1@admin';
        $sendToEmail->serve();

        self::assertFalse($sendToEmail->success);
    }

    #[\Override]
    public function mocks(ContainerInterface $c): array
    {
        return [
            UserRetrieveManyByCriteriaDAO::class => fn() => new class($c) extends UserRetrieveManyByCriteriaDAO {

                #[\Override]
                protected function run(): void
                {
                    $this->entities = UserResetTokenSendToEmailServantTest::$users;
                }
            },
            UserResetTokenSendToUserServant::class => fn() => new class($c) extends UserResetTokenSendToUserServant {

                #[\Override]
                protected function run(): void
                {
                    $this->userResetToken = UserResetTokenSendToEmailServantTest::$userResetToken;
                }
            },
        ];
    }
}
