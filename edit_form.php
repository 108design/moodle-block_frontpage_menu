<?php
// This file is part of Moodle - https://moodle.org/
/**
 * This file is part of a 108design source-available software product.
 *
 * Use and modification are permitted only under the Software License included
 * with this distribution. See LICENSE.md for the full terms.
 *
 * File documentation for edit_form.php.
 *
 * @package   block_frontpage_menu
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license   108design source-available software license; see LICENSE.md
 */
defined('MOODLE_INTERNAL') || die();

/** Instance settings for a freely placed canonical Frontpage menu. */
final class block_frontpage_menu_edit_form extends block_edit_form {
    /** Initialise help in the native block configuration form. */
    public function render(): string {
        \block_frontpage_menu\output\context_help::initialise();
        return parent::render();
    }

    protected function specific_definition($mform): void {
        global $PAGE;

        \block_frontpage_menu\local\authority::require_authoring();
        $appearance = (array)($this->block->config->menudesign ?? []);
        $styles = \block_frontpage_menu\local\authority::style_choices($appearance);
        $mobilechoices = \block_frontpage_menu\local\authority::style_choices((array)($appearance['mobile'] ?? []), 'mobile');
        \block_frontpage_menu\output\context_help::prepare('menus', (bool)$styles, (bool)$mobilechoices);
        $mform->addElement('header', 'configheader', get_string('blocksettings', 'block'));
        $mform->addElement('text', 'config_title', get_string('title', 'block_frontpage_menu'), [
            'maxlength' => 255,
        ]);
        $mform->setType('config_title', PARAM_TEXT);
        $choices = [];
        if (\block_frontpage_menu\local\authority::available()) {
            foreach (\block_frontpage_menu\local\authority::source_choices() as $group => $groupchoices) {
                foreach ($groupchoices as $value => $label) {
                    $choices[$value] = $group . ' — ' . $label;
                }
            }
        }
        $mform->addElement('autocomplete', 'config_menusource', get_string('menu', 'block_frontpage_menu') . ' '
            . \block_frontpage_menu\output\context_help::icon('blocksource'),
            ['' => get_string('choosedots')] + $choices);
        $mform->setType('config_menusource', PARAM_RAW_TRIMMED);
        $mform->setDefault('config_menusource', $this->block->config->menusource ?? '');
        $mform->addRule('config_menusource', get_string('required'), 'required', null, 'client');
        $mform->addElement('select', 'config_profile', get_string('style', 'block_frontpage_menu') . ' '
            . \block_frontpage_menu\output\context_help::icon('blockprofile'), [
            'compact' => get_string('profilecompact', 'block_frontpage_menu'),
            'wide' => get_string('profilewide', 'block_frontpage_menu'),
        ]);
        $mform->setDefault('config_profile', 'compact');
        if ($styles) {
            $mform->addElement('selectgroups', 'config_menustyle', get_string('librarystyle', 'block_frontpage_menu') . ' '
                . \block_frontpage_menu\output\context_help::icon('librarystyle'),
                [get_string('inheritstyle', 'block_frontpage_menu') => ['' => get_string('inheritstyle', 'block_frontpage_menu')]] + $styles);
            $mform->setDefault('config_menustyle', '');
            $mform->setType('config_menustyle', PARAM_ALPHANUMEXT);
            $mform->addHelpButton('config_menustyle', 'librarystyle', 'block_frontpage_menu');
            $mform->hideIf('config_profile', 'config_menustyle', 'neq', '');
        }
        if ($mobilechoices) {
            $mform->addElement('selectgroups', 'config_mobilestyle', get_string('mobilestyle', 'block_frontpage_menu') . ' ' . \block_frontpage_menu\output\context_help::icon('mobilestyle'),
                [get_string('inheritstyle', 'block_frontpage_menu') => ['' => get_string('inheritstyle', 'block_frontpage_menu')]] + $mobilechoices);
            $mform->setType('config_mobilestyle', PARAM_ALPHANUMEXT);
            $mform->addHelpButton('config_mobilestyle', 'mobilestyle', 'block_frontpage_menu');
            // The chosen library style can replace the legacy profile, so keep its mobile override selectable.
        }
        $mform->addElement('select', 'config_padding', get_string('density', 'block_frontpage_menu'), [
            'compact' => get_string('paddingcompact', 'block_frontpage_menu'),
            'normal' => get_string('paddingnormal', 'block_frontpage_menu'),
            'spacious' => get_string('paddingspacious', 'block_frontpage_menu'),
        ]);
        $mform->setDefault('config_padding', 'compact');
        $mform->addHelpButton('config_padding', 'density', 'block_frontpage_menu');
        if ($styles) { $mform->hideIf('config_padding', 'config_menustyle', 'neq', ''); }
        // A dynamic block form renders without the parent page's navigation callbacks.
        $mform->addElement('html', \block_frontpage_menu\output\context_help::render()
            . \block_frontpage_menu\output\context_help::navbar($PAGE->get_renderer('core')));
    }

    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);
        $source = trim((string) ($data['config_menusource'] ?? ''));
        if (($data['config_menustyle'] ?? '') !== '' || ($data['config_mobilestyle'] ?? '') !== '') {
            try { \block_frontpage_menu\local\authority::style_selection($data['config_menustyle'] ?? '', (array)($this->block->config->menudesign ?? []), $data['config_mobilestyle'] ?? null); }
            catch (\invalid_parameter_exception) { $errors['config_menustyle'] = get_string('invalidprofile', 'block_frontpage_menu'); }
        }
        if (!in_array(($data['config_profile'] ?? ''), ['compact', 'wide'], true)) {
            $errors['config_profile'] = get_string('invalidprofile', 'block_frontpage_menu');
        }
        if ($source !== '' && (!\block_frontpage_menu\local\authority::available()
                || \block_frontpage_menu\local\authority::source_info($source) === null)) {
            $errors['config_menusource'] = get_string('invalidsource', 'block_frontpage_menu');
        }
        return $errors;
    }
}
