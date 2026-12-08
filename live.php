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
 * The live sessions timetable. Public when the site does not force login, so it can be shared on social media.
 * Each session opens its BigBlueButton activity, where Moodle asks visitors to log in.
 *
 * @package    local_myexam
 * @copyright  2026 Sarya Information Technology
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Login is checked below: the page is public only when forcelogin is off and the setting allows it.
// phpcs:ignore moodle.Files.RequireLogin.Missing
require(__DIR__ . '/../../config.php');

use local_myexam\live;

$track = optional_param('track', '', PARAM_ALPHA);
$query = core_text::substr(trim(optional_param('q', '', PARAM_TEXT)), 0, 100);
if (!in_array($track, live::TRACKS, true)) {
    $track = '';
}

$url = new moodle_url('/local/myexam/live.php', $track ? ['track' => $track] : []);
$PAGE->set_url($url);
$PAGE->set_context(context_system::instance());
if (!live::is_public()) {
    require_login(null, false);
}
$title = get_string('livesessions', 'local_myexam');
$PAGE->set_pagelayout('standard');
$PAGE->set_pagetype('local-myexam-live');
$PAGE->set_title($title);
$PAGE->set_heading($title);

echo $OUTPUT->header();
if (!live::available()) {
    echo $OUTPUT->notification(get_string('live_unavailable', 'local_myexam'), 'info');
} else {
    echo $OUTPUT->render_from_template('local_myexam/live', live::page_context($track, $query));
}
echo $OUTPUT->footer();
