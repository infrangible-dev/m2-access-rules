<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Model\ResourceModel;

use FeWeDev\Base\Variables;
use Infrangible\AccessRules\Model\Condition;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
use Magento\Framework\Model\ResourceModel\Db\Context;

/**
 * Resource model of the rules. The customer groups are an array in the model and a list with commas in the table.
 */
class Rule extends AbstractDb
{
    /**
     * @param Context $context
     * @param Variables $variables
     * @param string|null $connectionName
     */
    public function __construct(Context $context, protected Variables $variables, ?string $connectionName = null)
    {
        parent::__construct($context, $connectionName);
    }

    /**
     * Sets the table.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init('infrangible_access_rule', 'rule_id');
    }

    /**
     * Returns the active rules of a website.
     *
     * @param int $websiteId
     *
     * @return Condition[]
     * @throws LocalizedException
     */
    public function getConditions(int $websiteId): array
    {
        $connection = $this->getConnection();

        if ($connection === false) {
            return [];
        }

        $select = $connection->select();

        $select->from($this->getMainTable(), ['type', 'pages', 'pattern', 'customers', 'customer_group_ids']);
        $select->where('website_id = ?', $websiteId);
        $select->where('active = 1');

        /** @var array<int, array<string, mixed>> $rows */
        $rows = $connection->fetchAll($select);

        return array_map(
            fn (array $row): Condition => new Condition(
                $this->variables->stringValue($row[ 'type' ]),
                $this->variables->stringValue($row[ 'pages' ]),
                $this->variables->stringValue($row[ 'pattern' ]),
                $this->variables->stringValue($row[ 'customers' ]),
                array_map($this->variables->intValue(...), $this->splitGroupIds($row[ 'customer_group_ids' ]))
            ),
            $rows
        );
    }

    /**
     * Writes the customer groups as list.
     *
     * @param AbstractModel $object
     *
     * @return AbstractDb
     */
    protected function _beforeSave(AbstractModel $object): AbstractDb
    {
        $groupIds = $object->getData('customer_group_ids');

        if (is_array($groupIds)) {
            $object->setData('customer_group_ids', implode(',', $groupIds));
        }

        return parent::_beforeSave($object);
    }

    /**
     * Reads the customer groups as array.
     *
     * @param AbstractModel $object
     *
     * @return AbstractDb
     */
    protected function _afterLoad(AbstractModel $object): AbstractDb
    {
        $object->setData('customer_group_ids', $this->splitGroupIds($object->getData('customer_group_ids')));

        return parent::_afterLoad($object);
    }

    /**
     * Splits the list of customer groups; the group 0 (not logged in) is a valid one.
     *
     * @param mixed $groupIds
     *
     * @return string[]
     */
    private function splitGroupIds(mixed $groupIds): array
    {
        $groupIds = is_array($groupIds) ? '' : $this->variables->stringValue($groupIds);

        return $groupIds === '' ? [] : explode(',', $groupIds);
    }
}
