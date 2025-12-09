<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Reports page
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Abdullah Alatabee
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__.'/../../config.php');
require_once(__DIR__.'/lib.php');
require_once(__DIR__.'/locallib.php');

$id = required_param('id', PARAM_INT);
$userid = optional_param('userid', 0, PARAM_INT);
$format = optional_param('format', 'html', PARAM_ALPHA);

$cm = get_coursemodule_from_id('attendance_plus', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$attendance = $DB->get_record('attendance_plus', ['id' => $cm->instance], '*', MUST_EXIST);

require_login($course, true, $cm);
$context = context_module::instance($cm->id);

if ($userid && $userid != $USER->id) {
    require_capability('mod/attendance_plus:viewreports', $context);
} else {
    require_capability('mod/attendance_plus:viewownattendance', $context);
    $userid = $USER->id;
}

$PAGE->set_url('/mod/attendance_plus/report.php', ['id' => $cm->id, 'userid' => $userid]);
$PAGE->set_title(format_string($attendance->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($context);

// Handle CSV export.
if ($format === 'csv') {
    $csv = attendance_plus_export_csv($attendance->id, $userid);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="attendance_report_' . date('Y-m-d') . '.csv"');
    echo "\xEF\xBB\xBF"; // UTF-8 BOM
    echo $csv;
    exit;
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('report', 'mod_attendance_plus'));

// Student selector for teachers.
if (has_capability('mod/attendance_plus:viewreports', $context)) {
    $students = attendance_plus_get_enrolled_students($attendance->id, $cm->id);
    
    if (!empty($students)) {
        $options = [0 => get_string('allstudents', 'mod_attendance_plus')];
        foreach ($students as $student) {
            $options[$student->id] = fullname($student);
        }
        
        $select = new single_select(
            new moodle_url('/mod/attendance_plus/report.php', ['id' => $cm->id]),
            'userid',
            $options,
            $userid,
            null
        );
        $select->label = get_string('selectstudent', 'mod_attendance_plus');
        echo $OUTPUT->render($select);
        echo html_writer::tag('hr', '');
    }
}

if ($userid) {
    // Individual student report.
    $user = $DB->get_record('user', ['id' => $userid], '*', MUST_EXIST);
    
    echo $OUTPUT->heading(fullname($user), 3);
    
    $userpic = $OUTPUT->user_picture($user, ['size' => 100, 'class' => 'userpicture']);
    echo html_writer::div($userpic, 'text-center mb-3');
    
    $stats = attendance_plus_get_user_statistics($attendance->id, $userid);
    
    // Statistics cards.
    echo html_writer::start_div('row');
    
    // Total sessions.
    echo html_writer::start_div('col-md-3 mb-3');
    echo html_writer::start_div('card');
    echo html_writer::start_div('card-body text-center');
    echo html_writer::tag('h5', get_string('totalsessions', 'mod_attendance_plus'), ['class' => 'card-title']);
    echo html_writer::tag('h2', $stats['total'], ['class' => 'text-primary']);
    echo html_writer::end_div();
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    // Present.
    echo html_writer::start_div('col-md-3 mb-3');
    echo html_writer::start_div('card');
    echo html_writer::start_div('card-body text-center');
    echo html_writer::tag('h5', get_string('present', 'mod_attendance_plus'), ['class' => 'card-title']);
    echo html_writer::tag('h2', $stats['present'], ['class' => 'text-success']);
    echo html_writer::end_div();
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    // Late.
    echo html_writer::start_div('col-md-3 mb-3');
    echo html_writer::start_div('card');
    echo html_writer::start_div('card-body text-center');
    echo html_writer::tag('h5', get_string('late', 'mod_attendance_plus'), ['class' => 'card-title']);
    echo html_writer::tag('h2', $stats['late'], ['class' => 'text-warning']);
    echo html_writer::end_div();
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    // Absent.
    echo html_writer::start_div('col-md-3 mb-3');
    echo html_writer::start_div('card');
    echo html_writer::start_div('card-body text-center');
    echo html_writer::tag('h5', get_string('absent', 'mod_attendance_plus'), ['class' => 'card-title']);
    echo html_writer::tag('h2', $stats['absent'], ['class' => 'text-danger']);
    echo html_writer::end_div();
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    echo html_writer::end_div();
    
    // Attendance percentage.
    echo html_writer::start_div('alert alert-info mt-3');
    echo html_writer::tag('h4', get_string('attendancepercentage', 'mod_attendance_plus') . ': ' . 
                          html_writer::tag('strong', round($stats['percentage'], 2) . '%'));
    
    // Progress bar.
    $progressclass = 'bg-success';
    if ($stats['percentage'] < 50) {
        $progressclass = 'bg-danger';
    } else if ($stats['percentage'] < 75) {
        $progressclass = 'bg-warning';
    }
    
    echo html_writer::start_div('progress mt-2', ['style' => 'height: 30px;']);
    echo html_writer::div(
        round($stats['percentage'], 2) . '%',
        'progress-bar ' . $progressclass,
        ['style' => 'width: ' . $stats['percentage'] . '%;', 'role' => 'progressbar']
    );
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    // Detailed records table.
    echo html_writer::tag('h4', get_string('detailedrecords', 'mod_attendance_plus'), ['class' => 'mt-4']);
    
    $sql = "SELECT r.*, s.sessdate, s.duration, st.shortname, st.description as statusdesc, st.points
              FROM {attendance_plus_records} r
              JOIN {attendance_plus_sessions} s ON s.id = r.sessionid
              JOIN {attendance_plus_statuses} st ON st.id = r.statusid
             WHERE s.attendanceid = :attendanceid AND r.userid = :userid
          ORDER BY s.sessdate DESC";
    
    $records = $DB->get_records_sql($sql, ['attendanceid' => $attendance->id, 'userid' => $userid]);
    
    if (!empty($records)) {
        $table = new html_table();
        $table->head = [
            get_string('date', 'mod_attendance_plus'),
            get_string('time', 'mod_attendance_plus'),
            get_string('status', 'mod_attendance_plus'),
            get_string('points', 'mod_attendance_plus'),
            get_string('note', 'mod_attendance_plus'),
        ];
        $table->attributes['class'] = 'generaltable table table-striped';
        
        foreach ($records as $record) {
            $statusclass = '';
            if ($record->shortname == 'P') {
                $statusclass = 'badge badge-success';
            } else if ($record->shortname == 'L') {
                $statusclass = 'badge badge-warning';
            } else if ($record->shortname == 'A') {
                $statusclass = 'badge badge-danger';
            } else if ($record->shortname == 'E') {
                $statusclass = 'badge badge-info';
            }
            
            $table->data[] = [
                userdate($record->sessdate, get_string('strftimedaydate')),
                userdate($record->sessdate, get_string('strftimetime')),
                html_writer::tag('span', $record->statusdesc, ['class' => $statusclass]),
                $record->points,
                $record->note ?? '-',
            ];
        }
        
        echo html_writer::table($table);
    } else {
        echo $OUTPUT->notification(get_string('norecords', 'mod_attendance_plus'), 'info');
    }
    
    // Export button.
    echo html_writer::start_div('mt-3');
    $exporturl = new moodle_url('/mod/attendance_plus/report.php', [
        'id' => $cm->id,
        'userid' => $userid,
        'format' => 'csv'
    ]);
    echo $OUTPUT->single_button($exporturl, get_string('exportcsv', 'mod_attendance_plus'), 'get', ['class' => 'btn btn-secondary']);
    echo html_writer::end_div();
    
} else {
    // Course summary report.
    echo $OUTPUT->heading(get_string('coursereport', 'mod_attendance_plus'), 3);
    
    $summary = attendance_plus_get_course_summary($attendance->id);
    
    // Summary statistics.
    echo html_writer::start_div('row mb-4');
    
    echo html_writer::start_div('col-md-4');
    echo html_writer::start_div('card');
    echo html_writer::start_div('card-body text-center');
    echo html_writer::tag('h5', get_string('totalstudents', 'mod_attendance_plus'), ['class' => 'card-title']);
    echo html_writer::tag('h2', $summary['totalstudents'], ['class' => 'text-primary']);
    echo html_writer::end_div();
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    echo html_writer::start_div('col-md-4');
    echo html_writer::start_div('card');
    echo html_writer::start_div('card-body text-center');
    echo html_writer::tag('h5', get_string('totalsessions', 'mod_attendance_plus'), ['class' => 'card-title']);
    echo html_writer::tag('h2', $summary['totalsessions'], ['class' => 'text-info']);
    echo html_writer::end_div();
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    echo html_writer::start_div('col-md-4');
    echo html_writer::start_div('card');
    echo html_writer::start_div('card-body text-center');
    echo html_writer::tag('h5', get_string('averageattendance', 'mod_attendance_plus'), ['class' => 'card-title']);
    echo html_writer::tag('h2', round($summary['averageattendance'], 2) . '%', ['class' => 'text-success']);
    echo html_writer::end_div();
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    echo html_writer::end_div();
    
    // Students table.
    if (!empty($summary['students'])) {
        $table = new html_table();
        $table->head = [
            get_string('fullname'),
            get_string('email'),
            get_string('percentage', 'mod_attendance_plus'),
            get_string('present', 'mod_attendance_plus'),
            get_string('late', 'mod_attendance_plus'),
            get_string('absent', 'mod_attendance_plus'),
            get_string('actions'),
        ];
        $table->attributes['class'] = 'generaltable table table-striped';
        
        foreach ($summary['students'] as $student) {
            $viewurl = new moodle_url('/mod/attendance_plus/report.php', [
                'id' => $cm->id,
                'userid' => $student['userid']
            ]);
            
            $percentageclass = 'badge badge-success';
            if ($student['percentage'] < 50) {
                $percentageclass = 'badge badge-danger';
            } else if ($student['percentage'] < 75) {
                $percentageclass = 'badge badge-warning';
            }
            
            $table->data[] = [
                $student['fullname'],
                $student['email'],
                html_writer::tag('span', round($student['percentage'], 2) . '%', ['class' => $percentageclass]),
                $student['present'],
                $student['late'],
                $student['absent'],
                html_writer::link($viewurl, get_string('view'), ['class' => 'btn btn-sm btn-primary']),
            ];
        }
        
        echo html_writer::table($table);
    }
    
    // Export all button.
    echo html_writer::start_div('mt-3');
    $exporturl = new moodle_url('/mod/attendance_plus/report.php', [
        'id' => $cm->id,
        'format' => 'csv'
    ]);
    echo $OUTPUT->single_button($exporturl, get_string('exportallcsv', 'mod_attendance_plus'), 'get', ['class' => 'btn btn-secondary']);
    echo html_writer::end_div();
}

echo $OUTPUT->footer();
