<?php

declare(strict_types=1);

namespace GalacticShrine\Translation\Contracts;

use Throwable;
use WeakMap;

/** Provides public messages for native exceptions while preserving their exact PHP type. */
final class ExceptionMessages
{
    public const DOMAIN = 'exceptions';
    public const GENERIC_KEY = 'ender.error.generic';
    public const GENERIC_FALLBACK = 'An unexpected error occurred.';

    /** @var WeakMap<Throwable, TranslatableMessage>|null */
    private static ?WeakMap $messages = null;

    /**
     * @template T of Throwable
     * @param T $error
     * @param array<string, bool|int|float|string> $parameters
     * @return T
     */
    public static function Attach(Throwable $error, string $key, string $fallback = '', array $parameters = []): Throwable
    {
        self::$messages ??= new WeakMap();
        self::$messages[$error] = new TranslatableMessage(
            $key, $parameters, $fallback === '' ? self::GENERIC_FALLBACK : $fallback, self::DOMAIN,
        );
        return $error;
    }

    public static function Generic(): TranslatableMessage
    {
        return new TranslatableMessage(self::GENERIC_KEY, [], self::GENERIC_FALLBACK, self::DOMAIN);
    }

    /** A translator failure must never replace the original diagnostic or expose it. */
    public static function Render(TranslatableMessage $message, ?TranslatorInterface $translator = null, ?string $locale = null): string
    {
        try {
            $result = $message->Render($translator, $locale);
            if ($translator !== null && $message->Key !== self::GENERIC_KEY
                && $message->Fallback === self::GENERIC_FALLBACK && $result === self::GENERIC_FALLBACK) {
                return self::Generic()->Render($translator, $locale);
            }
            return $result;
        } catch (Throwable) {
            return $message->Render();
        }
    }

    public static function Find(Throwable $error): ?TranslatableMessage
    {
        if ($error instanceof TranslatableExceptionInterface) {
            return $error->GetTranslatableMessage();
        }

        return self::FindAttached($error);
    }

    /** Returns only messages explicitly attached to this exception instance. */
    public static function FindAttached(Throwable $error): ?TranslatableMessage
    {
        return self::$messages[$error] ?? null;
    }
}
