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
 * Attendance Manager - Core business logic
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Your Name <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_attendance_plus;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/attendance_plus/locallib.php');

/**
 * Main attendance manager class
 */
class attendance_manager {
    
    /** @var int Attendance ID */
    private $attendanceid;
    
    /** @var object Attendance record */
    private $attendance;
    
    /** @var object Course module */
    private $cm;
    
    /** @var object Context */
    private $context;
    
    /**
     * Constructor
     *
     * @param int $attendanceid Attendance ID
     */
    public function __construct($attendanceid) {
        global $DB;
        
        $this->attendanceid = $attendanceid;
        $this->attendance = $DB->get_record('attendance_plus', ['id' => $attendanceid], '*', MUST_EXIST);
        $this->cm = get_coursemodule_from_instance('attendance_plus', $attendanceid, $this->attendance->course, false, MUST_EXIST);
        $this->context = \context_module::instance($this->cm->id);
    }
    
    /**
     * Create a new session
     *
     * @param array $data Session data
     * @return int Session ID
     */
    public function create_session($data) {
        global $DB, $USER;
        
        $session = new \stdClass();
        $session->attendanceid = $this->attendanceid;
        $session->sessdate = $data['sessdate'];
        $session->duration = $data['duration'];
        $session->sessiontype = $data['sessiontype'] ?? 'inperson';
        $session->description = $data['description'] ?? '';
        $session->descriptionformat = FORMAT_HTML;
        $session->recordingmethod = $data['recordingmethod'] ?? 'manual';
        $session->allowself = $data['allowself'] ?? 0;
        
        // QR settings.
        $session->qrenabled = $data['qrenabled'] ?? 0;
        if ($session->qrenabled) {
            $session->qrsecret = hash('sha256', random_bytes(32));
            $session->qrttl = $data['qrttl'] ?? get_config('mod_attendance_plus', 'defaultqrttl') ?? 60;
            $session->qrlastrefresh = time();
        }
        
        // Secret key settings.
        $session->secretkeyenabled = $data['secretkeyenabled'] ?? 0;
        if ($session->secretkeyenabled) {
            $session->secretkey = attendance_plus_generate_secret_key();
        }
        
        // Geolocation settings.
        $session->geoenabled = $data['geoenabled'] ?? 0;
        if ($session->geoenabled) {
            $session->locationlat = $data['locationlat'];
            $session->locationlon = $data['locationlon'];
            $session->locationradius = $data['locationradius'] ?? get_config('mod_attendance_plus', 'defaultgeoradius') ?? 100;
        }
        
        // Other settings.
        $session->mobileonly = $data['mobileonly'] ?? 0;
        $session->windowstart = $data['windowstart'] ?? null;
        $session->windowend = $data['windowend'] ?? null;
        $session->allowlate = $data['allowlate'] ?? 0;
        $session->lateminutes = $data['lateminutes'] ?? 0;
        $session->ipranges = $data['ipranges'] ?? null;
        
        $session->createdby = $USER->id;
        $session->timecreated = time();
        $session->timemodified = time();
        
        $sessionid = $DB->insert_record('attendance_plus_sessions', $session);
        
        // Log action.
        attendance_plus_log_action($this->attendanceid, $sessionid, 'session_created', $sessionid, 'session', [
            'sessdate' => $session->sessdate,
            'sessiontype' => $session->sessiontype,
        ]);
        
        // Trigger event.
        $event = \mod_attendance_plus\event\session_created::create([
            'objectid' => $sessionid,
            'context' => $this->context,
            'other' => ['attendanceid' => $this->attendanceid],
        ]);
        $event->trigger();
        
        return $sessionid;
    }
    
    /**
     * Update session
     *
     * @param int $sessionid Session ID
     * @param array $data Updated data
     * @return bool Success
     */
    public function update_session($sessionid, $data) {
        global $DB;
        
        $session = $DB->get_record('attendance_plus_sessions', ['id' => $sessionid], '*', MUST_EXIST);
        
        foreach ($data as $key => $value) {
            if (property_exists($session, $key) && $key !== 'id') {
                $session->$key = $value;
            }
        }
        
        $session->timemodified = time();
        
        $result = $DB->update_record('attendance_plus_sessions', $session);
        
        if ($result) {
            attendance_plus_log_action($this->attendanceid, $sessionid, 'session_updated', $sessionid, 'session', $data);
        }
        
        return $result;
    }
    
