<?php

/**
 * Copyright (c) ONLINEKURUM.COM 2018.
 */

namespace Sayfa\GelismisArama;

use Arrays;
use Exception;
use JsonException;
use Sayfa\Dom;
use Sayfa\GelismisArama\AdaptiveSearch\DateGroupOptimizer;
use Sayfa\GelismisArama\GetAwesomeSearchArray\GetAwesomeSearchArray;
use Sayfa\GelismisArama\Sessions\AdaptiveAdvancedSearchSessionManager;
use Sayfa\GelismisArama\Sessions\Search;
use Sayfa\Links;
use Sayfa\PageSession;
use Sayfa\Sayfa;
use Sayfa\StringOperations;
use Sayfa\Template;
use stdClass;
use Veritabani\Db;
use Zaman;

class AdaptiveSearch
{

    private array $dont_use_in_sql = [];
    public $table;
    public $post;
    public $reset_anahtari;
    public $arama_butonu_anahtari;
    public $where;
    public $session;
    public $module;
    public $belirtec;
    public $sql = "";
    public $aranan = "";
    public $yeni_grup_dizisi = [];
    public $has_grup = false;
    public $grup_sql = "";
    public $sayfa;

    const ST_TABLE = 'vtable';
    const AS_AYRAC = TemplateV3::TIP_AYRACI;
    const TIP_AYRACI = self::AS_AYRAC;
    const ARALIK_YAKALAMA_ISARETI = 'ARALIK_YAKALA';
    const AYRAC1 = '__';
    const AYRAC2 = '___';
    const ISLEM_RGX = '/___islem/';
    const TARIH_RGX = '/tarih/';
    const NOT_IN_SQL = '/_NOT_IN_SQL/';
    const GRUPLAMA_RGX = '/GRUP/';
    const GRUP_ARAMA_ANAHTARI = '/___GRUP{GAT_TIP_AYRACI}/';
    const ARAMA_SESSION_KEY = Search::ARAMA_SESSION_KEY;
    const GRUP_SESSION_KEY = Search::GRUP_SESSION_KEY;
    const GRUP_SESSION_LABEL = Search::GRUP_SESSION_LABEL;
    const POST_KEY = 'IE_ARAMA';
    const CALLBACK_REGEX = '/__BASE64/';

    /**
     * @param array gxun;
     * @param array axy;
     * @param array yxil;
     */
    public static $field_postfix = [
        'gxun' => 'DATE',
        'axy' => 'MONTH',
        'yxil' => 'YEAR'
    ];
    public string $part1;
    public string $table_as;
    public string $grup_session;
    private static array $instance = [];
    private int $c;
    public string $ve;
    private bool $tek;
    private mixed $fields;

    private mixed $page_id;

    private $json = '';

    /**
     * @throws Exception
     */
    public function __construct($page_id = null)
    {
        if (is_null($page_id)) {
            $page_id = Sayfa::getInstance()->getId();
        }
        $this->page_id = $page_id;
        $this->sayfa = new stdClass();
        $this->sayfa->id = $page_id;
        $this->extract_arama_conf();
        $this->post_key = self::POST_KEY;

        if (isset($_POST[$this->post_key])) {
            $this->post = $_POST[$this->post_key];
        }
        //c($_POST);exit;
        $this->reset_anahtari = 'IE_ARAMA_RESET';
        $this->arama_butonu_anahtari = 'IE_ARAMA';
        $this->where = null;
        $this->session = 'ARAMA_OTURUMU';
        $this->module = 'MODUL';
        $this->belirtec = TemplateV3::PART1 . $this->page_id . '__';
    }

    public function getTek(): bool
    {
        return $this->tek;
    }

    /**
     * @return string
     */
    public function getAranan(): string
    {
        return $this->aranan;
    }

    /**
     * @return mixed
     */
    public function getPageId(): mixed
    {
        return $this->page_id;
    }

    /**
     * @throws Exception
     */
    public static function getInstance($page_id = null): static
    {
        if (is_null($page_id)) {
            $page_id = Sayfa::getInstance()->getId();
        }

        if (!isset(self::$instance[$page_id])) {
            self::$instance[$page_id] = new AdaptiveSearch($page_id);
        }

        return self::$instance[$page_id];
    }

    public function hasSearchKey($key): bool
    {
        $key = $this->getSearchKey($key);
        return $this->hasKeyInPostKeys($key) || $this->hasKeyInSessionKeys($key);
    }

    public function unsetSearchKey($key): bool
    {
        if ($this->hasSearchKey($key)) {
            if ($this->hasKeyInPostKeys($key)) {
                $this->unsetKeyFromPostKeys($key);
            }
            if ($this->hasKeyInSessionKeys($key)) {
                $this->unsetKeyFromSessionKeys($key);
            }
            return true;
        }
        return false;
    }

    /**
     * @param string $grup_sql
     */
    public function setGrupSql(string $grup_sql): void
    {
        $this->grup_sql = $grup_sql;
    }

    /**
     * @param bool $has_grup
     */
    public function setHasGrup(bool $has_grup): void
    {
        $this->has_grup = $has_grup;
    }

    /**
     * @param string $grup_session
     */
    public function setGrupSession(string $grup_session): void
    {
        $this->grup_session = $grup_session;
    }

    /**
     * @param null $where
     */
    public function setWhere($where): void
    {
        $this->where = $where;
    }

    /**
     * @param string $session
     */
    public function setSession(string $session): void
    {
        $this->session = $session;
    }

