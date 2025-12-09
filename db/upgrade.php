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
 * Upgrade script for Attendance Plus
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Your Name <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Execute attendance_plus upgrade from the given old version
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_attendance_plus_upgrade($oldversion) {
    global $DB;

    $dbman = $DB->get_manager();

    // Placeholder for future upgrades.
    // Example upgrade code:
    /*
    if ($oldversion < 2025120801) {
        // Add new field to table.
        $table = new xmldb_table('attendance_plus_sessions');
        $field = new xmldb_field('newfield', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'existingfield');

        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_mod_savepoint(true, 2025120801, 'attendance_plus');
    }
    */

    return true;
}
