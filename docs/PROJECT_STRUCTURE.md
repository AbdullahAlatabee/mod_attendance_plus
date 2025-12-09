# Attendance Plus - Project Structure & Implementation Guide

## Project Overview

This document provides a comprehensive overview of the **mod_attendance_plus** plugin structure, what has been implemented, and guidelines for completing the remaining components.

## Current Implementation Status

### ✅ Completed Core Files

#### 1. Documentation
- ✅ `README.md` - Complete user and developer documentation
- ✅ `docs/PROJECT_STRUCTURE.md` - This file

#### 2. Database Schema
- ✅ `db/install.xml` - Complete database schema with 6 tables:
  - `attendance_plus` - Main activity instances
  - `attendance_plus_sessions` - Session records
  - `attendance_plus_statuses` - Status definitions
  - `attendance_plus_records` - Attendance records
  - `attendance_plus_logs` - Audit trail
  - `attendance_plus_recurring` - Recurring session templates

#### 3. Core Plugin Files
- ✅ `version.php` - Plugin metadata
- ✅ `lib.php` - Core Moodle callbacks and functions
- ✅ `settings.php` - Admin settings
- ✅ `mod_form.php` - Activity instance form
- ✅ `view.php` - Main view page (teacher/student dashboards)

#### 4. Database Configuration
- ✅ `db/access.php` - 14 capability definitions
- ✅ `db/services.php` - 20 web service functions
- ✅ `db/upgrade.php` - Upgrade handler

#### 5. Language Files
- ✅ `lang/en/attendance_plus.php` - 200+ English strings
- ✅ `lang/ar/attendance_plus.php` - 200+ Arabic strings (RTL)

## Required Implementation (Next Steps)

### Phase 1: Core Classes (Priority: HIGH)

#### A. Manager Classes (`classes/`)

```
classes/
├── attendance_manager.php      # Core business logic
├── session.php                 # Session management
├── record.php                  # Attendance record handling
├── status.php                  # Status management
└── qr_generator.php            # QR code generation
```

**attendance_manager.php** - Main business logic class:
```php
<?php
namespace mod_attendance_plus;

class attendance_manager {
    public function __construct($attendanceid);
    public function create_session($data);
    public function update_session($sessionid, $data);
    public function delete_session($sessionid);
    public function take_attendance($sessionid, $records);
    public function mark_own_attendance($sessionid, $userid, $method, $data);
    public function get_user_attendance_percentage($userid);
    public function get_session_statistics($sessionid);
    public function flag_suspicious_record($recordid, $reason);
    public function generate_report($type, $params);
}
```

**session.php** - Session entity:
```php
<?php
namespace mod_attendance_plus;

class session {
    public static function create($data);
    public static function get($id);
    public static function update($id, $data);
    public static function delete($id);
    public function is_open_for_self_service();
    public function generate_qr_code();
    public function verify_qr_code($code);
    public function verify_secret_key($key);
    public function verify_geolocation($lat, $lon);
    public function get_attendance_records();
}
```

#### B. Form Classes (`classes/form/`)

```
classes/form/
├── session_form.php            # Add/edit session form
├── recurring_form.php          # Recurring session form
├── status_form.php             # Add/edit status form
├── take_attendance_form.php    # Manual attendance form
└── mark_attendance_form.php    # Self-service attendance form
```

#### C. External API (`classes/external/`)

Create 20 external function classes matching `db/services.php`:

```
classes/external/
├── create_session.php
├── get_sessions.php
├── get_session.php
├── update_session.php
├── delete_session.php
├── take_attendance.php
├── mark_own_attendance.php
├── get_attendance.php
├── get_student_report.php
├── get_course_report.php
├── export_report.php
├── get_statuses.php
├── create_status.php
├── update_status.php
├── delete_status.php
├── generate_qr.php
├── verify_qr.php
├── verify_geolocation.php
├── get_flagged.php
├── review_flagged.php
└── get_logs.php
```