    /**
     * @param string $table_as
     */
    public function setTableAs(string $table_as): void
    {
        $this->table_as = $table_as;
    }

    /**
     * @param string $part1
     */
    public function setPart1(string $part1): void
    {
        $this->part1 = $part1;
    }

    /**
     * @param string $belirtec
     */
    public function setBelirtec(string $belirtec): void
    {
        $this->belirtec = $belirtec;
    }

    /**
     * @param mixed $table
     */
    public function setTable($table): void
    {
        $this->table = $table;
    }

    /**
     * @param array $key
     * @access private
     * Unset Session oturumu kapat.
     */
    private function unset_session($key = self::ARAMA_SESSION_KEY)
    {
        $this->oturumu_kaldir($key);
        if ($key === self::ARAMA_SESSION_KEY) {
            $adaptive_session = new AdaptiveAdvancedSearchSessionManager($this->page_id);
            $adaptive_session->kill();
        }
    }

    public function basladi()
    {
        return ((isset($this->post) && is_string($this->post)) || self::has_grup());
    }

    /**
     * @param array $key
     * @global $this ->sayfa
     * @global array $this ->sayfa
     */
    private function oturumu_kaldir($key)
    {

        //c($_SESSION);exit;
        if (isset($_SESSION[$key][$this->page_id])) {
            $_SESSION[$key][$this->page_id] = null;
            unset($_SESSION[$key][$this->page_id]);
        }
    }

    /**
     * Aranan ifade preg_match ile regular expressiondan geçerek yeni dizi oluşturulur.
     * @return array $yeni_dizi
     * @access private
     */
    private function arrangeSearchArray()
    {
        $duzenlenmis_arama_dizisi = [];
        $this->say = 0;
        $this->yeni_grup_dizisi = [];

        foreach ($this->postvar as $key => $aranan) {
            if (is_array($aranan) && (!isset($aranan[0]) || $aranan === '')) {
                $aranan = false;
            }
            if ($aranan !== ''
                && $key !== $this->arama_butonu_anahtari
                && preg_match('/' . $this->belirtec . '/', $key)) {
                if (str_contains($key, "GRUP")) {
                    $this->yeni_grup_dizisi[$key] = $aranan;
                } else {
                    $this->say++;
                    $duzenlenmis_arama_dizisi[$key] = $aranan;
                }
            }
        }

        if ($this->say === 1) {
            foreach ($this->postvar as $anahtar => $aranan) {
                if (str_contains($anahtar, "___islem") && $aranan !== '') {
                    $duzenlenmis_arama_dizisi = [];
                    $this->say = 0;
                    break;
                }
            }
        }

        return $duzenlenmis_arama_dizisi;
    }

    /**
     * yeni grup dizisi  sıfırdan büyük ise return ile döndürür.
     */
    public function gruplama_basladiysa()
    {
        return isset($this->post) && _sizeof($this->yeni_grup_dizisi) > 0;
    }

    /**
     * SO29__ARAMAALANI___GRUPTemplateV3::TIP_AYRACIki4TemplateV3::TIP_AYRACIisim v SO29__ARAMAALANI___GRUPTemplateV3::TIP_AYRACIisim
     *
     */

    /**
     * @return mixed|string
     * @throws Exception
     * @author selcukmart
     */
    public function grup(): string
    {

        global $group_by_mudahalesi;
//        c($_SESSION['SEARCHED_SQL'][$this->page_id]['joins']);
//        exit;
        if ($this->gruplama_basladiysa()) {

            if ($this->hasGroupSession()) {
                $this->unset_session(self::GRUP_SESSION_KEY);
            }
            $this->c = 0;
            $this->ve = ',';
            if ($this->has_grup) {
                $this->sql = $this->grup_sql . $this->ve;
            } else {
                $this->sql = " GROUP BY ";
            }

            $adaptive_session = new AdaptiveAdvancedSearchSessionManager($this->getPageId());
            $search_session = $adaptive_session->prepareSqlSession($this->has_action());

            foreach ($this->yeni_grup_dizisi as $input_name => $aranan) {
                //c($input_name);
                $adaptive_session->setSession($search_session, $input_name);
                $this->c++;
                $expost = explode(self::AYRAC2, $input_name);
                //C($expost);
                $this->tablo_alani = $expost[1];
                $this->aranan = $aranan;
                if (!is_array($this->aranan)) {
                    $this->aranan = self::isaretleri_temizle(_trim($this->aranan));
                }
                //c($this->aranan);
                //Gruplanan Tablo alanını oturuma alıyoruz

                $_SESSION[self::GRUP_SESSION_KEY][$this->page_id][$this->belirtec . $this->tablo_alani] = $this->aranan;

                //$_SESSION[self::GRUP_SESSION_KEY][$this->page_id]['field'] = $field;
                $field = $this->set_e($grup = true);

                if (false !== stripos($field, "tarih")) {
                    $control = self::date_control($field);
                    if (empty($control['sql_function'])) {
                        //$field = ' DATE(FROM_UNIXTIME(' . $field . ')) ';
                        $control['sql_function'] = 'DATE';
                    }
                    //$field = $this->legecyGroupByTime($control);
                    $field = $this->modernGroupByTime($control);
                }
                $this->sql .= $field . $this->ve;
            }

            if (!empty($group_by_mudahalesi)) {
                $this->sql .= $group_by_mudahalesi;
            }
            $this->sql = _trim($this->sql, $this->ve);
            //c($this->sql);
            $_SESSION[self::GRUP_SESSION_KEY][$this->page_id][$this->belirtec . $this->grup_session] = $this->sql;
//            if ($x) {
//                c($_SESSION['SEARCHED_SQL'][$this->page_id]['joins']);
//                //exit;
//            }
        } elseif (!$this->hasResetKey() && $this->hasGroupSession()) {
            $this->sql = $_SESSION[self::GRUP_SESSION_KEY][$this->page_id][$this->belirtec . $this->grup_session];
        } elseif ($this->hasResetKey()) {
            $this->unset_session(self::GRUP_SESSION_KEY);
            if (!$this->isNormalSearch()) {
                self::redir();
            }
        } elseif ($this->has_grup) {
            $this->sql = $this->grup_sql;
        } else {
            $this->sql = '';
        }

        self::session_insert($this->page_id);
        return $this->sql;
    }

