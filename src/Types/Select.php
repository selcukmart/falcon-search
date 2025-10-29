<?php
/**
 * @author selcukmart
 * 2019-10-21
 * 18:43
 */

namespace Sayfa\GelismisArama\Types;


use Sayfa\Form;
use Sayfa\GelismisArama\Sessions\AdaptiveAdvancedSearchSessionManager;
use Sayfa\GelismisArama\TemplateV3;
use Sayfa\Template;
use Veritabani\Db;

class Select
{

    public function __construct()
    {
    }

    /**
     * array(
     *    'value1'=>'Label1',
     *    'value2'=>'Label2',
     * );
     * @param array $elements
     * @param $ga_count
     * @param array $secenekler
     * @param array $table
     * @return string $elements
     * @access public
     */
    public static function select(array $elements,$search_array,$page_id)
    {
        $secenekler = [];
        $table = NULL;
        if (isset($elements['secenekler']) && _sizeof($elements['secenekler']) > 0) {
            $secenekler = $elements['secenekler'];
        }
        if (isset($elements['sql']) && (is_string($elements['sql']) || (isset($elements['sql']['sql']) && is_string($elements['sql']['sql'])))) {
            if (isset($elements['sql']['sql'])) {
                $sql = $elements['sql']['sql'];
            } else {
                $sql = $elements['sql'];
            }
            $table = Db::query($sql);
        }
        if (isset($elements['sql_object']) && is_object($elements['sql_object'])) {
            $table = $elements['sql_object'];
        }
        if (isset($elements['class'])) {
            $class = $elements['class'];
        } else {
            $class = '';
        }
        if (!isset($elements['multiple'])) {
            $elements['multiple'] = TRUE;
        }
        $elements = TemplateV3::hazirla($elements);
        $elements['class'] = $class;
        $elements['boyut'] = 'input-small';
        $elements['value'] = Template::html($elements, TemplateV3::VALUE);
        if (_sizeof($secenekler) > 0) {
            $elements['option'] = TemplateV3::option($elements, $secenekler);
        } elseif (!is_null($table)) {
            $elements['option'] = TemplateV3::row_option($elements, $table);
        } else {
            return '';
        }
        if (isset($elements['extra_arama'])) {
            $elements['extra'] = $elements['extra_arama'];
        }

        AdaptiveAdvancedSearchSessionManager::setSqlSession($elements,$page_id);

        return Template::html($elements, Form::SELECT);
    }


    public function __destruct()
    {

    }
}