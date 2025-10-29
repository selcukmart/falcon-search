<?php
/**
 * @author selcukmart <admin@hostingdevi.com>
 * 26.08.2023
 * 09:21
 */

namespace Sayfa\GelismisArama\CustomSearch\AppStatusOf;

use insan\Kul;
use insan\Kullanici;
use insan\Ogrenciler;
use insan\Veli\VeliV3ForManagement;
use Sayfa\Dom;
use Sayfa\GelismisArama\AdaptiveSearch;
use Sayfa\GelismisArama\CustomSearch\CustomSearchInterface;

class MotherAppStatus implements CustomSearchInterface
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

        $vtable29 = Kul::table();
        $vtable29_as = Kul::TABLE_AS . '7';


        return [
            'type' => 'select',
            'variables' => [
                'field' => $vtable29_as.'@has_device_application',
                'label' => 'Anne App Durumu',
                'secenekler' => [
                    '0' => ' Uygulama Yok',
                    '1' => ' Uygulama Yüklü'
                ],
                'label_tag' => 'th',
                'multiple' => false,
                'sql' => [
                    // has_device_application as uppercase
                    'select' => " $vtable29_as.has_device_application AS ANNE_HAS_DEVICE_APPLICATION, ",
                    'join' => [
                        "LEFT JOIN " . $vtable27 . " " . $vtable27_as . " ON " . $vtable27_as . ".id=" . $vtable2_as . ".mother_id 
    AND " . $vtable27_as . ".tip='" . Kullanici::TIP . "'
    AND " . $vtable27_as . ".ana_yetki_id='" . VeliV3ForManagement::ANA_YETKI_ID . "'",
                        "LEFT JOIN " . $vtable29 . " " . $vtable29_as . " ON " . $vtable29_as . ".id=" . $vtable27_as . ".huv_id"
                    ]
                ]
            ],
            'make_order' => false,
            'make_group' => false
        ];
    }

    public static function sql(AdaptiveSearch $adaptiveSearch): string
    {
        return '';
    }
}