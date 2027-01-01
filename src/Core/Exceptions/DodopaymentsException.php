<?php

namespace Dodopayments\Core\Exceptions;

class DodopaymentsException extends \Exception
{
    /** @var string */
    protected const DESC = 'Dodopayments Error';

    public function __construct(string $message, int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($this::DESC.PHP_EOL.$message, $code, $previous);
    }

    /**
     * Dumps show the trace without arguments, because they can hold credentials.
     *
     * @internal
     *
     * @return array<string,mixed>
     */
    public function __debugInfo(): array
    {
        $previous = $this->getPrevious();

        return [
            'message' => $this->getMessage(),
            'code' => $this->getCode(),
            'file' => $this->getFile(),
            'line' => $this->getLine(),
            'trace' => array_map(
                static fn (array $f) => sprintf('%s:%s %s%s%s()', $f['file'] ?? '', $f['line'] ?? '', $f['class'] ?? '', $f['type'] ?? '', $f['function']),
                $this->getTrace(),
            ),
            'previous' => null === $previous ? null : get_class($previous).': '.$previous->getMessage(),
        ];
    }
}
