<?php

declare(strict_types=1);

$exceptionHandlers[SetCMS\Router\Exception\RouterNotFoundException::class] = SetCMS\View\ViewNotFound::class;
$exceptionHandlers[SetCMS\Controller\Exception\ControllerEmptyResponseException::class] = SetCMS\View\ViewNoContent::class;
$exceptionHandlers[SetCMS\UUID\Exception\UUIDInvalidException::class] = SetCMS\View\ViewBadRequest::class;
$exceptionHandlers[SetCMS\Request\Exception\RequestInvalidException::class] = SetCMS\View\ViewBadRequest::class;
$exceptionHandlers[SetCMS\Validation\Exception\ValidationException::class] = SetCMS\View\ViewBadRequest::class;
$exceptionHandlers[\SetCMS\Entity\Exception\EntityNotFoundException::class] = SetCMS\View\ViewNotFound::class;
