<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Database;
use Infrangible\Core\Helper\Product;
use Infrangible\Core\Helper\Stores;
use Magento\Framework\App\Request\Http;
use Magento\UrlRewrite\Model\UrlFinderInterface;
use Magento\UrlRewrite\Service\V1\Data\UrlRewrite;

/**
 * Finds all paths under which the requested page can be opened.
 *
 * A product, for example, can be opened with its URL key, with the paths of its categories and with
 * catalog/product/view/id/<ID>. A rule for one of them applies to all of them, otherwise it could be bypassed.
 */
class PageResolver
{
    private const PRODUCT = 'product';

    /** Pages of products, categories and CMS pages by their action name: type of the URL rewrites and parameters. */
    private const ENTITIES = [
        'catalog_product_view'    => [self::PRODUCT, ['id']],
        'catalog_product_gallery' => [self::PRODUCT, ['id']],
        'review_product_list'     => [self::PRODUCT, ['id']],
        'review_product_listajax' => [self::PRODUCT, ['id']],
        'sendfriend_product_send' => [self::PRODUCT, ['id']],
        'checkout_cart_configure' => [self::PRODUCT, ['product_id']],
        'swatches_ajax_media'     => [self::PRODUCT, ['product_id']],
        'catalog_category_view'   => ['category', ['id']],
        'cms_page_view'           => ['cms-page', ['page_id', 'id']]
    ];

    private const HOME_ACTION = 'cms_index_index';

    /**
     * @param PathNormalizer $pathNormalizer
     * @param UrlFinderInterface $urlFinder
     * @param Stores $storeHelper
     * @param Product $productHelper
     * @param Database $databaseHelper
     * @param Variables $variables
     */
    public function __construct(
        protected PathNormalizer $pathNormalizer,
        protected UrlFinderInterface $urlFinder,
        protected Stores $storeHelper,
        protected Product $productHelper,
        protected Database $databaseHelper,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the requested page.
     *
     * @param Http $request
     *
     * @return Page
     */
    public function resolve(Http $request): Page
    {
        $actionName = strtolower($this->variables->stringValue($request->getFullActionName()));

        $route = sprintf(
            '%s/%s/%s',
            $this->variables->stringValue($request->getFrontName()),
            $this->variables->stringValue($request->getControllerName()),
            $this->variables->stringValue($request->getActionName())
        );

        $paths = [
            $this->variables->stringValue($request->getOriginalPathInfo()),
            $this->variables->stringValue($request->getPathInfo()),
            $route,
            (string)preg_replace('#/index$#i', '', $route),
            (string)preg_replace('#(/index){1,2}$#i', '', $route)
        ];

        array_push($paths, ...$this->getEntityPaths($request, $actionName));

        $paths = array_map($this->pathNormalizer->normalize(...), $paths);

        return new Page($actionName, array_values(array_unique($this->addHomePage($paths, $actionName))));
    }

    /**
     * Returns the paths of the URL rewrites of the product, category or CMS page.
     *
     * @param Http $request
     * @param string $actionName
     *
     * @return string[]
     */
    private function getEntityPaths(Http $request, string $actionName): array
    {
        if (! array_key_exists($actionName, self::ENTITIES)) {
            return [];
        }

        [$entityType, $parameters] = self::ENTITIES[ $actionName ];

        foreach ($parameters as $parameter) {
            $entityId = (int)$this->variables->stringValue($request->getParam($parameter));

            if ($entityId > 0) {
                $paths = $this->getRewritePaths($entityType, [$entityId]);

                return $entityType === self::PRODUCT ? $this->addCategoryPaths($paths, $entityId) : $paths;
            }
        }

        return [];
    }

    /**
     * Returns the paths of the URL rewrites of products, categories or CMS pages in the current store view.
     *
     * @param string $entityType
     * @param int[] $entityIds
     *
     * @return string[]
     */
    private function getRewritePaths(string $entityType, array $entityIds): array
    {
        $rewrites = $this->urlFinder->findAllByData(
            [
                UrlRewrite::ENTITY_TYPE => $entityType,
                UrlRewrite::ENTITY_ID   => $entityIds,
                UrlRewrite::STORE_ID    => $this->storeHelper->getStoreId()
            ]
        );

        return array_map(
            static fn (UrlRewrite $rewrite): string => (string)$rewrite->getRequestPath(),
            array_values($rewrites)
        );
    }

    /**
     * Adds the paths of a product below its categories and their parents.
     *
     * Depending on the settings, Magento has no URL rewrites for them, but opens them nevertheless.
     *
     * @param string[] $productPaths
     * @param int $productId
     *
     * @return string[]
     */
    private function addCategoryPaths(array $productPaths, int $productId): array
    {
        $dbAdapter = $this->databaseHelper->getDefaultConnection();
        $categoryIds = $this->productHelper->getCategoryIds($dbAdapter, [$productId]);

        if (! array_key_exists($productId, $categoryIds)) {
            return $productPaths;
        }

        $suffix = $this->variables->stringValue($this->storeHelper->getStoreConfig('catalog/seo/category_url_suffix'));
        $categoryIds = array_map($this->variables->intValue(...), $categoryIds[ $productId ]);
        $paths = $productPaths;

        foreach ($this->getRewritePaths('category', $categoryIds) as $categoryPath) {
            if ($suffix !== '' && str_ends_with($categoryPath, $suffix)) {
                $categoryPath = substr($categoryPath, 0, -strlen($suffix));
            }

            $prefix = '';

            foreach (explode('/', $categoryPath) as $urlKey) {
                $prefix .= $urlKey . '/';

                foreach ($productPaths as $productPath) {
                    $paths[] = $prefix . $productPath;
                }
            }
        }

        return $paths;
    }

    /**
     * The home page has an empty path, and also the path of its CMS page.
     *
     * @param string[] $paths
     * @param string $actionName
     *
     * @return string[]
     */
    private function addHomePage(array $paths, string $actionName): array
    {
        $homePage = $this->variables->stringValue($this->storeHelper->getStoreConfig('web/default/cms_home_page'));
        $homePath = $this->pathNormalizer->normalize(explode('|', $homePage)[ 0 ]);

        if ($actionName === self::HOME_ACTION) {
            $paths[] = '';
            $paths[] = $homePath;
        } elseif ($actionName === 'cms_page_view' && in_array($homePath, $paths, true)) {
            $paths[] = '';
        }

        return $paths;
    }
}