    /**
     * @global $arama_conf
     * @global $group_order_by
     * @access private
     */
    private function extract_arama_conf()
    {
        if (self::has_grup()) {
            global $arama_conf, $group_order_by;
            if (!is_null($arama_conf)) {
                $group_order_by = [];
                foreach ($arama_conf as $key => $value) {
                    if (isset($value['variables']['group_order_by'])) {
                        $group_order_by[] = $value['variables']['group_order_by'];
                    }
                }
            }
        }
    }

    /**
     * @param $sort
     * @param array $group_order_by
     * Gelen diziyi implode ile stringlere böler, preg_match expression ile düzenler sıralar.
     */
    public function set_group_sort($sort)
    {
        if (self::has_grup()) {
            global $group_order_by;
            //var_dump($group_order_by);exit;
            if (is_null($group_order_by)) {
                $group_order_by = [];
            }
            if (_sizeof($group_order_by) > 0) {
                $sort_grp = implode(',', $group_order_by);
                if (preg_match('/ORDER BY/i', $sort)) {
                    $sort .= ',' . $sort_grp;
                } else {
                    $sort = 'ORDER BY ' . $sort_grp;
                }
            }
        }
        return $sort;
    }


    private static function date_control($field)
    {
        $sql_function = '';
        foreach (TemplateV3::$field_postfix as $key => $value) {
            if (preg_match('/' . $key . '/', $field)) {
                $sql_function = self::$field_postfix[$key];
                $field = str_replace('_' . $key, '', $field);
                break;
            }
        }
        return [
            'sql_function' => $sql_function,
            'field' => $field
        ];
    }

    /**
     * @param array sayfa
     * @param array $grup_arama_anahtarı
     * Genel Arama, Tip ayracı, Grup Arama Anahtarı / Genel Arama Template Part1 return true
     */
    public static function has_grup($page_id = null): bool
    {
        if (is_null($page_id)) {
            $page_id = Sayfa::getInstance()->getId();
        }
        if (isset($_POST[self::POST_KEY])) {
            $grup_arama_anahtari = Template::html([
                'GAT_TIP_AYRACI' => TemplateV3::TIP_AYRACI
            ], self::GRUP_ARAMA_ANAHTARI);
            foreach ($_POST as $key => $value) {
                if (preg_match($grup_arama_anahtari, $key) && $value == 1 && preg_match('/' . TemplateV3::PART1 . $page_id . '/', $key)) {
                    return true;
                }
            }
        }
        return isset($_SESSION[self::GRUP_SESSION_KEY][$page_id]) && _sizeof($_SESSION[self::GRUP_SESSION_KEY][$page_id]) > 0;
    }

    /**
     * @param $select_sql
     * @param string $mudahale
     * @return mixed|null|string|string[]
     */
    public static function grup_mudahalesi($select_sql, $mudahale = '')
    {
        if (self::has_grup()) {
            if (empty($mudahale)) {
                $mudahale = "SELECT COUNT(*) AS TOPLAM_VERI,";
            }
            $select_sql = preg_replace('/^\s*SELECT/', $mudahale, $select_sql);
            global $group_callback;
            if (is_array($group_callback)) {
                if (is_callable($group_callback, $select_sql)) {
                    $select_sql = call_user_func($group_callback, $select_sql);
                }
            }
        }
        return $select_sql;
    }

    /**
     * @throws Exception
     * @global array $this ->sayfa ;
     *
     */
    public static function session_insert($page_id)
    {

        if (isset($_SESSION[self::GRUP_SESSION_LABEL][$page_id]) && is_array($_SESSION[self::GRUP_SESSION_LABEL][$page_id]) && !PageSession::veri_kontrolu(1, $page_id)) {
            PageSession::insert($_SESSION[self::GRUP_SESSION_LABEL][$page_id], 1, $page_id);
            unset($_SESSION[self::GRUP_SESSION_LABEL][$page_id]);
        }
    }

