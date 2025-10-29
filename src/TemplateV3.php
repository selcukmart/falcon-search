<?php

/**
 * Copyright (c) ONLINEKURUM.COM 2018.
 */

namespace Sayfa\GelismisArama;

use App\MartCodeAdvancedSearch\MartCodeAdvancedSearchGraphData;
use Exception;
use Sayfa\Form;
use Sayfa\GelismisArama\AdvancedSearchHTML\SearchAreaSelectionDropDown;
use Sayfa\GelismisArama\Sessions\FieldLabel;
use Sayfa\JS;
use Sayfa\PageSession;
use Sayfa\Sayfa;
use Sayfa\Siralama;
use Sayfa\StringOperations;
use Sayfa\Template;
use Zaman;

class TemplateV3
{

    public const MAX_AREA = 4;
    public const PART1 = 'SO';
    public const PART2 = 'ARAMAALANI';
    public const NAME = '{PART1}{AYRAC1}{PART2}{AYRAC2}{FIELD}';
    public const ARALIK_YAKALAMA_NAME = '{PART1}{AYRAC1}{PART2}{AYRAC2}ARALIK_YAKALA_{NUM}XYXYXYXYXY{FIELD}';
    public const GRUP_NAME = '{PART1}{AYRAC1}{PART2}{AYRAC2}GRUPXYXYXYXYXY{FIELD}';
    public const GRUP_ID = '{PART1}{AYRAC1}{PART2}{AYRAC2}GRUPXYXYXYXYXY{FIELD}';
    public const ID = '{PART1}{AYRAC1}{PART2}{AYRAC2}{FIELD}';
    public const TIP_AYRACI = 'XYXYXYXYXY';
    public const AYRAC1 = '__';
    public const AYRAC2 = '___';
    public const VALUE = '{PART1}{AYRAC1}{FIELD}';
    public const ARALIK_YAKALAMA_VALUE = '{PART1}{AYRAC1}ARALIK_YAKALA_{NUM}XYXYXYXYXY{FIELD}';
    public const GRUP_VALUE = '{PART1}{AYRAC1}GRUPXYXYXYXYXY{FIELD}';
    public const GRUP_VALUE_ONEK = '{PART1}{AYRAC1}GRUPXYXYXYXYXY';
    public const CSS_CLASS = 'form-control input-small';
    public const SIZE = 8;
    public const TD = '<td {EKSTRA}>{VERI}</td>';
    public const TH = '<th {EKSTRA}>{VERI}</th>';
    public const DIV_ROW = '{VERI}';
    public const DIV = '<div {ATTRIBUTES} style="display:{DISPLAY};{STYLE} /**height: 150px !important;*/" class="col-sm-{SM} advanced-search-column " {EKSTRA}>{VERI}</div>';
    public const DIV2 = '<div {ATTRIBUTES} style="display:{DISPLAY};{STYLE} /**height: 150px !important;*/" class="col-sm-{SM}" {EKSTRA}>{VERI}</div>';
    public const LABEL = '<div class="page-header" style="margin:20px 0 5px !important" {EKSTRA}>{VERI}</div>';
    public const AS_FIELD = '{AS}XYXYXYXYXY{FIELD}';
    public const ARALIK_YAKALAMA = 'ARALIK_YAKALA_{NUM}';
    public const GRUPLAMA = 'GRUP';
    public const CAPSULATED_DIV = '<div class="form">
<form action="{ACTION_URL}" method="post" enctype="application/x-www-form-urlencoded"'
    . ' name="SO_search" id="SO_search" class="form-horizontal form-label-stripped">
<div id="arama_tablosu" class="row form-body">'
    . '{SIRALAMA}{ARAMA}
</div>{BUTONLAR}
</form>
</div>';

    public static array $label = [
        'ad' => 'Ad',
        'soyad' => 'Soyad',
        'durum' => 'Durum',
        'id' => 'No',
        'tarih' => 'İşlem Tarihi',
        'antrenman_tarihi' => 'Antrenman Tarihi',
        'cep_tel' => 'Cep Telefonu',
        'mail' => 'Mail',
        'calisma_durumu' => 'İş Durumu',
        'ise_baslama_tarihi' => 'İşe Başlama Tarihi',
        'yoklama_id' => 'Yoklama No',
        'anahtar' => 'Anahtar',
        'birinci_deger' => 'Birinci Değer',
        'ikinci_deger' => 'İkinci Değer',
        'katsayi' => 'Katsayı',
        'odenen' => 'Ödenen',
        'gelir_gider_id' => 'Gelir Gider No',
        'yil' => 'Yıl',
        'odeme_secenekleri' => 'Ödeme Seçenekleri',
        'odeme_tarihi' => 'Vade Tarihi',
        'odenme_tarihi' => 'Tahsilat Tarihi',
        'birim_alis_fiyati' => 'Birim Alış Fiyatı',
        'siparis_durumu' => 'Sipariş Durumu',
        'tel' => 'Telefon',
        'tuzel' => 'Tüzel Kişilik',
        'sube_okul_adi' => 'Okul Adı',
        'sube_aidat' => 'Aidat',
        'sube_kapasite' => 'Kapasite',
        'sube_ogrenci_sayisi' => 'Ögrenci Sayısı',
        'islem' => 'İşlem',
        'baslik' => 'Başlık',
        'aciklama' => 'Açıklama',
        'sira' => 'Sıra',
        'ucret' => 'Ücret',
        'kayit_tarihi' => 'Kayıt Tarihi',
        'on_kayit_tarihi' => 'Ön Kayıt Tarihi',
        'iptal_edilecek_tarih' => 'İptal Tarihi',
        'dondurulacak_tarih' => 'Dondurma Tarihi',
        'aktiflesme_tarihi' => 'Aktifleşme Tarihi',
        'sozlesme_bitis_tarihi' => 'Sözleşme Bitiş Tarihi',
        'antrenman_tarihi_NOT_IN_SQL' => 'Antrenman Tarihi',
        'dogum_tarihi' => 'Doğum Tarihi'
    ];

