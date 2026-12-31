<?php

/**
 * This file is part of the mimmi20/ua-form-factor package.
 *
 * Copyright (c) 2026-2026, Thomas Mueller <mimmi20@live.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace UaFormFactor;

use function mb_strtolower;

enum FormFactor: string
{
    case mobile = 'Mobile';

    case desktop = 'Desktop';

    case eink = 'EInk';

    case watch = 'Watch';

    case tablet = 'Tablet';

    case automotive = 'Automotive';

    case xr = 'XR';

    case unknown = '';

    /**
     * @throws void
     *
     * @api
     */
    public static function fromName(string | null $name): self
    {
        if ($name === null) {
            return self::unknown;
        }

        return match (mb_strtolower($name)) {
            'mobile' => self::mobile,
            'desktop' => self::desktop,
            'eink' => self::eink,
            'watch' => self::watch,
            'tablet' => self::tablet,
            'automotive' => self::automotive,
            'xr' => self::xr,
            default => self::unknown,
        };
    }
}
