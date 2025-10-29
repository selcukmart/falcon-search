<?php

namespace Sayfa\GelismisArama\AdaptiveSearch;

use Cache3D;
use PDOException;
use Veritabani\Db;
use Veritabani\Tables;

final class DateGroupOptimizer
{
    // Sonekler
    private const SUFFIX_DATE       = '_date';        // DATE
    private const SUFFIX_YEAR_MONTH = '_year_month';  // INT(6) YYYYMM
    private const SUFFIX_YEAR       = '_year';        // SMALLINT

    // Zaman dilimi ayarı (trigger modunda kullanılır)
    private static string $timezone = 'Europe/Istanbul';
    private static bool   $useTimezoneConversion = true;
    private static ?bool  $timezoneTablesAvailable = null;

    /**
     * @param string $unixField   UNIX epoch (INT) ya da DATETIME/TIMESTAMP alan adı (örn: odenme_tarihi)
     * @param string $func        'DATE' | 'MONTH' | 'YEAR'
     * @param string $tableAlias  Tablo alias'ı (örn: ode)
     */
    public static function ensureAndGetGroupBy(
        string $unixField,
        string $func,
        string $tableAlias
    ): string
    {
        $func = strtoupper($func);
        if (empty($tableAlias)) {
            throw new \InvalidArgumentException('Table alias cannot be empty.');
        }

        $tables = Tables::getInstance();
        $table  = $tables->getTableNameByAlias($tableAlias);
        if (!$table) {
            throw new \InvalidArgumentException("Table not found for alias: {$tableAlias}");
        }

        $unixField = self::normalizeColumn($unixField);

        // timezone tabloları kontrolü gerekiyorsa bir kez yap
        if (self::$useTimezoneConversion && self::$timezoneTablesAvailable === null) {
            self::checkTimezoneTablesAvailability();
        }

        // Hedef kol adları
        $colDate      = $unixField . self::SUFFIX_DATE;
        $colYearMonth = $unixField . self::SUFFIX_YEAR_MONTH;
        $colYear      = $unixField . self::SUFFIX_YEAR;

        // Alanlar
        $fields = Db::get_fields($table, false);
        if (!isset($fields[$unixField])) {
            throw new \InvalidArgumentException("Field '{$unixField}' does not exist in table '{$table}'");
        }

        // Kaynak alan tipi
        $fieldMeta = Db::get_all_field_options($table, $unixField);
        $srcType   = strtolower($fieldMeta[$unixField]['Type'] ?? ''); // örn: int(11), datetime, timestamp

        $sourceIsDatetime = (str_contains($srcType, 'datetime')) || (strpos($srcType, 'timestamp') !== false);
        $sourceIsUnixInt  = (str_contains($srcType, 'int')); // kaba ama yeterli

        // Aynı request'te tekrar işlem önle
        static $done = [];
        $cacheKey = implode('|', [$table, $unixField, $func, $sourceIsDatetime ? 'dt' : 'int']);
        if (!isset($done[$cacheKey])) {
            // Hangi kolonlar gerekli
            $need = [
                'DATE'  => !isset($fields[$colDate]),
                'MONTH' => !isset($fields[$colYearMonth]),
                'YEAR'  => !isset($fields[$colYear]),
            ];

            if ($sourceIsDatetime) {
                // *** MODE A: Generated Columns (STORED) — sadece deterministic fonksiyonlar
                $toAdd = [];
                if ($func === 'DATE'  && $need['DATE'])  $toAdd[$colDate]      = ['type' => 'DATE',              'expr' => "DATE(" . self::qi($unixField) . ")",                                  'index' => "idx_{$unixField}_d"];
                if ($func === 'MONTH' && $need['MONTH']) $toAdd[$colYearMonth] = ['type' => 'INT UNSIGNED',       'expr' => "EXTRACT(YEAR_MONTH FROM " . self::qi($unixField) . ")",              'index' => "idx_{$unixField}_ym"];
                if ($func === 'YEAR'  && $need['YEAR'])  $toAdd[$colYear]      = ['type' => 'SMALLINT UNSIGNED',  'expr' => "EXTRACT(YEAR FROM " . self::qi($unixField) . ")",                    'index' => "idx_{$unixField}_y"];

                if ($toAdd) {
                    self::addStoredGeneratedColumns($table, $toAdd); // FROM_UNIXTIME yok!
                    // alan cache temizle
                    self::clearFieldCache($table);
                }
            } elseif ($sourceIsUnixInt) {
                // *** MODE B: Materialized Columns + TRIGGER — FROM_UNIXTIME yalnızca trigger/backfill içinde
                $toAdd = [];
                if ($func === 'DATE'  && $need['DATE'])  $toAdd[$colDate]      = ['type' => 'DATE',             'fmt' => '%Y-%m-%d', 'index' => "idx_{$unixField}_d"];
                if ($func === 'MONTH' && $need['MONTH']) $toAdd[$colYearMonth] = ['type' => 'INT UNSIGNED',     'fmt' => 'YYYYMM',   'index' => "idx_{$unixField}_ym"];
                if ($func === 'YEAR'  && $need['YEAR'])  $toAdd[$colYear]      = ['type' => 'SMALLINT UNSIGNED','fmt' => 'YYYY',     'index' => "idx_{$unixField}_y"];

                if ($toAdd) {
                    self::addMaterializedColumnsWithTriggers($table, $unixField, $toAdd);
                    self::clearFieldCache($table);
                }
            } else {
                // Tanınmayan tip -> güvenli taraf: trigger modu
                $toAdd = [];
                if ($func === 'DATE'  && $need['DATE'])  $toAdd[$colDate]      = ['type' => 'DATE',             'fmt' => '%Y-%m-%d', 'index' => "idx_{$unixField}_d"];
                if ($func === 'MONTH' && $need['MONTH']) $toAdd[$colYearMonth] = ['type' => 'INT UNSIGNED',     'fmt' => 'YYYYMM',   'index' => "idx_{$unixField}_ym"];
                if ($func === 'YEAR'  && $need['YEAR'])  $toAdd[$colYear]      = ['type' => 'SMALLINT UNSIGNED','fmt' => 'YYYY',     'index' => "idx_{$unixField}_y"];
                if ($toAdd) {
                    self::addMaterializedColumnsWithTriggers($table, $unixField, $toAdd);
                    self::clearFieldCache($table);
                }
            }

            $done[$cacheKey] = true;
        }

        // GROUP BY parçası (backtick’li)
        if ($func === 'MONTH') {
            return " " . self::qi($tableAlias) . "." . self::qi($unixField . self::SUFFIX_YEAR_MONTH) . " ";
        }
        if ($func === 'YEAR') {
            return " " . self::qi($tableAlias) . "." . self::qi($unixField . self::SUFFIX_YEAR) . " ";
        }
        return " " . self::qi($tableAlias) . "." . self::qi($unixField . self::SUFFIX_DATE) . " ";
    }