    public function ara(): string
    {

        if (isset($this->post)) {
            $this->table_arr();
            $this->fields = $this->get_fields();
            if ($this->hasSearchSession()) {
                $this->unset_session();
            }
            $this->postvar = $_POST;
            $arranged_search_array = $this->arrangeSearchArray();
            if ($this->say > 0) {

                if (!is_null($this->where)) {
                    $this->ve = ' AND ';
                    $this->son = ' ';
                    $this->sql = $this->where;
                } else {
                    $this->ve = ' ';
                    $this->son = ' AND ';
                    $this->sql = " WHERE ";
                }
                $this->c = 0;

                $adaptive_session = new AdaptiveAdvancedSearchSessionManager($this->getPageId());

                $search_session = $adaptive_session->prepareSqlSession($this->has_action());
                //c($search_session);
                foreach ($arranged_search_array as $input_name => $aranan) {
//                    c($input_name);
//                    c($aranan);
                    /**
                     * Adaptive Search için session atama
                     */
                    $adaptive_session->setSession($search_session, $input_name);
                    $expost = explode(self::AYRAC2, $input_name);
                    $this->tablo_alani = $expost[1];

                    /**
                     * Adaptive Search için session atama
                     */
                    //$this->set_session($search_session, $this->tablo_alani, $added);
                    $this->tablo_alani_bilesenleri = explode(self::AS_AYRAC, $this->tablo_alani);
                    if (_sizeof($this->tablo_alani_bilesenleri) === 2) {
                        $key = $this->tablo_alani_bilesenleri[1];
                    } else {
                        $key = $this->tablo_alani_bilesenleri[0];
                    }
                    $this->search_full_field = $this->table_as . '.' . $key;

                    if (!$this->isStartedSearchSession()) {
                        $this->startSearchSession();
                    }


                    $this->c++;
                    $this->aranan = $aranan;
                    if (!is_array($this->aranan)) {
                        $this->aranan = self::isaretleri_temizle(_trim($this->aranan));
                    }
                    if ($this->isPhoneNumber($key)) {
                        $this->aranan = tel_duzenle($this->aranan);
                    }

                    if ($this->hasDateRegex() && !$this->is_aralik_yakalama()) {
                        $this->aranan = Zaman::make_unix_time($this->aranan);
                        $bir_gun_sonrasi = Zaman::otele($this->aranan, 1, 'j');
                        $bir_gun_oncesi = $this->aranan;
                    }

                    if ($this->is_aralik_yakalama()) {
                        $this->aranan = Zaman::make_unix_time($this->aranan);
                    }


                    $this->setSearchSession();
                    if (isset($this->dont_use_in_sql[$this->search_full_field])) {
                        continue;
                    }
                    if ($this->c === $this->say) {
                        $this->son = " ";
                    }

                    if (str_contains($this->tablo_alani, "__BASE64")) {
                        //c($this->tablo_alani);
                        if (preg_match("/" . TemplateV3::TIP_AYRACI . "/", $this->tablo_alani)) {
                            $x = explode(TemplateV3::TIP_AYRACI, $this->tablo_alani);
                            $call = Dom::base64_decode($x[1]);
                            $this->tek = $this->tek();
                            $this->sql .= $call($this);
                        } else {
                            $call = Dom::base64_decode($this->tablo_alani);
                            if (is_callable($call)) {
                                $this->sql .= $call($this);
                            }
                        }
                    } elseif ($this->hasDateRegex() && Arrays::dizi_arama(self::ARALIK_YAKALAMA_ISARETI, $_POST) === false) {
                        $this->sql .= $this->ve . $this->table() . $this->tablo_alani . " BETWEEN '" . $bir_gun_oncesi . "' AND '" . $bir_gun_sonrasi . "' " . $this->son;
                    } elseif ($this->is_aralik_yakalama() && $this->metin_karsilastir('/' . TemplateV3::TIP_AYRACI . '/')) {
                        if (!str_contains($this->tablo_alani, "_NOT_IN_SQL")) {
                            if ($this->tek()) {
                                $this->sql .= $this->ve . $this->set_e() . " >= '" . $this->aranan . "' " . $this->son;
                            } elseif ($this->cift()) {
                                $this->sql .= $this->ve . $this->set_e() . " <= '" . $this->aranan . "' " . $this->son;
                            }
                        } else {
                            $this->tablo_alani = str_replace(self::NOT_IN_SQL, '', $this->tablo_alani);
                        }
                    } elseif ($this->tek()) {
                        if (!str_contains($this->tablo_alani, "_NOT_IN_SQL")) {
                            $this->sql .= $this->ve . $this->table() . "tarih >= '" . $this->aranan . "' " . $this->son;
                        } else {
                            $this->tablo_alani = str_replace(self::NOT_IN_SQL, '', $this->tablo_alani);
                        }
                    } elseif ($this->cift()) {
                        if (!str_contains($this->tablo_alani, "_NOT_IN_SQL")) {
                            $this->sql .= $this->ve . $this->table() . "tarih <= '" . $this->aranan . "' " . $this->son;
                        } else {
                            $this->tablo_alani = str_replace(self::NOT_IN_SQL, '', $this->tablo_alani);
                        }
                    } elseif ($this->tablo_alani === 'goruntulenme_sayisi') {
                        if (isset($_POST['SM__ILAN___islem_goruntulenme_sayisi']) && !empty($_POST['SM__ILAN___islem_goruntulenme_sayisi'])) {
                            $this->ibs_islem = $_POST['SM__ILAN___islem_goruntulenme_sayisi'];
                            $this->esitsizlik_sql();
                        } else {
                            $this->sql .= $this->ve . $this->table() . $this->tablo_alani . " <= '" . $this->aranan . "'" . $this->son;
                        }
                    } elseif ($this->is_int()) {
                        if (is_array($this->aranan)) {
                            $this->setArraySearchedKeys();
                        } elseif ($this->aranan !== '') {
                            $this->sql .= $this->ve . $this->table() .
                                str_replace(TemplateV3::TIP_AYRACI, '.', $this->tablo_alani) . " = '" . $this->aranan . "'" . $this->son;
                        }
                    } elseif (array_key_exists($this->tablo_alani, $this->fields)) {
                        $tablo_alani = str_replace(TemplateV3::TIP_AYRACI, '.', $this->tablo_alani);
                        if (is_array($this->aranan)) {
                            $this->setArraySearchKeysToSql($tablo_alani);
                        } elseif (!empty($this->aranan)) {
                            $aranan2 = StringOperations::tr2en($this->aranan);
                            $alan = $this->table() . $tablo_alani;
                            $this->getCombinationsForStringSearch($aranan2, $alan);
                        }
                    } elseif (is_array($this->aranan)) {
                        $tablo_alani = str_replace(TemplateV3::TIP_AYRACI, '.', $this->tablo_alani);
                        $this->setArraySearchKeysToSqlNoLike($tablo_alani);
                    } else {
                        $aranan2 = StringOperations::tr2en($this->aranan);
                        $alan = str_replace(TemplateV3::TIP_AYRACI, '.', $this->tablo_alani);
                        $this->getCombinationsForStringSearch($aranan2, $alan);
                    }
                }
                //c($_SESSION['SEARCH_SQL'][102]);

                $this->sql = _trim($this->sql);
                $this->sql = rtrim($this->sql, 'OR');
                $this->sql = rtrim($this->sql, 'AND');
                global $arama_callback;
                if (is_array($arama_callback)) {
                    if (is_callable($arama_callback, $this->sql)) {
                        $this->sql = $arama_callback($this->sql);
                    }
                }

                //exit;
                $_SESSION[self::ARAMA_SESSION_KEY][$this->page_id][$this->belirtec . $this->session] = $this->sql;
                if (!self::has_grup()) {
                    self::redir();
                }
            } else {
                $this->sql = " ";
            }
        } elseif (!$this->hasResetKey() && $this->isNormalSearch()) {
            if ($this->where === ' ') {
                if ($this->hasSearchSession()) {
                    $this->sql = str_replace('WHERE', ' AND ', $_SESSION[self::ARAMA_SESSION_KEY][$this->page_id][$this->belirtec . $this->session]);
                }
            } else {
                $this->sql = $_SESSION[self::ARAMA_SESSION_KEY][$this->page_id][$this->belirtec . $this->session];
            }
        } elseif ($this->hasResetKey()) {
            $this->unset_session();
            if (!self::has_grup()) {
                self::redir();
            }
        } else {
            $this->sql = " ";
        }
        return " " . $this->sql;
    }

