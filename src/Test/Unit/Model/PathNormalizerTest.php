<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Test\Unit\Model;

use Infrangible\AccessRules\Model\PathNormalizer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests that different spellings of an address lead to the same path.
 */
class PathNormalizerTest extends TestCase
{
    /**
     * Checks an address that was entered in a rule.
     *
     * @param string $address
     * @param string $expected
     *
     * @dataProvider getAddresses
     * @return void
     */
    #[DataProvider('getAddresses')]
    public function testNormalizeAddress(string $address, string $expected): void
    {
        $this->assertSame($expected, (new PathNormalizer())->normalizeAddress($address));
    }

    /**
     * Returns addresses and their paths.
     *
     * @return array<string, array{string, string}>
     */
    public static function getAddresses(): array
    {
        return [
            'path'       => ['gear/bags.html', 'gear/bags.html'],
            'slashes'    => ['//gear///bags.html/', 'gear/bags.html'],
            'case'       => ['Gear/Bags.HTML', 'gear/bags.html'],
            'encoded'    => ['gear/%62ags.html', 'gear/bags.html'],
            'umlaut'     => ['B%C3%9CROST%C3%9CHLE', 'bürostühle'],
            'address'    => ['https://www.example.com/index.php/gear/bags.html?p=2#top', 'gear/bags.html'],
            'home page'  => ['https://www.example.com/', ''],
            'index.php'  => ['index.php', ''],
            'only start' => ['index.phpinfo', 'index.phpinfo'],
            'wildcard'   => [' gear/* ', 'gear/*']
        ];
    }
}
