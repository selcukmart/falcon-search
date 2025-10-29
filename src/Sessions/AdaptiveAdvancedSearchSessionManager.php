<?php
/**
 * @author selcukmart
 * 2019-10-29
 * 18:11
 */

namespace Sayfa\GelismisArama\Sessions;

class AdaptiveAdvancedSearchSessionManager
{


    public function __construct(private readonly string $page_id)
    {
    }

    public static function setSqlSession($elements, int $page_id): void
    {
        if(isset($elements['adaptive_sql'])){
            $elements['sql']=$elements['adaptive_sql'];
        }
        if (isset($elements['sql'],$elements['name'])
            && is_array($elements['sql'])
            && !isset($_SESSION['SEARCH_SQL'][$page_id][$elements['name']])) {
            $elements['name'] = str_replace('[]', '', $elements['name']);
            $_SESSION['SEARCH_SQL'][$page_id][$elements['name']] = $elements['sql'];
        }
        //C($_SESSION['SEARCH_SQL'][\Sayfa\$this->page_id]);
        if (isset($elements['sql'],$elements['grup_name'])
            && is_array($elements['sql'])
            && !isset($_SESSION['SEARCH_SQL'][$page_id][$elements['grup_name']])) {
            $elements['grup_name'] = str_replace('[]', '', $elements['grup_name']);
            $_SESSION['SEARCH_SQL'][$page_id][$elements['grup_name']] = $elements['sql'];
        }
    }

    public function prepareSqlSession($has_action)
    {
        $search_session = [];
        if ($has_action) {

            if (!isset($_SESSION['SEARCHED_SQL'][$this->page_id]['selects'])) {
                $_SESSION['SEARCHED_SQL'][$this->page_id]['selects'] = [];
            }
            if (!isset($_SESSION['SEARCHED_SQL'][$this->page_id]['joins'])) {
                $_SESSION['SEARCHED_SQL'][$this->page_id]['joins'] = [];
            }
            if (!isset($_SESSION['SEARCHED_SQL'][$this->page_id]['groups'])) {
                $_SESSION['SEARCHED_SQL'][$this->page_id]['groups'] = [];
            }

            if (isset($_SESSION['SEARCH_SQL'][$this->page_id])) {
                $search_session = $_SESSION['SEARCH_SQL'][$this->page_id];
            }

        }
        return $search_session;
    }

    public function setSession($search_session, $input_name): void
    {

        if (isset($search_session[$input_name]['sql'])) {
            $sql = $search_session[$input_name]['sql'];
        } elseif (isset($search_session[$input_name])) {
            $sql = $search_session[$input_name];
        }


        if (isset($sql)) {
            if (isset($sql['select'])) {
                $select = $sql['select'];
                if (!in_array($select, $_SESSION['SEARCHED_SQL'][$this->page_id]['selects'])) {
                    $_SESSION['SEARCHED_SQL'][$this->page_id]['selects'][] = $select;
                }
            }

            if (isset($sql['join'])) {
                $joins = $sql['join'];
                if (is_array($joins)) {
                    foreach ($joins as $join) {
                        $join = preg_replace('/\s+/', ' ', $join);
                        if (!in_array($join, $_SESSION['SEARCHED_SQL'][$this->page_id]['joins'], true)) {
                            $_SESSION['SEARCHED_SQL'][$this->page_id]['joins'][] = $join;
                        }
                    }
                } else {
                    $joins = preg_replace('/\s+/', ' ', $joins);
                    if (!in_array($joins, $_SESSION['SEARCHED_SQL'][$this->page_id]['joins'], true)) {
                        $_SESSION['SEARCHED_SQL'][$this->page_id]['joins'][] = $joins;
                    }
                }
            }

            if (isset($sql['group_by'])) {
                $group_by = $sql['group_by'];
                if (!in_array($group_by, $_SESSION['SEARCHED_SQL'][$this->page_id]['groups'], true)) {
                    $_SESSION['SEARCHED_SQL'][$this->page_id]['groups'][] = $group_by;
                }
            }
        }
    }


    public function setSelects($sql): string
    {
        if (isset($_SESSION['SEARCHED_SQL'][$this->page_id]['selects']) && !empty($_SESSION['SEARCHED_SQL'][$this->page_id]['selects'])) {
            $selects = $_SESSION['SEARCHED_SQL'][$this->page_id]['selects'];
            $str = '';
            foreach ($selects as $select) {
                if (!preg_match('/' . $select . '/', $sql)) {
                    $str .= ' ' . $select . "\r\n";
                }
            }
            $sql = preg_replace('/^\s*SELECT/', "SELECT " . $str, $sql, 1);
        }
        return $sql;
    }

    public function setJoins($sql): string
    {
        if (isset($_SESSION['SEARCHED_SQL'][$this->page_id]['joins']) && !empty($_SESSION['SEARCHED_SQL'][$this->page_id]['joins'])) {
            $joins = $_SESSION['SEARCHED_SQL'][$this->page_id]['joins'];
            $joins_new = '';
            foreach ($joins as $join) {
                if (!preg_match('/' . $join . '/', $sql)) {
                    $joins_new .= ' ' . $join . " \r\n ";
                }
            }
            $sql = preg_replace('/WHERE/', $joins_new . " WHERE", $sql, 1);
        }
        return $sql;
    }

    public function setGroups($sql)
    {
        if (isset($_SESSION['SEARCHED_SQL'][$this->page_id]['groups']) && !empty($_SESSION['SEARCHED_SQL'][$this->page_id]['groups'])) {
            $group_bys = implode(',', $_SESSION['SEARCHED_SQL'][$this->page_id]['groups']);
            if (str_contains($sql, 'GROUP BY')) {
                $x = explode("GROUP BY", $sql, 2);
                $group_bys = $x[1] . ',' . $group_bys;

                return $x[0] . ' GROUP BY ' . $group_bys;
            }

            return $sql . " GROUP BY " . $group_bys;
        }
        return $sql;
    }

    public function kill(): void
    {
        if (isset($_SESSION['SEARCHED_SQL'][$this->page_id]['selects'])) {
            unset($_SESSION['SEARCHED_SQL'][$this->page_id]['selects']);
        }

        if (isset($_SESSION['SEARCHED_SQL'][$this->page_id]['joins'])) {
            unset($_SESSION['SEARCHED_SQL'][$this->page_id]['joins']);
        }

        if (isset($_SESSION['SEARCHED_SQL'][$this->page_id]['groups'])) {
            unset($_SESSION['SEARCHED_SQL'][$this->page_id]['groups']);
        }
    }

    public function __destruct()
    {
    }
}