    private function combinations($aranan, $aranan2, $alan)
    {
        $aranan3 = StringOperations::tr2en(StringOperations::tr_karakter_kucult($aranan));
        $aranan4 = StringOperations::tr_karakter_kucult(StringOperations::tr2en($aranan));
        $aranan5 = StringOperations::tr_karakter_kucult(($aranan));
        $aranan6 = StringOperations::tr_ucfirst($aranan);
        $aranan7 = StringOperations::tr2en($aranan6);
        $arama_combinations = $alan . " LIKE '%" . $aranan . "%'" . " "
            . " OR " . $alan . " LIKE '%" . $aranan2 . "%'"
            . " OR " . $alan . " LIKE '%" . $aranan3 . "%'"
            . " OR " . $alan . " LIKE '%" . $aranan4 . "%'"
            . " OR " . $alan . " LIKE '%" . $aranan5 . "%'"
            . " OR " . $alan . " LIKE '%" . $aranan6 . "%'"
            . " OR " . $alan . " LIKE '%" . $aranan7 . "%'";
        return $arama_combinations;
    }

    /**
     * @param array $this ->sayfa
     */
    public function has_search()
    {
        return ($this->isStartedSearchSession() && _sizeof($_SESSION[self::ARAMA_SESSION_KEY][$this->page_id]) > 0) || $this->post;
    }

    /**
     * @throws JsonException
     */
    public function getJson(): bool|string
    {
        $this->json = json_encode($this->getSearchArray(), JSON_THROW_ON_ERROR);
        return $this->json;
    }

    /**
     * @throws JsonException
     */
    public function getHash(): string
    {
        return md5($this->getJson());
    }

    public function getSearchArray(): array
    {
        $arr = [];
        $keys = [
            self::ARAMA_SESSION_KEY,
            self::GRUP_SESSION_KEY,
            'SEARCH_SQL',
            'SEARCHED_SQL',
        ];
        foreach ($keys as $key) {
            if (isset($_SESSION[$key][$this->page_id])) {
                $arr[$key] = $_SESSION[$key][$this->page_id];
            }
        }
        foreach ($this->dont_use_in_sql as $key => $value) {
            $arr['dont_use_in_sql'][$key] = $value;
        }
        return $arr;

    }

    /**
     * @throws Exception
     */
    public function getAwesomeSearchArray(): array
    {
        return (new GetAwesomeSearchArray($this->page_id))->prepare();

    }

    public function has_action(): bool
    {
        return $this->isNormalSearch() || $this->isGroupSearch();
    }

    private function set_e($grup = false)
    {
        $e = explode(TemplateV3::TIP_AYRACI, $this->tablo_alani);
        $toplam_e = _sizeof($e);
        if ($toplam_e > 2) {
            global $esitlikler;
            unset($e[0]);
            $alan = _trim(implode('.', $e), '.');
            if (!$grup && isset($esitlikler[$alan])) {
                return $esitlikler[$alan];
            }

            return $alan;
        }

        return $this->table() . $e[1];
    }

