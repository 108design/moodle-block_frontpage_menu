<?php
// This file is part of Moodle - https://moodle.org/
/**
 * This file is part of a 108design source-available software product.
 *
 * Use and modification are permitted only under the Software License included
 * with this distribution. See LICENSE.md for the full terms.
 *
 * File documentation for lang/en/block_frontpage_menu.php.
 *
 * @package   block_frontpage_menu
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   108design source-available software license; see LICENSE.md
 */

$string['pluginname'] = 'Menu Builder Block';
$string['title'] = 'Block title';
$string['menu'] = 'Menu source';
$string['style'] = 'Menu style';
$string['padding'] = 'Menu spacing';
$string['density'] = 'Density';
$string['fixedstyle'] = 'Compact block menu';
$string['profilecompact'] = 'Compact vertical menu';
$string['profilewide'] = 'Wide horizontal menu';
$string['profile_help'] = 'Use the compact profile in a side region. Wide profiles are intended for full-width content regions.';
$string['invalidprofile'] = 'The selected menu profile is not valid.';
$string['invalidsource'] = 'The selected menu source is no longer available.';
$string['sourcecentral'] = 'Central';
$string['sourcesegment'] = 'Segment';
$string['sourcelinkedsegment'] = 'Linked segment';
$string['configuresource'] = 'Configure menu';
$string['configure'] = 'Configure block';
$string['notconfigured'] = 'Select a Menu Builder menu for this block.';
$string['novisibleentries'] = 'The selected menu has no visible entries in the current view.';
$string['frontpageunavailable'] = 'The Menu Builder integration is currently unavailable.';
$string['privacy:metadata'] = 'The Menu Builder Block stores no personal data.';
$string['frontpage_menu:addinstance'] = 'Add a Menu Builder block';
$string['frontpage_menu:myaddinstance'] = 'Add a Menu Builder block to the dashboard';
$string['authorityunavailable'] = 'Set up Menu Builder before configuring this block.';
$string['paddingcompact'] = 'Compact';
$string['paddingnormal'] = 'Normal';
$string['paddingspacious'] = 'Spacious';
$string['pagehelp_menus_title'] = 'Menu block help';
$string['pagehelp_more'] = 'More in the help panel';
$string['contexthelptopics'] = 'Help topics';
$string['pagehelp_blocksource'] = 'Menu source';
$string['pagehelp_blocksource_help'] = 'The block references the current central definition. Use its source link to edit that menu.';
$string['pagehelp_blocksource_article'] = '<p>Select the central menu to display. Multiple blocks may reference the same key; changes to the central menu appear in each block. The source host controls the menu structure and visibility.</p><p>The source selector lists the menus offered by the active provider. The block keeps the selected source reference and does not copy its content. A missing or conditionally empty source produces no menu for ordinary viewers; editors see a configuration placeholder.</p>';
$string['pagehelp_blockprofile'] = 'Profile and density';
$string['pagehelp_blockprofile_help'] = 'Choose "Compact vertical menu" for vertical output or "Wide horizontal menu" for horizontal output. Match the actual space offered by your theme.';
$string['pagehelp_blockprofile_article'] = '<p><strong>"Compact vertical menu"</strong> keeps branches stacked within the block. <strong>"Wide horizontal menu"</strong> lays root entries across the available width. Your theme determines the available block regions and their actual width.</p><p><strong>"Density"</strong> adjusts spacing. The selected profile does not change the central definition, its visibility conditions or the output in other blocks.</p>';
$string['density_help'] = 'Adjust the spacing around the menu: "Compact", "Normal" or "Spacious".';
$string['updateinfo_heading'] = 'Package information: {$a}';
$string['updateinfo_verified'] = 'The embedded publisher record matches the installed release line.';
$string['updateinfo_missing'] = 'This package has no embedded publisher verification record.';
$string['updateinfo_line'] = 'This package identifies a different release line from the installed plugin.';
$string['updateinfo_mismatch'] = 'The embedded publisher record could not be verified against the installed plugin\'s publisher information.';
$string['updateinfo_unavailable'] = 'Publisher information for the selected package could not be read.';
$string['updateinfo_choice'] = 'Review the package source and Moodle\'s validation details before continuing. Use "{$a}" below to cancel.';

$string['librarystyle'] = 'Library style';
$string['librarystyle_help'] = 'Choose a vertical library style for the block. The menu content remains linked to its source.';
$string['inheritstyle'] = 'Use existing display settings';
$string['mobilestyle'] = 'Mobile menu style';
$string['mobilestyle_help'] = 'Applies to horizontal block menus when they open as mobile navigation. Vertical block styles keep their normal layout.';
$string['pagehelp_librarystyle_article'] = '<p>A library style controls how the menu branches open in this block. Other blocks using the same menu keep their own styles.</p><p>Select "Use existing display settings" to choose the profile and density for this block.</p>';
$string['pagehelp_mobilestyle_article'] = '<p>The mobile style applies when a horizontal menu opens as mobile navigation. Vertical menus keep their layout.</p><p>Select "Use existing display settings" to keep the mobile style of the source menu.</p>';
