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
 * Prints an instance of mod_attendance_plus
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Your Name <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__.'/../../config.php');
require_once(__DIR__.'/lib.php');

// Course module id.
$id = optional_param('id', 0, PARAM_INT);

// Activity instance id.
$a  = optional_param('a', 0, PARAM_INT);

if ($id) {
    $cm = get_coursemodule_from_id('attendance_plus', $id, 0, false, MUST_EXIST);
    $course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
    $attendance = $DB->get_record('attendance_plus', ['id' => $cm->instance], '*', MUST_EXIST);
} else {
    $attendance = $DB->get_record('attendance_plus', ['id' => $a], '*', MUST_EXIST);
    $course = $DB->get_record('course', ['id' => $attendance->course], '*', MUST_EXIST);
    $cm = get_coursemodule_from_instance('attendance_plus', $attendance->id, $course->id, false, MUST_EXIST);
}

require_login($course, true, $cm);

$context = context_module::instance($cm->id);

$event = \mod_attendance_plus\event\course_module_viewed::create([
    'objectid' => $attendance->id,
    'context' => $context,
]);
$event->add_record_snapshot('course', $course);
$event->add_record_snapshot('attendance_plus', $attendance);
$event->trigger();

// Print the page header.
$PAGE->set_url('/mod/attendance_plus/view.php', ['id' => $cm->id]);
$PAGE->set_title(format_string($attendance->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($context);

echo $OUTPUT->header();

// Display activity name and description.
echo $OUTPUT->heading(format_string($attendance->name));

if ($attendance->intro) {
    echo $OUTPUT->box(format_module_intro('attendance_plus', $attendance, $cm->id), 'generalbox mod_introbox', 'attendance_plusintro');
}

// Check if user is teacher or student.
$isteacher = has_capability('mod/attendance_plus:take', $context);
$isstudent = has_capability('mod/attendance_plus:markownattendance', $context);

if ($isteacher) {
    // Teacher view.
    echo $OUTPUT->heading(get_string('teacherdashboard', 'mod_attendance_plus'), 3);

    // Quick actions.
    echo html_writer::start_div('attendance-quick-actions');
    echo html_writer::tag('h4', get_string('quickactions', 'mod_attendance_plus'));

    $buttons = [];
    $buttons[] = $OUTPUT->single_button(
        new moodle_url('/mod/attendance_plus/sessions.php', ['id' => $cm->id]),
        get_string('sessions', 'mod_attendance_plus'),
        'get'
    );
    $buttons[] = $OUTPUT->single_button(
        new moodle_url('/mod/attendance_plus/report.php', ['id' => $cm->id]),
        get_string('reports', 'mod_attendance_plus'),
        'get'
    );
    $buttons[] = $OUTPUT->single_button(
        new moodle_url('/mod/attendance_plus/statuses.php', ['id' => $cm->id]),
        get_string('statuses', 'mod_attendance_plus'),
        'get'
    );

    echo html_writer::div(implode(' ', $buttons), 'attendance-buttons');
    echo html_writer::end_div();

    // Display upcoming sessions.
    echo html_writer::tag('h4', get_string('upcomingsessions', 'mod_attendance_plus'));

    $sql = "SELECT * FROM {attendance_plus_sessions}
             WHERE attendanceid = :attendanceid
               AND sessdate >= :now
          ORDER BY sessdate ASC
             LIMIT 5";

    $sessions = $DB->get_records_sql($sql, ['attendanceid' => $attendance->id, 'now' => time()]);

    if ($sessions) {
        $table = new html_table();
        $table->head = [
            get_string('date', 'mod_attendance_plus'),
            get_string('time', 'mod_attendance_plus'),
            get_string('sessiontype', 'mod_attendance_plus'),
            get_string('actions', 'mod_attendance_plus'),
        ];

        foreach ($sessions as $session) {
            $row = [];
            $row[] = userdate($session->sessdate, get_string('strftimedaydate'));
            $row[] = userdate($session->sessdate, get_string('strftimetime'));
            $row[] = get_string('sessiontype_' . $session->sessiontype, 'mod_attendance_plus');

            $actions = [];
            $actions[] = html_writer::link(
                new moodle_url('/mod/attendance_plus/take.php', ['id' => $cm->id, 'sessionid' => $session->id]),
                get_string('takeattendance', 'mod_attendance_plus')
            );
            $row[] = implode(' | ', $actions);

            $table->data[] = $row;
        }

        echo html_writer::table($table);
    } else {
        echo $OUTPUT->notification(get_string('nosessions', 'mod_attendance_plus'), 'info');
    }

} else if ($isstudent) {
    // Student view.
    echo $OUTPUT->heading(get_string('studentdashboard', 'mod_attendance_plus'), 3);

    // Display student's attendance summary.
    $percentage = attendance_plus_get_user_attendance_percentage($attendance->id, $USER->id);

    echo html_writer::start_div('attendance-summary');
    echo html_writer::tag('h4', get_string('yourattendance', 'mod_attendance_plus'));
    echo html_writer::tag('p', get_string('attendancepercentage', 'mod_attendance_plus') . ': ' . round($percentage, 2) . '%', ['class' => 'attendance-percentage']);
    echo html_writer::end_div();

    // Display upcoming sessions where student can mark attendance.
    echo html_writer::tag('h4', get_string('upcomingsessions', 'mod_attendance_plus'));

    $sql = "SELECT s.* FROM {attendance_plus_sessions} s
             WHERE s.attendanceid = :attendanceid
               AND s.sessdate >= :now
               AND s.allowself = 1
          ORDER BY s.sessdate ASC
             LIMIT 5";

    $sessions = $DB->get_records_sql($sql, ['attendanceid' => $attendance->id, 'now' => time()]);

    if ($sessions) {
        $table = new html_table();
        $table->head = [
            get_string('date', 'mod_attendance_plus'),
            get_string('time', 'mod_attendance_plus'),
            get_string('status', 'mod_attendance_plus'),
            get_string('actions', 'mod_attendance_plus'),
        ];

        foreach ($sessions as $session) {
            $row = [];
            $row[] = userdate($session->sessdate, get_string('strftimedaydate'));
            $row[] = userdate($session->sessdate, get_string('strftimetime'));

            // Check if already marked.
            $record = $DB->get_record('attendance_plus_records', [
                'sessionid' => $session->id,
                'userid' => $USER->id,
            ]);

            if ($record) {
                $status = $DB->get_record('attendance_plus_statuses', ['id' => $record->statusid]);
                $row[] = $status ? $status->description : '-';
                $row[] = '-';
            } else {
                $row[] = '-';

                // Check if window is open.
                $now = time();
                $windowopen = (!$session->windowstart || $now >= $session->windowstart);
                $windowclosed = ($session->windowend && $now > $session->windowend);

                if ($windowopen && !$windowclosed) {
                    $row[] = html_writer::link(
                        new moodle_url('/mod/attendance_plus/mark.php', ['id' => $cm->id, 'sessionid' => $session->id]),
                        get_string('markattendance', 'mod_attendance_plus'),
                        ['class' => 'btn btn-primary btn-sm']
                    );
                } else if (!$windowopen) {
                    $row[] = get_string('windownotopen', 'mod_attendance_plus');
                } else {
                    $row[] = get_string('windowclosed', 'mod_attendance_plus');
                }
            }

            $table->data[] = $row;
        }

        echo html_writer::table($table);
    } else {
        echo $OUTPUT->notification(get_string('nosessions', 'mod_attendance_plus'), 'info');
    }

    // Link to full report.
    echo html_writer::div(
        $OUTPUT->single_button(
            new moodle_url('/mod/attendance_plus/report.php', ['id' => $cm->id, 'userid' => $USER->id]),
            get_string('viewreport', 'mod_attendance_plus'),
            'get'
        ),
        'attendance-view-report'
    );
}

echo $OUTPUT->footer();