    /**
     * Delete session
     *
     * @param int $sessionid Session ID
     * @return bool Success
     */
    public function delete_session($sessionid) {
        global $DB;
        
        // Delete all records for this session.
        $DB->delete_records('attendance_plus_records', ['sessionid' => $sessionid]);
        
        // Delete session.
        $result = $DB->delete_records('attendance_plus_sessions', ['id' => $sessionid]);
        
        if ($result) {
            attendance_plus_log_action($this->attendanceid, $sessionid, 'session_deleted', $sessionid, 'session', []);
        }
        
        return $result;
    }
    
    /**
     * Take attendance (manual)
     *
     * @param int $sessionid Session ID
     * @param array $records Array of records [userid => statusid]
     * @return array Result with success count and errors
     */
    public function take_attendance($sessionid, $records) {
        global $DB, $USER;
        
        $success = 0;
        $errors = [];
        
        foreach ($records as $userid => $statusid) {
            try {
                // Check if already exists.
                $existing = $DB->get_record('attendance_plus_records', [
                    'sessionid' => $sessionid,
                    'userid' => $userid,
                ]);
                
                if ($existing) {
                    // Update.
                    $existing->statusid = $statusid;
                    $existing->takenby = $USER->id;
                    $existing->timetaken = time();
                    $existing->source = 'manual';
                    $existing->timemodified = time();
                    
                    $DB->update_record('attendance_plus_records', $existing);
                } else {
                    // Create new.
                    $record = new \stdClass();
                    $record->sessionid = $sessionid;
                    $record->userid = $userid;
                    $record->statusid = $statusid;
                    $record->takenby = $USER->id;
                    $record->timetaken = time();
                    $record->ipaddress = getremoteaddr();
                    $record->source = 'manual';
                    $record->timecreated = time();
                    $record->timemodified = time();
                    
                    $DB->insert_record('attendance_plus_records', $record);
                }
                
                $success++;
            } catch (\Exception $e) {
                $errors[] = "User $userid: " . $e->getMessage();
            }
        }
        
        // Sync grades.
        $this->sync_grades();
        
        // Log action.
        attendance_plus_log_action($this->attendanceid, $sessionid, 'attendance_taken', null, null, [
            'count' => $success,
        ]);
        
        return [
            'success' => $success,
            'errors' => $errors,
        ];
    }
    
    /**
     * Mark own attendance (self-service)
     *
     * @param int $sessionid Session ID
     * @param int $userid User ID
     * @param string $method Method (qr/key/geo)
     * @param array $data Verification data
     * @return array Result
     */
    public function mark_own_attendance($sessionid, $userid, $method, $data) {
        global $DB;
        
        $session = $DB->get_record('attendance_plus_sessions', ['id' => $sessionid], '*', MUST_EXIST);
        
        // Check if session allows self-service.
        if (!$session->allowself) {
            return ['success' => false, 'message' => get_string('selfservicenotallowed', 'mod_attendance_plus')];
        }
        
        // Check window.
        $windowcheck = attendance_plus_is_session_open($session);
        if (!$windowcheck['open']) {
            return ['success' => false, 'message' => $windowcheck['message']];
        }
        
        // Check if already marked.
        $existing = $DB->get_record('attendance_plus_records', [
            'sessionid' => $sessionid,
            'userid' => $userid,
        ]);
        
        if ($existing) {
            return ['success' => false, 'message' => get_string('attendancealreadymarked', 'mod_attendance_plus')];
        }
        
        // Verify based on method.
        $verified = false;
        $source = $method;
        
        switch ($method) {
            case 'qr':
                if ($session->qrenabled) {
                    $verified = attendance_plus_verify_qr_data($sessionid, $data['qrcode']);
                }
                break;
                
            case 'key':
                if ($session->secretkeyenabled) {
                    $verified = ($data['secretkey'] === $session->secretkey);
                }
                break;
                
            case 'geo':
                if ($session->geoenabled) {
                    $result = attendance_plus_verify_geolocation($sessionid, $data['latitude'], $data['longitude']);
                    $verified = $result['valid'];
                    $data['distance'] = $result['distance'];
                }
                break;
        }
        
        if (!$verified) {
            return ['success' => false, 'message' => get_string('verificationfailed', 'mod_attendance_plus')];
        }
        
        // Get default present status.
        $status = $DB->get_record('attendance_plus_statuses', [
            'attendanceid' => $this->attendanceid,
            'shortname' => 'P',
        ], '*', IGNORE_MISSING);
        
        if (!$status) {
            $status = $DB->get_record('attendance_plus_statuses', [
                'attendanceid' => $this->attendanceid,
            ], '*', IGNORE_MISSING);
        }
        
        if (!$status) {
            return ['success' => false, 'message' => get_string('nostatusavailable', 'mod_attendance_plus')];
        }
        
        // Create record.
        $record = new \stdClass();
        $record->sessionid = $sessionid;
        $record->userid = $userid;
        $record->statusid = $status->id;
        $record->timetaken = time();
        $record->ipaddress = getremoteaddr();
        $record->useragent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $record->geolat = $data['latitude'] ?? null;
        $record->geolon = $data['longitude'] ?? null;
        $record->geoaccuracy = $data['accuracy'] ?? null;
        $record->source = $source;
        $record->rawdata = json_encode($data);
        $record->timecreated = time();
        $record->timemodified = time();
        
        // Check for suspicious activity.
        $suspicious = attendance_plus_check_suspicious($sessionid, $userid, (array)$record);
        if ($suspicious['flagged']) {
            $record->flagged = 1;
            $record->flagreason = implode('; ', $suspicious['reasons']);
        }
        
        $recordid = $DB->insert_record('attendance_plus_records', $record);
        
        // Sync grades.
        $this->sync_grades();
        
        // Log action.
        attendance_plus_log_action($this->attendanceid, $sessionid, 'attendance_marked', $recordid, 'record', [
            'method' => $method,
            'flagged' => $record->flagged ?? 0,
        ]);
        
        return [
            'success' => true,
            'message' => get_string('attendancemarked', 'mod_attendance_plus'),
            'flagged' => $record->flagged ?? 0,
        ];
    }
    
