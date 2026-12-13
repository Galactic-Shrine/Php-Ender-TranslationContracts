<?php

declare(strict_types=1);

namespace GalacticShrine\Translation\Contracts;

use Throwable;

/** Keeps the diagnostic and the public descriptor independent. */
trait PublicException
{
    private readonly ?TranslatableMessage $publicMessage;

    public function __construct(string $message = '', int $code = 0, ?Throwable $previous = null, ?TranslatableMessage $publicMessage = null)
    {
        parent::__construct($message, $code, $previous);
        $this->publicMessage = $publicMessage;
    }

    public static function ForPublicMessage(string $key, string $fallback, string $diagnostic, int $code = 0, ?Throwable $previous = null, array $parameters = []): static
    {
        return new static($diagnostic, $code, $previous, new TranslatableMessage($key, $parameters, $fallback, ExceptionMessages::DOMAIN));
    }

    public function GetTranslatableMessage(): TranslatableMessage
    {
        return $this->publicMessage ?? ExceptionMessages::Generic();
    }
}
