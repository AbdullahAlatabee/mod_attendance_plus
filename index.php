<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * List all attendance_plus activities in a course
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Your Name <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__.'/../../config.php');
require_once(__DIR__.'/lib.php');

$id = required_param('id', PARAM_INT); // Course ID.

$course = $DB->get_record('course', ['id' => $id], '*', MUST_EXIST);

require_course_login($course);

$PAGE->set_url('/mod/attendance_plus/index.php', ['id' => $id]);
$PAGE->set_title(format_string($course->fullname));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context(context_course::instance($course->id));
$PAGE->set_pagelayout('incourse');

echo $OUTPUT->header();

echo $OUTPUT->heading(get_string('modulenameplural', 'mod_attendance_plus'));

// Get all attendance_plus activities in this course.
$attendances = $DB->get_records('attendance_plus', ['course' => $id], 'name');

if (!$attendances) {
    echo $OUTPUT->notification(get_string('noattendances', 'mod_attendance_plus'), 'info');
    echo $OUTPUT->footer();
    exit;
}

$table = new html_table();
$table->head = [
    get_string('name', 'mod_attendance_plus'),
    get_string('sessions', 'mod_attendance_plus'),
    get_string('yourattendance', 'mod_attendance_plus'),
];

foreach ($attendances as $attendance) {
    $cm = get_coursemodule_from_instance('attendance_plus', $attendance->id, $course->id);
    if (!$cm) {
        continue;
    }

    $context = context_module::instance($cm->id);

    // Check if user can view this activity.
    if (!has_capability('mod/attendance_plus:view', $context)) {
        continue;
    }

    $row = [];

    // Name with link.
    $row[] = html_writer::link(
        new moodle_url('/mod/attendance_plus/view.php', ['id' => $cm->id]),
        format_string($attendance->name)
    );

    // Number of sessions.
    $sessioncount = $DB->count_records('attendance_plus_sessions', ['attendanceid' => $attendance->id]);
    $row[] = $sessioncount;

    // User's attendance percentage.
    if (has_capability('mod/attendance_plus:viewownattendance', $context)) {
        $percentage = attendance_plus_get_user_attendance_percentage($attendance->id, $USER->id);
        $row[] = round($percentage, 2) . '%';
    } else {
        $row[] = '-';
    }

    $table->data[] = $row;
}

echo html_writer::table($table);

echo $OUTPUT->footer();
