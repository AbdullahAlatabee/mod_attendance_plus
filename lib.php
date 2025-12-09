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
 * Library of interface functions and constants for module attendance_plus
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Your Name <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Feature constants.
define('ATTENDANCE_PLUS_FEATURE_GROUPS', true);
define('ATTENDANCE_PLUS_FEATURE_GROUPINGS', true);
define('ATTENDANCE_PLUS_FEATURE_MOD_INTRO', true);
define('ATTENDANCE_PLUS_FEATURE_COMPLETION', true);
define('ATTENDANCE_PLUS_FEATURE_GRADE_HAS_GRADE', true);
define('ATTENDANCE_PLUS_FEATURE_BACKUP_MOODLE2', true);

// Session types.
define('ATTENDANCE_PLUS_SESSION_INPERSON', 'inperson');
define('ATTENDANCE_PLUS_SESSION_ONLINE', 'online');
define('ATTENDANCE_PLUS_SESSION_HYBRID', 'hybrid');

// Recording methods.
define('ATTENDANCE_PLUS_RECORDING_MANUAL', 'manual');
define('ATTENDANCE_PLUS_RECORDING_SELF', 'self');
define('ATTENDANCE_PLUS_RECORDING_MIXED', 'mixed');

// Attendance sources.
define('ATTENDANCE_PLUS_SOURCE_MANUAL', 'manual');
define('ATTENDANCE_PLUS_SOURCE_QR', 'qr');
define('ATTENDANCE_PLUS_SOURCE_KEY', 'key');
define('ATTENDANCE_PLUS_SOURCE_GEO', 'geo');
define('ATTENDANCE_PLUS_SOURCE_API', 'api');

/**
 * Returns the information on whether the module supports a feature
 *
 * @param string $feature FEATURE_xx constant for requested feature
 * @return mixed true if the feature is supported, null if unknown
 */
function attendance_plus_supports($feature) {
    switch($feature) {
        case FEATURE_GROUPS:
            return true;
        case FEATURE_GROUPINGS:
            return true;
        case FEATURE_MOD_INTRO:
            return true;
        case FEATURE_COMPLETION_TRACKS_VIEWS:
            return true;
        case FEATURE_COMPLETION_HAS_RULES:
            return true;
        case FEATURE_GRADE_HAS_GRADE:
            return true;
        case FEATURE_GRADE_OUTCOMES:
            return false;
        case FEATURE_BACKUP_MOODLE2:
            return true;
        case FEATURE_SHOW_DESCRIPTION:
            return true;
        case FEATURE_MOD_PURPOSE:
            return MOD_PURPOSE_ASSESSMENT;
        default:
            return null;
    }
}

/**
 * Saves a new instance of the attendance_plus into the database
 *
 * @param stdClass $attendance An object from the form in mod_form.php
 * @param mod_attendance_plus_mod_form $mform The form instance
 * @return int The id of the newly inserted attendance record
 */
function attendance_plus_add_instance(stdClass $attendance, mod_attendance_plus_mod_form $mform = null) {
    global $DB;

    $attendance->timecreated = time();
    $attendance->timemodified = time();

    // Store settings as JSON.
    if (isset($attendance->settings) && is_array($attendance->settings)) {
        $attendance->settings = json_encode($attendance->settings);
    }

    $attendance->id = $DB->insert_record('attendance_plus', $attendance);

    // Create default statuses.
    attendance_plus_create_default_statuses($attendance->id);

    // Create grade item.
    attendance_plus_grade_item_update($attendance);

    return $attendance->id;
}

/**
 * Updates an instance of the attendance_plus in the database
 *
 * @param stdClass $attendance An object from the form in mod_form.php
 * @param mod_attendance_plus_mod_form $mform The form instance
 * @return boolean Success/Fail
 */
function attendance_plus_update_instance(stdClass $attendance, mod_attendance_plus_mod_form $mform = null) {
    global $DB;

    $attendance->timemodified = time();
    $attendance->id = $attendance->instance;

    // Store settings as JSON.
    if (isset($attendance->settings) && is_array($attendance->settings)) {
        $attendance->settings = json_encode($attendance->settings);
    }

    $result = $DB->update_record('attendance_plus', $attendance);

    // Update grade item.
    attendance_plus_grade_item_update($attendance);

    return $result;
}

/**
 * Removes an instance of the attendance_plus from the database
 *
 * @param int $id Id of the module instance
 * @return boolean Success/Failure
 */
