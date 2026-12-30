<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Observer;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\AccessRules\Helper\Data;
use Infrangible\AccessRules\Model\AccessChecker;
use Infrangible\AccessRules\Model\PageResolver;
use Infrangible\AccessRules\Model\ResourceModel\Rule;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Action\Forward;
use Magento\Framework\App\Action\Redirect;
use Magento\Framework\App\ActionFlag;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\App\Request\Http as Request;
use Magento\Framework\App\Response\Http as Response;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\UrlInterface;

/**
 * Checks the rules before a page is opened. Guests get to the login and back to the page afterwards, customers without
 * access to a page that says so.
 */
class CheckAccess implements ObserverInterface
{
    private const FORBIDDEN = 403;

    /** Otherwise Magento adds the parameters of the requested page. */
    private const WITHOUT_QUERY = ['_query' => []];

    /**
     * @param Data $helper
     * @param Rule $ruleResource
     * @param PageResolver $pageResolver
     * @param AccessChecker $accessChecker
     * @param Stores $storeHelper
     * @param Session $customerSession
     * @param Request $request
     * @param Response $response
     * @param ActionFlag $actionFlag
     * @param ManagerInterface $messageManager
     * @param UrlInterface $url
     * @param Variables $variables
     */
    public function __construct(
        protected Data $helper,
        protected Rule $ruleResource,
        protected PageResolver $pageResolver,
        protected AccessChecker $accessChecker,
        protected Stores $storeHelper,
        protected Session $customerSession,
        protected Request $request,
        protected Response $response,
        protected ActionFlag $actionFlag,
        protected ManagerInterface $messageManager,
        protected UrlInterface $url,
        protected Variables $variables
    ) {
    }

    /**
     * Checks the requested page.
     *
     * @param Observer $observer
     *
     * @return void
     * @throws LocalizedException
     */
    public function execute(Observer $observer): void
    {
        $action = $observer->getEvent()->getData('controller_action');

        // the page they lead to is checked itself
        if ($action instanceof Forward || $action instanceof Redirect) {
            return;
        }

        $conditions = $this->ruleResource->getConditions($this->storeHelper->getWebsiteId());

        if ($conditions === []) {
            return;
        }

        $page = $this->pageResolver->resolve($this->request);

        if ($this->helper->isOpen($page)) {
            return;
        }

        $isLoggedIn = $this->customerSession->isLoggedIn();
        $customerGroupId = $isLoggedIn ? $this->variables->intValue($this->customerSession->getCustomerGroupId()) : 0;

        if (! $this->accessChecker->isAllowed($conditions, $page, $isLoggedIn, $customerGroupId)) {
            $this->deny($isLoggedIn);
        }
    }

    /**
     * Answers the request instead of the page.
     *
     * @param bool $isLoggedIn
     *
     * @return void
     */
    private function deny(bool $isLoggedIn): void
    {
        $this->actionFlag->set('', ActionInterface::FLAG_NO_DISPATCH, '1');
        $this->response->setNoCacheHeaders();

        if ($this->request->isAjax()) {
            $message = $isLoggedIn ? __('You do not have access to this page.') :
                __('Please sign in to open this page.');

            $this->response->setHttpResponseCode(self::FORBIDDEN);
            $this->response->representJson((string)json_encode(['error' => true, 'message' => $message->render()]));
        } elseif ($isLoggedIn) {
            $this->response->setRedirect($this->url->getUrl('access_rules/denied', self::WITHOUT_QUERY));
        } else {
            if ($this->request->isGet()) {
                $this->customerSession->setBeforeAuthUrl($this->url->getCurrentUrl());
            }

            $this->messageManager->addNoticeMessage(__('Please sign in to open this page.')->render());
            $this->response->setRedirect($this->url->getUrl('customer/account/login', self::WITHOUT_QUERY));
        }
    }
}
