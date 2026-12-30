<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Controller\Denied;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Controller\ResultInterface;

/**
 * Tells customers that they do not have access to a page.
 */
class Index implements HttpGetActionInterface
{
    private const FORBIDDEN = 403;

    /**
     * @param ResultFactory $resultFactory
     */
    public function __construct(protected ResultFactory $resultFactory)
    {
    }

    /**
     * Shows the page.
     *
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        $result = $this->resultFactory->create(ResultFactory::TYPE_PAGE);

        $result->setHttpResponseCode(self::FORBIDDEN);

        return $result;
    }
}
