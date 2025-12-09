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
 * Web service definitions for Attendance Plus
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Your Name <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [

    // Create a new session.
    'mod_attendance_plus_create_session' => [
        'classname'   => 'mod_attendance_plus\external\create_session',
        'methodname'  => 'execute',
        'description' => 'Create a new attendance session',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:managesessions',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Get sessions list.
    'mod_attendance_plus_get_sessions' => [
        'classname'   => 'mod_attendance_plus\external\get_sessions',
        'methodname'  => 'execute',
        'description' => 'Get list of attendance sessions',
        'type'        => 'read',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:view',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Get single session details.
    'mod_attendance_plus_get_session' => [
        'classname'   => 'mod_attendance_plus\external\get_session',
        'methodname'  => 'execute',
        'description' => 'Get details of a specific session',
        'type'        => 'read',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:view',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Update session.
    'mod_attendance_plus_update_session' => [
        'classname'   => 'mod_attendance_plus\external\update_session',
        'methodname'  => 'execute',
        'description' => 'Update an existing session',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:managesessions',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Delete session.
    'mod_attendance_plus_delete_session' => [
        'classname'   => 'mod_attendance_plus\external\delete_session',
        'methodname'  => 'execute',
        'description' => 'Delete a session',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:managesessions',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Take attendance (manual).
    'mod_attendance_plus_take_attendance' => [
        'classname'   => 'mod_attendance_plus\external\take_attendance',
        'methodname'  => 'execute',
        'description' => 'Record attendance for students',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:take',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Mark own attendance (self-service).
    'mod_attendance_plus_mark_own_attendance' => [
        'classname'   => 'mod_attendance_plus\external\mark_own_attendance',
        'methodname'  => 'execute',
        'description' => 'Mark own attendance (self-service)',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:markownattendance',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Get attendance records.
    'mod_attendance_plus_get_attendance' => [
        'classname'   => 'mod_attendance_plus\external\get_attendance',
        'methodname'  => 'execute',
        'description' => 'Get attendance records for a session',
        'type'        => 'read',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:viewreports',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Get student report.
    'mod_attendance_plus_get_student_report' => [
        'classname'   => 'mod_attendance_plus\external\get_student_report',
        'methodname'  => 'execute',
        'description' => 'Get attendance report for a student',
        'type'        => 'read',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:viewreports',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Get course report.
    'mod_attendance_plus_get_course_report' => [
        'classname'   => 'mod_attendance_plus\external\get_course_report',
        'methodname'  => 'execute',
        'description' => 'Get attendance report for entire course',
        'type'        => 'read',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:viewreports',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Export report.
    'mod_attendance_plus_export_report' => [
        'classname'   => 'mod_attendance_plus\external\export_report',
        'methodname'  => 'execute',
        'description' => 'Export attendance report (CSV/Excel/PDF)',
        'type'        => 'read',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:export',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Get statuses.
    'mod_attendance_plus_get_statuses' => [
        'classname'   => 'mod_attendance_plus\external\get_statuses',
        'methodname'  => 'execute',
        'description' => 'Get attendance statuses',
        'type'        => 'read',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:view',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Create status.
    'mod_attendance_plus_create_status' => [
        'classname'   => 'mod_attendance_plus\external\create_status',
        'methodname'  => 'execute',
        'description' => 'Create a new attendance status',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:managestatuses',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Update status.
    'mod_attendance_plus_update_status' => [
        'classname'   => 'mod_attendance_plus\external\update_status',
        'methodname'  => 'execute',
        'description' => 'Update an existing status',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:managestatuses',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Delete status.
    'mod_attendance_plus_delete_status' => [
        'classname'   => 'mod_attendance_plus\external\delete_status',
        'methodname'  => 'execute',
        'description' => 'Delete a status',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:managestatuses',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Generate QR code.
    'mod_attendance_plus_generate_qr' => [
        'classname'   => 'mod_attendance_plus\external\generate_qr',
        'methodname'  => 'execute',
        'description' => 'Generate QR code for session',
        'type'        => 'read',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:take',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Verify QR code.
    'mod_attendance_plus_verify_qr' => [
        'classname'   => 'mod_attendance_plus\external\verify_qr',
        'methodname'  => 'execute',
        'description' => 'Verify scanned QR code',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:markownattendance',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Verify geolocation.
    'mod_attendance_plus_verify_geolocation' => [
        'classname'   => 'mod_attendance_plus\external\verify_geolocation',
        'methodname'  => 'execute',
        'description' => 'Verify student geolocation',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:markownattendance',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Get flagged records.
    'mod_attendance_plus_get_flagged' => [
        'classname'   => 'mod_attendance_plus\external\get_flagged',
        'methodname'  => 'execute',
        'description' => 'Get flagged attendance records',
        'type'        => 'read',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:reviewflagged',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Review flagged record.
    'mod_attendance_plus_review_flagged' => [
        'classname'   => 'mod_attendance_plus\external\review_flagged',
        'methodname'  => 'execute',
        'description' => 'Review and approve/reject flagged record',
        'type'        => 'write',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:reviewflagged',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

    // Get audit logs.
    'mod_attendance_plus_get_logs' => [
        'classname'   => 'mod_attendance_plus\external\get_logs',
        'methodname'  => 'execute',
        'description' => 'Get audit logs',
        'type'        => 'read',
        'ajax'        => true,
        'capabilities'=> 'mod/attendance_plus:viewlogs',
        'services'    => [MOODLE_OFFICIAL_MOBILE_SERVICE],
    ],

];

// Define external services.
$services = [
    'Attendance Plus API' => [
        'functions' => [
            'mod_attendance_plus_create_session',
            'mod_attendance_plus_get_sessions',
            'mod_attendance_plus_get_session',
            'mod_attendance_plus_update_session',
            'mod_attendance_plus_delete_session',
            'mod_attendance_plus_take_attendance',
            'mod_attendance_plus_mark_own_attendance',
            'mod_attendance_plus_get_attendance',
            'mod_attendance_plus_get_student_report',
            'mod_attendance_plus_get_course_report',
            'mod_attendance_plus_export_report',
            'mod_attendance_plus_get_statuses',
            'mod_attendance_plus_create_status',
            'mod_attendance_plus_update_status',
            'mod_attendance_plus_delete_status',
            'mod_attendance_plus_generate_qr',
            'mod_attendance_plus_verify_qr',
            'mod_attendance_plus_verify_geolocation',
            'mod_attendance_plus_get_flagged',
            'mod_attendance_plus_review_flagged',
            'mod_attendance_plus_get_logs',
        ],
        'restrictedusers' => 0,
        'enabled' => 1,
        'shortname' => 'attendance_plus_api',
        'downloadfiles' => 1,
        'uploadfiles' => 0,
    ],
];
