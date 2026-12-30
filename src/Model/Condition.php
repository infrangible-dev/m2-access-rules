<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Model;

use Infrangible\AccessRules\Model\Config\Source\Customers;
use Infrangible\AccessRules\Model\Config\Source\Pages;
use Infrangible\AccessRules\Model\Config\Source\Type;

/**
 * The condition of a rule: its pages and customers.
 */
class Condition
{
    /**
     * @param string $type
     * @param string $pages
     * @param string $pattern path or action name in lower case; * stands for any characters
     * @param string $customers
     * @param int[] $customerGroupIds
     */
    public function __construct(
        private readonly string $type,
        private readonly string $pages,
        private readonly string $pattern,
        private readonly string $customers,
        private readonly array $customerGroupIds
    ) {
    }

    /**
     * Tells whether the rule is an exception from the restrictions.
     *
     * @return bool
     */
    public function isException(): bool
    {
        return $this->type === Type::EXCEPTION;
    }

    /**
     * Tells whether the rule applies to a page.
     *
     * @param Page $page
     *
     * @return bool
     */
    public function matchesPage(Page $page): bool
    {
        if ($this->pages === Pages::ALL) {
            return true;
        }

        $expression = '/^' . str_replace('\*', '.*', preg_quote($this->pattern, '/')) . '$/su';

        $names = $this->pages === Pages::PATH ? $page->getPaths() : [$page->getActionName()];

        foreach ($names as $name) {
            if (preg_match($expression, $name) === 1) {
                return true;
            }
        }

        return false;
    }

    /**
     * Tells whether the rule includes a customer.
     *
     * @param bool $isLoggedIn
     * @param int $customerGroupId
     *
     * @return bool
     */
    public function includesCustomer(bool $isLoggedIn, int $customerGroupId): bool
    {
        return match ($this->customers) {
            Customers::EVERYONE  => true,
            Customers::LOGGED_IN => $isLoggedIn,
            Customers::GROUPS    => in_array($customerGroupId, $this->customerGroupIds, true),
            default              => false
        };
    }
}
