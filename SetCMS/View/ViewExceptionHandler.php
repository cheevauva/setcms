<?php

declare(strict_types=1);

namespace SetCMS\View;

abstract class ViewExceptionHandler extends View
{

    use \SetCMS\Traits\TraitsResponse;

    public \Throwable $ex;
    protected int $statusCode;

    #[\Override]
    protected function run(): void
    {
        $response = $this->newResponse();

        if (str_contains($this->request->getHeaderLine('Accept'), 'json')) {
            $response = $response->withHeader('Content-Type', 'application/json');
            $response->getBody()->write(json_encode($this->ex->getMessage(), JSON_UNESCAPED_UNICODE));
        } else {
            $response->getBody()->write($this->ex->getMessage());
        }

        $response->getBody()->rewind();

        $this->response = $response->withStatus($this->statusCode);
    }
}