function attendance_plus_delete_instance($id) {
    global $DB;

    if (!$attendance = $DB->get_record('attendance_plus', ['id' => $id])) {
        return false;
    }

    // Delete all sessions.
    $sessions = $DB->get_records('attendance_plus_sessions', ['attendanceid' => $id]);
    foreach ($sessions as $session) {
        // Delete all records for this session.
        $DB->delete_records('attendance_plus_records', ['sessionid' => $session->id]);
    }
    $DB->delete_records('attendance_plus_sessions', ['attendanceid' => $id]);

    // Delete statuses.
    $DB->delete_records('attendance_plus_statuses', ['attendanceid' => $id]);

    // Delete logs.
    $DB->delete_records('attendance_plus_logs', ['attendanceid' => $id]);

    // Delete recurring templates.
    $DB->delete_records('attendance_plus_recurring', ['attendanceid' => $id]);

    // Delete grade item.
    attendance_plus_grade_item_delete($attendance);

    // Delete the instance.
    $DB->delete_records('attendance_plus', ['id' => $id]);

    return true;
}

/**
 * Returns a small object with summary information about what a
 * user has done with a given particular instance of this module
 *
 * @param stdClass $course The course record
 * @param stdClass $user The user record
 * @param cm_info|stdClass $mod The course module info object or record
 * @param stdClass $attendance The attendance instance record
 * @return stdClass|null
 */
function attendance_plus_user_outline($course, $user, $mod, $attendance) {
    global $DB;

    $sql = "SELECT COUNT(DISTINCT r.sessionid) as sessionsattended
              FROM {attendance_plus_records} r
              JOIN {attendance_plus_sessions} s ON s.id = r.sessionid
             WHERE s.attendanceid = :attendanceid
               AND r.userid = :userid";

    $params = ['attendanceid' => $attendance->id, 'userid' => $user->id];
    $info = $DB->get_record_sql($sql, $params);

    if ($info && $info->sessionsattended > 0) {
        $result = new stdClass();
        $result->info = get_string('sessionsattended', 'mod_attendance_plus', $info->sessionsattended);
        return $result;
    }

    return null;
}

/**
 * Prints a detailed representation of what a user has done with
 * a given particular instance of this module
 *
 * @param stdClass $course The course record
 * @param stdClass $user The user record
 * @param cm_info|stdClass $mod The course module info object or record
 * @param stdClass $attendance The attendance instance record
 * @return void
 */
function attendance_plus_user_complete($course, $user, $mod, $attendance) {
    global $DB, $OUTPUT;

    $sql = "SELECT COUNT(DISTINCT r.sessionid) as sessionsattended,
                   COUNT(DISTINCT s.id) as totalsessions
              FROM {attendance_plus_sessions} s
         LEFT JOIN {attendance_plus_records} r ON r.sessionid = s.id AND r.userid = :userid
             WHERE s.attendanceid = :attendanceid";

    $params = ['attendanceid' => $attendance->id, 'userid' => $user->id];
    $info = $DB->get_record_sql($sql, $params);

    if ($info) {
        $percentage = $info->totalsessions > 0 ? round(($info->sessionsattended / $info->totalsessions) * 100, 2) : 0;
        echo $OUTPUT->box_start('generalbox');
        echo get_string('sessionsattended', 'mod_attendance_plus', $info->sessionsattended);
        echo ' / ' . $info->totalsessions;
        echo ' (' . $percentage . '%)';
        echo $OUTPUT->box_end();
    }
}

/**
 * Given a course and a time, this module should find recent activity
 * that has occurred in attendance_plus activities and print it out.
 *
 * @param stdClass $course The course record
 * @param bool $viewfullnames Should we display full names
 * @param int $timestart Print activity since this timestamp
 * @return boolean True if anything was printed, otherwise false
 */
function attendance_plus_print_recent_activity($course, $viewfullnames, $timestart) {
    return false;
}

/**
 * Prepares the recent activity data
 *
 * @param array $activities sequentially indexed array of objects with added 'cmid' property
 * @param int $index the index in the $activities to use for the next record
 * @param int $timestart append activity since this time
 * @param int $courseid the id of the course we produce the report for
 * @param int $cmid course module id
 * @param int $userid check for a particular user's activity only, defaults to 0 (all users)
 * @param int $groupid check for a particular group's activity only, defaults to 0 (all groups)
 * @return void adds items into $activities and increases $index
 */
function attendance_plus_get_recent_mod_activity(&$activities, &$index, $timestart, $courseid, $cmid, $userid=0, $groupid=0) {
}

/**
 * Prints single activity item prepared by {@link attendance_plus_get_recent_mod_activity()}
 *
 * @param stdClass $activity activity record with added 'cmid' property
 * @param int $courseid the id of the course we produce the report for
 * @param bool $detail print detailed report
 * @param array $modnames as returned by {@link get_module_types_names()}
 * @param bool $viewfullnames display users' full names
 * @return void
 */
function attendance_plus_print_recent_mod_activity($activity, $courseid, $detail, $modnames, $viewfullnames) {
}

