<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Observer;

use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\Event\ManagerInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\PageCache\Model\Cache\Type;

/**
 * Cleans the page cache when a rule is saved or deleted; pages from the cache are delivered without checking the rules.
 */
class CleanPageCache implements ObserverInterface
{
    /**
     * @param TypeListInterface $typeList
     * @param ManagerInterface $eventManager
     */
    public function __construct(protected TypeListInterface $typeList, protected ManagerInterface $eventManager)
    {
    }

    /**
     * Cleans the page cache of Magento and, with this event, Varnish.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $this->typeList->cleanType(Type::TYPE_IDENTIFIER);
        $this->eventManager->dispatch('adminhtml_cache_refresh_type', ['type' => Type::TYPE_IDENTIFIER]);
    }
}
