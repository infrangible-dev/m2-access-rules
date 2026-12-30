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
 * What a rule does.
 */
class Type extends AbstractOptions
{
    public const RESTRICTION = 'restriction';
    public const EXCEPTION = 'exception';

    /**
     * Returns the options as value => label.
     *
     * @return array<string, Phrase>
     */
    public function toOptions(): array
    {
        return [
            self::RESTRICTION => __('Restriction'),
            self::EXCEPTION   => __('Exception')
        ];
    }
}
