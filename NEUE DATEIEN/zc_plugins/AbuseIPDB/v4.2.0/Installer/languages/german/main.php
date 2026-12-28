<?php
/**
 * AbuseIPDB for Zen Cart German 1.5.7k
 * Zen Cart German Version - www.zen-cart-pro.at
 * @requires    Zen Cart 1.5.7k German and PHP 8.4.x
 * @author      Marcopolo
 * see https://github.com/CcMarc/AbuseIPDB
 * @copyright   2023-2026
 * @license     GNU General Public License (GPL) - https://www.gnu.org/licenses/gpl-3.0.html
 * @version     4.2.0
 * @updated     2026-12-28 - webchills for Zen Cart German 
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

define('AIPDB_INSTALL_ZC_VERSION', 'AbuseIPDB erfordert mindestens Zen Cart 1.5.7k deutsch.');
define('AIPDB_INSTALL_HTACCESS_LEFT', 'Die AbuseIPDB-Sperren befinden sich weiterhin in der .htaccess-Datei, da die Datei nicht beschreibbar ist oder das Schreiben in diese Datei deaktiviert ist. Diese IP-Adressen bleiben gesperrt, bis Sie die Zeilen von „# AbuseIPDB Session Blocks Start“ bis „# AbuseIPDB Session Blocks End“ löschen. Löschen Sie außerdem das &lt;RequireAll&gt;-Tag, das diese Zeilen umgibt, es sei denn, Sie haben es selbst hinzugefügt.');
define('AIPDB_INSTALL_HTACCESS_RULES_OFF', 'Die Zugriffsregeln Ihres Shops, wie beispielsweise ein Passwort oder der Schutz des Ordners „includes“, sind deaktiviert: Die Anweisung &lt;RequireAll&gt; in Zeile %s der Datei .htaccess gewährt jedem Zugriff. Fügen Sie Ihre Regeln in diese &lt;RequireAll&gt;-Anweisung ein oder löschen Sie sie, wenn Sie den darin enthaltenen Inhalt nicht benötigen. Überprüfen Sie anschließend in einem privaten Browserfenster, ob Ihre Regeln funktionieren.');