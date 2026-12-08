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
 * Manage the live sessions timetable (managers and admins).
 *
 * @package    local_myexam
 * @copyright  2026 Sarya Information Technology
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../config.php');

use core\output\notification;
use local_myexam\form\session;
use local_myexam\live;
use local_myexam\schedule;

$edit = optional_param('edit', 0, PARAM_INT);
$delete = optional_param('delete', 0, PARAM_INT);

require_login(null, false);
$context = context_system::instance();
require_capability('local/myexam:manageschedule', $context);

$url = new moodle_url('/local/myexam/schedule.php');
$title = get_string('schedule', 'local_myexam');
$PAGE->set_url($url);
$PAGE->set_context($context);
$PAGE->set_pagelayout('standard');
$PAGE->set_pagetype('local-myexam-schedule');
$PAGE->set_title($title);
$PAGE->set_heading($title);
$PAGE->navbar->add(get_string('livesessions', 'local_myexam'), new moodle_url('/local/myexam/live.php'));
$PAGE->navbar->add($title, $url);

if (!live::available()) {
    throw new moodle_exception('live_unavailable', 'local_myexam');
}

if ($delete) {
    $session = $DB->get_record(schedule::TABLE, ['id' => $delete], '*', MUST_EXIST);
    if (optional_param('confirm', 0, PARAM_BOOL) && confirm_sesskey()) {
        schedule::delete($session->id);
        redirect($url, get_string('session_deleted', 'local_myexam'), null, notification::NOTIFY_SUCCESS);
    }
    echo $OUTPUT->header();
    echo $OUTPUT->confirm(
        get_string('session_confirmdelete', 'local_myexam', format_string($session->title)),
        new moodle_url($url, ['delete' => $session->id, 'confirm' => 1, 'sesskey' => sesskey()]),
        $url
    );
    echo $OUTPUT->footer();
    die();
}

$rooms = schedule::rooms();
$existing = $edit ? $DB->get_record(schedule::TABLE, ['id' => $edit], '*', MUST_EXIST) : null;
$form = new session(new moodle_url($url, $edit ? ['edit' => $edit] : []), ['rooms' => $rooms, 'editing' => (bool) $existing]);
if ($existing) {
    $form->set_data($existing);
}
if ($form->is_cancelled()) {
    redirect($url);
} else if ($data = $form->get_data()) {
    $data->id = $existing->id ?? 0;
    $count = schedule::save($data);
    redirect(
        $url,
        get_string($existing ? 'session_saved' : 'session_added', 'local_myexam', $count),
        null,
        notification::NOTIFY_SUCCESS
    );
}

$rows = [];
foreach (schedule::upcoming(usergetmidnight(time())) as $s) {
    $rows[] = [
        'day' => userdate($s->timestart, get_string('strftimedaydate', 'langconfig')),
        'time' => userdate($s->timestart, get_string('strftimetime', 'langconfig')),
        'duration' => $s->duration,
        'room' => $rooms[$s->cmid] ?? get_string('session_noroom', 'local_myexam'),
        'missing' => !isset($rooms[$s->cmid]),
        'title' => $s->title,
        'teacher' => $s->teacher,
        'editurl' => (new moodle_url($url, ['edit' => $s->id]))->out(false) . '#myexam-sessionform',
        'deleteurl' => (new moodle_url($url, ['delete' => $s->id]))->out(false),
    ];
}

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_myexam/schedule', [
    'form' => $form->render(),
    'editing' => (bool) $existing,
    'norooms' => !$rooms,
    'rows' => $rows,
    'hasrows' => !empty($rows),
    'liveurl' => (new moodle_url('/local/myexam/live.php'))->out(false),
]);
echo $OUTPUT->footer();
