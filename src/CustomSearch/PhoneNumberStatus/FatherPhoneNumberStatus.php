<?php
/**
 * @author selcukmart <admin@hostingdevi.com>
 * 26.08.2023
 * 09:21
 */

namespace Sayfa\GelismisArama\CustomSearch\PhoneNumberStatus;

use insan\Kul;
use insan\Kullanici;
use insan\Ogrenciler;
use insan\Veli\VeliV3ForManagement;
use Sayfa\Dom;
use Sayfa\GelismisArama\AdaptiveSearch;
use Sayfa\GelismisArama\CustomSearch\CustomSearchInterface;

class FatherPhoneNumberStatus implements CustomSearchInterface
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

        $vtable28 = Kul::table();
        $vtable28_as = Kul::TABLE_AS . '6';

        return [
            'type' => 'select',
            'variables' => [
                'field' => Dom::base64([static::class, 'sql']),
                'label' => 'Baba Telefon Numarası Olan Olmayan Öğrenciler',
                'secenekler' => [
                    '1' => ' Telefon Numarası Olanlar',
                    '2' => ' Telefon Numarası Olmayanlar'
                ],
                'label_tag' => 'th',
                'multiple' => false,
                'sql' => [
                    'select' => " $vtable28_as.cep_tel AS BABA_CEP_TEL, ",
                    'join' => [
                        "LEFT JOIN " . $vtable26 . " " . $vtable26_as . " ON " . $vtable26_as . ".id=" . $vtable2_as . ".father_id 
    AND " . $vtable26_as . ".tip='" . Kullanici::TIP . "'
    AND " . $vtable26_as . ".ana_yetki_id='" . VeliV3ForManagement::ANA_YETKI_ID . "'",
                        "LEFT JOIN " . $vtable28 . " " . $vtable28_as . " ON " . $vtable28_as . ".id=" . $vtable26_as . ".huv_id"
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
            return " AND( " . $vtable28_as . ".cep_tel is NOT NULL OR  " . $vtable28_as . ".cep_tel!='')  ";
        }

        if ($adaptiveSearch->aranan == 2) {
            return " AND( " . $vtable28_as . ".cep_tel is NULL OR  " . $vtable28_as . ".cep_tel='')  ";
        }
        return '';
    }
}