Each external class follows this pattern:
```php
<?php
namespace mod_attendance_plus\external;

use external_api;
use external_function_parameters;
use external_value;
use external_single_structure;

class create_session extends external_api {
    public static function execute_parameters() {
        return new external_function_parameters([
            'attendanceid' => new external_value(PARAM_INT, 'Attendance ID'),
            'sessdate' => new external_value(PARAM_INT, 'Session timestamp'),
            'duration' => new external_value(PARAM_INT, 'Duration in seconds'),
            // ... more parameters
        ]);
    }

    public static function execute($attendanceid, $sessdate, $duration, ...) {
        // Validate parameters
        $params = self::validate_parameters(self::execute_parameters(), [
            'attendanceid' => $attendanceid,
            'sessdate' => $sessdate,
            'duration' => $duration,
            // ...
        ]);

        // Check capabilities
        $context = \context_module::instance($cmid);
        self::validate_context($context);
        require_capability('mod/attendance_plus:managesessions', $context);

        // Execute logic
        $manager = new \mod_attendance_plus\attendance_manager($attendanceid);
        $sessionid = $manager->create_session($params);

        return ['sessionid' => $sessionid, 'success' => true];
    }

    public static function execute_returns() {
        return new external_single_structure([
            'sessionid' => new external_value(PARAM_INT, 'Created session ID'),
            'success' => new external_value(PARAM_BOOL, 'Success status'),
        ]);
    }
}
```

#### D. Privacy API (`classes/privacy/`)

```php
<?php
namespace mod_attendance_plus\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\writer;

class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\plugin\provider {

    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table(
            'attendance_plus_records',
            [
                'userid' => 'privacy:metadata:attendance_plus_records:userid',
                'sessionid' => 'privacy:metadata:attendance_plus_records:sessionid',
                'statusid' => 'privacy:metadata:attendance_plus_records:statusid',
                'timetaken' => 'privacy:metadata:attendance_plus_records:timetaken',
                'ipaddress' => 'privacy:metadata:attendance_plus_records:ipaddress',
                'geolat' => 'privacy:metadata:attendance_plus_records:geolat',
                'geolon' => 'privacy:metadata:attendance_plus_records:geolon',
            ],
            'privacy:metadata:attendance_plus_records'
        );

        $collection->add_database_table(
            'attendance_plus_logs',
            [
                'userid' => 'privacy:metadata:attendance_plus_logs:userid',
                'action' => 'privacy:metadata:attendance_plus_logs:action',
                'timecreated' => 'privacy:metadata:attendance_plus_logs:timecreated',
            ],
            'privacy:metadata:attendance_plus_logs'
        );

        return $collection;
    }

    public static function get_contexts_for_userid(int $userid): contextlist {
        // Return contexts where user has data
    }

    public static function export_user_data(approved_contextlist $contextlist) {
        // Export user's attendance data
    }

    public static function delete_data_for_all_users_in_context(\context $context) {
        // Delete all user data in context
    }

    public static function delete_data_for_user(approved_contextlist $contextlist) {
        // Delete specific user's data
    }
}
```

### Phase 2: View Pages (Priority: HIGH)

Create these PHP pages in the root directory:

```
/mod/attendance_plus/
├── sessions.php          # Manage sessions (list, add, edit, delete)
├── take.php              # Take attendance manually
├── mark.php              # Self-service attendance marking
├── report.php            # View reports
├── statuses.php          # Manage statuses
├── logs.php              # View audit logs
├── flagged.php           # Review flagged records
└── export.php            # Export data
```

### Phase 3: JavaScript/AMD Modules (Priority: MEDIUM)

```
amd/src/
├── qr_scanner.js         # QR code scanning
├── qr_generator.js       # QR code generation
├── geolocation.js        # Geolocation handling
├── session_form.js       # Session form enhancements
├── take_attendance.js    # Attendance taking UI
├── charts.js             # Chart.js integration
└── api_client.js         # REST API client
```

Example `qr_scanner.js`:
```javascript
define(['jquery', 'core/ajax'], function($, Ajax) {
    return {
        init: function(sessionid) {
            // Initialize camera
            // Scan QR code
            // Verify via AJAX
            // Display result
        }
    };
});
```

### Phase 4: Templates (Priority: MEDIUM)

```
templates/
├── view_teacher.mustache         # Teacher dashboard
├── view_student.mustache         # Student dashboard
├── session_list.mustache         # Sessions table
├── session_form.mustache         # Session form
├── take_attendance.mustache      # Take attendance UI
├── mark_attendance.mustache      # Self-service UI
├── qr_display.mustache           # QR code display
├── report_student.mustache       # Student report
├── report_course.mustache        # Course report
├── statistics.mustache           # Statistics dashboard
└── flagged_list.mustache         # Flagged records
```

