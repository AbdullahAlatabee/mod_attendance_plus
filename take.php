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
 * Take attendance page
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Abdullah Alatabee
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__.'/../../config.php');
require_once(__DIR__.'/lib.php');
require_once(__DIR__.'/locallib.php');

$id = required_param('id', PARAM_INT); // Course module ID.
$sessionid = required_param('sessionid', PARAM_INT);

$cm = get_coursemodule_from_id('attendance_plus', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$attendance = $DB->get_record('attendance_plus', ['id' => $cm->instance], '*', MUST_EXIST);
$session = $DB->get_record('attendance_plus_sessions', ['id' => $sessionid], '*', MUST_EXIST);

require_login($course, true, $cm);

$context = context_module::instance($cm->id);
require_capability('mod/attendance_plus:take', $context);

$PAGE->set_url('/mod/attendance_plus/take.php', ['id' => $cm->id, 'sessionid' => $sessionid]);
$PAGE->set_title(format_string($attendance->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($context);

$manager = new \mod_attendance_plus\attendance_manager($attendance->id);

// Handle form submission.
if (data_submitted() && confirm_sesskey()) {
    $records = [];
    $students = attendance_plus_get_enrolled_students($attendance->id, $cm->id);
    
    foreach ($students as $student) {
        $statuskey = 'status_' . $student->id;
        $notekey = 'note_' . $student->id;
        
        if (isset($_POST[$statuskey]) && $_POST[$statuskey] > 0) {
            $records[$student->id] = (int)$_POST[$statuskey];
            
            // Handle notes.
            if (!empty($_POST[$notekey])) {
                // Store note in session data for now.
                $DB->set_field('attendance_plus_records', 'note', $_POST[$notekey], [
                    'sessionid' => $sessionid,
                    'userid' => $student->id
                ]);
            }
        }
    }
    
    if (!empty($records)) {
        $result = $manager->take_attendance($sessionid, $records);
        
        if ($result['success'] > 0) {
            redirect(
                new moodle_url('/mod/attendance_plus/sessions.php', ['id' => $cm->id]),
                get_string('attendancetaken', 'mod_attendance_plus') . ' (' . $result['success'] . ' ' . get_string('students') . ')',
                null,
                \core\output\notification::NOTIFY_SUCCESS
            );
        }
    }
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('takeattendance', 'mod_attendance_plus'));

// Session info.
echo html_writer::start_div('alert alert-info');
echo html_writer::tag('strong', get_string('session', 'mod_attendance_plus') . ': ');
echo userdate($session->sessdate, get_string('strftimedaydatetime'));
echo ' (' . format_time($session->duration) . ')';
echo html_writer::end_div();

// Get statuses.
$statuses = $DB->get_records('attendance_plus_statuses', ['attendanceid' => $attendance->id], 'sortorder');

if (empty($statuses)) {
    echo $OUTPUT->notification(get_string('nostatuses', 'mod_attendance_plus'), 'error');
    echo $OUTPUT->footer();
    exit;
}

// Get students.
$students = attendance_plus_get_enrolled_students($attendance->id, $cm->id);

if (empty($students)) {
    echo $OUTPUT->notification(get_string('nostudents', 'mod_attendance_plus'), 'info');
    echo $OUTPUT->footer();
    exit;
}

// Form.
echo html_writer::start_tag('form', ['method' => 'post', 'action' => '']);
echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);

$table = new html_table();
$table->head = [
    get_string('fullname'),
    get_string('status', 'mod_attendance_plus'),
    get_string('note', 'mod_attendance_plus'),
];
$table->attributes['class'] = 'generaltable';

foreach ($students as $student) {
    $row = [];
    
    // Student name with photo.
    $userpic = $OUTPUT->user_picture($student, ['size' => 35]);
    $row[] = $userpic . ' ' . fullname($student);
    
    // Status dropdown.
    $options = [0 => get_string('selectstatus', 'mod_attendance_plus')];
    foreach ($statuses as $status) {
        $options[$status->id] = $status->description . ' (' . $status->shortname . ')';
    }
    
    // Check existing record.
    $existing = $DB->get_record('attendance_plus_records', [
        'sessionid' => $sessionid,
        'userid' => $student->id
    ]);
    
    $selected = $existing ? $existing->statusid : 0;
    
    $row[] = html_writer::select($options, 'status_' . $student->id, $selected, false, ['class' => 'custom-select']);
    
    // Note field.
    $notevalue = $existing ? $existing->note : '';
    $row[] = html_writer::empty_tag('input', [
        'type' => 'text',
        'name' => 'note_' . $student->id,
        'value' => $notevalue,
        'class' => 'form-control',
        'placeholder' => get_string('addnote', 'mod_attendance_plus')
    ]);
    
    $table->data[] = $row;
}

echo html_writer::table($table);

// Quick actions.
echo html_writer::start_div('mt-3');
echo html_writer::tag('button', get_string('allpresent', 'mod_attendance_plus'), [
    'type' => 'button',
    'class' => 'btn btn-secondary mr-2',
    'onclick' => 'setAllStatus("P");'
]);
echo html_writer::tag('button', get_string('allabsent', 'mod_attendance_plus'), [
    'type' => 'button',
    'class' => 'btn btn-secondary',
    'onclick' => 'setAllStatus("A");'
]);
echo html_writer::end_div();

// Submit buttons.
echo html_writer::start_div('mt-3');
echo html_writer::empty_tag('input', [
    'type' => 'submit',
    'value' => get_string('save'),
    'class' => 'btn btn-primary'
]);
echo ' ';
echo html_writer::link(
    new moodle_url('/mod/attendance_plus/sessions.php', ['id' => $cm->id]),
    get_string('cancel'),
    ['class' => 'btn btn-secondary']
);
echo html_writer::end_div();

echo html_writer::end_tag('form');

// JavaScript for quick actions.
$statusmap = [];
foreach ($statuses as $status) {
    $statusmap[$status->shortname] = $status->id;
}

echo html_writer::script("
function setAllStatus(shortname) {
    var statusMap = " . json_encode($statusmap) . ";
    var statusId = statusMap[shortname];
    if (statusId) {
        var selects = document.querySelectorAll('select[name^=\"status_\"]');
        selects.forEach(function(select) {
            select.value = statusId;
        });
    }
}
");

echo $OUTPUT->footer();
