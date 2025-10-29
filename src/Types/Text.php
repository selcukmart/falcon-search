<?php
/**
 * @author selcukmart
 * 2019-10-21
 * 18:41
 */

namespace Sayfa\GelismisArama\Types;


use Sayfa\Form;
use Sayfa\GelismisArama\Sessions\AdaptiveAdvancedSearchSessionManager;
use Sayfa\GelismisArama\TemplateV3;
use Sayfa\Template;

class Text
{
    public function __construct()
    {
    }

    /**
     * <table>
     * <tr>
     * <td><strong>Önceki Tarih</strong></td>
     * <td><strong>Sonraki Tarih</strong></td>
     * </tr>
     * <tr>
     * <td>
     * <input class="ietarih" name="SM__ILAN___ARALIK_YAKALA_1" type="text" id="SM__ILAN___ARALIK_YAKALA_1" value="" size="10" />
     * </td>
     * <td>
     * <label>
     * <input class="ietarih" name="SM__ILAN___ARALIK_YAKALA_2" type="text" id="SM__ILAN___ARALIK_YAKALA_2" value="" size="10" />
     * </label>
     * </td>
     * </tr>
     * <tr> </tr>
     * <tr> </tr>
     * </table>
     * @param array $elements
     * @param integer $ga_count
     * @return string $elements
     * @access public
     */
    public static function text(array $elements,$search_array,$page_id): string
    {

        $elements = TemplateV3::hazirla($elements);
        if (isset($elements['islem']) && $elements['islem'] == 'aralik_yakalama') {

            if ($elements['class'] == 'form-control input-small') {
                $elements['class'] .= ' datepicker_here';
            }

            $numaralama = $elements['numaralama'];

            $elements['num'] = $numaralama[0];
            $elements['value1'] = TemplateV3::is_session(Template::html($elements, TemplateV3::ARALIK_YAKALAMA_VALUE));
            $elements['name1'] = Template::html($elements, TemplateV3::ARALIK_YAKALAMA_NAME);
            $elements['id1'] = $elements['name1'];

            $elements['num'] = $numaralama[1];
            $elements['value2'] = TemplateV3::is_session(Template::html($elements, TemplateV3::ARALIK_YAKALAMA_VALUE));
            $elements['name2'] = Template::html($elements, TemplateV3::ARALIK_YAKALAMA_NAME);
            $elements['id2'] = $elements['name2'];

            if (!empty($elements['value1']) && isset($elements['callback']) && is_callable($elements['callback'])) {
                $elements['value1'] = call_user_func($elements['callback'], $elements['value1']);
            }
            if (!empty($elements['value2']) && isset($elements['callback']) && is_callable($elements['callback'])) {
                $elements['value2'] = call_user_func($elements['callback'], $elements['value2']);
            }
            $elements['value'] = $elements['value1'];
            $elements['name'] = $elements['name1'];
            $elements['id'] = $elements['id1'];
            $input1 = Template::html($elements, Form::TEXT_INPUT);

            $elements['value'] = $elements['value2'];
            $elements['name'] = $elements['name2'];
            $elements['id'] = $elements['id2'];
            $input2 = Template::html($elements, Form::TEXT_INPUT);

            $label1 = Template::html([
                'sm' => 6,
                'veri' => isset($elements['labels'][0]) ? $elements['labels'][0] : 'Tarih 1'
            ], TemplateV3::LABEL);

            $label2 = Template::html([
                'sm' => 6,
                'veri' => isset($elements['labels'][1]) ? $elements['labels'][1] : 'Tarih 2'
            ], TemplateV3::LABEL);

            $input1_div = Template::html([
                'sm' => 6,
                'veri' => $label1 . $input1
            ], TemplateV3::DIV2);

            $input2_div = Template::html([
                'sm' => 6,
                'veri' => $label2 . $input2
            ], TemplateV3::DIV2);

            $table = Template::html([
                'veri' => $input1_div . $input2_div,
            ], TemplateV3::DIV_ROW);

            AdaptiveAdvancedSearchSessionManager::setSqlSession($elements,$page_id);
            return $table;
        }

        $elements['value'] = TemplateV3::is_session(Template::html($elements, TemplateV3::VALUE));
        if (!empty($elements['value']) && isset($elements['callback']) && is_callable($elements['callback'])) {
            $elements['value'] = call_user_func($elements['callback'], $elements['value']);
        }
        AdaptiveAdvancedSearchSessionManager::setSqlSession($elements,$page_id);
        return Template::html($elements, Form::TEXT_INPUT);
    }

    public function __destruct()
    {

    }
}