    public static $degistir = [
        'Veya' => 'veya',
        'Ve' => 've'
    ];

    public static $field_postfix = ['gxun' => 'Gün Gün', 'axy' => 'Ay Ay', 'yxil' => 'Yıl Yıl'];
    private static $field_postfix_callback = [
        'gxun' => [
            Zaman::class,
            'set_day'
        ],
        'axy' => [
            Zaman::class,
            'set_ay_yil'
        ],
        'yxil' => [
            Zaman::class,
            'set_yil'
        ]
    ];


    public const DROPDOWN = '<div class="actions">
                         <div class="btn-group">
  <button type="button" class="btn green dropdown-toggle" data-toggle="dropdown"><i class="fa fa-sliders"></i> Arama Alanı Seçimi</button>
  <button aria-expanded="false" type="button" class="btn green dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-angle-down"></i> </button>
  <div id="ga-dropdown" class="dropdown-menu hold-on-click dropdown-checkboxes" role="menu">
    {DROPDOWN_CORES}
  </div>
</div></div>';


    public const DROPDOWN_CORE = '<label>
      <input name="DC-{KEY}" id="DC-{KEY}" data-id="{KEY}" class="ga-dropdown-core" {CHECKED} type="checkbox">
    {LABEL}
    </label>';
    /**
     * @var string
     * @author selcukmart <admin@hostingdevi.com>
     * 23.05.2025
     * 14:56
     */
    public static string $advanced_search_dropdown = '';
    /**
     * @var int
     * @author selcukmart <admin@hostingdevi.com>
     * 24.05.2025
     * 08:28
     */
    private static int $ga_count = 0;
    /**
     * @var string
     * @author selcukmart <admin@hostingdevi.com>
     * 24.05.2025
     * 08:29
     */
    private static ?string $display = 'none';
    /**
     * @var mixed
     * @author selcukmart <admin@hostingdevi.com>
     * 24.05.2025
     * 08:30
     */
    private static mixed $max_area;
    /**
     * @var
     * @author selcukmart <admin@hostingdevi.com>
     * 24.05.2025
     * 08:30
     */
    private static $searched;

    private static mixed $arama_bilesenleri, $arama_butonlari, $arama_formu, $arama_tablosu;

    public function __construct()
    {

    }

    public static function extract($gelismis_arama_dizisi, $page_id)
    {
        global $arama_bilesenleri, $arama_butonlari, $arama_formu, $arama_tablosu;
        if (isset($gelismis_arama_dizisi['bolum']) && are_is_numeric($gelismis_arama_dizisi['bolum']) && $gelismis_arama_dizisi['bolum'] < 7) {
            $bolum = $gelismis_arama_dizisi['bolum'];
        } else {
            $bolum = 4;
        }

        $arama_bilesenleri = self::alanlar($gelismis_arama_dizisi, $bolum, $page_id);

        self::$arama_bilesenleri = $arama_bilesenleri;
        $arama_butonlari = self::filtrele();
        self::$arama_butonlari = $arama_butonlari;

        $arama_formu = [
            'arama' => $arama_bilesenleri,
            'butonlar' => $arama_butonlari,
            'action_url' => Form::editformaction(false, [
                'search_query'
            ])
        ];
        self::$arama_formu = $arama_formu;
        $arama_tablosu = Template::html($arama_formu, self::CAPSULATED_DIV);
        self::$arama_tablosu = $arama_tablosu;
        return $arama_tablosu;
    }

    /**
     * Bölüm 12 nin bölenleri olabilir.
     * Yani: 1,2,3,4,6,12
     * Toplam x e bölünmesi talep ediliyorsa, en yakın aşağısı kabul edilir.
     * 5 ise 4, 8, ise 6,11 ise 6 gibi
     * Değilse en yakın olan seçilir.
     */
    private static function bolum_hesap($bolunme_miktari = 4)
    {
        global $sm, $divide;
        $bolunebilecek_degerler = [1, 2, 3, 4, 6, 12];
        if (!in_array($bolunme_miktari, $bolunebilecek_degerler)) {
            for ($i = $bolunme_miktari; $i > 0; $i--) {
                if (in_array($i, $bolunebilecek_degerler)) {
                    $divide = $bolunme_miktari = $i;
                    break;
                }
            }
        }
        // SM
        $sm = 12 / $bolunme_miktari;
        return $sm;
    }

    public static function at_replace($str, $replace = self::TIP_AYRACI, &$degisen_sayisi = null)
    {
        return str_replace('@', $replace, $str, $degisen_sayisi);
    }

