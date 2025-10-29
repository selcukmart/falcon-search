<?php
/**
 * @author selcukmart <admin@hostingdevi.com>
 * 26.08.2023
 * 09:21
 */

namespace Sayfa\GelismisArama\CustomSearch\MailStatus;

use insan\Kul;
use insan\Kullanici;
use insan\Ogrenciler;
use insan\Veli\VeliV3ForManagement;
use Sayfa\Dom;
use Sayfa\GelismisArama\AdaptiveSearch;
use Sayfa\GelismisArama\CustomSearch\CustomSearchInterface;

class MotherMailStatus implements CustomSearchInterface
{

    public function __construct()
    {
    }

    public static function searchArray(): array
    {
        $vtable2  = Kul::table();
        $vtable2_as = Kul::TABLE_AS;

        $vtable27 = Kullanici::table();
        $vtable27_as = Kullanici::TABLE_AS . '3';

        return [
            'type' => 'select',
            'variables' => [
                'field' => Dom::base64([static::class, 'sql']),
                'label' => 'Anne Maili Olan Olmayan Öğrenciler',
                'secenekler' => [
                    '1' => ' Maili Olanlar',
                    '2' => ' Maili Olmayanlar'
                ],
                'label_tag' => 'th',
                'multiple' => false,
                'sql' => [
                    'select' => " $vtable27_as.mail AS ANNE_MAIL, ",
                    'join' => [
                        "LEFT JOIN " . $vtable27 . " " . $vtable27_as . " ON " . $vtable27_as . ".id=" . $vtable2_as . ".mother_id 
    AND " . $vtable27_as . ".tip='" . Kullanici::TIP . "'
    AND " . $vtable27_as . ".ana_yetki_id='" . VeliV3ForManagement::ANA_YETKI_ID . "'",
                    ]
                ]
            ],
            'make_order' => false,
            'make_group' => false
        ];
    }

    public static function sql(AdaptiveSearch $adaptiveSearch): string
    {
        $vtable29_as = Kul::TABLE_AS . '7';
        if ($adaptiveSearch->aranan == 1) {
            return " AND( " . $vtable29_as . ".mail is NOT NULL OR  " . $vtable29_as . ".mail!='')  ";
        }

        if ($adaptiveSearch->aranan == 2) {
            return " AND( " . $vtable29_as . ".mail is NULL OR  " . $vtable29_as . ".mail='')  ";
        }
        return '';
    }
}