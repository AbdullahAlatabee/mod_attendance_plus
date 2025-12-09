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
 * Privacy Subsystem implementation for mod_attendance_plus.
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Your Name <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_attendance_plus\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\helper;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

defined('MOODLE_INTERNAL') || die();

/**
 * Privacy Subsystem for mod_attendance_plus implementing metadata and plugin providers.
 */
class provider implements
        \core_privacy\local\metadata\provider,
        \core_privacy\local\request\plugin\provider,
        \core_privacy\local\request\core_userlist_provider {

    /**
     * Returns meta data about this system.
     *
     * @param collection $collection The initialised collection to add items to.
     * @return collection A listing of user data stored through this system.
     */
    public static function get_metadata(collection $collection): collection {
        
        // Attendance records table.
        $collection->add_database_table(
            'attendance_plus_records',
            [
                'userid' => 'privacy:metadata:attendance_plus_records:userid',
                'sessionid' => 'privacy:metadata:attendance_plus_records:sessionid',
                'statusid' => 'privacy:metadata:attendance_plus_records:statusid',
                'timetaken' => 'privacy:metadata:attendance_plus_records:timetaken',
                'ipaddress' => 'privacy:metadata:attendance_plus_records:ipaddress',
                'useragent' => 'privacy:metadata:attendance_plus_records:useragent',
                'geolat' => 'privacy:metadata:attendance_plus_records:geolat',
                'geolon' => 'privacy:metadata:attendance_plus_records:geolon',
                'source' => 'privacy:metadata:attendance_plus_records:source',
                'note' => 'privacy:metadata:attendance_plus_records:note',
            ],
            'privacy:metadata:attendance_plus_records'
        );

        // Audit logs table.
        $collection->add_database_table(
            'attendance_plus_logs',
            [
                'userid' => 'privacy:metadata:attendance_plus_logs:userid',
                'action' => 'privacy:metadata:attendance_plus_logs:action',
                'details' => 'privacy:metadata:attendance_plus_logs:details',
                'ipaddress' => 'privacy:metadata:attendance_plus_logs:ipaddress',
                'timecreated' => 'privacy:metadata:attendance_plus_logs:timecreated',
            ],
            'privacy:metadata:attendance_plus_logs'
        );

        return $collection;
    }

    /**
     * Get the list of contexts that contain user information for the specified user.
     *
     * @param int $userid The user to search.
     * @return contextlist The contextlist containing the list of contexts used in this plugin.
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();

        // Contexts from attendance records.
        $sql = "SELECT c.id
                  FROM {context} c
                  JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modname
                  JOIN {attendance_plus} a ON a.id = cm.instance
                  JOIN {attendance_plus_sessions} s ON s.attendanceid = a.id
                  JOIN {attendance_plus_records} r ON r.sessionid = s.id
                 WHERE r.userid = :userid";

        $params = [
            'contextlevel' => CONTEXT_MODULE,
            'modname' => 'attendance_plus',
            'userid' => $userid,
        ];

        $contextlist->add_from_sql($sql, $params);

        // Contexts from audit logs.
        $sql = "SELECT c.id
                  FROM {context} c
                  JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :contextlevel
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modname
                  JOIN {attendance_plus} a ON a.id = cm.instance
                  JOIN {attendance_plus_logs} l ON l.attendanceid = a.id
                 WHERE l.userid = :userid";

        $contextlist->add_from_sql($sql, $params);

        return $contextlist;
    }

    /**
     * Get the list of users who have data within a context.
     *
     * @param userlist $userlist The userlist containing the list of users who have data in this context/plugin combination.
     */
    public static function get_users_in_context(userlist $userlist) {
        $context = $userlist->get_context();

        if (!$context instanceof \context_module) {
            return;
        }

        // Users from attendance records.
        $sql = "SELECT r.userid
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modname
                  JOIN {attendance_plus} a ON a.id = cm.instance
                  JOIN {attendance_plus_sessions} s ON s.attendanceid = a.id
                  JOIN {attendance_plus_records} r ON r.sessionid = s.id
                 WHERE cm.id = :cmid";

        $params = [
            'modname' => 'attendance_plus',
            'cmid' => $context->instanceid,
        ];

        $userlist->add_from_sql('userid', $sql, $params);

        // Users from audit logs.
        $sql = "SELECT l.userid
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module AND m.name = :modname
                  JOIN {attendance_plus} a ON a.id = cm.instance
                  JOIN {attendance_plus_logs} l ON l.attendanceid = a.id
                 WHERE cm.id = :cmid";

        $userlist->add_from_sql('userid', $sql, $params);
    }

    /**
     * Export all user data for the specified user, in the specified contexts.
     *
     * @param approved_contextlist $contextlist The approved contexts to export information for.
     */
    public static function export_user_data(approved_contextlist $contextlist) {
        global $DB;

        if (empty($contextlist->count())) {
            return;
        }

        $user = $contextlist->get_user();

        list($contextsql, $contextparams) = $DB->get_in_or_equal($contextlist->get_contextids(), SQL_PARAMS_NAMED);

        // Export attendance records.
        $sql = "SELECT cm.id AS cmid,
                       r.id, r.sessionid, r.statusid, r.timetaken,
                       r.ipaddress, r.useragent, r.geolat, r.geolon,
                       r.source, r.note, r.flagged, r.flagreason,
                       s.sessdate, s.duration,
                       st.shortname, st.description, st.points
                  FROM {context} c
                  JOIN {course_modules} cm ON cm.id = c.instanceid
                  JOIN {attendance_plus} a ON a.id = cm.instance
                  JOIN {attendance_plus_sessions} s ON s.attendanceid = a.id
                  JOIN {attendance_plus_records} r ON r.sessionid = s.id
                  JOIN {attendance_plus_statuses} st ON st.id = r.statusid
                 WHERE c.id {$contextsql}
                   AND r.userid = :userid
              ORDER BY s.sessdate DESC";

        $params = ['userid' => $user->id] + $contextparams;
        $records = $DB->get_recordset_sql($sql, $params);

        foreach ($records as $record) {
            $context = \context_module::instance($record->cmid);
            
            $data = (object) [
                'session_date' => \core_privacy\local\request\transform::datetime($record->sessdate),
                'status' => $record->description,
                'points' => $record->points,
                'time_taken' => \core_privacy\local\request\transform::datetime($record->timetaken),
                'source' => $record->source,
                'ip_address' => $record->ipaddress,
                'user_agent' => $record->useragent,
                'latitude' => $record->geolat,
                'longitude' => $record->geolon,
                'note' => $record->note,
                'flagged' => $record->flagged ? get_string('yes') : get_string('no'),
                'flag_reason' => $record->flagreason,
            ];

            writer::with_context($context)->export_data(
                [get_string('attendance', 'mod_attendance_plus'), $record->sessionid],
                $data
            );
        }
        $records->close();

        // Export audit logs.
        $sql = "SELECT cm.id AS cmid,
                       l.id, l.action, l.details, l.ipaddress, l.timecreated
                  FROM {context} c
                  JOIN {course_modules} cm ON cm.id = c.instanceid
                  JOIN {attendance_plus} a ON a.id = cm.instance
                  JOIN {attendance_plus_logs} l ON l.attendanceid = a.id
                 WHERE c.id {$contextsql}
                   AND l.userid = :userid
              ORDER BY l.timecreated DESC";

        $logs = $DB->get_recordset_sql($sql, $params);

        foreach ($logs as $log) {
            $context = \context_module::instance($log->cmid);
            
            $data = (object) [
                'action' => $log->action,
                'details' => $log->details,
                'ip_address' => $log->ipaddress,
                'time' => \core_privacy\local\request\transform::datetime($log->timecreated),
            ];

            writer::with_context($context)->export_data(
                [get_string('logs', 'mod_attendance_plus'), $log->id],
                $data
            );
        }
        $logs->close();
    }

    /**
     * Delete all data for all users in the specified context.
     *
     * @param \context $context The specific context to delete data for.
     */
    public static function delete_data_for_all_users_in_context(\context $context) {
        global $DB;

        if (!$context instanceof \context_module) {
            return;
        }

        $cm = get_coursemodule_from_id('attendance_plus', $context->instanceid);
        if (!$cm) {
            return;
        }

        $attendance = $DB->get_record('attendance_plus', ['id' => $cm->instance]);
        if (!$attendance) {
            return;
        }

        // Delete all attendance records.
        $sessions = $DB->get_records('attendance_plus_sessions', ['attendanceid' => $attendance->id], '', 'id');
        if ($sessions) {
            $sessionids = array_keys($sessions);
            list($insql, $params) = $DB->get_in_or_equal($sessionids);
            $DB->delete_records_select('attendance_plus_records', "sessionid $insql", $params);
        }

        // Delete all logs.
        $DB->delete_records('attendance_plus_logs', ['attendanceid' => $attendance->id]);
    }

    /**
     * Delete all user data for the specified user, in the specified contexts.
     *
     * @param approved_contextlist $contextlist The approved contexts and user information to delete information for.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist) {
        global $DB;

        if (empty($contextlist->count())) {
            return;
        }

        $userid = $contextlist->get_user()->id;

        foreach ($contextlist->get_contexts() as $context) {
            if (!$context instanceof \context_module) {
                continue;
            }

            $cm = get_coursemodule_from_id('attendance_plus', $context->instanceid);
            if (!$cm) {
                continue;
            }

            $attendance = $DB->get_record('attendance_plus', ['id' => $cm->instance]);
            if (!$attendance) {
                continue;
            }

            // Delete user's attendance records.
            $sessions = $DB->get_records('attendance_plus_sessions', ['attendanceid' => $attendance->id], '', 'id');
            if ($sessions) {
                $sessionids = array_keys($sessions);
                list($insql, $params) = $DB->get_in_or_equal($sessionids);
                $params[] = $userid;
                $DB->delete_records_select('attendance_plus_records', "sessionid $insql AND userid = ?", $params);
            }

            // Delete user's logs.
            $DB->delete_records('attendance_plus_logs', ['attendanceid' => $attendance->id, 'userid' => $userid]);
        }
    }

    /**
     * Delete multiple users within a single context.
     *
     * @param approved_userlist $userlist The approved context and user information to delete information for.
     */
    public static function delete_data_for_users(approved_userlist $userlist) {
        global $DB;

        $context = $userlist->get_context();

        if (!$context instanceof \context_module) {
            return;
        }

        $cm = get_coursemodule_from_id('attendance_plus', $context->instanceid);
        if (!$cm) {
            return;
        }

        $attendance = $DB->get_record('attendance_plus', ['id' => $cm->instance]);
        if (!$attendance) {
            return;
        }

        $userids = $userlist->get_userids();
        list($usersql, $userparams) = $DB->get_in_or_equal($userids, SQL_PARAMS_NAMED);

        // Delete attendance records.
        $sessions = $DB->get_records('attendance_plus_sessions', ['attendanceid' => $attendance->id], '', 'id');
        if ($sessions) {
            $sessionids = array_keys($sessions);
            list($sessionsql, $sessionparams) = $DB->get_in_or_equal($sessionids, SQL_PARAMS_NAMED);
            
            $params = $userparams + $sessionparams;
            $DB->delete_records_select('attendance_plus_records', "sessionid $sessionsql AND userid $usersql", $params);
        }

        // Delete logs.
        $params = ['attendanceid' => $attendance->id] + $userparams;
        $DB->delete_records_select('attendance_plus_logs', "attendanceid = :attendanceid AND userid $usersql", $params);
    }
}