### Phase 5: Styles (Priority: LOW)

```
styles/
├── main.scss                     # Main styles
├── skins/
│   ├── classic.scss              # Classic skin
│   ├── modern.scss               # Modern skin
│   └── minimal.scss              # Minimal skin
└── rtl.scss                      # RTL overrides
```

### Phase 6: Events (Priority: MEDIUM)

```
classes/event/
├── course_module_viewed.php
├── session_created.php
├── session_updated.php
├── session_deleted.php
├── attendance_taken.php
├── attendance_marked.php
├── status_created.php
├── status_updated.php
└── report_exported.php
```

Example event:
```php
<?php
namespace mod_attendance_plus\event;

class attendance_taken extends \core\event\base {
    protected function init() {
        $this->data['crud'] = 'c';
        $this->data['edulevel'] = self::LEVEL_TEACHING;
        $this->data['objecttable'] = 'attendance_plus_records';
    }

    public static function get_name() {
        return get_string('eventattendancetaken', 'mod_attendance_plus');
    }

    public function get_description() {
        return "The user with id '$this->userid' took attendance for session with id '$this->other[sessionid]'.";
    }
}
```

### Phase 7: Scheduled Tasks (Priority: MEDIUM)

```
classes/task/
├── refresh_qr_codes.php          # Refresh dynamic QR codes
├── generate_recurring_sessions.php # Create recurring sessions
├── send_reminders.php            # Send session reminders
├── detect_suspicious.php         # Detect suspicious patterns
└── cleanup_old_data.php          # Clean old records
```

Register in `db/tasks.php`:
```php
<?php
$tasks = [
    [
        'classname' => 'mod_attendance_plus\task\refresh_qr_codes',
        'blocking' => 0,
        'minute' => '*/1',
        'hour' => '*',
        'day' => '*',
        'month' => '*',
        'dayofweek' => '*',
    ],
    // ... more tasks
];
```

### Phase 8: Backup/Restore (Priority: MEDIUM)

```
backup/moodle2/
├── backup_attendance_plus_stepslib.php
├── backup_attendance_plus_settingslib.php
├── restore_attendance_plus_stepslib.php
└── restore_attendance_plus_settingslib.php
```

### Phase 9: Testing (Priority: HIGH)

#### PHPUnit Tests
```
tests/
├── attendance_manager_test.php
├── session_test.php
├── record_test.php
├── status_test.php
├── qr_generator_test.php
├── geolocation_test.php
├── privacy_provider_test.php
└── external/
    ├── create_session_test.php
    ├── take_attendance_test.php
    └── ... (test each external function)
```

#### Behat Tests
```
tests/behat/
├── create_session.feature
├── take_attendance.feature
├── self_service_qr.feature
├── self_service_geo.feature
├── reports.feature
├── statuses.feature
└── privacy.feature
```

Example feature:
```gherkin
@mod @mod_attendance_plus
Feature: Take attendance manually
  In order to track student attendance
  As a teacher
  I need to be able to take attendance for sessions

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher1 | Teacher   | 1        | teacher1@example.com |
      | student1 | Student   | 1        | student1@example.com |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
      | student1 | C1     | student        |
    And the following "activities" exist:
      | activity        | name        | course | idnumber |
      | attendance_plus | Attendance1 | C1     | att1     |

  Scenario: Teacher takes attendance for a session
    Given I log in as "teacher1"
    And I am on "Course 1" course homepage
    And I follow "Attendance1"
    And I follow "Sessions"
    And I press "Add session"
    And I set the following fields to these values:
      | Session date | ##today## |
      | Duration     | 60        |
    And I press "Save"
    When I click on "Take attendance" "link"
    And I set the field "student1 status" to "Present"
    And I press "Save attendance"
    Then I should see "Attendance taken successfully"
```

### Phase 10: API Documentation (Priority: MEDIUM)

