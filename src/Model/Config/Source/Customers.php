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
 * Who may open the pages of a rule.
 */
class Customers extends AbstractOptions
{
    public const EVERYONE = 'everyone';
    public const LOGGED_IN = 'logged_in';
    public const GROUPS = 'groups';

    /**
     * Returns the options as value => label.
     *
     * @return array<string, Phrase>
     */
    public function toOptions(): array
    {
        return [
            self::EVERYONE  => __('Everyone'),
            self::LOGGED_IN => __('Logged-in customers'),
            self::GROUPS    => __('Selected customer groups')
        ];
    }
}
