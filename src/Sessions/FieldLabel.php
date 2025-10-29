<?php
/**
 * @author selcukmart
 * 2019-10-29
 * 16:10
 */

namespace Sayfa\GelismisArama\Sessions;


use Sayfa\Sayfa;

class FieldLabel
{
    const KEY = 'FIELD_LABEL_ARAMA';
    const KEY_VAL = 'FIELD_VALUE_ARAMA';

    public function __construct()
    {
    }

    public static function prepare()
    {
        $_SESSION[self::KEY][Sayfa::getInstance()->getId()] = [];
        $_SESSION[self::KEY_VAL][Sayfa::getInstance()->getId()] = [];
    }

    public static function set($field, $label)
    {
        $_SESSION[self::KEY][Sayfa::getInstance()->getId()][$field] = $label;
    }

    public static function set_value($field, $value)
    {
        $_SESSION[self::KEY_VAL][Sayfa::getInstance()->getId()][$field] = $value;
    }

    public static function get($field)
    {
        if (!isset($_SESSION[self::KEY][Sayfa::getInstance()->getId()][$field])) {
            $result = NULL;
            $fields = $_SESSION[self::KEY][Sayfa::getInstance()->getId()];
            foreach ($fields as $xfield => $label) {
                $field_varities = [
                    $xfield . '_gxun',
                    $xfield . '_axy',
                    $xfield . '_yxil',
                ];
                foreach ($field_varities as $field_varity) {
                    if ($field_varity == $field) {
                        $result = $label;
                        break;
                    }
                }
            }

            //c($result);
            return $result;
        }
        return $_SESSION[self::KEY][Sayfa::getInstance()->getId()][$field];
    }

    public static function get_val($field)
    {
        if (!isset($_SESSION[self::KEY_VAL][Sayfa::getInstance()->getId()][$field])) {
            $result = NULL;
            $fields = $_SESSION[self::KEY_VAL][Sayfa::getInstance()->getId()];
            foreach ($fields as $xfield => $label) {
                $field_varities = [
                    $xfield . '_gxun',
                    $xfield . '_axy',
                    $xfield . '_yxil',
                ];
                foreach ($field_varities as $field_varity) {
                    if ($field_varity == $field) {
                        $result = $label;
                        break;
                    }
                }
            }

            //c($result);
            return $result;
        }
        return $_SESSION[self::KEY_VAL][Sayfa::getInstance()->getId()][$field];
    }

    public static function get_vals()
    {
        return $_SESSION[self::KEY_VAL][Sayfa::getInstance()->getId()] ?? null;
    }

    public static function kill()
    {
        if (isset($_SESSION[self::KEY_VAL][Sayfa::getInstance()->getId()])) {
            unset($_SESSION[self::KEY_VAL][Sayfa::getInstance()->getId()]);
        }

        if (isset($_SESSION[self::KEY][Sayfa::getInstance()->getId()])) {
            unset($_SESSION[self::KEY_VAL][Sayfa::getInstance()->getId()]);
        }
    }

    public function __destruct()
    {

    }
}