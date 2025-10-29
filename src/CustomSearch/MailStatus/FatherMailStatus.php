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

class FatherMailStatus implements CustomSearchInterface
{

    public function __construct()
    {
    }

    public static function searchArray(): array
    {
        $vtable2  = Kul::table();
        $vtable2_as = Kul::TABLE_AS;

        $vtable26 = Kullanici::table();
        $vtable26_as = Kullanici::TABLE_AS . '2';

        return [
            'type' => 'select',
            'variables' => [
                'field' => Dom::base64([static::class, 'sql']),
                'label' => 'Baba Maili Olan Olmayan Öğrenciler',
                'secenekler' => [
                    '1' => ' Maili Olanlar',
                    '2' => ' Maili Olmayanlar'
                ],
                'label_tag' => 'th',
                'multiple' => false,
                'sql' => [
                    'select' => " $vtable26_as.mail AS BABA_MAIL, ",
                    'join' => [
                        "LEFT JOIN " . $vtable26 . " " . $vtable26_as . " ON " . $vtable26_as . ".id=" . $vtable2_as . ".father_id 
    AND " . $vtable26_as . ".tip='" . Kullanici::TIP . "'
    AND " . $vtable26_as . ".ana_yetki_id='" . VeliV3ForManagement::ANA_YETKI_ID . "'"
                    ]
                ]
            ],
            'make_order' => false,
            'make_group' => false
        ];
    }

    public static function sql(AdaptiveSearch $adaptiveSearch): string
    {
        $vtable28_as = Kul::TABLE_AS . '6';
        if ($adaptiveSearch->aranan == 1) {
            return " AND( " . $vtable28_as . ".mail is NOT NULL OR  " . $vtable28_as . ".mail!='')  ";
        }

        if ($adaptiveSearch->aranan == 2) {
            return " AND( " . $vtable28_as . ".mail is NULL OR  " . $vtable28_as . ".mail='')  ";
        }
        return '';
    }
}