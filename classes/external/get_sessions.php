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
 * External API for getting sessions
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Your Name <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_attendance_plus\external;

use external_api;
use external_function_parameters;
use external_value;
use external_single_structure;
use external_multiple_structure;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/externallib.php');

/**
 * External function for getting attendance sessions
 */
class get_sessions extends external_api {

    /**
     * Returns description of method parameters
     *
     * @return external_function_parameters
     */
    public static function execute_parameters() {
        return new external_function_parameters([
            'attendanceid' => new external_value(PARAM_INT, 'Attendance activity ID'),
            'from' => new external_value(PARAM_INT, 'Start date (Unix timestamp)', VALUE_DEFAULT, 0),
            'to' => new external_value(PARAM_INT, 'End date (Unix timestamp)', VALUE_DEFAULT, 0),
        ]);
    }

    /**
     * Get sessions
     *
     * @param int $attendanceid Attendance ID
     * @param int $from Start date
     * @param int $to End date
     * @return array Sessions data
     */
    public static function execute($attendanceid, $from = 0, $to = 0) {
        global $DB;

        // Validate parameters.
        $params = self::validate_parameters(self::execute_parameters(), [
            'attendanceid' => $attendanceid,
            'from' => $from,
            'to' => $to,
        ]);

        // Get attendance record.
        $attendance = $DB->get_record('attendance_plus', ['id' => $params['attendanceid']], '*', MUST_EXIST);
        
        // Get course module.
        $cm = get_coursemodule_from_instance('attendance_plus', $attendance->id, $attendance->course, false, MUST_EXIST);
        
        // Validate context.
        $context = \context_module::instance($cm->id);
        self::validate_context($context);

        // Check capability.
        require_capability('mod/attendance_plus:view', $context);

        // Build query.
        $sql = "SELECT * FROM {attendance_plus_sessions}
                 WHERE attendanceid = :attendanceid";
        
        $sqlparams = ['attendanceid' => $params['attendanceid']];

        if ($params['from'] > 0) {
            $sql .= " AND sessdate >= :from";
            $sqlparams['from'] = $params['from'];
        }

        if ($params['to'] > 0) {
            $sql .= " AND sessdate <= :to";
            $sqlparams['to'] = $params['to'];
        }

        $sql .= " ORDER BY sessdate ASC";

        $sessions = $DB->get_records_sql($sql, $sqlparams);

        $result = [];
        foreach ($sessions as $session) {
            $result[] = [
                'id' => $session->id,
                'attendanceid' => $session->attendanceid,
                'sessdate' => $session->sessdate,
                'duration' => $session->duration,
                'sessiontype' => $session->sessiontype,
                'description' => $session->description ?? '',
                'allowself' => (bool)$session->allowself,
                'qrenabled' => (bool)$session->qrenabled,
                'qrttl' => $session->qrttl,
                'secretkeyenabled' => (bool)$session->secretkeyenabled,
                'geoenabled' => (bool)$session->geoenabled,
                'locationlat' => $session->locationlat ?? 0,
                'locationlon' => $session->locationlon ?? 0,
                'locationradius' => $session->locationradius,
                'mobileonly' => (bool)$session->mobileonly,
                'windowstart' => $session->windowstart ?? 0,
                'windowend' => $session->windowend ?? 0,
                'timecreated' => $session->timecreated,
                'timemodified' => $session->timemodified,
            ];
        }

        return [
            'sessions' => $result,
            'total' => count($result),
        ];
    }

    /**
     * Returns description of method result value
     *
     * @return external_single_structure
     */
    public static function execute_returns() {
        return new external_single_structure([
            'sessions' => new external_multiple_structure(
                new external_single_structure([
                    'id' => new external_value(PARAM_INT, 'Session ID'),
                    'attendanceid' => new external_value(PARAM_INT, 'Attendance ID'),
                    'sessdate' => new external_value(PARAM_INT, 'Session date (Unix timestamp)'),
                    'duration' => new external_value(PARAM_INT, 'Duration in seconds'),
                    'sessiontype' => new external_value(PARAM_TEXT, 'Session type'),
                    'description' => new external_value(PARAM_RAW, 'Description'),
                    'allowself' => new external_value(PARAM_BOOL, 'Allow self-service'),
                    'qrenabled' => new external_value(PARAM_BOOL, 'QR code enabled'),
                    'qrttl' => new external_value(PARAM_INT, 'QR TTL in seconds'),
                    'secretkeyenabled' => new external_value(PARAM_BOOL, 'Secret key enabled'),
                    'geoenabled' => new external_value(PARAM_BOOL, 'Geolocation enabled'),
                    'locationlat' => new external_value(PARAM_FLOAT, 'Latitude'),
                    'locationlon' => new external_value(PARAM_FLOAT, 'Longitude'),
                    'locationradius' => new external_value(PARAM_INT, 'Radius in meters'),
                    'mobileonly' => new external_value(PARAM_BOOL, 'Mobile only'),
                    'windowstart' => new external_value(PARAM_INT, 'Window start timestamp'),
                    'windowend' => new external_value(PARAM_INT, 'Window end timestamp'),
                    'timecreated' => new external_value(PARAM_INT, 'Created timestamp'),
                    'timemodified' => new external_value(PARAM_INT, 'Modified timestamp'),
                ])
            ),
            'total' => new external_value(PARAM_INT, 'Total number of sessions'),
        ]);
    }
}
