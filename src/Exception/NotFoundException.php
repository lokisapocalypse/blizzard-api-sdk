<?php

declare(strict_types=1);

namespace Fusani\Blizzard\Exception;

/**
 * Thrown when the api responds with 404, e.g. for an unknown character, realm or item.
 *
 * Also thrown, without a request, for a character name or realm of `.` or `..`.
 */
class NotFoundException extends BlizzardException
{
}