    private function is_aralik_yakalama()
    {
        if ($this->metin_karsilastir('/' . self::ARALIK_YAKALAMA_ISARETI . '/')) {
            return true;
        }

        return false;
    }

    private function get_num()
    {
        if ($this->is_aralik_yakalama()) {
            $x = explode(self::ARALIK_YAKALAMA_ISARETI . '_', $this->tablo_alani);
            $num = $x[_sizeof($x) - 1];
            $num = (int)$num;
            return $num;
        }

        return false;
    }

    private function tek()
    {
        $num = $this->get_num();
        return $num && $num % 2 === 1;
    }

    private function cift(): bool
    {
        $num = $this->get_num();
        return $num && $num % 2 === 0;
    }

    private static function redir()
    {
        $uri = $_SERVER['REQUEST_URI'];
        if (str_contains($uri, '?')) {
            $uri = explode('?', $uri, 2)[0];
        }

        $redir = Links::smart_link($uri, [
            'toplam_veri',
            'sayfa'
        ]);
        header(sprintf("location:%s", $redir));
        exit;
    }

    private function table()
    {
        if (isset($this->tablo_alani) && self::tip_ayraci_match($this->tablo_alani) && !$this->is_aralik_yakalama()) {
            return '';
        }

        if (isset($this->table_as)) {
            return $this->table_as . '.';
        }

        return $this->table . '.';
    }

    private static function tip_ayraci_match($will_match)
    {
        $ayrac = TemplateV3::TIP_AYRACI;
        //$ayrac = str_replace('-','\-',TemplateV3::TIP_AYRACI);
        return preg_match('/' . $ayrac . '/', $will_match);
    }


    /**
     * @param array $dont_use_in_sql_string
     */
    public function setDontUseInSql(string $string): void
    {
        if ($this->post) {
            if (!isset($this->dont_use_in_sql[$string])) {
                $value = $this->getValueFromPost(str_replace('.', '@', $string));
                if (!is_null($value)) {
                    $this->dont_use_in_sql[$string] = $value;
                }
            }
        }
    }

    /**
     * @return array
     */
    public function getDontUseInSql(): array
    {
        return $this->dont_use_in_sql;
    }

    public function hasGrup()
    {
        return $this->has_grup;
    }

    private function set_table()
    {
        if (isset($this->tablo_alani) && self::tip_ayraci_match($this->tablo_alani)) {
            return '';
        }

        return $this->table;
    }

    private function get_fields()
    {
        return Db::get_fields($this->table);
    }

    /**
     * @param array @alan;
     * @access private
     */
    private function zaman_sql($alan)
    {
        if ($this->ibs_islem === 'K') {
            $this->sql .= $this->ve . " ( ROUND( " . Zaman::second() . " / 86400 ) - ROUND( " . $this->table() . $alan . " / 86400) ) < " . $this->aranan . " " . $this->son;
        } elseif ($this->ibs_islem === 'B') {
            $this->sql .= $this->ve . " ( ROUND( " . Zaman::second() . " / 86400 ) - ROUND( " . $this->table() . $alan . " / 86400) ) > " . $this->aranan . " " . $this->son;
        } elseif ($this->ibs_islem === 'E') {
            $this->sql .= $this->ve . " ( ROUND( " . Zaman::second() . " / 86400 ) - ROUND( " . $this->table() . $alan . " / 86400) ) = " . $this->aranan . " " . $this->son;
        } elseif ($this->ibs_islem === 'KE') {
            $this->sql .= $this->ve . " ( ROUND( " . Zaman::second() . " / 86400 ) - ROUND( " . $this->table() . $alan . " / 86400) ) <= " . $this->aranan . " " . $this->son;
        } elseif ($this->ibs_islem === 'BE') {
            $this->sql .= $this->ve . " ( ROUND( " . Zaman::second() . " / 86400 ) - ROUND( " . $this->table() . $alan . " / 86400) ) >= " . $this->aranan . " " . $this->son;
        } elseif ($this->ibs_islem === 'ED') {
            $this->sql .= $this->ve . " ( ROUND( " . Zaman::second() . " / 86400 ) - ROUND( " . $this->table() . $alan . " / 86400) ) != " . $this->aranan . " " . $this->son;
        }
    }

    private function esitsizlik_sql()
    {
        if ($this->c == $this->say - 1) {
            $this->son = " ";
        }
        if ($this->ibs_islem === 'K') {
            $this->sql .= $this->ve . $this->table() . $this->tablo_alani . " < '" . $this->aranan . "'" . $this->son;
        } elseif ($this->ibs_islem === 'B') {
            $this->sql .= $this->ve . $this->table() . $this->tablo_alani . " > '" . $this->aranan . "'" . $this->son;
        } elseif ($this->ibs_islem === 'E') {
            $this->sql .= $this->ve . $this->table() . $this->tablo_alani . " = '" . $this->aranan . "'" . $this->son;
        } elseif ($this->ibs_islem === 'KE') {
            $this->sql .= $this->ve . $this->table() . $this->tablo_alani . " <= '" . $this->aranan . "'" . $this->son;
        } elseif ($this->ibs_islem === 'BE') {
            $this->sql .= $this->ve . $this->table() . $this->tablo_alani . " >= '" . $this->aranan . "'" . $this->son;
        } elseif ($this->ibs_islem === 'ED') {
            $this->sql .= $this->ve . $this->table() . $this->tablo_alani . " != '" . $this->aranan . "'" . $this->son;
        }
    }