    /**
     * Sync grades to gradebook
     *
     * @return bool Success
     */
    public function sync_grades() {
        global $DB;
        
        // Get all enrolled students.
        $students = attendance_plus_get_enrolled_students($this->attendanceid, $this->cm->id);
        
        $grades = [];
        foreach ($students as $student) {
            $percentage = attendance_plus_get_user_attendance_percentage($this->attendanceid, $student->id);
            $grade = ($percentage / 100) * $this->attendance->grade;
            
            $grades[$student->id] = (object)[
                'userid' => $student->id,
                'rawgrade' => $grade,
            ];
        }
        
        return attendance_plus_update_grades($this->attendance, 0, false);
    }
    
    /**
     * Get user attendance percentage
     *
     * @param int $userid User ID
     * @return float Percentage
     */
    public function get_user_attendance_percentage($userid) {
        return attendance_plus_get_user_attendance_percentage($this->attendanceid, $userid);
    }
    
    /**
     * Generate report
     *
     * @param string $type Report type (student/course/session)
     * @param array $params Parameters
     * @return array Report data
     */
    public function generate_report($type, $params = []) {
        switch ($type) {
            case 'student':
                return $this->generate_student_report($params['userid']);
            case 'course':
                return $this->generate_course_report();
            case 'session':
                return $this->generate_session_report($params['sessionid']);
            default:
                throw new \coding_exception('Invalid report type');
        }
    }
    
    /**
     * Generate student report
     *
     * @param int $userid User ID
     * @return array Report data
     */
    private function generate_student_report($userid) {
        $stats = attendance_plus_get_user_statistics($this->attendanceid, $userid);
        return $stats;
    }
    
    /**
     * Generate course report
     *
     * @return array Report data
     */
    private function generate_course_report() {
        return attendance_plus_get_course_summary($this->attendanceid);
    }
    
    /**
     * Generate session report
     *
     * @param int $sessionid Session ID
     * @return array Report data
     */
    private function generate_session_report($sessionid) {
        global $DB;
        
        $records = $DB->get_records('attendance_plus_records', ['sessionid' => $sessionid]);
        
        $stats = [
            'total' => count($records),
            'present' => 0,
            'late' => 0,
            'absent' => 0,
            'excused' => 0,
        ];
        
        foreach ($records as $record) {
            $status = $DB->get_record('attendance_plus_statuses', ['id' => $record->statusid]);
            if ($status) {
                $key = strtolower($status->shortname);
                if ($key === 'p') {
                    $stats['present']++;
                } else if ($key === 'l') {
                    $stats['late']++;
                } else if ($key === 'a') {
                    $stats['absent']++;
                } else if ($key === 'e') {
                    $stats['excused']++;
                }
            }
        }
        
        return $stats;
    }
}
