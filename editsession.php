<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Edit session page
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Abdullah Alatabee
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__.'/../../config.php');
require_once(__DIR__.'/lib.php');
require_once(__DIR__.'/classes/form/session_form.php');

$id = required_param('id', PARAM_INT);
$sessionid = optional_param('sessionid', 0, PARAM_INT);

$cm = get_coursemodule_from_id('attendance_plus', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$attendance = $DB->get_record('attendance_plus', ['id' => $cm->instance], '*', MUST_EXIST);

require_login($course, true, $cm);
$context = context_module::instance($cm->id);
require_capability('mod/attendance_plus:managesessions', $context);

$PAGE->set_url('/mod/attendance_plus/editsession.php', ['id' => $cm->id, 'sessionid' => $sessionid]);
$PAGE->set_title(format_string($attendance->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($context);

$manager = new \mod_attendance_plus\attendance_manager($attendance->id);

$session = null;
if ($sessionid) {
    $session = $DB->get_record('attendance_plus_sessions', ['id' => $sessionid], '*', MUST_EXIST);
}

$mform = new \mod_attendance_plus\form\session_form(null, ['session' => $session, 'cm' => $cm]);

if ($mform->is_cancelled()) {
    redirect(new moodle_url('/mod/attendance_plus/sessions.php', ['id' => $cm->id]));
} else if ($data = $mform->get_data()) {
    if ($sessionid) {
        $manager->update_session($sessionid, (array)$data);
        $message = get_string('sessionupdated', 'mod_attendance_plus');
    } else {
        $manager->create_session((array)$data);
        $message = get_string('sessioncreated', 'mod_attendance_plus');
    }
    redirect(new moodle_url('/mod/attendance_plus/sessions.php', ['id' => $cm->id]), $message, null, \core\output\notification::NOTIFY_SUCCESS);
}

if ($session) {
    $mform->set_data($session);
}

echo $OUTPUT->header();
echo $OUTPUT->heading($sessionid ? get_string('editsession', 'mod_attendance_plus') : get_string('addsession', 'mod_attendance_plus'));
$mform->display();
echo $OUTPUT->footer();