Create `docs/openapi.yaml`:
```yaml
openapi: 3.0.0
info:
  title: Attendance Plus API
  version: 1.0.0
  description: REST API for Attendance Plus Moodle plugin

servers:
  - url: https://your-moodle.com/webservice/rest/server.php
    description: Moodle REST API endpoint

security:
  - TokenAuth: []

paths:
  /mod_attendance_plus_create_session:
    post:
      summary: Create a new session
      operationId: createSession
      requestBody:
        required: true
        content:
          application/json:
            schema:
              type: object
              properties:
                wstoken:
                  type: string
                wsfunction:
                  type: string
                  example: mod_attendance_plus_create_session
                moodlewsrestformat:
                  type: string
                  example: json
                attendanceid:
                  type: integer
                sessdate:
                  type: integer
                  description: Unix timestamp
                duration:
                  type: integer
                  description: Duration in seconds
      responses:
        '200':
          description: Session created successfully
          content:
            application/json:
              schema:
                type: object
                properties:
                  sessionid:
                    type: integer
                  success:
                    type: boolean

components:
  securitySchemes:
    TokenAuth:
      type: apiKey
      in: query
      name: wstoken
```

### Phase 11: Integration Examples (Priority: LOW)

#### Node.js Example (`examples/nodejs/`)
```javascript
// examples/nodejs/attendance-client.js
const axios = require('axios');

class AttendancePlusClient {
    constructor(baseUrl, token) {
        this.baseUrl = baseUrl;
        this.token = token;
    }

    async createSession(attendanceid, sessdate, duration) {
        const response = await axios.post(this.baseUrl, null, {
            params: {
                wstoken: this.token,
                wsfunction: 'mod_attendance_plus_create_session',
                moodlewsrestformat: 'json',
                attendanceid,
                sessdate,
                duration
            }
        });
        return response.data;
    }

    async markAttendance(sessionid, userid, statusid) {
        const response = await axios.post(this.baseUrl, null, {
            params: {
                wstoken: this.token,
                wsfunction: 'mod_attendance_plus_take_attendance',
                moodlewsrestformat: 'json',
                sessionid,
                records: JSON.stringify([{userid, statusid}])
            }
        });
        return response.data;
    }
}

module.exports = AttendancePlusClient;
```

#### PHP Example (`examples/php/`)
```php
<?php
// examples/php/attendance-client.php

class AttendancePlusClient {
    private $baseUrl;
    private $token;

    public function __construct($baseUrl, $token) {
        $this->baseUrl = $baseUrl;
        $this->token = $token;
    }

    public function createSession($attendanceid, $sessdate, $duration) {
        $params = [
            'wstoken' => $this->token,
            'wsfunction' => 'mod_attendance_plus_create_session',
            'moodlewsrestformat' => 'json',
            'attendanceid' => $attendanceid,
            'sessdate' => $sessdate,
            'duration' => $duration,
        ];

        $ch = curl_init($this->baseUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }
}
```

### Phase 12: CI/CD (Priority: LOW)

Create `.github/workflows/ci.yml`:
```yaml
name: CI

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest

    services:
      postgres:
        image: postgres:13
        env:
          POSTGRES_PASSWORD: postgres
        options: >-
          --health-cmd pg_isready
          --health-interval 10s
          --health-timeout 5s
          --health-retries 5

    steps:
      - uses: actions/checkout@v2

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.1'
          extensions: pgsql, zip, gd, xmlrpc, soap

      - name: Setup Moodle
        run: |
          git clone --branch MOODLE_405_STABLE --depth=1 https://github.com/moodle/moodle.git moodle
          cp -R $GITHUB_WORKSPACE moodle/mod/attendance_plus

      - name: Initialize Moodle
        run: |
          cd moodle
          php admin/cli/install_database.php --agree-license --adminpass=Admin123!

      - name: Run PHPUnit
        run: |
          cd moodle
          php admin/tool/phpunit/cli/init.php
          vendor/bin/phpunit --testsuite mod_attendance_plus_testsuite

      - name: Run Behat
        run: |
          cd moodle
          php admin/tool/behat/cli/init.php
          vendor/bin/behat --tags=@mod_attendance_plus

      - name: Code Style Check
        run: |
          cd moodle
          vendor/bin/phpcs --standard=moodle mod/attendance_plus
```

## Development Workflow

### 1. Setting Up Development Environment

```bash
# Clone Moodle
git clone https://github.com/moodle/moodle.git
cd moodle
git checkout MOODLE_405_STABLE

# Link plugin
ln -s /path/to/mod_attendance_plus mod/attendance_plus

# Install Moodle
php admin/cli/install.php

# Initialize testing
php admin/tool/phpunit/cli/init.php
php admin/tool/behat/cli/init.php
```

### 2. Development Cycle

