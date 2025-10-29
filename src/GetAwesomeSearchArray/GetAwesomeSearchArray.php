<?php
/**
 * @author selcukmart <admin@hostingdevi.com>
 * 7.07.2024
 * 10:00
 */

namespace Sayfa\GelismisArama\GetAwesomeSearchArray;

use Exception;
use Sayfa\GelismisArama\AdaptiveSearch;
use Sayfa\GelismisArama\TemplateV3;
use Veritabani\Db;

class GetAwesomeSearchArray
{
    /**
     * @var AdaptiveSearch
     * @author selcukmart <admin@hostingdevi.com>
     * 7.07.2024
     * 10:08
     */
    private AdaptiveSearch $adaptiveSearch;

    /**
     * @throws Exception
     */
    public function __construct(private int $page_id)
    {
        $this->adaptiveSearch = AdaptiveSearch::getInstance($this->page_id);
    }

    /**
     * @throws Exception
     */
    public function prepare(): array
    {
        $arr = [];
        // arama
        $key = AdaptiveSearch::ARAMA_SESSION_KEY;
        if (isset($_SESSION[$key][$this->page_id])) {
            foreach ($_SESSION[$key][$this->page_id] as $key2 => $value) {
                $key2 = $this->migrate($key2);
                //$value = $this->migrate($value);
                $arr[$key2] = $value;
            }
            $arr = $this->makeMoreAewsome($arr);
        }
        return $arr;

    }


    private function migrate(mixed $search_field): string|array
    {
        if (!is_string($search_field)) {
            return $search_field;
        }
        $search_field = str_replace($this->adaptiveSearch->belirtec, '', $search_field);
        $search_field = str_replace(TemplateV3::TIP_AYRACI, '.', $search_field);
        // preg_replace ARALIK_YAKALA_4 or ARALIK_YAKALA_3 etc
        $search_field = preg_replace('/' . AdaptiveSearch::ARALIK_YAKALAMA_ISARETI . '_(\d)/', '$1', $search_field);
        // replace arama_oturumu__ with sql
        $search_field = str_replace('arama_oturumu__', 'sql\\', $search_field);
        return $search_field;
    }

    private function getTables()
    {
        $this->tables = Db::tableNameBySlug($this->adaptiveSearch->table_id);
    }

    /**
     * @throws Exception
     */
    private function makeMoreAewsome(array $arr): array
    {
        $new_array = [];
        foreach ($arr as $key => $value) {
            if (preg_match('@^(\d)\.(\w+)\.(\w+)@', $key, $matches, PREG_OFFSET_CAPTURE, 0)) {
                $new_array = $this->getMatchesForMatchDates($new_array, $matches, $value);
            } elseif (preg_match('@^(\w+)\.(\w+)@', $key, $matches, PREG_OFFSET_CAPTURE, 0)) {
                $new_array = $this->getMatches($new_array, $matches, $value);
            } else {
                if (str_contains($key, 'sql\\')) {
                    $exploded = explode('sql\\', $key);
                    $new_array['sql'][$exploded[1]] = $value;
                } else {
                    $new_array[$key] = $value;
                }

            }
        }
        return $new_array;
    }

    /**
     * @param array $new_array
     * @param mixed $value
     * @return mixed
     * @throws Exception
     * @author selcukmart <admin@hostingdevi.com>
     * 7.07.2024
     * 10:32
     */
    private function getMatches(array $new_array, $matches, mixed $value): mixed
    {
        if (!isset($new_array['tables'])) {
            $new_array['tables'] = [];
        }
        if (isset($matches[1][0], $matches[2][0])) {
            $table = Db::tableNameBySlug($matches[1][0]);
            if (!isset($new_array['tables'][$table])) {
                if (is_array($value)) {
                    $new_array['tables'][$table][$matches[2][0]] = $value;
                } else {
                    $new_array['tables'][$table][$matches[2][0]] = [$value];
                }
            } elseif (is_array($value)) {
                if(!isset($new_array['tables'][$table][$matches[2][0]])){
                    $new_array['tables'][$table][$matches[2][0]] = [];
                }
                $new_array['tables'][$table] = array_merge($new_array['tables'][$table][$matches[2][0]], $value);
            } else {
                $new_array['tables'][$table][$matches[2][0]][] = $value;
            }
        }
        return $new_array;
    }

    /**
     * @throws Exception
     */
    private function getMatchesForMatchDates(array $new_array, $matches, mixed $value): mixed
    {
        if (!isset($new_array['tables'])) {
            $new_array['tables'] = [];
        }
        if (isset($matches[2][0], $matches[3][0])) {
            $table = Db::tableNameBySlug($matches[2][0]);
            if (!isset($new_array['tables'][$table])) {
                if (is_array($value)) {
                    $new_array['tables'][$table][$matches[3][0]] = $value;
                } else {
                    $new_array['tables'][$table][$matches[3][0]][$matches[1][0]] = $value;
                }
            } elseif (is_array($value)) {
                $new_array['tables'][$table] = array_merge($new_array['tables'][$table][$matches[3][0]], $value);
            } else {
                $new_array['tables'][$table][$matches[3][0]][$matches[1][0]] = $value;
            }
        }
        return $new_array;
    }

}