    private function metin_karsilastir(string $metin): bool|int
    {
        $metin = str_replace('-', '\-', $metin);
        return preg_match($metin, $this->tablo_alani);
    }

    private function sql_haline_getir($dizi, $ref_tablo, $ref_tablo_alani, $bu_tablo_alani)
    {
        if (is_array($dizi)) {
            $size = _sizeof($dizi);
            $this->tur_sql = "";
            $i = 0;
            foreach ($dizi as $key => $value) {
                $i++;
                $this->veya = "||";
                $select = "SELECT id FROM " . $ref_tablo . " WHERE " . $ref_tablo_alani . "='" . $value . "'";
                $sonuc = Db::query($select);
                $say = Db::row_count($sonuc);
                $a = 0;
                if ($say > 0) {
                    foreach ($sonuc as $al) {
                        $a++;
                        if ($i == $size && $a == $say) {
                            $this->veya = "";
                        }
                        $this->tur_sql .= $bu_tablo_alani . "='" . $al['id'] . "'" . $this->veya;
                    }
                }
            }
            $this->tur_sql = $this->veya_kontrol();
            return $this->tur_sql;
        }

        return false;
    }

    private function veya_kontrol()
    {
        $explode = explode("||", $this->tur_sql);
        $birlestir = "";
        $size = Arrays::size_of($explode);
        $d = 0;
        foreach ($explode as $key => $value) {
            $d++;
            if (!empty($value) && $d < $size) {
                $birlestir .= $value . " || ";
            } elseif (!empty($value) && $d == $size) {
                $birlestir .= $value;
            }
        }
        if (!empty($birlestir)) {
            $birlestir = "(" . $birlestir . ")";
        }
        return $birlestir;
    }

    /**
     * @access private
     */
    private function is_int(): bool
    {

        $x = explode(self::AS_AYRAC, $this->tablo_alani);
        $size = _sizeof($x);
        if ($size === 1
            && isset($this->table_arr[self::ST_TABLE]['table'])) {
            $x[1] = $x[0];
            $x[0] = $this->table_arr[self::ST_TABLE]['table'];
        }
        if (str_starts_with($x[1], 'INTEGER_')) {
            return true;
        }
        if ($size > 0 && isset($this->table_arr[$x[0]])) {
            $this->fields = Db::get_fields($this->table_arr[$x[0]]);
            if (isset($this->fields[$x[1]])) {
                return str_contains($this->fields[$x[1]], "int")
                    || str_contains($this->fields[$x[1]], "enum")
                    || str_contains($this->fields[$x[1]], "double");

            }
        }
        return false;
    }

    /**
     * @param array $globals
     * @return array table_arr
     */
    private function table_arr()
    {
        $globals = $GLOBALS;
        $this->table_arr = [];
        foreach ($globals as $key => $value) {
            if (preg_match('/' . self::ST_TABLE . '/', $key) && !str_contains($key, "as")) {
                $this->table_arr[$key]['table'] = $value;
                if (isset($globals[$key . '_as'])) {
                    $this->table_arr[$key]['as'] = $globals[$key . '_as'];
                    $this->table_arr[$globals[$key . '_as']] = $value;
                    $this->table_arr[$globals[$key]] = $value;
                }
            }
        }
        return $this->table_arr;
    }

    public static function isaretleri_temizle($thisvalue)
    {
        return addslashes($thisvalue);
    }

    public function __destruct()
    {
    }

    /**
     * @param string $key
     * @return bool
     * @author selcukmart <admin@hostingdevi.com>
     * 13.02.2023
     * 13:57
     */
    private function isPhoneNumber(string $key): bool
    {
        return $key === 'cep_tel' || $key === 'tel' || $key === 'is_cep_tel' || $key === 'is_tel';
    }

    /**
     * @return bool
     * @author selcukmart <admin@hostingdevi.com>
     * 19.03.2023
     * 15:48
     */
    private function hasSearchSession(): bool
    {
        return $this->hasKeyInSessionKeys($this->session);
    }

    /**
     * @return bool
     * @author selcukmart <admin@hostingdevi.com>
     * 19.03.2023
     * 15:49
     */
    private function hasResetKey(): bool
    {
        return isset($_POST[$this->reset_anahtari]);
    }

    /**
     * @return bool
     * @author selcukmart <admin@hostingdevi.com>
     * 19.03.2023
     * 15:49
     */
    private function hasGroupSession(): bool
    {
        return isset($_SESSION[self::GRUP_SESSION_KEY][$this->page_id][$this->belirtec . $this->grup_session]);
    }

    private function setSearchSession(): void
    {
        $_SESSION[self::ARAMA_SESSION_KEY][$this->page_id][$this->belirtec . $this->tablo_alani] = $this->aranan;
        $_SESSION[self::ARAMA_SESSION_KEY][$this->page_id]['field'] = $this->tablo_alani;
    }

    /**
     * @return bool|int
     * @author selcukmart <admin@hostingdevi.com>
     * 19.03.2023
     * 15:51
     */
    private function hasDateRegex(): int|bool
    {
        return $this->metin_karsilastir(self::TARIH_RGX);
    }

    /**
     * @return bool
     * @author selcukmart <admin@hostingdevi.com>
     * 19.03.2023
     * 15:52
     */
    private function isStartedSearchSession(): bool
    {
        return isset($_SESSION[self::ARAMA_SESSION_KEY][$this->page_id]);
    }

    private function startSearchSession(): void
    {
        $_SESSION[self::ARAMA_SESSION_KEY][$this->page_id] = [];
    }