    private static function as_field_convert(array $variables)
    {
        if (isset($variables['fields'])) {
            foreach ($variables['fields'] as $key => $value) {
                $degisen_sayisi = 0;
                if (is_numeric($key) && is_string($value)) {
                    $variables['fields'][$key] = self::at_replace($value);
                } else {
                    if (is_array($value)) {
                        $label = $value['label'] ?? self::label($key, '@');
                    } else {
                        $label = $value;
                    }
                    FieldLabel::set(self::at_replace($key, '.'), $label);

                    $variables['fields'][self::at_replace($key, self::TIP_AYRACI, $degisen_sayisi)] = $value;
                }
                if ($degisen_sayisi) {
                    unset($variables['fields'][$key]);
                }
            }
        } elseif (isset($variables['field'])) {
            if (!isset($variables['label'])) {
                $variables['label'] = self::label($variables['field'], '@');
            }

            $variables['field-dotted'] = self::at_replace($variables['field'], '.');

            FieldLabel::set($variables['field-dotted'], $variables['label']);

            if (isset($variables['secenekler'])) {
                FieldLabel::set_value($variables['field-dotted'], $variables['secenekler']);
            }

            $variables['field'] = str_replace('@', self::TIP_AYRACI, $variables['field']);
        }
        return $variables;
    }

    protected static function build_dropdown_core(&$advanced_search_dropdown_core_array, $variables, $max_area): void
    {
        global $searched, $bd_count;
        if (is_null($bd_count)) {
            $bd_count = 0;
        }
        if (isset($variables['fields'])) {
            foreach ($variables['fields'] as $field => $label_or_conf) {
                $bd_count++;
                if ($bd_count <= $max_area) {
                    $display = 'CHECKED';
                } else {
                    $display = '';
                }

                $key_val = self::set_field_and_label($field, $label_or_conf);
                $field = $key_val['field'];
                $label = $key_val['label'];


                if (in_array($field, $searched)) {
                    $display = 'CHECKED';
                }
                $arr = [
                    'key' => $field,
                    'label' => $label,
                    'CHECKED' => $display
                ];

                $advanced_search_dropdown_core_array[] = Template::html($arr, self::DROPDOWN_CORE);
            }
        } elseif (isset($variables['field'])) {
            $bd_count++;
            if ($bd_count <= $max_area) {
                $display = 'CHECKED';
            } else {
                $display = '';
            }
            $field = $variables['field'];
            if (in_array($field, $searched)) {
                $display = 'CHECKED';
            }
            if (!isset($variables['label'])) {
                $label = self::label($field);
            } else {
                $label = $variables['label'];
            }
            $arr = [
                'key' => $field,
                'label' => $label,
                'CHECKED' => $display
            ];

            $advanced_search_dropdown_core_array[] = Template::html($arr, self::DROPDOWN_CORE);
        }

    }

    private static function extract_searched(array $array)
    {
        global $searched;
        if (is_null($searched)) {
            $searched = [];
        }
        $search = $array;
        foreach ($search as $sayfa_id => $search_array) {
            if (isset($search_array['field'])) {
                $searched[] = $search_array['field'];
            }
        }
        return $searched;
    }

    private static function searched_input_ids()
    {
        global $searched;
        if (is_null($searched)) {
            $searched = [];
        }
        if (isset($_SESSION['arama']) && _sizeof($_SESSION['arama'])) {
            self::extract_searched($_SESSION['arama']);
        }
        if (isset($_SESSION['grup']) && _sizeof($_SESSION['grup'])) {
            self::extract_searched($_SESSION['grup']);
        }
    }

    private static $defaults = [
        'make_order' => true,
        'make_group' => true
    ];


