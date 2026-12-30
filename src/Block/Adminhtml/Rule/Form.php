<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Block\Adminhtml\Rule;

use Infrangible\AccessRules\Model\Config\Source\Customers;
use Infrangible\AccessRules\Model\Config\Source\Pages;
use Infrangible\AccessRules\Model\Config\Source\Type;

/**
 * Form of a rule.
 */
class Form extends \Infrangible\BackendWidget\Block\Form
{
    /**
     * Adds the fields.
     *
     * @param \Magento\Framework\Data\Form $form
     *
     * @return void
     */
    protected function prepareFields(\Magento\Framework\Data\Form $form): void
    {
        $fieldSet = $form->addFieldset('general', ['legend' => __('General')]);

        $this->addTextField($fieldSet, 'name', (string)__('Name'), true);
        $this->addWebsiteSelectField($fieldSet, 'website_id');
        $this->addOptionsClassField($fieldSet, 'type', (string)__('Type'), Type::class, Type::RESTRICTION, true);
        $this->addOptionsClassField($fieldSet, 'pages', (string)__('Pages'), Pages::class, Pages::PATH, true);
        $this->addTextField($fieldSet, 'pattern', (string)__('Path or Action Name'));
        $this->addOptionsClassField(
            $fieldSet,
            'customers',
            (string)__('Accessible For'),
            Customers::class,
            Customers::LOGGED_IN,
            true
        );
        $this->addCustomerGroupMultiSelectField($fieldSet, 'customer_group_ids');
        $this->addYesNoField($fieldSet, 'active', (string)__('Active'), true);

        $form->getElement('type')?->setData(
            'note',
            __('A restriction limits pages to certain customers. An exception opens pages despite the restrictions.')
        );
        $form->getElement('pattern')?->setData(
            'note',
            __('For example "gear/bags.html", "gear/*" or "checkout_*"; * stands for any characters.') . ' ' .
            __('An empty path is the home page. Not used for all pages.')
        );
        $form->getElement('customer_group_ids')?->setData('note', __('Only used for selected customer groups.'));
    }
}
