<?php
/**
 * @author selcukmart <admin@hostingdevi.com>
 * 26.08.2023
 * 09:21
 */

namespace Sayfa\GelismisArama\CustomSearch\PhoneNumberStatus;

use insan\Kul;
use Sayfa\Dom;
use Sayfa\GelismisArama\AdaptiveSearch;
use Sayfa\GelismisArama\CustomSearch\CustomSearchInterface;

class StudentPhoneNumberStatus implements CustomSearchInterface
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
                'label' => 'Öğrenci Telefon Numarası Olan Olmayan Öğrenciler',
                'secenekler' => [
                    '1' => ' Telefon Numarası Olanlar',
                    '2' => ' Telefon Numarası Olmayanlar'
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
        $vtable2_as = Kul::TABLE_AS;
        if ($adaptiveSearch->aranan == 1) {
            return " AND( " . $vtable2_as . ".cep_tel is NOT NULL OR  " . $vtable2_as . ".cep_tel!='')  ";
        }

        if ($adaptiveSearch->aranan == 2) {
            return " AND( " . $vtable2_as . ".cep_tel is NULL OR  " . $vtable2_as . ".cep_tel='')  ";
        }
        return '';
    }
}