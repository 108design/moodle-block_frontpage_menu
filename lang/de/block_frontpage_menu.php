<?php
// This file is part of Moodle - https://moodle.org/
/**
 * This file is part of a 108design source-available software product.
 *
 * Use and modification are permitted only under the Software License included
 * with this distribution. See LICENSE.md for the full terms.
 *
 * File documentation for lang/de/block_frontpage_menu.php.
 *
 * @package   block_frontpage_menu
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   108design source-available software license; see LICENSE.md
 */

$string['pluginname'] = 'Menübuilder-Block';
$string['title'] = 'Blocktitel';
$string['menu'] = 'Menüquelle';
$string['style'] = 'Menüstil';
$string['padding'] = 'Menüabstand';
$string['density'] = 'Kompaktheit';
$string['fixedstyle'] = 'Kompaktes Blockmenü';
$string['profilecompact'] = 'Kompaktes vertikales Menü';
$string['profilewide'] = 'Breites horizontales Menü';
$string['profile_help'] = 'Nutzen Sie das kompakte Profil in einer Seitenspalte. Breite Profile sind für breite Inhaltsregionen vorgesehen.';
$string['invalidprofile'] = 'Das gewählte Menüprofil ist ungültig.';
$string['invalidsource'] = 'Die gewählte Menüquelle ist nicht mehr verfügbar.';
$string['sourcecentral'] = 'Zentral';
$string['sourcesegment'] = 'Segment';
$string['sourcelinkedsegment'] = 'Verknüpftes Segment';
$string['configuresource'] = 'Menü konfigurieren';
$string['configure'] = 'Block konfigurieren';
$string['notconfigured'] = 'Wählen Sie ein Menü aus dem Menübuilder für diesen Block aus.';
$string['novisibleentries'] = 'Das ausgewählte Menü hat in der aktuellen Ansicht keine sichtbaren Einträge.';
$string['frontpageunavailable'] = 'Die Menübuilder-Anbindung ist derzeit nicht verfügbar.';
$string['privacy:metadata'] = 'Der Menübuilder-Block speichert keine personenbezogenen Daten.';
$string['frontpage_menu:addinstance'] = 'Menübuilder-Block hinzufügen';
$string['frontpage_menu:myaddinstance'] = 'Menübuilder-Block zum Dashboard hinzufügen';
$string['authorityunavailable'] = 'Richten Sie den Menübuilder ein, bevor Sie diesen Block konfigurieren.';
$string['paddingcompact'] = 'Kompakt';
$string['paddingnormal'] = 'Normal';
$string['paddingspacious'] = 'Großzügig';
$string['pagehelp_menus_title'] = 'Menüblock-Hilfe';
$string['pagehelp_more'] = 'Mehr dazu im Hilfepanel';
$string['contexthelptopics'] = 'Hilfethemen';
$string['pagehelp_blocksource'] = 'Menüquelle';
$string['pagehelp_blocksource_help'] = 'Der Block verweist auf die aktuelle zentrale Definition. Bearbeiten Sie das Menü über seinen Quellverweis.';
$string['pagehelp_blocksource_article'] = '<p>Wählen Sie das zentrale Menü für die Ausgabe. Mehrere Blöcke dürfen denselben Schlüssel verwenden; Änderungen am zentralen Menü erscheinen in jedem Block. Der Quellhost bestimmt Menüstruktur und Sichtbarkeit.</p><p>Die Quellauswahl zeigt die Menüs des aktiven Anbieters. Der Block speichert den Quellverweis und kopiert keine Inhalte. Fehlt die Quelle oder bleibt sie nach der Sichtbarkeitsprüfung leer, sehen gewöhnliche Nutzer/innen kein Menü; Bearbeiter/innen erhalten einen Konfigurationshinweis.</p>';
$string['pagehelp_blockprofile'] = 'Profil und Dichte';
$string['pagehelp_blockprofile_help'] = 'Wählen Sie „Kompaktes vertikales Menü“ für vertikale oder „Breites horizontales Menü“ für horizontale Ausgabe. Richten Sie sich nach dem tatsächlich verfügbaren Platz Ihres Themes.';
$string['pagehelp_blockprofile_article'] = '<p><strong>„Kompaktes vertikales Menü“</strong> hält Zweige untereinander im Block. <strong>„Breites horizontales Menü“</strong> verteilt die obersten Einträge über die verfügbare Breite. Ihr Theme bestimmt die Blockregionen und deren tatsächliche Breite.</p><p><strong>„Kompaktheit“</strong> ändert die Abstände. Das Profil verändert weder die zentrale Definition noch deren Sichtbarkeitsbedingungen oder die Ausgabe in anderen Blöcken.</p>';
$string['density_help'] = 'Passen Sie die Abstände um das Menü an: „Kompakt“, „Normal“ oder „Großzügig“.';
$string['updateinfo_heading'] = 'Paketinformationen: {$a}';
$string['updateinfo_verified'] = 'Der eingebettete Herausgebernachweis passt zur installierten Ausgabe.';
$string['updateinfo_missing'] = 'Dieses Paket enthält keinen eingebetteten Herausgebernachweis.';
$string['updateinfo_line'] = 'Dieses Paket gehört zu einer anderen Ausgabe als das installierte Plugin.';
$string['updateinfo_mismatch'] = 'Der eingebettete Herausgebernachweis konnte mit den Angaben des installierten Plugins nicht bestätigt werden.';
$string['updateinfo_unavailable'] = 'Die Herausgeberinformationen für das ausgewählte Paket konnten nicht gelesen werden.';
$string['updateinfo_choice'] = 'Kontrollieren Sie vor dem Fortfahren die Paketquelle und Moodles Prüfergebnisse. Mit „{$a}“ unten können Sie abbrechen.';

$string['librarystyle'] = 'Bibliotheksstil';
$string['librarystyle_help'] = 'Wählen Sie einen vertikalen Bibliotheksstil für den Block. Der Menüinhalt bleibt mit seiner Quelle verknüpft.';
$string['inheritstyle'] = 'Bisherige Darstellung übernehmen';
$string['mobilestyle'] = 'Mobiler Menüstil';
$string['mobilestyle_help'] = 'Gilt für horizontal dargestellte Blockmenüs, wenn sie als mobile Navigation öffnen. Vertikale Blockstile behalten ihre normale Anordnung.';
$string['pagehelp_librarystyle_article'] = '<p>Der Bibliotheksstil bestimmt, wie sich die Menüzweige in diesem Block öffnen. Andere Blöcke mit demselben Menü behalten ihren eigenen Stil.</p><p>Mit „Bisherige Darstellung übernehmen“ stehen Menüstil und Kompaktheit zur Auswahl.</p>';
$string['pagehelp_mobilestyle_article'] = '<p>Der mobile Menüstil gilt, wenn sich ein horizontales Menü als mobile Navigation öffnet. Vertikale Menüs behalten ihre Anordnung.</p><p>Mit „Bisherige Darstellung übernehmen“ bleibt der mobile Stil des Quellmenüs erhalten.</p>';
