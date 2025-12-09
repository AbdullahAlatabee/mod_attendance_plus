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
 * Internal library of functions for module attendance_plus
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Your Name <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Generate QR code data for a session
 *
 * @param int $sessionid Session ID
 * @return array QR data and expiration
 */
function attendance_plus_generate_qr_data($sessionid) {
    global $DB;

    $session = $DB->get_record('attendance_plus_sessions', ['id' => $sessionid], '*', MUST_EXIST);
    
    $timestamp = time();
    $secret = $session->qrsecret;
    
    // Generate hash: sessionid:timestamp:hash
    $hash = hash_hmac('sha256', $sessionid . ':' . $timestamp, $secret);
    $qrdata = $sessionid . ':' . $timestamp . ':' . $hash;
    
    return [
        'data' => $qrdata,
        'expires' => $timestamp + $session->qrttl,
        'ttl' => $session->qrttl,
    ];
}

/**
 * Verify QR code data
 *
 * @param int $sessionid Session ID
 * @param string $qrdata QR code data
 * @return bool True if valid
 */
function attendance_plus_verify_qr_data($sessionid, $qrdata) {
    global $DB;

    $session = $DB->get_record('attendance_plus_sessions', ['id' => $sessionid], '*', MUST_EXIST);
    
    // Parse QR data
    $parts = explode(':', $qrdata);
    if (count($parts) !== 3) {
        return false;
    }
    
    list($qrsessionid, $timestamp, $hash) = $parts;
    
    // Verify session ID matches
    if ($qrsessionid != $sessionid) {
        return false;
    }
    
    // Verify not expired
    if (time() > ($timestamp + $session->qrttl)) {
        return false;
    }
    
    // Verify hash
    $expectedhash = hash_hmac('sha256', $sessionid . ':' . $timestamp, $session->qrsecret);
    
    return hash_equals($expectedhash, $hash);
}

/**
 * Calculate distance between two GPS coordinates (Haversine formula)
 *
 * @param float $lat1 Latitude 1
 * @param float $lon1 Longitude 1
 * @param float $lat2 Latitude 2
 * @param float $lon2 Longitude 2
 * @return float Distance in meters
 */
function attendance_plus_calculate_distance($lat1, $lon1, $lat2, $lon2) {
    $earthradius = 6371000; // Earth radius in meters
    
    $dlat = deg2rad($lat2 - $lat1);
    $dlon = deg2rad($lon2 - $lon1);
    
    $a = sin($dlat / 2) * sin($dlat / 2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dlon / 2) * sin($dlon / 2);
    
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    
    return $earthradius * $c;
}

/**
 * Verify geolocation is within allowed radius
 *
 * @param int $sessionid Session ID
 * @param float $lat User latitude
 * @param float $lon User longitude
 * @return array Result with distance and validity
 */
function attendance_plus_verify_geolocation($sessionid, $lat, $lon) {
    global $DB;

    $session = $DB->get_record('attendance_plus_sessions', ['id' => $sessionid], '*', MUST_EXIST);
    
    if (!$session->geoenabled) {
        return ['valid' => false, 'message' => 'Geolocation not enabled'];
    }
    
    $distance = attendance_plus_calculate_distance(
        $session->locationlat,
        $session->locationlon,
        $lat,
        $lon
    );
    
    $valid = $distance <= $session->locationradius;
    
    return [
        'valid' => $valid,
        'distance' => round($distance, 2),
        'allowed' => $session->locationradius,
        'message' => $valid ? 'Location verified' : 'Outside allowed range',
    ];
}

/**
 * Check if attendance record should be flagged as suspicious
 *
 * @param int $sessionid Session ID
 * @param int $userid User ID
 * @param array $data Attendance data (IP, geo, etc.)
 * @return array Flag status and reason
 */
