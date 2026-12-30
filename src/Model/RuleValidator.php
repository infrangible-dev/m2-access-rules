<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Model;

use FeWeDev\Base\Variables;
use Infrangible\AccessRules\Model\Config\Source\Customers;
use Infrangible\AccessRules\Model\Config\Source\Pages;
use Infrangible\AccessRules\Model\Config\Source\Type;
use Magento\Framework\Exception\LocalizedException;

/**
 * Checks and normalizes the values of a rule before it is saved.
 */
class RuleValidator
{
    /**
     * @param PathNormalizer $pathNormalizer
     * @param Variables $variables
     */
    public function __construct(protected PathNormalizer $pathNormalizer, protected Variables $variables)
    {
    }

    /**
     * Checks a rule and writes its path or action name in the form that is compared.
     *
     * @param Rule $rule
     *
     * @return void
     * @throws LocalizedException
     */
    public function validate(Rule $rule): void
    {
        $pattern = $this->variables->stringValue($rule->getData('pattern'));

        $pattern = match ($rule->getData('pages')) {
            Pages::PATH   => $this->pathNormalizer->normalizeAddress($pattern),
            Pages::ACTION => strtolower(trim($pattern)),
            default       => ''
        };

        if ($rule->getData('pages') === Pages::ACTION && preg_match('/^[a-z0-9_*]+$/', $pattern) !== 1) {
            throw new LocalizedException(__('Please enter an action name, for example catalog_product_view.'));
        }

        $rule->setData('pattern', $pattern);

        $customers = $rule->getData('customers');

        if ($rule->getData('type') === Type::RESTRICTION && $customers === Customers::EVERYONE) {
            throw new LocalizedException(
                __('A restriction needs logged-in customers or customer groups; only exceptions can be for everyone.')
            );
        }

        if ($customers === Customers::GROUPS) {
            $groupIds = $rule->getData('customer_group_ids');

            if ($groupIds === null || $groupIds === '' || $groupIds === []) {
                throw new LocalizedException(__('Please select at least one customer group.'));
            }
        } else {
            $rule->setData('customer_group_ids', []);
        }
    }
}