    /**
     *
     * array(
     * 'type'=>array('self','select'),
     * 'variables'=>array(
     * 'field'=>'ki@ebeveyn_id',
     * 'secenekler'=>array(
     * 0=>'Pasif',
     * 1=>'Aktif'
     * )
     * )
     * )
     */
    public static function alanlar(array $gelismis_arama_dizisi, $divide, $page_id)
    {

        self::searched_input_ids();
        $sm = self::bolum_hesap($divide);
        global $ga_count, $advanced_search_dropdown, $display, $max_area, $searched;
        FieldLabel::prepare();


        if (is_null($max_area)) {
            $max_area = $divide;
        }

        if (!isset($gelismis_arama_dizisi['tag'])) {
            $gelismis_arama_dizisi['tag'] = 'td';
        }
        if (!isset($gelismis_arama_dizisi['label_tag'])) {
            $gelismis_arama_dizisi['label_tag'] = 'td';
        }
        if (!isset($gelismis_arama_dizisi['has_grup'])) {
            $gelismis_arama_dizisi['has_grup'] = false;
        }
        $search_column_arr = [];


        $advanced_search_dropdown_core_array = [];
        $ga_count = 0;
//        c($gelismis_arama_dizisi);
//        exit;
        foreach ($gelismis_arama_dizisi as $search_array) {

            if (isset($search_array['type'], $search_array['variables'])) {
                $type = str_replace(' ', '', ucwords(str_replace('_', ' ', $search_array['type'])));
                $callback = __NAMESPACE__ . '\Types\\' . $type . '::' . $search_array['type'];

                if (!is_callable($callback)) {
                    continue;
                }
                $search_array = defaults($search_array, self::$defaults);
                $search_array['variables'] = self::as_field_convert($search_array['variables']);


                $search_array['variables']['has_grup'] = $gelismis_arama_dizisi['has_grup'];
                if (isset($search_array['type']['__is_def'])) {
                    unset($search_array['type']['__is_def']);
                }
                $search_area_html_snippet = $callback($search_array['variables'], $search_array, $page_id);
                if ($search_array['type'] !== 'mass_text') {
                    //c($search_array);
                    $ga_count++;
                    if ($ga_count <= $max_area) {
                        $display = 'block';
                    } else {
                        $display = 'none';
                    }
                    if (!isset($search_array['variables']['label']) && isset($search_array['variables']['field'])) {
                        $search_array['variables']['label'] = self::label($search_array['variables']['field']);
                    }

                    //c($search_array['variables']['label']);
                    $options = $search_array['variables'];
                    $options['make_order'] = $search_array['make_order'];

                    if ($gelismis_arama_dizisi['has_grup']) {
                        $gruplama = self::gruplama($search_array['variables'], $search_array);
                        if (!isset($options['field_postfix']['gxun']) && isset($options['islem']) && $options['islem'] === 'aralik_yakalama') {
                            $td_ici_veri = $search_area_html_snippet . '<div style="
    position: absolute;
    top: 145px;
    right: 40px;
">' . $gruplama . '</div>';
                        } else {
                            $td_ici_veri = $search_area_html_snippet . $gruplama;
                        }
                    } else {
                        $td_ici_veri = $search_area_html_snippet;
                    }


                    $label = Template::html([
                        'veri' => Siralama::link($options),
                        'ekstra' => ' id="' . $search_array['variables']['field'] . '-label" data-order="' . $ga_count . '" '
                    ], self::LABEL);

                    if (in_array($search_array['variables']['field'], $searched, true)) {
                        $display = 'block';
                    }

                    $style = '';
                    if (isset($options['field_postfix']['gxun'])) {
                        $style = 'height: 150px; !important';
                    } elseif (isset($options['islem']) && $options['islem'] === 'aralik_yakalama') {
                        $style = 'height: 200px; !important';
                    }
                    $search_column_arr[] = Template::html([
                        'sm' => $sm,
                        'display' => $display,
                        'style' => $style,
                        'veri' => $label . $td_ici_veri,
                        'ekstra' => ' id="' . $search_array['variables']['field'] . '"  data-order="' . $ga_count . '" '
                    ], self::DIV);
                } else {
                    $search_column_arr = array_merge($search_column_arr, $search_area_html_snippet[0]);
                }
                self::build_dropdown_core($advanced_search_dropdown_core_array, $search_array['variables'], $max_area);
            }
        }

        $cikti = '';
        $s = 0;
        $search_columns = '';

        $toplam = _sizeof($search_column_arr);
        if ($toplam > 0) {
            foreach ($search_column_arr as $key => $value) {
                $s++;
                $search_columns .= $value;

                if ($s > 0 && ($s % $divide == 0 || $s == $toplam)) {
                    $arama_tr = Template::html([
                        'veri' => $search_columns
                    ], self::DIV_ROW);
                    $cikti .= $arama_tr;
                    $search_columns = '';
                }
            }
        }

        $advanced_search_dropdown = (new SearchAreaSelectionDropDown($advanced_search_dropdown_core_array))->getHTML();
        JS::register_array([
            ADMIN_TEMPLATE_URL . '/js/advanced_search.js?v=1.00'
        ]);
//        //$advanced_search_dropdown, $display, $max_area, $searched;
//        self::$advanced_search_dropdown = $advanced_search_dropdown;
//        self::$ga_count = $ga_count;
//        self::$display = $display;
//        self::$max_area = $max_area;
//        self::$searched = $searched;
        return $cikti;
    }

    public static function gruplama(array $veri, $search_array)
    {
        $gruplama_state = true;
        if (!$search_array['make_order']) {
            $gruplama_state = false;
        }
        if (!$search_array['make_group']) {
            $gruplama_state = false;
        }
        if (!$gruplama_state) {
            return false;
        }
        $cbox_arr = [];

        if (isset($veri['fields']) && is_array($veri['fields'])) {
            foreach ($veri['fields'] as $key => $value) {
                $label = '';
                if (is_numeric($key)) {
                    $key = $value;
                    $label = self::label($value);
                }
                if (preg_match('/' . self::TIP_AYRACI . '/', $key)) {
                    $as_field = $key;
                } else {
                    $as_field = Template::html([
                        'as' => $veri['as'],
                        'field' => $key
                    ], self::AS_FIELD);
                }
                $elements = [
                    'field' => $as_field,
                    'value' => 1
                ];
                $elements['label'] = $label;
                $cbox_arr[] = self::checkbox($elements);
            }
        } elseif (isset($veri['field']) && is_string($veri['field'])) {
            $veri['value'] = 1;
            $cbox_arr = self::checkbox($veri);
        }
        return $cbox_arr;
    }

