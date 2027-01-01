# Infrangible Access Rules

Restricts pages of the shop to logged-in customers or to certain customer groups, for example the whole shop of a
wholesaler, a category or the checkout.

## How it works

Rules are managed under Infrangible Solutions > Access Rules, each for one website:

- **Restriction:** the pages can only be opened by logged-in customers or by selected customer groups. If several
  restrictions apply to a page, all of them have to be met.
- **Exception:** the pages can be opened despite the restrictions, by everyone, logged-in customers or selected customer
  groups.

| Pages                       | Example                          | Applies to                                       |
|-----------------------------|----------------------------------|--------------------------------------------------|
| All pages                   |                                  | the whole shop                                   |
| Pages with this path        | `gear/bags.html`, `gear/*`       | one page, everything below a path                |
| Pages with this action name | `catalog_product_view`, `checkout_*` | all pages of a kind                          |

`*` stands for any characters. Upper and lower case do not matter, and an address can be pasted as it is. An empty path
is the home page.

**Guests** are sent to the login and back to the requested page afterwards, unless Magento is set to always show the
account after the login. **Customers without access** see a page that says so. AJAX requests get the status 403.

## No bypass

Magento can open the same page with different addresses. A rule for one of them applies to all:

- `joust-duffle-bag.html`, `gear/bags/joust-duffle-bag.html` and `catalog/product/view/id/1`,
- products also below their categories: `gear/*` closes all products of the category, even if they are opened without the
  path of the category. A product that is also in an open category is closed as well; an exception opens it again.
- also with `index.php`, a slash at the end, double slashes or encoded characters.

Pages from the page cache are delivered without checking rules. For this reason the page cache is cleaned whenever a rule
is saved or deleted. Magento keeps separate cached pages for guests and for each customer group.

## Pages that are always open

`robots.txt`, login, logout, forgotten password, confirmation of the account, the captcha, private data of the page header, the switch
of store view and currency and the page for unknown addresses. Creating an account is also open; this can be turned off.

If all pages are restricted, add exceptions for the pages that guests have to be able to read, for example the legal
notice and the privacy policy. Pages that other systems call, such as notifications of payment providers, also need an
exception, for example with the action name `paypal_ipn_*`.

## What is not covered

- **Products in lists:** a restricted product still appears in categories, the search and the sitemap with its name and
  price. Only its page is closed.
- **REST API:** it has its own permissions. Magento does not give guests access to the catalog by default.
- **GraphQL:** returns products and prices to guests, no matter which rules there are. If the shop front does not use it,
  the login can be required for all GraphQL requests, see "Configuration".
- **Files** such as images in `pub/media`.

## Configuration

Stores > Configuration > Infrangible Solutions > Access Rules, per store view.

| Setting                   | Default | Description                                                              |
|---------------------------|---------|--------------------------------------------------------------------------|
| Allow Registration        | Yes     | new customers can create an account even if all pages are restricted     |
| Require Login for GraphQL | No      | GraphQL requests without the token of a customer are refused             |

## Hyvä

Hyvä themes are supported without another module.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-access-rules
bin/magento module:enable Infrangible_AccessRules
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Access Rules is licensed under the MIT License - see the LICENSE file for details.
