<?php

declare(strict_types=1);

namespace Module\Post\Servant;

use Module\Post\DAO\PostHasByIdDAO;
use Module\Post\DAO\PostCreateDAO;
use Module\Post\DAO\PostUpdateDAO;
use Module\Post\DAO\PostRetrieveManyByCriteriaDAO;
use Module\Post\Exception\PostAlreadyExistsBySlugException;
use Module\Post\Entity\PostEntity;

class PostSaveServant extends \UUA\Servant
{

    use \SetCMS\Entity\Traits\EntityCallTrait;

    #[\Override]
    protected function run(): void
    {
        $post = PostEntity::as($this->entity);

        $postBySlug = PostRetrieveManyByCriteriaDAO::new($this);
        $postBySlug->slug = $post->slug;
        $postBySlug->serve();

        if (PostHasByIdDAO::call($this, $post->id)->isExists) {
            if ($postBySlug->entityOrNull && $postBySlug->entity->id != $post->id) {
                throw new PostAlreadyExistsBySlugException(sprintf('Запись с псевдонимом "%s" уже существует', $post->slug));
            }

            PostUpdateDAO::call($this, $post);
        } else {
            if ($postBySlug->entityOrNull) {
                throw new PostAlreadyExistsBySlugException(sprintf('Запись с псевдонимом "%s" уже существует', $post->slug));
            }

            PostCreateDAO::call($this, $post);
        }
    }
}