1. Write code
2. Run code style check: `phpcs --standard=moodle mod/attendance_plus`
3. Fix issues: `phpcbf --standard=moodle mod/attendance_plus`
4. Write tests
5. Run tests: `phpunit` and `behat`
6. Commit changes

### 3. Creating a Release

```bash
# Update version.php
# Update CHANGELOG.md
# Create git tag
git tag -a v1.0.0 -m "Release 1.0.0"
git push origin v1.0.0

# Create ZIP for Moodle plugins directory
zip -r attendance_plus.zip mod/attendance_plus \
  -x "*.git*" "*/tests/*" "*/node_modules/*"
```

## Key Implementation Notes

### QR Code Generation
- Use a PHP QR library like `endroid/qr-code` or `bacon/bacon-qr-code`
- Generate dynamic codes with format: `{sessionid}:{timestamp}:{hash}`
- Hash = `sha256($sessionid . $timestamp . $secret)`
- Verify by recalculating hash and checking TTL

### Geolocation Verification
- Use Haversine formula to calculate distance:
```php
function calculate_distance($lat1, $lon1, $lat2, $lon2) {
    $earth_radius = 6371000; // meters
    $dlat = deg2rad($lat2 - $lat1);
    $dlon = deg2rad($lon2 - $lon1);
    $a = sin($dlat/2) * sin($dlat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dlon/2) * sin($dlon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $earth_radius * $c;
}
```

### Anti-Cheating Detection
- Flag if same IP used by >5 students within 1 minute
- Flag if GPS coordinates identical for multiple students
- Flag if user agent suggests desktop when mobile-only required
- Store all flags in `attendance_plus_logs` for review

### Grade Calculation
```php
function calculate_grade($attendanceid, $userid) {
    // Get all sessions
    $totalsessions = count_sessions($attendanceid);
    
    // Get user's records with points
    $totalpoints = sum_user_points($attendanceid, $userid);
    
    // Max possible points
    $maxpoints = $totalsessions * 100;
    
    // Calculate percentage
    $percentage = ($totalpoints / $maxpoints) * 100;
    
    // Get activity grade setting
    $maxgrade = get_activity_grade($attendanceid);
    
    // Calculate final grade
    return ($percentage / 100) * $maxgrade;
}
```

## Testing Checklist

- [ ] Install plugin on fresh Moodle 4.5
- [ ] Create attendance activity
- [ ] Create sessions (single and recurring)
- [ ] Take attendance manually
- [ ] Test QR code self-service
- [ ] Test geolocation self-service
- [ ] Test secret key self-service
- [ ] View reports (student, session, course)
- [ ] Export reports (CSV, Excel, PDF)
- [ ] Test gradebook integration
- [ ] Test completion tracking
- [ ] Test privacy API (export/delete user data)
- [ ] Test all web services via Postman
- [ ] Test mobile app integration
- [ ] Test anti-cheating detection
- [ ] Test audit logs
- [ ] Test backup/restore
- [ ] Test with RTL language (Arabic)
- [ ] Test all capabilities/permissions
- [ ] Run PHPUnit tests (100% pass)
- [ ] Run Behat tests (100% pass)
- [ ] Run code style check (0 errors)

## Performance Considerations

- Index frequently queried fields (sessionid, userid, attendanceid)
- Cache QR codes for TTL duration
- Use AJAX for real-time updates
- Lazy load charts and reports
- Paginate large result sets
- Use Moodle's caching API for expensive queries

## Security Checklist

- [ ] All user input validated and sanitized
- [ ] All database queries use prepared statements
- [ ] All forms have CSRF tokens
- [ ] All actions check capabilities
- [ ] Sensitive data encrypted (QR secrets)
- [ ] API rate limiting implemented
- [ ] SQL injection prevention
- [ ] XSS prevention
- [ ] Session hijacking prevention
- [ ] Audit logging for all critical actions

## Conclusion

This project structure provides a solid foundation for a production-ready Moodle attendance plugin. The core database schema, capabilities, web services, and language files are complete. The next priority is implementing the core classes, external API functions, and view pages.

Follow the phases outlined above to complete the implementation systematically. Each phase builds on the previous one, ensuring a stable and maintainable codebase.

For questions or contributions, refer to the main README.md and CONTRIBUTING.md files.

---

**Last Updated**: 2025-12-08  
**Version**: 1.0.0  
**Status**: Foundation Complete - Implementation In Progress
