<?php

declare(strict_types=1);

namespace GalacticShrine\Translation\Contracts;

/** Implemented by errors that carry a stable user-facing translation descriptor. */
interface TranslatableExceptionInterface
{
    public function GetTranslatableMessage(): TranslatableMessage;
}
