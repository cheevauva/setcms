<?php

declare(strict_types=1);

namespace SetCMS\Middleware;

use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use SetCMS\View\ViewInternalServerError;
use SetCMS\View\ViewExceptionHandler;
use SetCMS\Event\AppErrorEvent;

class MiddlewareExceptionHandler implements MiddlewareInterface, \UUA\ContainerConstructInterface
{

    use \UUA\Traits\ContainerTrait;
    use \UUA\Traits\BuildTrait;
    use \UUA\Traits\EventDispatcherTrait;

    #[\Override]
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $ex = null;

        try {
            return $handler->handle($request);
        } catch (\Throwable $ex) {
            $exceptionHandlers = $this->container->get('exceptionHandlers');
            $exClass = $ex::class;
            
            foreach ($this->getParents($ex) as $class) {
                if (isset($exceptionHandlers[$class])) {
                    $exClass = $class;
                    break;
                }
            }

            $exceptionHandlers[$exClass] ??= ViewInternalServerError::class;

            if (!is_a($exceptionHandlers[$exClass], ViewExceptionHandler::class, true)) {
                $exceptionHandlers[$exClass] = ViewInternalServerError::class;
            }

            $view = ViewExceptionHandler::as(($exceptionHandlers[$exClass])::new($this->container));
            $view->request = $request;
            $view->ex = $ex;
            $view->serve();

            return $view->response ?? throw $ex;
        } finally {
            if ($ex instanceof ViewInternalServerError) {
                (new AppErrorEvent($ex->getMessage(), [
                    __METHOD__,
                    $ex->getFile(),
                    $ex->getLine(),
                ]))->dispatch($this->eventDispatcher());
            }
        }
    }

    /**
     * @param object $object
     * @return array<string>
     */
    protected function getParents(object $object): array
    {
        return array_unique([
            $object::class,
            ...class_parents($object),
            ...class_implements($object),
        ]);
    }
}
