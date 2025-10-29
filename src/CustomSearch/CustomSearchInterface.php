<?php
/**
 * @author selcukmart <admin@hostingdevi.com>
 * 26.08.2023
 * 09:22
 */

namespace Sayfa\GelismisArama\CustomSearch;

use Sayfa\GelismisArama\AdaptiveSearch;

interface CustomSearchInterface
{
    public function __construct();

    public static function searchArray(): array;

    public static function sql(AdaptiveSearch $adaptiveSearch): string;
}