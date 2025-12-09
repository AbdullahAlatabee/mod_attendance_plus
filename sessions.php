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
 * Session management page
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Abdullah Alatabee
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__.'/../../config.php');
require_once(__DIR__.'/lib.php');
require_once(__DIR__.'/locallib.php');

$id = required_param('id', PARAM_INT); // Course module ID.
$action = optional_param('action', 'list', PARAM_ALPHA);
$sessionid = optional_param('sessionid', 0, PARAM_INT);

$cm = get_coursemodule_from_id('attendance_plus', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$attendance = $DB->get_record('attendance_plus', ['id' => $cm->instance], '*', MUST_EXIST);

require_login($course, true, $cm);

$context = context_module::instance($cm->id);
require_capability('mod/attendance_plus:managesessions', $context);

$PAGE->set_url('/mod/attendance_plus/sessions.php', ['id' => $cm->id]);
$PAGE->set_title(format_string($attendance->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($context);

$manager = new \mod_attendance_plus\attendance_manager($attendance->id);

// Handle actions.
if ($action === 'delete' && $sessionid && confirm_sesskey()) {
    $manager->delete_session($sessionid);
    redirect(new moodle_url('/mod/attendance_plus/sessions.php', ['id' => $cm->id]), 
             get_string('sessiondeleted', 'mod_attendance_plus'), null, \core\output\notification::NOTIFY_SUCCESS);
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('sessions', 'mod_attendance_plus'));

// Add session button.
$addurl = new moodle_url('/mod/attendance_plus/editsession.php', ['id' => $cm->id]);
echo html_writer::div(
    $OUTPUT->single_button($addurl, get_string('addsession', 'mod_attendance_plus'), 'get', ['class' => 'btn btn-primary']),
    'mb-3'
);

// Get all sessions.
$sessions = $DB->get_records('attendance_plus_sessions', ['attendanceid' => $attendance->id], 'sessdate DESC');

if (empty($sessions)) {
    echo $OUTPUT->notification(get_string('nosessions', 'mod_attendance_plus'), 'info');
} else {
    $table = new html_table();
    $table->head = [
        get_string('date', 'mod_attendance_plus'),
        get_string('time', 'mod_attendance_plus'),
        get_string('duration', 'mod_attendance_plus'),
        get_string('sessiontype', 'mod_attendance_plus'),
        get_string('recordingmethod', 'mod_attendance_plus'),
        get_string('actions', 'mod_attendance_plus'),
    ];
    $table->attributes['class'] = 'generaltable';

    foreach ($sessions as $session) {
        $row = [];
        
        // Date.
        $row[] = userdate($session->sessdate, get_string('strftimedaydate'));
        
        // Time.
        $row[] = userdate($session->sessdate, get_string('strftimetime'));
        
        // Duration.
        $row[] = format_time($session->duration);
        
        // Type.
        $row[] = get_string('sessiontype_' . $session->sessiontype, 'mod_attendance_plus');
        
        // Recording method.
        $row[] = get_string('recordingmethod_' . $session->recordingmethod, 'mod_attendance_plus');
        
        // Actions.
        $actions = [];
        
        // Take attendance.
        $takeurl = new moodle_url('/mod/attendance_plus/take.php', ['id' => $cm->id, 'sessionid' => $session->id]);
        $actions[] = html_writer::link($takeurl, get_string('takeattendance', 'mod_attendance_plus'), ['class' => 'btn btn-sm btn-primary']);
        
        // Edit.
        $editurl = new moodle_url('/mod/attendance_plus/editsession.php', ['id' => $cm->id, 'sessionid' => $session->id]);
        $actions[] = html_writer::link($editurl, get_string('edit'), ['class' => 'btn btn-sm btn-secondary']);
        
        // Delete.
        $deleteurl = new moodle_url('/mod/attendance_plus/sessions.php', [
            'id' => $cm->id,
            'action' => 'delete',
            'sessionid' => $session->id,
            'sesskey' => sesskey()
        ]);
        $actions[] = html_writer::link($deleteurl, get_string('delete'), [
            'class' => 'btn btn-sm btn-danger',
            'onclick' => 'return confirm("' . get_string('sessionconfirmdelete', 'mod_attendance_plus') . '");'
        ]);
        
        $row[] = implode(' ', $actions);
        
        $table->data[] = $row;
    }

    echo html_writer::table($table);
}

echo $OUTPUT->footer();
