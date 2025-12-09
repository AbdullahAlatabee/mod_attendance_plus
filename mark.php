<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Self-service attendance marking page
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Abdullah Alatabee
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__.'/../../config.php');
require_once(__DIR__.'/lib.php');
require_once(__DIR__.'/locallib.php');

$id = required_param('id', PARAM_INT);
$sessionid = required_param('sessionid', PARAM_INT);

$cm = get_coursemodule_from_id('attendance_plus', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$attendance = $DB->get_record('attendance_plus', ['id' => $cm->instance], '*', MUST_EXIST);
$session = $DB->get_record('attendance_plus_sessions', ['id' => $sessionid], '*', MUST_EXIST);

require_login($course, true, $cm);
$context = context_module::instance($cm->id);
require_capability('mod/attendance_plus:markownattendance', $context);

$PAGE->set_url('/mod/attendance_plus/mark.php', ['id' => $cm->id, 'sessionid' => $sessionid]);
$PAGE->set_title(format_string($attendance->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($context);
$PAGE->requires->css('/mod/attendance_plus/styles.css');

$manager = new \mod_attendance_plus\attendance_manager($attendance->id);

$message = '';
$success = false;
$flagged = false;

// Handle form submission.
if (data_submitted() && confirm_sesskey()) {
    $method = required_param('method', PARAM_ALPHA);
    $data = [];
    
    if ($method === 'qr') {
        $data['qrcode'] = required_param('qrcode', PARAM_RAW);
    } else if ($method === 'key') {
        $data['secretkey'] = required_param('secretkey', PARAM_ALPHANUMEXT);
    } else if ($method === 'geo') {
        $data['latitude'] = required_param('latitude', PARAM_FLOAT);
        $data['longitude'] = required_param('longitude', PARAM_FLOAT);
        $data['accuracy'] = optional_param('accuracy', 0, PARAM_FLOAT);
    }
    
    $result = $manager->mark_own_attendance($sessionid, $USER->id, $method, $data);
    $message = $result['message'];
    $success = $result['success'];
    $flagged = $result['flagged'] ?? false;
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('markattendance', 'mod_attendance_plus'));

// Session information.
echo html_writer::start_div('card mb-3');
echo html_writer::start_div('card-body');
echo html_writer::tag('h5', get_string('sessioninformation', 'mod_attendance_plus'), ['class' => 'card-title']);
echo html_writer::tag('p', html_writer::tag('strong', get_string('date', 'mod_attendance_plus') . ': ') . 
                      userdate($session->sessdate, get_string('strftimedaydatetime')));
echo html_writer::tag('p', html_writer::tag('strong', get_string('duration', 'mod_attendance_plus') . ': ') . 
                      format_time($session->duration));
echo html_writer::tag('p', html_writer::tag('strong', get_string('sessiontype', 'mod_attendance_plus') . ': ') . 
                      get_string('sessiontype_' . $session->sessiontype, 'mod_attendance_plus'));
echo html_writer::end_div();
echo html_writer::end_div();

// Display message.
if ($message) {
    $notifytype = $success ? 'success' : 'error';
    echo $OUTPUT->notification($message, $notifytype);
    
    if ($flagged) {
        echo $OUTPUT->notification(get_string('recordflagged', 'mod_attendance_plus'), 'warning');
    }
}

if ($success) {
    // Success - show continue button.
    echo html_writer::start_div('text-center mt-4');
    echo html_writer::tag('i', '', ['class' => 'fa fa-check-circle fa-5x text-success mb-3']);
    echo html_writer::tag('h3', get_string('attendancemarkedsuccess', 'mod_attendance_plus'), ['class' => 'text-success']);
    echo html_writer::end_div();
    
    echo $OUTPUT->continue_button(new moodle_url('/mod/attendance_plus/view.php', ['id' => $cm->id]));
} else {
    // Check if session allows self-service.
    if (!$session->allowself) {
        echo $OUTPUT->notification(get_string('selfservicenotallowed', 'mod_attendance_plus'), 'error');
        echo $OUTPUT->continue_button(new moodle_url('/mod/attendance_plus/view.php', ['id' => $cm->id]));
        echo $OUTPUT->footer();
        exit;
    }
    
    // Check if already marked.
    $existing = $DB->get_record('attendance_plus_records', [
        'sessionid' => $sessionid,
        'userid' => $USER->id
    ]);
    
    if ($existing) {
        echo $OUTPUT->notification(get_string('attendancealreadymarked', 'mod_attendance_plus'), 'info');
        echo $OUTPUT->continue_button(new moodle_url('/mod/attendance_plus/view.php', ['id' => $cm->id]));
        echo $OUTPUT->footer();
        exit;
    }
    
    // Check window.
    $windowcheck = attendance_plus_is_session_open($session);
    if (!$windowcheck['open']) {
        echo $OUTPUT->notification($windowcheck['message'], 'error');
        echo $OUTPUT->continue_button(new moodle_url('/mod/attendance_plus/view.php', ['id' => $cm->id]));
        echo $OUTPUT->footer();
        exit;
    }
    
    // Display available methods.
    echo html_writer::tag('p', get_string('selectmethod', 'mod_attendance_plus'), ['class' => 'lead']);
    
    // QR Code method.
    if ($session->qrenabled) {
        echo html_writer::start_div('card mb-3');
        echo html_writer::start_div('card-body');
        echo html_writer::tag('h5', get_string('qrcode', 'mod_attendance_plus'), ['class' => 'card-title']);
        echo html_writer::tag('p', get_string('scanqrdescription', 'mod_attendance_plus'));
        
        echo html_writer::start_tag('form', ['method' => 'post', 'class' => 'mt-3']);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'method', 'value' => 'qr']);
        
        echo html_writer::start_div('form-group');
        echo html_writer::tag('label', get_string('qrcode', 'mod_attendance_plus'));
        echo html_writer::empty_tag('input', [
            'type' => 'text',
            'name' => 'qrcode',
            'class' => 'form-control',
            'placeholder' => get_string('enterqrcode', 'mod_attendance_plus'),
            'required' => 'required'
        ]);
        echo html_writer::tag('small', get_string('qrttl', 'mod_attendance_plus') . ': ' . $session->qrttl . ' ' . get_string('seconds'), 
                             ['class' => 'form-text text-muted']);
        echo html_writer::end_div();
        
        echo html_writer::empty_tag('input', [
            'type' => 'submit',
            'value' => get_string('submit'),
            'class' => 'btn btn-primary'
        ]);
        echo html_writer::end_tag('form');
        
        // Camera scanner (optional - requires JavaScript).
        echo html_writer::start_div('mt-3');
        echo html_writer::tag('button', get_string('usecamera', 'mod_attendance_plus'), [
            'type' => 'button',
            'class' => 'btn btn-secondary',
            'onclick' => 'startCamera()',
            'id' => 'cameraBtn'
        ]);
        echo html_writer::div('', 'mt-2', ['id' => 'cameraContainer', 'style' => 'display:none;']);
        echo html_writer::end_div();
        
        echo html_writer::end_div();
        echo html_writer::end_div();
    }
    
    // Secret Key method.
    if ($session->secretkeyenabled) {
        echo html_writer::start_div('card mb-3');
        echo html_writer::start_div('card-body');
        echo html_writer::tag('h5', get_string('secretkey', 'mod_attendance_plus'), ['class' => 'card-title']);
        echo html_writer::tag('p', get_string('entersecretkeydescription', 'mod_attendance_plus'));
        
        echo html_writer::start_tag('form', ['method' => 'post', 'class' => 'mt-3']);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'method', 'value' => 'key']);
        
        echo html_writer::start_div('form-group');
        echo html_writer::tag('label', get_string('secretkey', 'mod_attendance_plus'));
        echo html_writer::empty_tag('input', [
            'type' => 'text',
            'name' => 'secretkey',
            'class' => 'form-control',
            'placeholder' => get_string('entersecretkey', 'mod_attendance_plus'),
            'required' => 'required',
            'style' => 'text-transform: uppercase;'
        ]);
        echo html_writer::end_div();
        
        echo html_writer->empty_tag('input', [
            'type' => 'submit',
            'value' => get_string('submit'),
            'class' => 'btn btn-primary'
        ]);
        echo html_writer::end_tag('form');
        
        echo html_writer::end_div();
        echo html_writer::end_div();
    }
    
    // Geolocation method.
    if ($session->geoenabled) {
        echo html_writer::start_div('card mb-3');
        echo html_writer::start_div('card-body');
        echo html_writer::tag('h5', get_string('geolocation', 'mod_attendance_plus'), ['class' => 'card-title']);
        echo html_writer::tag('p', get_string('geolocationdescription', 'mod_attendance_plus'));
        echo html_writer::tag('p', html_writer::tag('small', 
            get_string('allowedradius', 'mod_attendance_plus') . ': ' . $session->locationradius . ' ' . get_string('meters'),
            ['class' => 'text-muted']
        ));
        
        echo html_writer::start_tag('form', ['method' => 'post', 'id' => 'geoform', 'class' => 'mt-3']);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'method', 'value' => 'geo']);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'latitude', 'id' => 'latitude']);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'longitude', 'id' => 'longitude']);
        echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'accuracy', 'id' => 'accuracy']);
        
        echo html_writer::tag('button', get_string('getlocation', 'mod_attendance_plus'), [
            'type' => 'button',
            'class' => 'btn btn-primary',
            'onclick' => 'getLocation()',
            'id' => 'geoBtn'
        ]);
        echo html_writer::div('', 'mt-2', ['id' => 'geoStatus']);
        echo html_writer::end_tag('form');
        
        echo html_writer::end_div();
        echo html_writer::end_div();
    }
    
    // JavaScript for geolocation.
    echo html_writer::script("
    function getLocation() {
        var btn = document.getElementById('geoBtn');
        var status = document.getElementById('geoStatus');
        
        btn.disabled = true;
        btn.innerHTML = '" . get_string('gettinglocation', 'mod_attendance_plus') . "...';
        status.innerHTML = '<div class=\"spinner-border spinner-border-sm\" role=\"status\"></div> " . 
                          get_string('pleasewait', 'mod_attendance_plus') . "';
        
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    document.getElementById('latitude').value = position.coords.latitude;
                    document.getElementById('longitude').value = position.coords.longitude;
                    document.getElementById('accuracy').value = position.coords.accuracy;
                    
                    status.innerHTML = '<div class=\"alert alert-success\">" . 
                                      get_string('locationobtained', 'mod_attendance_plus') . "</div>';
                    
                    // Auto-submit after 1 second.
                    setTimeout(function() {
                        document.getElementById('geoform').submit();
                    }, 1000);
                },
                function(error) {
                    btn.disabled = false;
                    btn.innerHTML = '" . get_string('getlocation', 'mod_attendance_plus') . "';
                    
                    var errorMsg = '';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMsg = '" . get_string('geopermissiondenied', 'mod_attendance_plus') . "';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMsg = '" . get_string('geopositionunavailable', 'mod_attendance_plus') . "';
                            break;
                        case error.TIMEOUT:
                            errorMsg = '" . get_string('geotimeout', 'mod_attendance_plus') . "';
                            break;
                        default:
                            errorMsg = '" . get_string('geounknownerror', 'mod_attendance_plus') . "';
                    }
                    
                    status.innerHTML = '<div class=\"alert alert-danger\">' + errorMsg + '</div>';
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        } else {
            btn.disabled = false;
            btn.innerHTML = '" . get_string('getlocation', 'mod_attendance_plus') . "';
            status.innerHTML = '<div class=\"alert alert-danger\">" . 
                              get_string('geonotsupported', 'mod_attendance_plus') . "</div>';
        }
    }
    
    // Simple camera placeholder (would need proper QR library in production).
    function startCamera() {
        var container = document.getElementById('cameraContainer');
        container.style.display = 'block';
        container.innerHTML = '<div class=\"alert alert-info\">" . 
                             get_string('cameranotsupported', 'mod_attendance_plus') . 
                             "<br>" . get_string('manualqrentry', 'mod_attendance_plus') . "</div>';
    }
    ");
}

echo $OUTPUT->footer();
