<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Scheduled task to refresh QR codes
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Abdullah Alatabee
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_attendance_plus\task;

defined('MOODLE_INTERNAL') || die();

/**
 * Refresh QR codes task
 */
class refresh_qr_codes extends \core\task\scheduled_task {
    
    /**
     * Get task name
     *
     * @return string
     */
    public function get_name() {
        return get_string('taskrefreshqr', 'mod_attendance_plus');
    }
    
    /**
     * Execute task
     */
    public function execute() {
        global $DB;
        
        mtrace('Starting QR code refresh task...');
        
        // Get all active sessions with QR enabled.
        $now = time();
        $sql = "SELECT s.*
                  FROM {attendance_plus_sessions} s
                 WHERE s.qrenabled = 1
                   AND s.sessdate <= :now
                   AND (s.sessdate + s.duration) >= :now2";
        
        $sessions = $DB->get_records_sql($sql, ['now' => $now, 'now2' => $now]);
        
        $refreshed = 0;
        foreach ($sessions as $session) {
            // Check if QR needs refresh.
            $elapsed = $now - $session->qrlastrefresh;
            if ($elapsed >= $session->qrttl) {
                // Generate new QR secret.
                $session->qrsecret = hash('sha256', random_bytes(32));
                $session->qrlastrefresh = $now;
                $DB->update_record('attendance_plus_sessions', $session);
                $refreshed++;
            }
        }
        
        mtrace("Refreshed $refreshed QR codes");
        mtrace('QR code refresh task completed');
    }
}
