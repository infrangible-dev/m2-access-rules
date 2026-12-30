<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\AccessRules\Model;

/**
 * Brings paths into the same form, so that different spellings of an address match the same rule.
 */
class PathNormalizer
{
    /**
     * Returns the path in lower case, decoded, without slashes at the beginning and the end.
     *
     * @param string $path
     *
     * @return string
     */
    public function normalize(string $path): string
    {
        // phpcs:ignore Magento2.Functions.DiscouragedFunction -- the path of an address, which is only compared
        $path = rawurldecode($path);
        $path = (string)preg_replace('#/{2,}#', '/', $path);

        return mb_strtolower(trim($path, "/ \t\r\n"));
    }

    /**
     * Returns the path of an address that was entered in a rule, without domain, index.php, parameters and anchor.
     *
     * @param string $address
     *
     * @return string
     */
    public function normalizeAddress(string $address): string
    {
        $path = (string)preg_replace('#^https?://[^/]*#i', '', trim($address));
        $path = (string)preg_replace('/[?\#].*$/s', '', $path);

        return (string)preg_replace('#^index\.php(/|$)#', '', $this->normalize($path));
    }
}
