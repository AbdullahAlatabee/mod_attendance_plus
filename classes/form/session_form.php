<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Session form
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Abdullah Alatabee
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_attendance_plus\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Session form class
 */
class session_form extends \moodleform {
    
    /**
     * Form definition
     */
    public function definition() {
        $mform = $this->_form;
        $session = $this->_customdata['session'] ?? null;
        $cm = $this->_customdata['cm'];
        
        // Session date and time.
        $mform->addElement('date_time_selector', 'sessdate', get_string('sessiondate', 'mod_attendance_plus'));
        $mform->addRule('sessdate', null, 'required', null, 'client');
        $mform->setDefault('sessdate', time());
        
        // Duration.
        $mform->addElement('duration', 'duration', get_string('sessionduration', 'mod_attendance_plus'), ['optional' => false]);
        $mform->setDefault('duration', 3600);
        
        // Session type.
        $types = [
            'inperson' => get_string('sessiontype_inperson', 'mod_attendance_plus'),
            'online' => get_string('sessiontype_online', 'mod_attendance_plus'),
            'hybrid' => get_string('sessiontype_hybrid', 'mod_attendance_plus'),
        ];
        $mform->addElement('select', 'sessiontype', get_string('sessiontype', 'mod_attendance_plus'), $types);
        
        // Description.
        $mform->addElement('editor', 'description', get_string('description'), null, ['maxfiles' => 0]);
        $mform->setType('description', PARAM_RAW);
        
        // Recording method.
        $methods = [
            'manual' => get_string('recordingmethod_manual', 'mod_attendance_plus'),
            'self' => get_string('recordingmethod_self', 'mod_attendance_plus'),
            'mixed' => get_string('recordingmethod_mixed', 'mod_attendance_plus'),
        ];
        $mform->addElement('select', 'recordingmethod', get_string('recordingmethod', 'mod_attendance_plus'), $methods);
        
        // Self-service settings.
        $mform->addElement('header', 'selfserviceheader', get_string('selfservice', 'mod_attendance_plus'));
        
        $mform->addElement('advcheckbox', 'allowself', get_string('allowself', 'mod_attendance_plus'));
        
        $mform->addElement('advcheckbox', 'qrenabled', get_string('qrenabled', 'mod_attendance_plus'));
        $mform->disabledIf('qrenabled', 'allowself');
        
        $mform->addElement('text', 'qrttl', get_string('qrttl', 'mod_attendance_plus'));
        $mform->setType('qrttl', PARAM_INT);
        $mform->setDefault('qrttl', 60);
        $mform->disabledIf('qrttl', 'qrenabled');
        
        $mform->addElement('advcheckbox', 'secretkeyenabled', get_string('secretkeyenabled', 'mod_attendance_plus'));
        $mform->disabledIf('secretkeyenabled', 'allowself');
        
        $mform->addElement('advcheckbox', 'geoenabled', get_string('geoenabled', 'mod_attendance_plus'));
        $mform->disabledIf('geoenabled', 'allowself');
        
        $mform->addElement('text', 'locationlat', get_string('locationlat', 'mod_attendance_plus'));
        $mform->setType('locationlat', PARAM_FLOAT);
        $mform->disabledIf('locationlat', 'geoenabled');
        
        $mform->addElement('text', 'locationlon', get_string('locationlon', 'mod_attendance_plus'));
        $mform->setType('locationlon', PARAM_FLOAT);
        $mform->disabledIf('locationlon', 'geoenabled');
        
        $mform->addElement('text', 'locationradius', get_string('locationradius', 'mod_attendance_plus'));
        $mform->setType('locationradius', PARAM_INT);
        $mform->setDefault('locationradius', 100);
        $mform->disabledIf('locationradius', 'geoenabled');
        
        // Window settings.
        $mform->addElement('header', 'windowheader', get_string('attendancewindow', 'mod_attendance_plus'));
        
        $mform->addElement('date_time_selector', 'windowstart', get_string('windowstart', 'mod_attendance_plus'), ['optional' => true]);
        $mform->addElement('date_time_selector', 'windowend', get_string('windowend', 'mod_attendance_plus'), ['optional' => true]);
        
        $this->add_action_buttons();
    }
    
    /**
     * Form validation
     *
     * @param array $data
     * @param array $files
     * @return array Errors
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        
        if (!empty($data['geoenabled'])) {
            if (empty($data['locationlat']) || empty($data['locationlon'])) {
                $errors['geoenabled'] = get_string('geolocationrequired', 'mod_attendance_plus');
            }
        }
        
        if (!empty($data['windowstart']) && !empty($data['windowend'])) {
            if ($data['windowstart'] >= $data['windowend']) {
                $errors['windowend'] = get_string('windowenderror', 'mod_attendance_plus');
            }
        }
        
        return $errors;
    }
}