    /* =========================
       MODE A: STORED GENERATED
       (kaynak DATETIME/TIMESTAMP)
       ========================= */

    private static function addStoredGeneratedColumns(string $table, array $cols): void
    {
        $t = self::qi($table);
        $parts = [];
        foreach ($cols as $name => $cfg) {
            $dst = self::qi(self::normalizeColumn($name));
            $idx = self::safeIndex($cfg['index']);
            $expr= $cfg['expr']; // DETERMINISTIC olmalı (DATE(), EXTRACT() vs.)
            $parts[] = "ADD COLUMN {$dst} {$cfg['type']} GENERATED ALWAYS AS ({$expr}) STORED";
            if (!self::indexExists($table, $idx)) {
                $parts[] = "ADD INDEX `{$idx}` ({$dst})";
            }
        }
        if ($parts) {
            Db::exec("ALTER TABLE {$t} " . implode(", ", $parts));
        }
    }

    /* ============================================
       MODE B: MATERIALIZED + TRIGGERS (kaynak INT)
       ============================================ */

    private static function addMaterializedColumnsWithTriggers(string $table, string $unixField, array $cols): void
    {
        $t   = self::qi($table);
        $src = self::qi(self::normalizeColumn($unixField));
        $alter = [];

        // 1) Kolonları ekle + indeks
        foreach ($cols as $name => $cfg) {
            $dst = self::qi(self::normalizeColumn($name));
            $idx = self::safeIndex($cfg['index']);
            $alter[] = "ADD COLUMN {$dst} {$cfg['type']} DEFAULT NULL";
            if (!self::indexExists($table, $idx)) {
                $alter[] = "ADD INDEX `{$idx}` ({$dst})";
            }
        }
        if ($alter) {
            Db::exec("ALTER TABLE {$t} " . implode(", ", $alter));
        }

        // 2) Backfill (mevcut kayıtları doldur)
        foreach ($cols as $name => $cfg) {
            $dst = self::qi(self::normalizeColumn($name));
            $expr= self::materializeExpr($src, $cfg['fmt']); // FROM_UNIXTIME burada serbest
            $sql = "UPDATE {$t}
                    SET {$dst} = {$expr}
                    WHERE {$src} IS NOT NULL AND {$src} > 0";
            Db::exec($sql);
        }

        // 3) BEFORE INSERT/UPDATE trigger
        foreach ($cols as $name => $cfg) {
            $clean = self::normalizeColumn($name);
            $base  = preg_replace('/\W+/', '_', "{$table}_{$clean}");
            $dst   = self::qi($clean);
            $expr  = self::materializeExpr("NEW." . $src, $cfg['fmt'], true);

            // drop eski
            Db::exec("DROP TRIGGER IF EXISTS `{$base}_bi`");
            Db::exec("DROP TRIGGER IF EXISTS `{$base}_bu`");

            // INSERT
            $ins = "CREATE TRIGGER `{$base}_bi`
                    BEFORE INSERT ON {$t}
                    FOR EACH ROW
                    BEGIN
                      IF NEW.{$src} IS NOT NULL AND NEW.{$src} > 0 THEN
                        SET NEW.{$dst} = {$expr};
                      ELSE
                        SET NEW.{$dst} = NULL;
                      END IF;
                    END";
            Db::exec($ins);

            // UPDATE
            $upd = "CREATE TRIGGER `{$base}_bu`
                    BEFORE UPDATE ON {$t}
                    FOR EACH ROW
                    BEGIN
                      IF NEW.{$src} IS NOT NULL AND NEW.{$src} > 0 THEN
                        IF NOT (NEW.{$src} <=> OLD.{$src}) OR NEW.{$dst} IS NULL THEN
                          SET NEW.{$dst} = {$expr};
                        END IF;
                      ELSE
                        SET NEW.{$dst} = NULL;
                      END IF;
                    END";
            Db::exec($upd);
        }
    }

