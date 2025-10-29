<?php
/**
 * @author selcukmart
 * 23.01.2021
 * 16:07
 */

namespace Sayfa\GelismisArama\Types;


use Sayfa\GelismisArama\TemplateV3;
use Sayfa\Template;
use Veritabani\Db;

class RecursiveSelect
{
    public function __construct()
    {
    }

    public static function recursive_select(array $elements)
    {
        if (isset($elements['class'])) {
            $class = $elements['class'];
        } else {
            $class = '';
        }
        $multiple = '';
        if (!isset($elements['multiple']) || $elements['multiple'] == true) {
            $elements['multiple'] = true;
            $multiple = 'multiple';
        }
        $elements = TemplateV3::hazirla($elements);
        $elements['class'] = $class;
        $elements['boyut'] = 'input-small';
        $elements['value'] = Template::html($elements, TemplateV3::VALUE);
        global $GAT;
        $GAT = new self();

        $GAT->acilis = '<select class="s2 input-large form-control" name="' . $elements['name'] . '" ' . $multiple . '>
        <option value="">...</option>';
        $GAT->kapanis = '</select>';
        $GAT->degisken_acilis = '<option value="{VALUE}" {SELECTED}>{ISIM}';
        $GAT->degisken_kapanis = '</option>';
        return $GAT->recursive_form($elements, 'rec_select');
    }

    public function recursive_form(array $elements, $callback = 'rec_select')
    {
        global $GAT;
        $GAT->cikti = "";
        $GAT->derinlik = 0;
        $GAT->toplam_derinlik = 0;
        $GAT->cikti .= $GAT->acilis;
        if (method_exists(__CLASS__, $callback)) {
            call_user_func([
                __CLASS__,
                $callback
            ], $elements, 0);
        }
        //$this->recursive_core(  $elements, 0 );
        $GAT->cikti .= $GAT->kapanis;
        return $GAT->cikti;
    }

    public static function rec_select(array $elements, $ebeveyn_id)
    {
        global $GAT;
        $sql = "SELECT * FROM " . $elements['tbl__table'] . " AS sor WHERE sor." . $elements['tbl__ebeveyn_id'] . "='" . $ebeveyn_id . "' " . $elements['tbl__ekstra'];
        $query_obj = Db::query($sql);
        if ($toplam = Db::row_count($query_obj)) {
            $GAT->derinlik++;
            foreach ($query_obj as $row_query_obj) {
                $select = '';
                if ((isset($elements['selected']) && $elements['selected'] == $row_query_obj[$elements['tbl__id']]) || TemplateV3::is_session_selected($elements['value'], $row_query_obj[$elements['tbl__id']])) {
                    $select = ' selected';
                }
                $baslik = '';
                if (isset($row_query_obj[$elements['tbl__baslik']]) && !empty($row_query_obj[$elements['tbl__baslik']])) {
                    $baslik = $row_query_obj[$elements['tbl__baslik']];
                } elseif (isset($row_query_obj['isim']) && !empty($row_query_obj['isim'])) {
                    $baslik = $row_query_obj['isim'];
                }
                $GAT->cikti .= Template::html([
                    'value' => $row_query_obj[$elements['tbl__id']],
                    'selected' => $select,
                    'isim' => TemplateV3::ok($GAT->derinlik) . $baslik
                ], $GAT->degisken_acilis);
                if ($elements['tbl__derinlik'] == '' || $GAT->derinlik < $elements['tbl__derinlik']) {
                    $GAT->cikti .= call_user_func([
                        __CLASS__,
                        __FUNCTION__
                    ], $elements, $row_query_obj[$elements['tbl__id']]);
                }
                $GAT->cikti .= $GAT->degisken_kapanis;
            }
            $GAT->derinlik--;
        }
    }

    public function __destruct()
    {

    }
}