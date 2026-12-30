<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Plugin\Framework\App;

use Closure;
use Infrangible\AccessRules\Helper\Data;
use Magento\Authorization\Model\UserContextInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Response\Http as Response;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;

/**
 * Refuses GraphQL requests of guests, if it is set. Only used in the area graphql.
 */
class FrontControllerInterface
{
    private const UNAUTHORIZED = 401;

    /**
     * @param Data $helper
     * @param UserContextInterface $userContext
     * @param Response $response
     */
    public function __construct(
        protected Data $helper,
        protected UserContextInterface $userContext,
        protected Response $response
    ) {
    }

    /**
     * Answers requests of guests with an error, before the cache of GraphQL is read.
     *
     * @param \Magento\Framework\App\FrontControllerInterface $subject
     * @param Closure $proceed
     * @param RequestInterface $request
     *
     * @return ResponseInterface|ResultInterface
     * @noinspection PhpUnusedParameterInspection
     */
    public function aroundDispatch(
        \Magento\Framework\App\FrontControllerInterface $subject,
        Closure $proceed,
        RequestInterface $request
    ): ResponseInterface|ResultInterface {
        if (! $this->helper->isGraphQlRestricted() || (int)$this->userContext->getUserId() > 0) {
            return $proceed($request);
        }

        $this->response->setNoCacheHeaders();
        $this->response->setHttpResponseCode(self::UNAUTHORIZED);
        $this->response->representJson(
            (string)json_encode(['errors' => [['message' => __('Please sign in to open this page.')->render()]]])
        );

        return $this->response;
    }
}