    public static function checkbox(array $elements)
    {
        $elements = self::hazirla($elements);
        //Adaptive::set_sql_session($elements);
        self::set_grup_session($elements);
        unset($elements['class']);

        if (self::is_session(Template::html($elements, self::GRUP_VALUE), AdaptiveSearch::GRUP_SESSION_KEY)) {
            $elements['checked'] = 'checked="CHECKED"';
        } else {
            $elements['checked'] = '';
        }
        if (isset($elements['grup_name'])) {
            $elements['name'] = $elements['grup_name'];
        }
        if (isset($elements['grup_id'])) {
            $elements['id'] = $elements['grup_id'];
        }
        //c($elements);
        if (isset($elements['field_postfix']) && is_array($elements['field_postfix']) && _sizeof($elements['field_postfix']) > 0) {
            $cikti = '<div class="row">';
            $name = $elements['name'];
            foreach ($elements['field_postfix'] as $key => $value) {
                $elements['name'] = $name . '_' . $key;
                $elements['id'] = $name . '_' . $key;
                $grup_value = Template::html($elements, self::GRUP_VALUE) . '_' . $key;
                //c($grup_value);
                if (self::is_session($grup_value, AdaptiveSearch::GRUP_SESSION_KEY)) {
                    $elements['checked'] = 'checked="CHECKED"';
                } else {
                    $elements['checked'] = '';
                }
                $elements['extra'] = ' data-id="' . $name . '" data-trigger="hover" '
                    . 'data-animation="true" data-container="body" data-placement="top" '
                    . 'data-toggle="popover"  title="İstatistik Butonu" '
                    . 'data-content="' . $elements['label'] . ' alanının ' . $value . ' '
                    . 'istatistiğini üretir"';
                $elements['class'] = "search-group-popover search-multiple-checkbox";
                $cikti .= '<div class="col-sm-4">' . $value . ' ' . Template::html($elements, Form::CHECK) . '</div>';
            }
            $cikti .= '</div>';
            return $cikti;
        }

        if (is_array($elements['label']) && isset($elements['label']['label'])) {
            $label = $elements['label']['label'];
        } else {
            $label = $elements['label'];
        }
        $elements['extra'] = ' data-trigger="hover" data-animation="true" '
            . 'data-container="body" data-placement="top" data-toggle="popover"'
            . '  title="İstatistik Butonu" data-content="' . $label . ' '
            . 'alanının toplam kaç adet olduğu istatistiğini üretir"';
        $elements['class'] = "search-group-popover";
        return Template::html($elements, Form::CHECK);
    }

    public static function set_field_and_label($field, $label_or_conf)
    {
        $label = '';
        if (is_numeric($field)) {
            if (is_array($label_or_conf) && isset($label_or_conf['field'])) {
                $field = $label_or_conf['field'];
                $label = $label_or_conf['label'] ?? self::label($label_or_conf);
            } elseif (is_string($label_or_conf)) {
                $field = $label_or_conf;
                $label = self::label($label_or_conf);
            }
        } elseif (is_array($label_or_conf)) {
            $label = $label_or_conf['label'] ?? self::label($label_or_conf);
        } else {
            $label = self::label($label_or_conf);
        }
        return [
            'field' => $field,
            'label' => $label
        ];
    }

    public static function set_grup_session(array $elements)
    {
        if (!PageSession::veri_kontrolu()) {
            if (!isset($elements['label'])) {
                $label = self::label($elements['field']);
            } else {
                $label = $elements['label'];
            }
            if (!isset($_SESSION[AdaptiveSearch::GRUP_SESSION_LABEL][Sayfa::getInstance()->getId()])) {
                $_SESSION[AdaptiveSearch::GRUP_SESSION_LABEL][Sayfa::getInstance()->getId()] = [];
            }
            $_SESSION[AdaptiveSearch::GRUP_SESSION_LABEL][Sayfa::getInstance()->getId()][Template::html($elements, self::GRUP_VALUE)] = $label;
        }
    }


    public static function grup_siralama()
    {
        global $arama, $esitlikler;
        // get label
        $table_labels_arr = PageSession::verisi(1, Sayfa::getInstance()->getId());
        $table_labels = unserialize($table_labels_arr['veri']);
        $veri = $_SESSION[AdaptiveSearch::GRUP_SESSION_KEY][Sayfa::getInstance()->getId()];

        $options = [
            'field' => 'TOPLAM_VERI',
            'label' => 'Toplam Veri'
        ];
        if (isset($arama->part1)) {
            $part1 = $arama->part1;
        } else {
            $part1 = self::PART1;
        }
        $prefix = Template::html([
            'part1' => $part1,
            'ayrac1' => self::AYRAC1
        ], self::GRUP_VALUE_ONEK);
        $td = Template::html([
            'veri' => Siralama::link($options)
        ], self::TH);
        //c($veri);
        foreach ($veri as $key => $value) {

            $field = str_replace($prefix, '', $key);
            $field2 = str_replace(self::TIP_AYRACI, '.', $field);
            if (!isset($table_labels[$key])) {
                $label = FieldLabel::get($field2);
                if ($label) {
                    $table_labels[$key] = $label;
                }
            }
            if (isset($esitlikler[$field2])) {
                $field = $esitlikler[$field2];
            }

            $options = [
                'field' => $field
            ];

            if (isset($table_labels[$key])) {
                $options['label'] = $table_labels[$key];
                $td .= Template::html([
                    'veri' => Siralama::link($options)
                ], self::TH);
            }
        }
        return $td;
    }