function attendance_plus_check_suspicious($sessionid, $userid, $data) {
    global $DB;

    $flags = [];
    
    // Check for duplicate IP within short time
    if (!empty($data['ipaddress'])) {
        $sql = "SELECT COUNT(*) as cnt
                  FROM {attendance_plus_records}
                 WHERE sessionid = :sessionid
                   AND ipaddress = :ip
                   AND userid != :userid
                   AND timetaken > :timethreshold";
        
        $params = [
            'sessionid' => $sessionid,
            'ip' => $data['ipaddress'],
            'userid' => $userid,
            'timethreshold' => time() - 60, // Last minute
        ];
        
        $result = $DB->get_record_sql($sql, $params);
        if ($result && $result->cnt > 5) {
            $flags[] = 'Duplicate IP: ' . $data['ipaddress'] . ' used by multiple students';
        }
    }
    
    // Check for identical GPS coordinates
    if (!empty($data['geolat']) && !empty($data['geolon'])) {
        $sql = "SELECT COUNT(*) as cnt
                  FROM {attendance_plus_records}
                 WHERE sessionid = :sessionid
                   AND userid != :userid
                   AND ABS(geolat - :lat) < 0.00001
                   AND ABS(geolon - :lon) < 0.00001";
        
        $params = [
            'sessionid' => $sessionid,
            'userid' => $userid,
            'lat' => $data['geolat'],
            'lon' => $data['geolon'],
        ];
        
        $result = $DB->get_record_sql($sql, $params);
        if ($result && $result->cnt > 3) {
            $flags[] = 'Identical GPS coordinates with other students';
        }
    }
    
    // Check for mobile-only requirement
    $session = $DB->get_record('attendance_plus_sessions', ['id' => $sessionid]);
    if ($session && $session->mobileonly && !empty($data['useragent'])) {
        $ismobile = preg_match('/(android|iphone|ipad|mobile)/i', $data['useragent']);
        if (!$ismobile) {
            $flags[] = 'Desktop user agent detected (mobile required)';
        }
    }
    
    return [
        'flagged' => !empty($flags),
        'reasons' => $flags,
    ];
}

/**
 * Log attendance action for audit trail
 *
 * @param int $attendanceid Attendance ID
 * @param int $sessionid Session ID (optional)
 * @param string $action Action type
 * @param int $targetid Target record ID (optional)
 * @param string $targettype Target type (optional)
 * @param array $details Additional details
 * @return int Log ID
 */
function attendance_plus_log_action($attendanceid, $sessionid, $action, $targetid = null, $targettype = null, $details = []) {
    global $DB, $USER;

    $log = new stdClass();
    $log->attendanceid = $attendanceid;
    $log->sessionid = $sessionid;
    $log->userid = $USER->id;
    $log->action = $action;
    $log->targetid = $targetid;
    $log->targettype = $targettype;
    $log->details = json_encode($details);
    $log->ipaddress = getremoteaddr();
    $log->timecreated = time();
    
    return $DB->insert_record('attendance_plus_logs', $log);
}

/**
 * Get enrolled students for an attendance activity
 *
 * @param int $attendanceid Attendance ID
 * @param int $cmid Course module ID
 * @return array Array of user objects
 */
function attendance_plus_get_enrolled_students($attendanceid, $cmid) {
    global $DB;

    $attendance = $DB->get_record('attendance_plus', ['id' => $attendanceid], '*', MUST_EXIST);
    $context = context_module::instance($cmid);
    
    // Get enrolled users with student capability
    $enrolledusers = get_enrolled_users($context, 'mod/attendance_plus:markownattendance', 0, 'u.*', 'u.lastname, u.firstname');
    
    return $enrolledusers;
}

/**
 * Get attendance statistics for a user
 *
 * @param int $attendanceid Attendance ID
 * @param int $userid User ID
 * @return array Statistics
 */
function attendance_plus_get_user_statistics($attendanceid, $userid) {
    global $DB;

    // Total sessions
    $totalsessions = $DB->count_records('attendance_plus_sessions', ['attendanceid' => $attendanceid]);
    
    // Get status counts
    $sql = "SELECT st.shortname, COUNT(*) as count
              FROM {attendance_plus_records} r
              JOIN {attendance_plus_sessions} s ON s.id = r.sessionid
              JOIN {attendance_plus_statuses} st ON st.id = r.statusid
             WHERE s.attendanceid = :attendanceid
               AND r.userid = :userid
          GROUP BY st.shortname";
    
    $params = ['attendanceid' => $attendanceid, 'userid' => $userid];
    $statuses = $DB->get_records_sql($sql, $params);
    
    $stats = [
        'total' => $totalsessions,
        'present' => 0,
        'late' => 0,
        'excused' => 0,
        'absent' => 0,
        'unmarked' => $totalsessions,
    ];
    
    foreach ($statuses as $status) {
        $key = strtolower($status->shortname);
        if ($key === 'p') {
            $stats['present'] = $status->count;
        } else if ($key === 'l') {
            $stats['late'] = $status->count;
        } else if ($key === 'e') {
            $stats['excused'] = $status->count;
        } else if ($key === 'a') {
            $stats['absent'] = $status->count;
        }
        $stats['unmarked'] -= $status->count;
    }
    
    // Calculate percentage
    $attended = $stats['present'] + $stats['late'] + $stats['excused'];
    $stats['percentage'] = $totalsessions > 0 ? round(($attended / $totalsessions) * 100, 2) : 0;
    
    return $stats;
}

