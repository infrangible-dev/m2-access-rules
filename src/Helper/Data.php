<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Helper;

use Infrangible\AccessRules\Model\Page;
use Infrangible\Core\Helper\Stores;

/**
 * Settings of the access rules.
 */
class Data
{
    private const CONFIG_PATH = 'infrangible_accessrules/general/';

    /** Pages that always stay open, since customers could not sign in otherwise or the shop would not work. */
    private const OPEN_ACTIONS = [
        '_noroute_index',
        'cms_noroute_index',
        'cms_index_noroute',
        'cms_index_nocookies',
        'cms_index_defaultnoroute',
        'cms_index_defaultnocookies',
        'customer_account_login',
        'customer_account_loginpost',
        'customer_account_logout',
        'customer_account_logoutsuccess',
        'customer_account_confirm',
        'customer_account_confirmation',
        'customer_account_forgotpassword',
        'customer_account_forgotpasswordpost',
        'customer_account_createpassword',
        'customer_account_resetpasswordpost',
        'customer_ajax_login',
        'customer_ajax_logout',
        'customer_section_load',
        'captcha_refresh_index',
        'loginascustomer_login_index',
        'page_cache_block_esi',
        'page_cache_block_render',
        'directory_currency_switch',
        'stores_store_redirect',
        'stores_store_switchaction',
        'stores_store_switchrequest',
        'infrangible_accessrules_denied_index'
    ];

    /** Its router sets no action name. */
    private const ROBOTS_PATH = 'robots.txt';

    private const REGISTRATION_ACTIONS = ['customer_account_create', 'customer_account_createpost'];

    /**
     * @param Stores $storeHelper
     */
    public function __construct(protected Stores $storeHelper)
    {
    }

    /**
     * Tells whether a page is open, no matter which rules there are.
     *
     * @param Page $page
     *
     * @return bool
     */
    public function isOpen(Page $page): bool
    {
        $actionName = $page->getActionName();

        return in_array($actionName, self::OPEN_ACTIONS, true) ||
            in_array(self::ROBOTS_PATH, $page->getPaths(), true) ||
            (in_array($actionName, self::REGISTRATION_ACTIONS, true) &&
                $this->storeHelper->getStoreConfigFlag(self::CONFIG_PATH . 'allow_registration', true));
    }

    /**
     * Tells whether GraphQL needs a logged-in customer.
     *
     * @return bool
     */
    public function isGraphQlRestricted(): bool
    {
        return $this->storeHelper->getStoreConfigFlag(self::CONFIG_PATH . 'restrict_graphql');
    }
}
