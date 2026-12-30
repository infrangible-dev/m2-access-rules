<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Model;

/**
 * Decides whether a customer may open a page.
 *
 * Every restriction of the page has to include the customer. If one does not, an exception of the page that includes
 * the customer still opens it.
 */
class AccessChecker
{
    /**
     * Tells whether the customer may open the page.
     *
     * @param Condition[] $conditions
     * @param Page $page
     * @param bool $isLoggedIn
     * @param int $customerGroupId
     *
     * @return bool
     */
    public function isAllowed(array $conditions, Page $page, bool $isLoggedIn, int $customerGroupId): bool
    {
        $isRestricted = false;

        foreach ($conditions as $condition) {
            $isIncluded = $condition->includesCustomer($isLoggedIn, $customerGroupId);

            // restrictions matter if they do not include the customer, exceptions if they do
            if ($condition->isException() !== $isIncluded || ! $condition->matchesPage($page)) {
                continue;
            }

            if ($condition->isException()) {
                return true;
            }

            $isRestricted = true;
        }

        return ! $isRestricted;
    }
}
