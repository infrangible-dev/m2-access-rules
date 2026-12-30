<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Test\Unit\Model;

use Infrangible\AccessRules\Model\AccessChecker;
use Infrangible\AccessRules\Model\Condition;
use Infrangible\AccessRules\Model\Page;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests who may open a page. The page is a bag that can also be opened with its internal path.
 */
class AccessCheckerTest extends TestCase
{
    /**
     * Checks the access of a guest, a customer of the group 1 and a customer of the group 2.
     *
     * @param Condition[] $conditions
     * @param bool $guest
     * @param bool $general
     * @param bool $wholesale
     *
     * @dataProvider getConditions
     * @return void
     */
    #[DataProvider('getConditions')]
    public function testIsAllowed(array $conditions, bool $guest, bool $general, bool $wholesale): void
    {
        $checker = new AccessChecker();
        $page = new Page('catalog_product_view', ['gear/bag.html', 'catalog/product/view']);

        $this->assertSame($guest, $checker->isAllowed($conditions, $page, false, 0));
        $this->assertSame($general, $checker->isAllowed($conditions, $page, true, 1));
        $this->assertSame($wholesale, $checker->isAllowed($conditions, $page, true, 2));
    }

    /**
     * Returns the rules and who may open the page.
     *
     * @return array<string, array{Condition[], bool, bool, bool}>
     */
    public static function getConditions(): array
    {
        $all = new Condition('restriction', 'all', '', 'logged_in', []);
        $wholesale = new Condition('restriction', 'path', 'gear/*', 'groups', [2]);

        return [
            'no rules'            => [[], true, true, true],
            'all pages'           => [[$all], false, true, true],
            'groups'              => [[$wholesale], false, false, true],
            'both'                => [[$all, $wholesale], false, false, true],
            'internal path'       => [
                [new Condition('restriction', 'path', 'catalog/product/view', 'logged_in', [])],
                false,
                true,
                true
            ],
            'action name'         => [
                [new Condition('restriction', 'action', 'catalog_*', 'logged_in', [])],
                false,
                true,
                true
            ],
            'other path'          => [
                [new Condition('restriction', 'path', 'gear', 'logged_in', [])],
                true,
                true,
                true
            ],
            'dot is no wildcard'  => [
                [new Condition('restriction', 'path', 'gear/bag-html', 'logged_in', [])],
                true,
                true,
                true
            ],
            'guests selected'     => [
                [new Condition('restriction', 'all', '', 'groups', [0, 1])],
                true,
                true,
                false
            ],
            'exception for all'   => [
                [$all, new Condition('exception', 'path', 'gear/bag.html', 'everyone', [])],
                true,
                true,
                true
            ],
            'exception for group' => [
                [new Condition('exception', 'path', 'gear/*', 'groups', [1]), $wholesale],
                false,
                true,
                true
            ],
            'unknown customers'   => [
                [new Condition('restriction', 'all', '', 'other', [])],
                false,
                false,
                false
            ]
        ];
    }
}