    private static function label2select_key($label)
    {
        return str_replace(' ', '_', StringOperations::tr_karakter_buyut($label));
    }

    /**
     * Sihirli kelime geçenleri temizleme işlemi
     */
    public static function select_ici_temizle(array $x)
    {
        $cikti = [];
        $control_search_arraysi = [
            '/SELECT/i',
            '/CASE/i'
        ];
        foreach ($x as $k => $v) {
            $a = 0;
            foreach ($control_search_arraysi as $key => $value) {
                if (preg_match($value, $v)) {
                    $a++;
                    break;
                }
            }
            if ($a == 0) {
                $cikti[] = $v;
            }
        }
        return $cikti;
    }

    public static function grup_tablolama(array $row, $callbacks = false, array $esitlikler = [])
    {
        global $query_limit_table, $arama;
        $page_id = Sayfa::getInstance()->getId();
        $total = $row['TOPLAM_VERI'];
//        MartCodeAdvancedSearchGraphData::getInstance($page_id)->setData([
//            'total' => $row['TOPLAM_VERI'],
//        ],$row['id']);
        //c($row);
        if (isset($arama->part1)) {
            $part1 = $arama->part1;
        } else {
            $part1 = self::PART1;
        }
        if (is_string($query_limit_table) && $query_limit_table !== '') {
            //grup row
            $kontrol = false;//PageSession::veri_kontrolu(2);
            //var_dump($kontrol);
            if ($kontrol) {
                $gruplama_icin_satir_verisi_sessiondan = PageSession::verisi(2, $page_id);
                $row_val = unserialize($gruplama_icin_satir_verisi_sessiondan['veri']);
            } else {
                $slct_rgx = "/SELECT[\s]+(.*)[\s]+FROM/i";
                $query_limit_table = str_replace([
                    '\'',
                    ', '
                ], [
                    '',
                    ','
                ], StringOperations::bosluk_temizle($query_limit_table));

                preg_match($slct_rgx, $query_limit_table, $sonuc);

                if (isset($sonuc[1])) {
                    $x = explode(',', $sonuc[1]);
                    $x = self::select_ici_temizle($x);
                    $row_val = [];

                    foreach ($x as $key => $value) {
                        $value = _trim($value);
                        if (false !== stripos($value, "AS")) {
                            $explode = preg_split('/AS/i', $value);
                            $k = StringOperations::bosluk_temizle(_trim($explode[0]));
                            $v = StringOperations::bosluk_temizle(_trim($explode[1]));
                            $grup_value = Template::html([
                                'part1' => $part1,
                                'ayrac1' => self::AYRAC1,
                                'field' => str_replace('.', self::TIP_AYRACI, $k)
                            ], self::GRUP_VALUE);
                            $row_val[$grup_value] = $v;
                        } else {
                            $value = StringOperations::bosluk_temizle(AdaptiveSearch::isaretleri_temizle($value));
                            //c($value);
                            if (!empty($value)) {
                                $explode = explode('.', $value);
                                $k = StringOperations::bosluk_temizle(_trim($explode[0]));
                                if (!isset($explode[1])) {
                                    $v = $k;
                                } else {
                                    $v = StringOperations::bosluk_temizle(_trim($explode[1]));
                                }
                                $grup_value = Template::html([
                                    'part1' => $part1,
                                    'ayrac1' => self::AYRAC1,
                                    'field' => $v
                                ], self::GRUP_VALUE);
                                $row_val[$grup_value] = $v;

                                $grup_value = Template::html([
                                    'part1' => $part1,
                                    'ayrac1' => self::AYRAC1,
                                    'field' => str_replace('.', self::TIP_AYRACI, StringOperations::bosluk_temizle(_trim($value)))
                                ], self::GRUP_VALUE);
                                $row_val[$grup_value] = $v;
                            }
                        }
                    }
//                    c($row_val);
                    //exit;
                    //PageSession::insert($row_val, 2);
                }
            }

            //c($row_val);
            global $hesap_oncesi_toplam_veri;
            //var_dump($hesap_oncesi_toplam_veri);
            if (!is_null($hesap_oncesi_toplam_veri) && is_numeric($hesap_oncesi_toplam_veri) && $hesap_oncesi_toplam_veri > 0) {
                $yuzde = round(($row['TOPLAM_VERI'] / $hesap_oncesi_toplam_veri) * 100, 2);
                $veri_metni = '<span class="label label-sm label-success" style="margin-bottom:5px;">  ' . $row['TOPLAM_VERI'] . ' Veri (' . $yuzde . '%) </span>
				<div class="progress progress-striped active" style="margin-top:5px;">
                                        <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="' . $yuzde . '" aria-valuemin="0" aria-valuemax="100" style="width: ' . $yuzde . '%">
                                            <span class=""> ' . $row['TOPLAM_VERI'] . ' Veri (' . $yuzde . '%) </span>
                                        </div>
                                    </div>
				
				';
            } else {
                $veri_metni = '<span class="label label-sm label-success"> ' . $row['TOPLAM_VERI'] . ' Veri </span>';
            }
            $td = Template::html([

                'veri' => $veri_metni
            ], self::TD);
            $gruplama_icin_satir_verisi_sessiondan = $_SESSION[AdaptiveSearch::GRUP_SESSION_KEY][$page_id];
            $prefix = Template::html([
                'part1' => $part1,
                'ayrac1' => self::AYRAC1
            ], self::GRUP_VALUE_ONEK);
            $a = 0;
            //c($gruplama_icin_satir_verisi_sessiondan);
            foreach ($gruplama_icin_satir_verisi_sessiondan as $key => $value) {
                $a++;

                if (((isset($row_val[$key], $row[$row_val[$key]])))) {
                    if (isset($callbacks[$row_val[$key]]) && is_callable($callbacks[$row_val[$key]])) {
                        $value_output = call_user_func($callbacks[$row_val[$key]], $row[$row_val[$key]], $row);
                    } elseif (false !== stripos($row_val[$key], "tarih")) {
                        $value_output = Zaman::set_day_time($row[$row_val[$key]]);
                    } else {
                        $value_output = $row[$row_val[$key]];
                    }
                    $xkey = str_replace($prefix, '', $key);
                    $key2 = str_replace(self::TIP_AYRACI, '.', $xkey);

                    $set_values = FieldLabel::get_val($key2);
                    if (isset($value_output) && isset($set_values[$value]) && !empty($set_values[$value_output])) {
                        $td .= Template::html([
                            'veri' => $set_values[$value_output]
                        ], self::TD);
                        $result = [
                            'key' => $value_output,
                            'value' => $total
                        ];
                        MartCodeAdvancedSearchGraphData::getInstance($page_id)->setData($result);
                        continue;
                    }
                    if (isset($value_output)) {
                        $td .= Template::html([
                            'veri' => $value_output
                        ], self::TD);
                        $result = [
                            'key' => $value_output,
                            'value' => $total
                        ];
                        MartCodeAdvancedSearchGraphData::getInstance($page_id)->setData($result);
                        continue;
                    }
                }

                $xkey = str_replace($prefix, '', $key);
                $key2 = str_replace(self::TIP_AYRACI, '.', $xkey);

                if (isset($esitlikler[$key2])) {
                    $key = $esitlikler[$key2];
                } elseif (preg_match('/' . self::TIP_AYRACI . '/', $key)) {
                    $x = explode(self::TIP_AYRACI, $key);
                    $key = $x[count($x) - 1];
                }
//                elseif (isset($callbacks[$key2]) && is_callable($callbacks[$key2])) {
//                    $value_output = call_user_func($callbacks[$key], $row[$key]);
//                }

                if (isset($row[$key])) {
                    if (isset($callbacks[$key]) && is_callable($callbacks[$key])) {
                        $value_output = call_user_func($callbacks[$key], $row[$key]);
                    } elseif (false !== stripos($key, "tarih")) {
                        $value_output = Zaman::set_day_time($row[$key]);
                    } else {
                        $value_output = $row[$key];
                    }
                    if (!empty($value_output)) {
                        $td .= Template::html([

                            'veri' => $value_output
                        ], self::TD);
                        $result = [
                            'key' => $value_output,
                            'value' => $total
                        ];
                        MartCodeAdvancedSearchGraphData::getInstance($page_id)->setData($result);
                    }
                } else {
                    $is_call = self::postfix_call($key, $row);
                    if ($is_call['detected']) {
                        $value_output = $is_call['set'];
                        if (!empty($value_output)) {
                            $td .= Template::html([

                                //'style'=>'margin-top:-100px !important',
                                'veri' => $value_output
                            ], self::TD);
                            $result = [
                                'key' => $value_output,
                                'value' => $total
                            ];
                            MartCodeAdvancedSearchGraphData::getInstance($page_id)->setData($result);
                        }
                    }
                }
            }

            $_SESSION['toplam_td_sayisi'][$page_id] = $a;
            return $td;
        }
        return false;
    }

