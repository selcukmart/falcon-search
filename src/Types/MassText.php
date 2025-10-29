<?php
/**
 * @author selcukmart
 * 2019-10-21
 * 18:38
 */

namespace Sayfa\GelismisArama\Types;


use Sayfa\Siralama;
use Sayfa\Template;
use Sayfa\GelismisArama\TemplateV3;

class MassText
{

    public function __construct()
    {
    }

    /**
     *
     * array(
     * 'as'=>ki,
     * 'fields'=>array(a,b,c...),
     * 'tag'=>'th'
     * )
     * @param array $veri
     * @param array $sm
     * @param array $display
     * @param array $max_area
     * @param array $searched
     * @param array $search_column_arr
     * @param array $siralama_td_search_arraysi
     * @return array $search_column_arr
     * @access public
     */
    public static function mass_text(array $veri, $search_array, $page_id)
    {
        global $sm, $display, $max_area, $searched;
        $search_column_arr = [];

        if (_sizeof($veri['fields']) > 0) {
            global $ga_count;

            foreach ($veri['fields'] as $field => $label_or_conf) {
                $ga_count++;
                if ($ga_count <= $max_area) {
                    $display = 'block';
                } else {
                    $display = 'none';
                }

                $key_val = TemplateV3::set_field_and_label($field, $label_or_conf);
                $field = $key_val['field'];
                $label = $key_val['label'];

                //c($value);
                if (in_array($field, $searched)) {
                    $display = 'block';
                }
                if (preg_match('/' . TemplateV3::TIP_AYRACI . '/', $field)) {
                    $as_field = $field;

                } else {
                    $as_field = Template::html([
                        'as' => $veri['as'],
                        'field' => $field
                    ], TemplateV3::AS_FIELD);
                }
                $elements = [
                    'field' => $as_field
                ];
                //c($label_or_conf);
                if (is_array($label_or_conf)) {
                    $elements = array_merge($label_or_conf, $elements);
                }
                //c($elements);
                $output = Text::text($elements,$search_array, $page_id);

                $options = $key_val;
                if ($veri['has_grup']) {
                    $elements['label'] = $label;
                    $gruplama = TemplateV3::gruplama($elements, $search_array);
                    $td_ici_veri = $output . $gruplama;
                } else {
                    $td_ici_veri = $output;
                }

                $link = Siralama::link($options);

                $label_data = [
                    'veri' => $link,
                    'ekstra' => ' id="' . $field . '-xlabel" data-order="' . $ga_count . '" '
                ];

                $label = Template::html($label_data, TemplateV3::LABEL);

                $search_column_arr[] = Template::html([
                    'sm' => $sm,
                    'display' => $display,
                    'veri' => $label . $td_ici_veri,
                    'ekstra' => ' id="' . $field . '" ',
                ], TemplateV3::DIV);
            }
        }
        return [
            $search_column_arr
        ];
    }

    public function __destruct()
    {

    }
}