/**
 * Returns all other caps used in the module
 *
 * @return array
 */
function attendance_plus_get_extra_capabilities() {
    return ['moodle/site:accessallgroups'];
}

/**
 * Create grade item for given attendance
 *
 * @param stdClass $attendance object with extra cmidnumber
 * @param mixed $grades optional array/object of grade(s); 'reset' means reset grades in gradebook
 * @return int 0 if ok, error code otherwise
 */
function attendance_plus_grade_item_update($attendance, $grades=null) {
    global $CFG;
    require_once($CFG->libdir . '/gradelib.php');

    $item = [];
    $item['itemname'] = clean_param($attendance->name, PARAM_NOTAGS);
    $item['gradetype'] = GRADE_TYPE_VALUE;
    $item['grademax'] = $attendance->grade;
    $item['grademin'] = 0;

    if ($grades === 'reset') {
        $item['reset'] = true;
        $grades = null;
    }

    return grade_update('mod/attendance_plus', $attendance->course, 'mod', 'attendance_plus',
                        $attendance->id, 0, $grades, $item);
}

/**
 * Delete grade item for given attendance
 *
 * @param stdClass $attendance object
 * @return int Returns GRADE_UPDATE_OK, GRADE_UPDATE_FAILED, GRADE_UPDATE_MULTIPLE or GRADE_UPDATE_ITEM_LOCKED
 */
function attendance_plus_grade_item_delete($attendance) {
    global $CFG;
    require_once($CFG->libdir . '/gradelib.php');

    return grade_update('mod/attendance_plus', $attendance->course, 'mod', 'attendance_plus',
                        $attendance->id, 0, null, ['deleted' => 1]);
}

/**
 * Update grades in gradebook
 *
 * @param stdClass $attendance instance object with extra cmidnumber and modname property
 * @param int $userid update grade of specific user only, 0 means all participants
 * @param bool $nullifnone If true and the user has no grade then a grade item with rawgrade == null will be inserted
 * @return void
 */
function attendance_plus_update_grades($attendance, $userid=0, $nullifnone=true) {
    global $CFG, $DB;
    require_once($CFG->libdir . '/gradelib.php');

    if ($attendance->grade == 0) {
        attendance_plus_grade_item_update($attendance);
    } else {
        $grades = attendance_plus_get_user_grades($attendance, $userid);
        attendance_plus_grade_item_update($attendance, $grades);
    }
}

/**
 * Return grade for given user or all users
 *
 * @param stdClass $attendance instance object
 * @param int $userid optional user id, 0 means all users
 * @return array array of grades, false if none
 */
function attendance_plus_get_user_grades($attendance, $userid=0) {
    global $DB;

    $params = ['attendanceid' => $attendance->id];
    $usersql = '';
    if ($userid) {
        $usersql = ' AND r.userid = :userid';
        $params['userid'] = $userid;
    }

    $sql = "SELECT r.userid, SUM(st.points) as rawgrade
              FROM {attendance_plus_records} r
              JOIN {attendance_plus_sessions} s ON s.id = r.sessionid
              JOIN {attendance_plus_statuses} st ON st.id = r.statusid
             WHERE s.attendanceid = :attendanceid $usersql
          GROUP BY r.userid";

    $grades = $DB->get_records_sql($sql, $params);

    // Calculate percentage.
    if ($grades) {
        $totalsessions = $DB->count_records('attendance_plus_sessions', ['attendanceid' => $attendance->id]);
        foreach ($grades as $userid => $grade) {
            $maxpossible = $totalsessions * 100; // Assuming 100 is max points per session.
            if ($maxpossible > 0) {
                $percentage = ($grade->rawgrade / $maxpossible) * 100;
                $grades[$userid]->rawgrade = ($percentage / 100) * $attendance->grade;
            }
        }
    }

    return $grades;
}

/**
 * Create default attendance statuses
 *
 * @param int $attendanceid
 * @return void
 */
function attendance_plus_create_default_statuses($attendanceid) {
    global $DB;

    $statuses = [
        ['shortname' => 'P', 'description' => 'Present', 'points' => 100, 'color' => '#28a745', 'sortorder' => 1],
        ['shortname' => 'L', 'description' => 'Late', 'points' => 75, 'color' => '#ffc107', 'sortorder' => 2],
        ['shortname' => 'E', 'description' => 'Excused', 'points' => 100, 'color' => '#17a2b8', 'sortorder' => 3],
        ['shortname' => 'A', 'description' => 'Absent', 'points' => 0, 'color' => '#dc3545', 'sortorder' => 4],
    ];

    $time = time();
    foreach ($statuses as $status) {
        $record = new stdClass();
        $record->attendanceid = $attendanceid;
        $record->shortname = $status['shortname'];
        $record->description = $status['description'];
        $record->points = $status['points'];
        $record->color = $status['color'];
        $record->sortorder = $status['sortorder'];
        $record->isdefault = 1;
        $record->visible = 1;
        $record->timecreated = $time;
        $record->timemodified = $time;

        $DB->insert_record('attendance_plus_statuses', $record);
    }
}

