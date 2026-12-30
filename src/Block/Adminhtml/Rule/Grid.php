<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Block\Adminhtml\Rule;

use Exception;
use Infrangible\AccessRules\Model\Config\Source\Customers;
use Infrangible\AccessRules\Model\Config\Source\Pages;
use Infrangible\AccessRules\Model\Config\Source\Type;
use Magento\Framework\Data\Collection\AbstractDb;

/**
 * Grid of the rules.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * The collection needs no changes.
     *
     * @param AbstractDb $collection
     *
     * @return void
     */
    // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock -- required by the parent class
    protected function prepareCollection(AbstractDb $collection): void
    {
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws Exception
     */
    protected function prepareFields(): void
    {
        $this->addTextColumn('name', (string)__('Name'));
        $this->addWebsiteNameColumn('website_id');
        $this->addOptionsClassColumn('type', (string)__('Type'), Type::class);
        $this->addOptionsClassColumn('pages', (string)__('Pages'), Pages::class);
        $this->addTextColumn('pattern', (string)__('Path or Action Name'));
        $this->addOptionsClassColumn('customers', (string)__('Accessible For'), Customers::class);
        $this->addCustomerGroupsColumn('customer_group_ids');
        $this->addYesNoColumn('active', (string)__('Active'));
    }

    /**
     * Returns the columns that are hidden by default: none.
     *
     * @return string[]
     */
    protected function getHiddenFieldNames(): array
    {
        return [];
    }
}