    // INT epoch -> hedef kolona uygun ifade
    // $srcExpr: backfill'de `\`odenme_tarihi\``; trigger'da `NEW.\`odenme_tarihi\``
    private static function materializeExpr(string $srcExpr, string $fmt, bool $inTrigger = false): string
    {
        // Epoch -> DATETIME
        $base = "FROM_UNIXTIME({$srcExpr})";
        if (self::$useTimezoneConversion && self::$timezoneTablesAvailable !== false) {
            $base = "CONVERT_TZ({$base}, 'UTC', '" . addslashes(self::$timezone) . "')";
        }

        if ($fmt === '%Y-%m-%d') {            // DATE
            return "DATE({$base})";
        }
        if ($fmt === 'YYYY') {                 // SMALLINT year
            return "EXTRACT(YEAR FROM {$base})";
        }
        if ($fmt === 'YYYYMM') {               // INT YYYYMM
            return "EXTRACT(YEAR_MONTH FROM {$base})";
        }

        // Varsayılan: DATE
        return "DATE({$base})";
    }

    /* ------------------------
       Ortak yardımcılar
       ------------------------ */

    private static function checkTimezoneTablesAvailability(): void
    {
        try {
            $row = Db::fetchOne("SELECT CONVERT_TZ(NOW(), 'UTC', '" . self::$timezone . "') AS t");
            self::$timezoneTablesAvailable = ($row && $row['t'] !== null);
            if (!self::$timezoneTablesAvailable) {
                self::$useTimezoneConversion = false;
                error_log("DateGroupOptimizer: Timezone tables not loaded. Disabling timezone conversion.");
            }
        } catch (\Throwable $e) {
            self::$timezoneTablesAvailable = false;
            self::$useTimezoneConversion = false;
            error_log("DateGroupOptimizer: Timezone check failed: " . $e->getMessage());
        }
    }

