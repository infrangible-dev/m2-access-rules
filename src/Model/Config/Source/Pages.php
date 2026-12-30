<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Model\Config\Source;

use Magento\Framework\Phrase;

/**
 * Which pages a rule applies to.
 */
class Pages extends AbstractOptions
{
    public const ALL = 'all';
    public const PATH = 'path';
    public const ACTION = 'action';

    /**
     * Returns the options as value => label.
     *
     * @return array<string, Phrase>
     */
    public function toOptions(): array
    {
        return [
            self::ALL    => __('All pages'),
            self::PATH   => __('Pages with this path'),
            self::ACTION => __('Pages with this action name')
        ];
    }
}