/**
 * Obtains the automatic completion state for this module based on any conditions
 * in module settings.
 *
 * @param object $course Course
 * @param object $cm Course-module
 * @param int $userid User ID
 * @param bool $type Type of comparison (or/and; can be used as return value if no conditions)
 * @return bool True if completed, false if not, $type if conditions not set.
 */
function attendance_plus_get_completion_state($course, $cm, $userid, $type) {
    global $DB;

    // Get attendance details.
    $attendance = $DB->get_record('attendance_plus', ['id' => $cm->instance], '*', MUST_EXIST);

    // If completion option is enabled, evaluate it and return true/false.
    if ($attendance->completionattendance) {
        $percentage = attendance_plus_get_user_attendance_percentage($attendance->id, $userid);
        return $percentage >= $attendance->completionattendance;
    }

    return $type;
}

/**
 * Get user attendance percentage
 *
 * @param int $attendanceid
 * @param int $userid
 * @return float
 */
function attendance_plus_get_user_attendance_percentage($attendanceid, $userid) {
    global $DB;

    $sql = "SELECT COUNT(DISTINCT r.sessionid) as attended
              FROM {attendance_plus_records} r
              JOIN {attendance_plus_sessions} s ON s.id = r.sessionid
              JOIN {attendance_plus_statuses} st ON st.id = r.statusid
             WHERE s.attendanceid = :attendanceid
               AND r.userid = :userid
               AND st.points > 0";

    $params = ['attendanceid' => $attendanceid, 'userid' => $userid];
    $attended = $DB->get_field_sql($sql, $params);

    $totalsessions = $DB->count_records('attendance_plus_sessions', ['attendanceid' => $attendanceid]);

    if ($totalsessions > 0) {
        return ($attended / $totalsessions) * 100;
    }

    return 0;
}

/**
 * This function extends the settings navigation block for the site.
 *
 * @param settings_navigation $settings The settings navigation object
 * @param navigation_node $attendancenode The node to add module settings to
 * @return void
 */
function attendance_plus_extend_settings_navigation(settings_navigation $settings, navigation_node $attendancenode) {
    global $PAGE;

    if (!$context = context_module::instance($PAGE->cm->id)) {
        return;
    }

    if (has_capability('mod/attendance_plus:managesessions', $context)) {
        $attendancenode->add(
            get_string('sessions', 'mod_attendance_plus'),
            new moodle_url('/mod/attendance_plus/sessions.php', ['id' => $PAGE->cm->id]),
            navigation_node::TYPE_SETTING
        );
    }

    if (has_capability('mod/attendance_plus:viewreports', $context)) {
        $attendancenode->add(
            get_string('reports', 'mod_attendance_plus'),
            new moodle_url('/mod/attendance_plus/report.php', ['id' => $PAGE->cm->id]),
            navigation_node::TYPE_SETTING
        );
    }

    if (has_capability('mod/attendance_plus:managestatuses', $context)) {
        $attendancenode->add(
            get_string('statuses', 'mod_attendance_plus'),
            new moodle_url('/mod/attendance_plus/statuses.php', ['id' => $PAGE->cm->id]),
            navigation_node::TYPE_SETTING
        );
    }
}

/**
 * Serves the files from the attendance_plus file areas
 *
 * @param stdClass $course the course object
 * @param stdClass $cm the course module object
 * @param stdClass $context the context
 * @param string $filearea the name of the file area
 * @param array $args extra arguments (itemid, path)
 * @param bool $forcedownload whether or not force download
 * @param array $options additional options affecting the file serving
 * @return bool false if the file not found, just send the file otherwise and do not return anything
 */
function attendance_plus_pluginfile($course, $cm, $context, $filearea, array $args, $forcedownload, array $options=[]) {
    global $DB, $CFG;

    if ($context->contextlevel != CONTEXT_MODULE) {
        return false;
    }

    require_login($course, true, $cm);

    if ($filearea !== 'intro') {
        return false;
    }

    $fs = get_file_storage();
    $relativepath = implode('/', $args);
    $fullpath = "/$context->id/mod_attendance_plus/$filearea/$relativepath";
    $file = $fs->get_file_by_hash(sha1($fullpath));

    if (!$file || $file->is_directory()) {
        return false;
    }

    send_stored_file($file, 86400, 0, $forcedownload, $options);
}