    private static function indexExists(string $table, string $indexName): bool
    {
        try {
            $sql = "SELECT COUNT(*) AS cnt
                      FROM information_schema.STATISTICS
                     WHERE TABLE_SCHEMA = DATABASE()
                       AND TABLE_NAME  = :t
                       AND INDEX_NAME  = :i";
            $rows = Db::fetchAllWithParams($sql, [':t' => str_replace('`', '', $table), ':i' => $indexName]);
            return !empty($rows) && (int)$rows[0]['cnt'] > 0;
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function setTimezone(string $tz): void
    {
        self::$timezone = $tz;
        self::$timezoneTablesAvailable = null; // yeniden kontrol
    }
    public static function setUseTimezoneConversion(bool $use): void
    {
        self::$useTimezoneConversion = $use;
    }

    private static function normalizeColumn(string $raw): string
    {
        $raw = str_replace('`', '', $raw);
        if (strpos($raw, '.') !== false) {
            $raw = preg_replace('~^.*?\.~', '', $raw);
        }
        return preg_replace('~[^A-Za-z0-9_]+~', '', $raw);
    }

    private static function qi(string $ident): string
    {
        return '`' . str_replace('`', '``', $ident) . '`';
    }

    private static function safeIndex(string $name): string
    {
        $name = preg_replace('~[^A-Za-z0-9_]+~', '_', $name);
        return substr($name, 0, 60);
    }

    private static function clearFieldCache(string $table): void
    {
        if (Db::USE_CACHE) {
            try {
                $cache = Cache3D::getInstance();
                if (method_exists($cache, 'delete')) {
                    $cache->delete('get_fields' . $table);
                }
            } catch (\Throwable $e) {}
        }
        unset($_SESSION['tablo_ozellikleri'][$table], $_SESSION['tum_tablo_ozellikleri'][$table]);
    }

    /* Görüntülemeye yardımcı (opsiyonel) */
    public static function getColumnDisplayValue(?string $val, string $type): string
    {
        if ($val === null || $val === '') return '';
        $t = strtolower($type);
        if (strpos($t, 'date') !== false) return date('d-m-Y', strtotime($val));
        if (strpos($t, 'int') !== false && ctype_digit($val) && strlen($val) === 6) {
            return substr($val, 4, 2) . '-' . substr($val, 0, 4); // MM-YYYY
        }
        if ((strpos($t, 'smallint') !== false || strpos($t, 'int') !== false)
            && ctype_digit($val) && strlen($val) === 4) {
            return $val;
        }
        return (string)$val;
    }

    // Geriye dönük uyumluluk (generated/materialized hepsinde gereksiz)
    public static function updateDateColumns(string $table, string $unixField, int $recordId): bool { return true; }
    public static function updateAllDateColumns(string $table, string $unixField): array
    {
        return ['success' => true, 'updated' => 0, 'errors' => [], 'message' => 'Generated/materialized columns auto-maintained'];
    }
}