    private static function preg_control(array $row_val, $searched)
    {
        return false;
//        if(is_numeric($searched)){
//            return false;
//        }
//        $has = FALSE;
//        foreach ($row_val as $index => $item) {
//            if(strlen($index)<=22){
//                continue;
//            }
//            if ($item != '*') {
//                continue;
//            }
//            $index = str_replace(['_', '(', ')', '*'], ['\_', '\(', '\)', '(.*)'], $index);
//            c($index);
//            c($searched);
//            $matched = preg_match('/' . $index . '/', $searched);
//            var_dump($matched);
//            if ($matched) {
//                $has = TRUE;
//                break;
//            }
//        }
//        return $has;
    }

    private static function postfix_call($key, $row)
    {
        $detected = false;
        $set = false;
        //c($key);
        foreach (self::$field_postfix_callback as $xkey => $value) {
            if (preg_match('/_' . $xkey . '/', $key)) {
                $real_key = str_replace('_' . $xkey, '', $key);
                //c($real_key);
                if (isset($row[$real_key]) && is_callable($value)) {
                    $detected = true;
                    $set = $value($row[$real_key]);
                }
                break;
            }
        }
        return [
            'detected' => $detected,
            'set' => $set
        ];
    }


    public static function row_option(array $elements, $table)
    {
        $option = Form::BOS_OPTION;
        $rows = [];
        foreach ($table as $row_table) {
            $selected = '';
            if (self::is_session_selected($elements['value'], $row_table['id'])) {
                $selected = ' selected="selected" ';
            }
            $secenek = '';
            if (isset($elements['label_value']) && is_string($elements['label_value']) && $row_table[$elements['label_value']]) {
                $secenek = $row_table[$elements['label_value']];
            } elseif (isset($row_table['isim']) && is_string($row_table['isim'])) {
                $secenek = $row_table['isim'];
            }
            $arr = [
                'value' => $row_table['id'],
                'secenek' => $secenek,
                'selected' => $selected
            ];
            $rows[$row_table['id']] = $secenek;
            $option .= Template::html($arr, Form::OPTION);
        }
        FieldLabel::set_value($elements['field-dotted'], $rows);
        return $option;
    }


