<?php
/**
 * @author selcukmart <admin@hostingdevi.com>
 * 26.08.2023
 * 09:21
 */

namespace Sayfa\GelismisArama\CustomSearch\AppStatusOf;

use insan\Kul;
use Sayfa\Dom;
use Sayfa\GelismisArama\AdaptiveSearch;
use Sayfa\GelismisArama\CustomSearch\CustomSearchInterface;

class StudentAppStatus implements CustomSearchInterface
{

    public function __construct()
    {
    }

    public static function searchArray(): array
    {
        $vtable2  = Kul::table();
        $vtable2_as = Kul::TABLE_AS;
        return [
            'type' => 'select',
            'variables' => [
                'field' => $vtable2_as.'@has_device_application',
                'label' => 'Öğrenci App Durumu',
                'secenekler' => [
                    '0' => ' Uygulama Yok',
                    '1' => ' Uygulama Yüklü'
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
    }
}