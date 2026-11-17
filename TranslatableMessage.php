<?php declare(strict_types=1);
/*
 * This file is part of Ender\Translation.
 *
 * Copyright (c) Galactic-Shrine <support@galactic-shrine.com> and Contributors
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 */
namespace GalacticShrine\Translation\Contracts;

/** 
 * Immutable message descriptor. Translation happens at the presentation boundary.
 * 
 * Descripteur de message immuable. La traduction se fait à la frontière de présentation.
 */
final readonly class TranslatableMessage {

    /** @param array<string, bool|int|float|string> $Parameters */
    public function __construct(public string $Key, public array $Parameters = [], public string $Fallback = '', public string $Domain = 'messages',) {

    }

    public function Render(?TranslatorInterface $Translator = null, ?string $Locale = null): string {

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