    public static function option(array $elements, array $secenekler)
    {
        $option = Form::BOS_OPTION;
        foreach ($secenekler as $value => $label) {
            $selected = '';
            if (self::is_session_selected($elements['value'], $value)) {
                $selected = ' selected="selected" ';
            }
            $arr = [
                'value' => $value,
                'secenek' => $label,
                'selected' => $selected
            ];
            $option .= Template::html($arr, Form::OPTION);
        }
        return $option;
    }

    public static function hazirla(array $elements)
    {
        $elements['ayrac1'] = self::AYRAC1;
        $elements['ayrac2'] = self::AYRAC2;
        if (!isset($elements['part1']) || (isset($elements['part1']) && empty($elements['part1']))) {
            $elements['part1'] = self::PART1 . Sayfa::getInstance()->getId();
        }
        if (!isset($elements['part2']) || (isset($elements['part2']) && empty($elements['part2']))) {
            $elements['part2'] = self::PART2;
        }
        if (!isset($elements['size']) || (isset($elements['size']) && empty($elements['size']))) {
            $elements['size'] = self::SIZE;
        }
        if (!isset($elements['type'])) {
            $elements['type'] = '';
        }
        if (!isset($elements['class']) || (isset($elements['class']) && empty($elements['class']))) {
            $elements['class'] = self::CSS_CLASS;
        } else {
            $elements['class'] .= " " . self::CSS_CLASS;
        }
        /**
         * field => label
         */

        $elements['name'] = Template::html($elements, self::NAME);
        if (isset($elements['multiple']) && $elements['multiple']) {
            $elements['name'] .= '[]';
            $elements['extra'] = 'multiple';
        }
        $elements['id'] = Template::html($elements, self::ID);
        $elements['grup_name'] = Template::html($elements, self::GRUP_NAME);
        $elements['grup_id'] = Template::html($elements, self::GRUP_ID);
        $elements['type'] = Form::set_text_type($elements['type']);
        return $elements;
    }

    /**
     * @return boolean
     * @acces  public
     */
    public static function is_session($key, $ana_key = AdaptiveSearch::ARAMA_SESSION_KEY)
    {
        if (isset($_SESSION[$ana_key][Sayfa::getInstance()->getId()][$key])) {
            return $_SESSION[$ana_key][Sayfa::getInstance()->getId()][$key];
        }

        return false;
    }

    /**
     * @throws Exception
     */
    public static function is_session_selected($key, $value, $ana_key = AdaptiveSearch::ARAMA_SESSION_KEY): bool
    {
        if (isset($_SESSION[$ana_key][Sayfa::getInstance()->getId()][$key])) {
            if (is_array($_SESSION[$ana_key][Sayfa::getInstance()->getId()][$key])) {
                if (in_array($value, $_SESSION[$ana_key][Sayfa::getInstance()->getId()][$key])) {
                    return true;
                }
            } elseif (!strcmp($_SESSION[$ana_key][Sayfa::getInstance()->getId()][$key], $value)) {
                return true;
            }
        }
        return false;
    }

    /**
     * @throws Exception
     */
    public static function filtrele()
    {
        $page_id = Sayfa::getInstance()->getId();
        $arama = AdaptiveSearch::getInstance($page_id);
        return '<div class="form-actions">
<div class="row"><div class="col-sm-12">
<button style="float:right; margin:0 5px;" value="1" name="' . $arama->post_key . '" type="submit" 
        class="btn btn-success" id="' . $arama->post_key . '"> <i class="fa fa-search"></i> Filtrele</button> <button type="submit" style="float:left; margin:0 5px;" name="' . $arama->reset_anahtari . '" type="button" 
        class="btn btn-danger" id="' . $arama->reset_anahtari . '"><i class="fa fa-unlock"></i> Filtreyi Resetle
        </button></div> </div></div>';

    }

    public static function ok($derinlik)
    {
        $cikti = ' ';
        for ($i = 1; $i < $derinlik; $i++) {
            $cikti .= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
        }
        $cikti .= ' &raquo; ';
        return $cikti;
    }


    public static function label(string $str, $glue = self::TIP_AYRACI)
    {
        if (preg_match('/' . $glue . '/i', $str)) {
            $x = explode($glue, $str);
            $str = $x[1];
        }
        if (isset(self::$label[$str])) {
            return self::$label[$str];
        }

        return Template::degistir(self::$degistir, tr_ucfirst(str_replace('_', ' ', $str)));
    }

    public static function determineInputName($string, $page_id): string
    {
        return self::PART1 . $page_id . self::AYRAC1 . self::PART2 . self::AYRAC2 . self::at_replace($string);
    }

    public function __destruct()
    {

    }

}
