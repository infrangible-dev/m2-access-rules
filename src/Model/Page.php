<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Model;

/**
 * A page of the shop with everything rules can refer to.
 */
class Page
{
    /**
     * @param string $actionName full action name in lower case, for example catalog_product_view
     * @param string[] $paths all paths under which the page can be opened, normalized
     */
    public function __construct(private readonly string $actionName, private readonly array $paths)
    {
    }

    /**
     * Returns the full action name in lower case.
     *
     * @return string
     */
    public function getActionName(): string
    {
        return $this->actionName;
    }

    /**
     * Returns the paths under which the page can be opened.
     *
     * @return string[]
     */
    public function getPaths(): array
    {
        return $this->paths;
    }
}
