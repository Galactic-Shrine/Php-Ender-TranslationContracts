<?php

declare(strict_types=1);

namespace GalacticShrine\Translation\Contracts;

/** Immutable message descriptor. Translation happens at the presentation boundary. */
final readonly class TranslatableMessage
{
    /** @param array<string, bool|int|float|string> $Parameters */
    public function __construct(
        public string $Key,
        public array $Parameters = [],
        public string $Fallback = '',
        public string $Domain = 'messages',
    ) {}

    public function Render(?TranslatorInterface $Translator = null, ?string $Locale = null): string
    {
        if ($Translator !== null) {
            $Result = $Translator->Translate($this->Key, $this->Parameters, $Locale, $this->Domain);
            if ($Result !== $this->Key && $Result !== 'Text not found') {
                return $Result;
            }
        }
        $Replacements = [];
        foreach ($this->Parameters as $Key => $Value) {
            $Replacements['{' . $Key . '}'] = (string) $Value;
        }
        return strtr($this->Fallback !== '' ? $this->Fallback : $this->Key, $Replacements);
    }
}
