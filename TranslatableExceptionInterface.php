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
 * Implemented by errors that carry a stable user-facing translation descriptor.
 * 
 * Mise en œuvre par des erreurs associées à un descripteur de traduction stable destiné aux utilisateurs.
 */
interface TranslatableExceptionInterface {

    public function GetTranslatableMessage(): TranslatableMessage;
}
