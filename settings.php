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
 * Settings for Attendance Plus
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Your Name <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {

    // Default QR TTL.
    $settings->add(new admin_setting_configtext(
        'mod_attendance_plus/defaultqrttl',
        get_string('defaultqrttl', 'mod_attendance_plus'),
        get_string('defaultqrttl_desc', 'mod_attendance_plus'),
        60,
        PARAM_INT
    ));

    // Default geolocation radius.
    $settings->add(new admin_setting_configtext(
        'mod_attendance_plus/defaultgeoradius',
        get_string('defaultgeoradius', 'mod_attendance_plus'),
        get_string('defaultgeoradius_desc', 'mod_attendance_plus'),
        100,
        PARAM_INT
    ));

    // Enable API.
    $settings->add(new admin_setting_configcheckbox(
        'mod_attendance_plus/enableapi',
        get_string('enableapi', 'mod_attendance_plus'),
        get_string('enableapi_desc', 'mod_attendance_plus'),
        1
    ));

    // API rate limit.
    $settings->add(new admin_setting_configtext(
        'mod_attendance_plus/ratelimit',
        get_string('ratelimit', 'mod_attendance_plus'),
        get_string('ratelimit_desc', 'mod_attendance_plus'),
        60,
        PARAM_INT
    ));

}
