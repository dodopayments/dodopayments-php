<?php

namespace Dodopayments\Core\Exceptions;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

class APIException extends DodopaymentsException
{
    public ?int $status = null;

    public mixed $body = null;

    public ?ResponseInterface $response = null;

    /**
     * The code of the API error, for example `NOT_FOUND`. It is null if the response has no code.
     */
    public ?string $errorCode = null;

    public function __construct(
        public RequestInterface $request,
        ?\Throwable $previous = null,
        string $message = '',
    ) {
        parent::__construct(message: $message, previous: $previous);
    }

    /**
     * @internal
     *
     * @return array<string,mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'request' => $this->request->getMethod().' '.$this->request->getUri(),
            'status' => $this->status,
            'body' => $this->body,
            ...parent::__debugInfo(),
        ];
    }
}