/**
 * Generate secret key for session
 *
 * @param int $length Key length
 * @return string Secret key
 */
function attendance_plus_generate_secret_key($length = 8) {
    $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // Exclude similar characters
    $key = '';
    $max = strlen($characters) - 1;
    
    for ($i = 0; $i < $length; $i++) {
        $key .= $characters[random_int(0, $max)];
    }
    
    return $key;
}

/**
 * Check if session is open for self-service attendance
 *
 * @param stdClass $session Session object
 * @return array Status and message
 */
function attendance_plus_is_session_open($session) {
    $now = time();
    
    if (!$session->allowself) {
        return ['open' => false, 'message' => 'Self-service not allowed'];
    }
    
    // Check window start
    if ($session->windowstart && $now < $session->windowstart) {
        return ['open' => false, 'message' => 'Window not open yet'];
    }
    
    // Check window end
    if ($session->windowend && $now > $session->windowend) {
        return ['open' => false, 'message' => 'Window closed'];
    }
    
    return ['open' => true, 'message' => 'Window open'];
}

/**
 * Export attendance data to CSV
 *
 * @param int $attendanceid Attendance ID
 * @param int $userid User ID (optional, for single user)
 * @return string CSV content
 */
function attendance_plus_export_csv($attendanceid, $userid = null) {
    global $DB;

    $attendance = $DB->get_record('attendance_plus', ['id' => $attendanceid], '*', MUST_EXIST);
    
    // Build query
    $sql = "SELECT r.id, u.firstname, u.lastname, u.email,
                   s.sessdate, st.shortname, st.description, st.points,
                   r.timetaken, r.source, r.note
              FROM {attendance_plus_records} r
              JOIN {attendance_plus_sessions} s ON s.id = r.sessionid
              JOIN {user} u ON u.id = r.userid
              JOIN {attendance_plus_statuses} st ON st.id = r.statusid
             WHERE s.attendanceid = :attendanceid";
    
    $params = ['attendanceid' => $attendanceid];
    
    if ($userid) {
        $sql .= " AND r.userid = :userid";
        $params['userid'] = $userid;
    }
    
    $sql .= " ORDER BY u.lastname, u.firstname, s.sessdate";
    
    $records = $DB->get_records_sql($sql, $params);
    
    // Generate CSV
    $csv = "First Name,Last Name,Email,Session Date,Status,Points,Time Taken,Source,Note\n";
    
    foreach ($records as $record) {
        $csv .= sprintf(
            '"%s","%s","%s","%s","%s",%d,"%s","%s","%s"' . "\n",
            $record->firstname,
            $record->lastname,
            $record->email,
            userdate($record->sessdate, '%Y-%m-%d %H:%M'),
            $record->description,
            $record->points,
            userdate($record->timetaken, '%Y-%m-%d %H:%M:%S'),
            $record->source,
            str_replace('"', '""', $record->note ?? '')
        );
    }
    
    return $csv;
}

/**
 * Get course attendance summary
 *
 * @param int $attendanceid Attendance ID
 * @return array Summary data
 */
function attendance_plus_get_course_summary($attendanceid) {
    global $DB;

    $attendance = $DB->get_record('attendance_plus', ['id' => $attendanceid], '*', MUST_EXIST);
    $cm = get_coursemodule_from_instance('attendance_plus', $attendanceid);
    $context = context_module::instance($cm->id);
    
    // Get all enrolled students
    $students = get_enrolled_users($context, 'mod/attendance_plus:markownattendance');
    
    $summary = [
        'totalstudents' => count($students),
        'totalsessions' => $DB->count_records('attendance_plus_sessions', ['attendanceid' => $attendanceid]),
        'students' => [],
        'averageattendance' => 0,
    ];
    
    $totalpercentage = 0;
    
    foreach ($students as $student) {
        $stats = attendance_plus_get_user_statistics($attendanceid, $student->id);
        $summary['students'][] = [
            'userid' => $student->id,
            'fullname' => fullname($student),
            'email' => $student->email,
            'percentage' => $stats['percentage'],
            'present' => $stats['present'],
            'late' => $stats['late'],
            'absent' => $stats['absent'],
        ];
        $totalpercentage += $stats['percentage'];
    }
    
    if ($summary['totalstudents'] > 0) {
        $summary['averageattendance'] = round($totalpercentage / $summary['totalstudents'], 2);
    }
    
    // Sort by percentage descending
    usort($summary['students'], function($a, $b) {
        return $b['percentage'] <=> $a['percentage'];
    });
    
    return $summary;
}
