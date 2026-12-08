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
 * Contact us page: a short form sent by e-mail to the site support address, with the ways to reach the team.
 *
 * Logged-in users can always write. Visitors only when forcelogin is off, reCAPTCHA is set up and the setting allows it.
 *
 * @package    local_myexam
 * @copyright  2026 Sarya Information Technology
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Login is checked below: visitors may stay only when forcelogin is off and reCAPTCHA is set up.
// phpcs:ignore moodle.Files.RequireLogin.Missing
require(__DIR__ . '/../../config.php');

use local_myexam\contact;
use local_myexam\form\contact as contact_form;
use core\output\notification;

$url = new moodle_url('/local/myexam/contact.php');
$PAGE->set_url($url);
$PAGE->set_context(context_system::instance());
if (!contact::visitors_allowed()) {
    require_login(null, false);
    if (isguestuser()) {
        require_logout();
        redirect(get_login_url());
    }
}
$title = get_string('contactus', 'local_myexam');
$PAGE->set_pagelayout('standard');
$PAGE->set_pagetype('local-myexam-contact');
$PAGE->set_title($title);
$PAGE->set_heading($title);

$form = new contact_form($url);
$sent = optional_param('sent', '', PARAM_ALPHANUMEXT);

if ($form->is_cancelled()) {
    redirect(new moodle_url('/'));
} else if ($data = $form->get_data()) {
    if (contact::over_limit()) {
        redirect($url, get_string('contact_toomany', 'local_myexam'), null, notification::NOTIFY_WARNING);
    }
    $ref = contact::send($data);
    if ($ref === null) {
        redirect($url, get_string('contact_failed', 'local_myexam'), null, notification::NOTIFY_ERROR);
    }
    redirect(new moodle_url($url, ['sent' => $ref]));
}

// Contact details come from the Myexam theme settings when that theme is installed.
$methods = class_exists('\theme_myexam\local\data') ? \theme_myexam\local\data::contact_lines() : [];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_myexam/contact', [
    'sent' => $sent !== '',
    'ref' => $sent,
    'form' => $sent !== '' ? '' : $form->render(),
    'againurl' => $url->out(false),
    'methods' => $methods,
    'hasmethods' => !empty($methods),
]);
echo $OUTPUT->footer();
