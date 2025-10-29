<?php
/**
 * @author selcukmart <admin@hostingdevi.com>
 * 26.08.2023
 * 09:04
 */

namespace Sayfa\GelismisArama\CustomSearch;


use insan\Kul;
use Sayfa\Dom;
use Sayfa\GelismisArama\AdaptiveSearch;

class StudentsWithoutPhoto implements CustomSearchInterface
{
    public function __construct()
    {
    }


    public static function searchArray(): array
    {
        return [
            'type' => 'select',
            'variables' => [
                'field' => Dom::base64([static::class, 'sql']),
                'label' => 'Fotoğrafı Olan Olmayan Öğrenciler',
                'secenekler' => [
                    '1' => 'Foto Var Olanlar',
                    '2' => 'Foto Olmayanlar'
                ],
                'label_tag' => 'th',
                'multiple' => false
            ],
            'make_order' => false,
            'make_group' => false
        ];
    }

    public static function sql(AdaptiveSearch $adaptiveSearch): string
    {
        $vtable_as = Kul::TABLE_AS;
        if ($adaptiveSearch->aranan == 1) {
            return " AND( " . $vtable_as . ".foto is NOT NULL OR  " . $vtable_as . ".foto!='')  ";
        }

        if ($adaptiveSearch->aranan == 2) {
            return " AND( " . $vtable_as . ".foto is NULL OR  " . $vtable_as . ".foto='')  ";
        }
        return '';

    }

    public function __destruct()
    {

    }
}