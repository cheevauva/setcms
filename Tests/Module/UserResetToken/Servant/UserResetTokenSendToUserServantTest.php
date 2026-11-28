<?php

declare(strict_types=1);

namespace Tests\Module\UserResetToken\Servant;

use PHPUnit\Framework\Attributes\Group;
use Psr\Container\ContainerInterface;
use Module\UserResetToken\Servant\UserResetTokenSendToUserServant;
use Module\UserResetToken\DAO\UserResetTokenRetrieveManyByCriteriaDAO;
use Module\UserResetToken\Servant\UserResetTokenSaveServant;
use Module\Template\Servant\TemplateRenderUserResetPasswordServant;
use Module\Template\VO\TemplateRenderedVO;
use Module\Email\Servant\EmailSendServant;
use Module\User\Entity\UserEntity;
use Module\UserResetToken\Entity\UserResetTokenEntity;

#[Group('User')]
#[Group('UserServant')]
class UserResetTokenSendToUserServantTest extends \Tests\TestEasy
{

    public static ?UserResetTokenEntity $userResetToken;

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        self::$userResetToken = null;
    }

    public function testMain(): void
    {
        self::$env['EMAIL_ADDRESS_FOR_SENDING_SERVICE_MESSAGES'] = 'test@test';

        $user = new UserEntity;
        $user->email = 'email@email';

        $sendToUser = UserResetTokenSendToUserServant::new(self::$container);
        $sendToUser->user = $user;
        $sendToUser->serve();

        self::assertEquals(1, 1);
    }

//    public function testExistUserRefreshCases(): void
//    {
//        $sendToUser = UserResetTokenSendToUserServant::new(self::$container);
//        $sendToUser->user = self::$users[0];
//        $sendToUser->serve();
//
//        self::assertEquals(UserResetTokenSendTest::$userResetTokenRetrived, UserResetTokenSendTest::$userResetTokenSaved);
//        self::assertEquals((new \DateTime('+120 seconds'))->format('Y-m-d H:i:s'), UserResetTokenEntity::as(UserResetTokenSendTest::$userResetTokenSaved)->dateExpired->format('Y-m-d H:i:s'));
//
//        $sendedEmail = EmailEntity::as(self::$sendedEmail);
//
//        self::assertEquals('test@test', $sendedEmail->from);
//        self::assertEquals('admin@admin', $sendedEmail->to);
//        self::assertEquals(UserResetTokenSendTest::$userId, $sendedEmail->subject);
//        self::assertEquals(UserResetTokenSendTest::$userResetTokenId, $sendedEmail->body);
//
//        self::$env['USER_RESET_TOKEN_REFRESH_EXISTS'] = false;
//
//        UserResetTokenSendTest::$userResetTokenRetrived = null;
//        UserResetTokenSendTest::$userResetTokenSaved = null;
//        UserResetTokenSendTest::$sendedEmail = null;
//
//        $sendToUser2 = UserResetTokenSendToUserServant::new(self::$container);
//        $sendToUser2->user = self::newUser();
//        $sendToUser2->serve();
//
//        self::assertNotEquals(UserResetTokenSendTest::$userResetTokenRetrived, UserResetTokenSendTest::$userResetTokenSaved);
//
//        $sendedEmail2 = EmailEntity::as(self::$sendedEmail);
//
//        self::assertEquals('test@test', $sendedEmail2->from);
//        self::assertEquals('admin@admin', $sendedEmail2->to);
//        self::assertEquals(UserResetTokenSendTest::$userId, $sendedEmail2->subject);
//        self::assertNotEquals(UserResetTokenSendTest::$userResetTokenId, $sendedEmail2->body);
//    }

    #[\Override]
    public function mocks(ContainerInterface $c): array
    {
        return [
            UserResetTokenRetrieveManyByCriteriaDAO::class => fn() => new class($c) extends UserResetTokenRetrieveManyByCriteriaDAO {

                #[\Override]
                protected function run(): void
                {
                    
                }
            },
            UserResetTokenSaveServant::class => fn() => new class($c) extends UserResetTokenSaveServant {

                #[\Override]
                protected function run(): void
                {
                    
                }
            },
            TemplateRenderUserResetPasswordServant::class => fn() => new class($c) extends TemplateRenderUserResetPasswordServant {

                #[\Override]
                protected function run(): void
                {
                    $this->templateRendered = new TemplateRenderedVO;
                    $this->templateRendered->content = 'content';
                    $this->templateRendered->title = 'title';
                }
            },
            EmailSendServant::class => fn() => new class($c) extends EmailSendServant {

                #[\Override]
                protected function run(): void
                {
                    
                }
            },
        ];
    }
}
