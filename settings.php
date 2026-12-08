<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Settings: contact form and live sessions timetable.
 *
 * @package    local_myexam
 * @copyright  2026 Sarya Information Technology
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_myexam', get_string('pluginname', 'local_myexam'));
    $ADMIN->add('localplugins', $settings);

    if ($ADMIN->fulltree) {
        $settings->add(new admin_setting_heading('local_myexam/contactheading', get_string('contactus', 'local_myexam'), ''));
        $settings->add(new admin_setting_configtext(
            'local_myexam/contactto',
            get_string('set_contactto', 'local_myexam'),
            get_string('set_contactto_desc', 'local_myexam'),
            '',
            PARAM_EMAIL,
            50
        ));
        $settings->add(new admin_setting_configcheckbox(
            'local_myexam/contactvisitors',
            get_string('set_contactvisitors', 'local_myexam'),
            get_string('set_contactvisitors_desc', 'local_myexam'),
            0
        ));
        $settings->add(new admin_setting_configtext(
            'local_myexam/contactperip',
            get_string('set_contactperip', 'local_myexam'),
            get_string('set_contactperip_desc', 'local_myexam'),
            5,
            PARAM_INT,
            5
        ));
        $settings->add(new admin_setting_configtext(
            'local_myexam/contactsite',
            get_string('set_contactsite', 'local_myexam'),
            get_string('set_contactsite_desc', 'local_myexam'),
            60,
            PARAM_INT,
            5
        ));

        $settings->add(new admin_setting_heading('local_myexam/liveheading', get_string('livesessions', 'local_myexam'), ''));
        $settings->add(new admin_setting_configcheckbox(
            'local_myexam/publictimetable',
            get_string('set_publictimetable', 'local_myexam'),
            get_string('set_publictimetable_desc', 'local_myexam'),
            1
        ));
        $settings->add(new admin_setting_description(
            'local_myexam/schedulelink',
            '',
            html_writer::link(new moodle_url('/local/myexam/schedule.php'), get_string('schedule_manage', 'local_myexam'))
        ));
    }
}
