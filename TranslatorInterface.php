<?php

declare(strict_types=1);

namespace GalacticShrine\Translation\Contracts;

interface TranslatorInterface
{
    /** @param array<string, bool|int|float|string> $Parameters */
    public function Translate(string $Key, array $Parameters = [], ?string $Locale = null, string $Domain = 'messages'): string;
}