    private function setArraySearchedKeys(): void
    {
        foreach ($this->aranan as $key => $aranan) {
            if ($aranan === '') {
                unset($this->aranan[$key]);
            }
        }
        if (_sizeof($this->aranan) > 0) {
            $tablo_alani = str_replace(TemplateV3::TIP_AYRACI, '.', $this->tablo_alani);
            $this->sql .= $this->ve . "(";
            foreach ($this->aranan as $aranan) {
                $this->sql .= " " . $this->table() . $tablo_alani . " = '" . $aranan . "' OR";
            }
            $this->ve = " AND ";
            $this->son = " ";
            $this->sql = rtrim($this->sql, 'OR');
            $this->sql .= ")";
        }
    }

    /**
     * @param $key
     * @return bool
     * @author selcukmart <admin@hostingdevi.com>
     * 19.03.2023
     * 16:02
     */
    private function hasKeyInSessionKeys($key): bool
    {
        return isset($_SESSION[self::ARAMA_SESSION_KEY][$this->page_id][$this->belirtec . $key]);
    }

    /**
     * @param $key
     * @author selcukmart <admin@hostingdevi.com>
     * 19.03.2023
     * 16:02
     */
    private function unsetKeyFromSessionKeys($key): void
    {
        unset($_SESSION[self::ARAMA_SESSION_KEY][$this->page_id][$this->belirtec . $key]);
    }

    /**
     * @param $key
     * @return bool
     * @author selcukmart <admin@hostingdevi.com>
     * 19.03.2023
     * 16:03
     */
    private function hasKeyInPostKeys($key): bool
    {
        return isset($this->post[$key]);
    }

    /**
     * @param $key
     * @author selcukmart <admin@hostingdevi.com>
     * 19.03.2023
     * 16:03
     */
    private function unsetKeyFromPostKeys($key): void
    {
        unset($this->post[$key]);
    }

    private function getCombinationsForStringSearch(array|string $aranan2, array|string $alan): void
    {
        if ($this->aranan === $aranan2) {
            $this->sql .= $this->ve . $alan . " LIKE '%" . $this->aranan . "%'" . $this->son;
        } else {
            $arama_combinations = $this->combinations($this->aranan, $aranan2, $alan);
            $this->sql .= $this->ve . "(" . $arama_combinations . ")" . $this->son;
        }
    }

    private function setArraySearchKeysToSql(array|string $tablo_alani): void
    {
        foreach ($this->aranan as $key => $aranan) {
            if (empty($aranan)) {
                unset($this->aranan[$key]);
            }
        }
        if (_sizeof($this->aranan) > 0) {
            $this->sql .= $this->ve . "(";
            foreach ($this->aranan as $aranan) {
                $this->sql .= " " . $this->table() . $tablo_alani . " LIKE '%" . $aranan . "' OR";
            }
            $this->sql = rtrim($this->sql, 'OR');
            $this->sql .= ")";
        }
    }

    private function setArraySearchKeysToSqlNoLike(array|string $tablo_alani): void
    {
        foreach ($this->aranan as $key => $aranan) {
            if (empty($aranan)) {
                unset($this->aranan[$key]);
            }
        }
        if (_sizeof($this->aranan) > 0) {
            $this->sql .= $this->ve . "(";
            foreach ($this->aranan as $aranan) {
                $aranan = trim($aranan);
                $this->sql .= " " . $this->table() . $tablo_alani . " ='" . $aranan . "' OR";
            }
            $this->sql = rtrim($this->sql, 'OR');
            $this->sql .= ")";
        }
    }

    public function getSearchKey($key): string
    {
        return str_replace('@', TemplateV3::TIP_AYRACI, $key);
    }

    /**
     * @return bool
     * @author selcukmart <admin@hostingdevi.com>
     * 27.03.2023
     * 15:16
     */
    public function isGroupSearch(): bool
    {
        return self::has_grup($this->page_id);
    }

    /**
     * @return bool
     * @author selcukmart <admin@hostingdevi.com>
     * 27.03.2023
     * 15:16
     */
    private function isNormalSearch(): bool
    {
        return $this->has_search();
    }

    private function getValueFromPost(string $string)
    {
        $key = TemplateV3::determineInputName($string, $this->page_id);
        return $_POST[$key] ?? null;
    }

    /**
     * @param array $control
     * @return string
     * @author selcukmart <admin@hostingdevi.com>
     * 12.10.2025
     * 18:00
     */
    private function legecyGroupByTime(array $control): string
    {
        if ($control['sql_function'] === 'MONTH') {
            $field = ' ' . $control['sql_function'] . '(FROM_UNIXTIME(' . $control['field'] . ')), YEAR(FROM_UNIXTIME(' . $control['field'] . ')) ';
        } else {
            $field = ' ' . $control['sql_function'] . '(FROM_UNIXTIME(' . $control['field'] . ')) ';
        }
        return $field;
    }

    /**
     * @throws Exception
     */
    private function modernGroupByTime(array $control): string
    {
        // Field adından alias kısmını temizle (ode.odenme_tarihi -> odenme_tarihi)
        $unixField = preg_replace('~^.*\.~', '', $control['field']);
        $table_allies = explode('.', $control['field'])[0];
        // Fonksiyonu belirle
        $func = $control['sql_function'] ?: 'DATE';

        // Optimize edilmiş GROUP BY parçasını al
        return DateGroupOptimizer::ensureAndGetGroupBy(
            $unixField,
            $func,
            $table_allies
        );
    }

}
