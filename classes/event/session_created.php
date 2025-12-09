<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Session created event
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Abdullah Alatabee
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_attendance_plus\event;

defined('MOODLE_INTERNAL') || die();

/**
 * Session created event class
 */
class session_created extends \core\event\base {
    
    /**
     * Init method
     */
    protected function init() {
        $this->data['crud'] = 'c';
        $this->data['edulevel'] = self::LEVEL_TEACHING;
        $this->data['objecttable'] = 'attendance_plus_sessions';
    }
    
    /**
     * Get name
     *
     * @return string
     */
    public static function get_name() {
        return get_string('eventsessioncreated', 'mod_attendance_plus');
    }
    
    /**
     * Get description
     *
     * @return string
     */
    public function get_description() {
        return "The user with id '$this->userid' created a session with id '$this->objectid' " .
               "in the attendance activity with course module id '$this->contextinstanceid'.";
    }
    
    /**
     * Get URL
     *
     * @return \moodle_url
     */
    public function get_url() {
        return new \moodle_url('/mod/attendance_plus/sessions.php', [
            'id' => $this->contextinstanceid
        ]);
    }
    
    /**
     * Get object mapping
     *
     * @return array
     */
    public static function get_objectid_mapping() {
        return ['db' => 'attendance_plus_sessions', 'restore' => 'attendance_plus_session'];
    }
}
