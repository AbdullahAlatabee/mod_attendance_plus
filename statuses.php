<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Manage attendance statuses
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Abdullah Alatabee
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__.'/../../config.php');
require_once(__DIR__.'/lib.php');

$id = required_param('id', PARAM_INT);
$action = optional_param('action', 'list', PARAM_ALPHA);
$statusid = optional_param('statusid', 0, PARAM_INT);

$cm = get_coursemodule_from_id('attendance_plus', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$attendance = $DB->get_record('attendance_plus', ['id' => $cm->instance], '*', MUST_EXIST);

require_login($course, true, $cm);
$context = context_module::instance($cm->id);
require_capability('mod/attendance_plus:managestatuses', $context);

$PAGE->set_url('/mod/attendance_plus/statuses.php', ['id' => $cm->id]);
$PAGE->set_title(format_string($attendance->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($context);

// Handle actions.
if ($action === 'delete' && $statusid && confirm_sesskey()) {
    // Check if status is in use.
    $inuse = $DB->record_exists('attendance_plus_records', ['statusid' => $statusid]);
    
    if ($inuse) {
        redirect(
            new moodle_url('/mod/attendance_plus/statuses.php', ['id' => $cm->id]),
            get_string('statusinuse', 'mod_attendance_plus'),
            null,
            \core\output\notification::NOTIFY_ERROR
        );
    }
    
    $DB->delete_records('attendance_plus_statuses', ['id' => $statusid]);
    
    redirect(
        new moodle_url('/mod/attendance_plus/statuses.php', ['id' => $cm->id]),
        get_string('statusdeleted', 'mod_attendance_plus'),
        null,
        \core\output\notification::NOTIFY_SUCCESS
    );
}

if ($action === 'add' || $action === 'edit') {
    $status = null;
    if ($statusid) {
        $status = $DB->get_record('attendance_plus_statuses', ['id' => $statusid], '*', MUST_EXIST);
    }
    
    if (data_submitted() && confirm_sesskey()) {
        $data = new stdClass();
        $data->shortname = required_param('shortname', PARAM_TEXT);
        $data->description = required_param('description', PARAM_TEXT);
        $data->points = required_param('points', PARAM_INT);
        $data->color = optional_param('color', '#000000', PARAM_TEXT);
        
        if ($statusid) {
            // Update.
            $data->id = $statusid;
            $data->timemodified = time();
            $DB->update_record('attendance_plus_statuses', $data);
            $message = get_string('statusupdated', 'mod_attendance_plus');
        } else {
            // Create.
            $data->attendanceid = $attendance->id;
            $data->sortorder = $DB->count_records('attendance_plus_statuses', ['attendanceid' => $attendance->id]) + 1;
            $data->timecreated = time();
            $data->timemodified = time();
            $DB->insert_record('attendance_plus_statuses', $data);
            $message = get_string('statuscreated', 'mod_attendance_plus');
        }
        
        redirect(
            new moodle_url('/mod/attendance_plus/statuses.php', ['id' => $cm->id]),
            $message,
            null,
            \core\output\notification::NOTIFY_SUCCESS
        );
    }
    
    // Display form.
    echo $OUTPUT->header();
    echo $OUTPUT->heading($statusid ? get_string('editstatus', 'mod_attendance_plus') : get_string('addstatus', 'mod_attendance_plus'));
    
    echo html_writer::start_tag('form', ['method' => 'post', 'class' => 'mform']);
    echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
    
    // Short name.
    echo html_writer::start_div('form-group row');
    echo html_writer::tag('label', get_string('shortname', 'mod_attendance_plus'), [
        'class' => 'col-md-3 col-form-label',
        'for' => 'shortname'
    ]);
    echo html_writer::start_div('col-md-9');
    echo html_writer::empty_tag('input', [
        'type' => 'text',
        'name' => 'shortname',
        'id' => 'shortname',
        'class' => 'form-control',
        'value' => $status->shortname ?? '',
        'required' => 'required',
        'maxlength' => '2'
    ]);
    echo html_writer::tag('small', get_string('shortnamehelp', 'mod_attendance_plus'), ['class' => 'form-text text-muted']);
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    // Description.
    echo html_writer::start_div('form-group row');
    echo html_writer::tag('label', get_string('description'), [
        'class' => 'col-md-3 col-form-label',
        'for' => 'description'
    ]);
    echo html_writer::start_div('col-md-9');
    echo html_writer::empty_tag('input', [
        'type' => 'text',
        'name' => 'description',
        'id' => 'description',
        'class' => 'form-control',
        'value' => $status->description ?? '',
        'required' => 'required'
    ]);
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    // Points.
    echo html_writer::start_div('form-group row');
    echo html_writer::tag('label', get_string('points', 'mod_attendance_plus'), [
        'class' => 'col-md-3 col-form-label',
        'for' => 'points'
    ]);
    echo html_writer::start_div('col-md-9');
    echo html_writer::empty_tag('input', [
        'type' => 'number',
        'name' => 'points',
        'id' => 'points',
        'class' => 'form-control',
        'value' => $status->points ?? '100',
        'required' => 'required',
        'min' => '0',
        'max' => '100'
    ]);
    echo html_writer::tag('small', get_string('pointshelp', 'mod_attendance_plus'), ['class' => 'form-text text-muted']);
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    // Color.
    echo html_writer::start_div('form-group row');
    echo html_writer::tag('label', get_string('color', 'mod_attendance_plus'), [
        'class' => 'col-md-3 col-form-label',
        'for' => 'color'
    ]);
    echo html_writer::start_div('col-md-9');
    echo html_writer::empty_tag('input', [
        'type' => 'color',
        'name' => 'color',
        'id' => 'color',
        'class' => 'form-control',
        'value' => $status->color ?? '#28a745'
    ]);
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    // Buttons.
    echo html_writer::start_div('form-group row');
    echo html_writer::start_div('col-md-9 offset-md-3');
    echo html_writer::empty_tag('input', [
        'type' => 'submit',
        'value' => get_string('save'),
        'class' => 'btn btn-primary'
    ]);
    echo ' ';
    echo html_writer::link(
        new moodle_url('/mod/attendance_plus/statuses.php', ['id' => $cm->id]),
        get_string('cancel'),
        ['class' => 'btn btn-secondary']
    );
    echo html_writer::end_div();
    echo html_writer::end_div();
    
    echo html_writer::end_tag('form');
    
    echo $OUTPUT->footer();
    exit;
}

// List statuses.
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('statuses', 'mod_attendance_plus'));

// Add status button.
$addurl = new moodle_url('/mod/attendance_plus/statuses.php', ['id' => $cm->id, 'action' => 'add']);
echo html_writer::div(
    $OUTPUT->single_button($addurl, get_string('addstatus', 'mod_attendance_plus'), 'get', ['class' => 'btn btn-primary']),
    'mb-3'
);

// Get statuses.
$statuses = $DB->get_records('attendance_plus_statuses', ['attendanceid' => $attendance->id], 'sortorder');

if (empty($statuses)) {
    echo $OUTPUT->notification(get_string('nostatuses', 'mod_attendance_plus'), 'info');
    echo html_writer::tag('p', get_string('createdefaultstatuses', 'mod_attendance_plus'));
    
    // Create default statuses button.
    if (data_submitted() && optional_param('createdefault', 0, PARAM_INT) && confirm_sesskey()) {
        attendance_plus_create_default_statuses($attendance->id);
        redirect(new moodle_url('/mod/attendance_plus/statuses.php', ['id' => $cm->id]));
    }
    
    echo html_writer::start_tag('form', ['method' => 'post']);
    echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
    echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'createdefault', 'value' => '1']);
    echo html_writer::empty_tag('input', [
        'type' => 'submit',
        'value' => get_string('createdefaultstatuses', 'mod_attendance_plus'),
        'class' => 'btn btn-secondary'
    ]);
    echo html_writer::end_tag('form');
} else {
    $table = new html_table();
    $table->head = [
        get_string('shortname', 'mod_attendance_plus'),
        get_string('description'),
        get_string('points', 'mod_attendance_plus'),
        get_string('color', 'mod_attendance_plus'),
        get_string('actions'),
    ];
    $table->attributes['class'] = 'generaltable table table-striped';
    
    foreach ($statuses as $status) {
        $row = [];
        
        // Short name with color badge.
        $row[] = html_writer::tag('span', $status->shortname, [
            'class' => 'badge',
            'style' => 'background-color: ' . $status->color . '; color: white;'
        ]);
        
        // Description.
        $row[] = $status->description;
        
        // Points.
        $row[] = $status->points;
        
        // Color preview.
        $row[] = html_writer::div('', '', [
            'style' => 'width: 50px; height: 30px; background-color: ' . $status->color . '; border: 1px solid #ccc;'
        ]);
        
        // Actions.
        $actions = [];
        
        // Edit.
        $editurl = new moodle_url('/mod/attendance_plus/statuses.php', [
            'id' => $cm->id,
            'action' => 'edit',
            'statusid' => $status->id
        ]);
        $actions[] = html_writer::link($editurl, get_string('edit'), ['class' => 'btn btn-sm btn-secondary']);
        
        // Delete.
        $deleteurl = new moodle_url('/mod/attendance_plus/statuses.php', [
            'id' => $cm->id,
            'action' => 'delete',
            'statusid' => $status->id,
            'sesskey' => sesskey()
        ]);
        $actions[] = html_writer::link($deleteurl, get_string('delete'), [
            'class' => 'btn btn-sm btn-danger',
            'onclick' => 'return confirm("' . get_string('statusconfirmdelete', 'mod_attendance_plus') . '");'
        ]);
        
        $row[] = implode(' ', $actions);
        
        $table->data[] = $row;
    }
    
    echo html_writer::table($table);
}

echo $OUTPUT->footer();
