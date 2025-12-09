# Attendance Plus - Implementation Roadmap

## 📋 Overview

This document provides a detailed roadmap for completing the remaining 60% of the Attendance Plus plugin implementation. The foundation (40%) has been completed and includes all critical infrastructure.

---

## ✅ Foundation Complete (40%)

### What's Been Built

1. **Database Schema** - Complete 6-table structure
2. **Capabilities** - 14 granular permissions
3. **Web Services** - 20 function definitions
4. **Core Functions** - All Moodle callbacks
5. **Helper Functions** - QR, geo, statistics, export
6. **Language Files** - English & Arabic (200+ strings each)
7. **Privacy API** - Full GDPR compliance
8. **Forms** - Activity instance configuration
9. **Views** - Basic teacher/student dashboards
10. **Settings** - Admin configuration
11. **Events** - Course module viewed
12. **External API** - One example (get_sessions)
13. **Documentation** - 100+ pages
14. **Configuration** - composer, npm, CI/CD

**Total Files Created: 27**

---

## 🚧 Remaining Implementation (60%)

### Phase 1: Core Business Logic Classes (Week 1) - CRITICAL

#### File: `classes/attendance_manager.php`
**Purpose:** Main business logic orchestrator  
**Priority:** ⭐⭐⭐ CRITICAL  
**Lines:** ~500

**Key Methods:**
```php
class attendance_manager {
    public function __construct($attendanceid);
    public function create_session($data);
    public function update_session($sessionid, $data);
    public function delete_session($sessionid);
    public function create_recurring_sessions($template);
    public function take_attendance($sessionid, $records);
    public function mark_own_attendance($sessionid, $userid, $method, $data);
    public function get_user_attendance_percentage($userid);
    public function get_session_statistics($sessionid);
    public function flag_suspicious_record($recordid, $reason);
    public function generate_report($type, $params);
    public function sync_grades();
}
```

#### File: `classes/session.php`
**Purpose:** Session entity and operations  
**Priority:** ⭐⭐⭐ CRITICAL  
**Lines:** ~400

**Key Methods:**
```php
class session {
    public static function create($data);
    public static function get($id);
    public static function update($id, $data);
    public static function delete($id);
    public function is_open_for_self_service();
    public function generate_qr_code();
    public function refresh_qr_code();
    public function verify_qr_code($code);
    public function verify_secret_key($key);
    public function verify_geolocation($lat, $lon);
    public function get_attendance_records();
    public function get_attendance_count();
}
```

#### File: `classes/record.php`
**Purpose:** Attendance record management  
**Priority:** ⭐⭐⭐ CRITICAL  
**Lines:** ~300

**Key Methods:**
```php
class record {
    public static function create($sessionid, $userid, $statusid, $data);
    public static function get($id);
    public static function update($id, $data);
    public static function delete($id);
    public static function get_by_session_and_user($sessionid, $userid);
    public function flag($reason);
    public function unflag();
    public function add_note($note);
    public function check_suspicious();
}
```

#### File: `classes/status.php`
**Purpose:** Status management  
**Priority:** ⭐⭐ HIGH  
**Lines:** ~200

**Key Methods:**
```php
class status {
    public static function create($attendanceid, $data);
    public static function get($id);
    public static function update($id, $data);
    public static function delete($id);
    public static function get_all($attendanceid);
    public static function get_default($attendanceid);
}
```

#### File: `classes/qr_generator.php`
**Purpose:** QR code generation utilities  
**Priority:** ⭐⭐ HIGH  
**Lines:** ~150

**Key Methods:**
```php
class qr_generator {
    public static function generate($sessionid);
    public static function generate_image($data, $size = 300);
    public static function verify($sessionid, $qrdata);
    public static function get_ttl($sessionid);
}
```

---

### Phase 2: External API Functions (Week 2-3) - CRITICAL

Create 19 more external API classes following the `get_sessions.php` template.

#### Session Management (5 files)
1. `classes/external/create_session.php` - Create session
2. `classes/external/get_session.php` - Get single session
3. `classes/external/update_session.php` - Update session
4. `classes/external/delete_session.php` - Delete session
5. ✅ `classes/external/get_sessions.php` - List sessions (DONE)

#### Attendance Recording (3 files)
6. `classes/external/take_attendance.php` - Manual attendance
7. `classes/external/mark_own_attendance.php` - Self-service
8. `classes/external/get_attendance.php` - Get records

#### Reports (3 files)
9. `classes/external/get_student_report.php` - Student report
10. `classes/external/get_course_report.php` - Course report
11. `classes/external/export_report.php` - Export data

#### Status Management (4 files)
12. `classes/external/get_statuses.php` - List statuses
13. `classes/external/create_status.php` - Create status
14. `classes/external/update_status.php` - Update status
15. `classes/external/delete_status.php` - Delete status

#### QR & Geolocation (2 files)
16. `classes/external/generate_qr.php` - Generate QR
17. `classes/external/verify_qr.php` - Verify QR
18. `classes/external/verify_geolocation.php` - Verify location

#### Admin (2 files)
19. `classes/external/get_flagged.php` - Get flagged records
20. `classes/external/review_flagged.php` - Review flagged
21. `classes/external/get_logs.php` - Get audit logs

**Each file follows this structure:**
- Parameter validation
- Context validation
- Capability checks
- Business logic execution
- Structured response
- ~100-150 lines each

---

### Phase 3: View Pages (Week 4) - CRITICAL

#### File: `sessions.php`
**Purpose:** Session management interface  
**Priority:** ⭐⭐⭐ CRITICAL  
**Lines:** ~300

**Features:**
- List all sessions
- Add/edit/delete buttons
- Filters (date range, type)
- Recurring session creation
- Bulk operations

#### File: `take.php`
**Purpose:** Manual attendance taking  
**Priority:** ⭐⭐⭐ CRITICAL  
**Lines:** ~400

**Features:**
- Student list with photos
- Status dropdown for each
- Notes field
- Quick actions (all present/absent)
- Save and continue

#### File: `mark.php`
**Purpose:** Self-service attendance marking  
**Priority:** ⭐⭐⭐ CRITICAL  
**Lines:** ~350

**Features:**
- QR scanner interface
- Secret key input
- Geolocation request
- Success/error messages
- Already marked detection

#### File: `report.php`
**Purpose:** Reports dashboard  
**Priority:** ⭐⭐ HIGH  
**Lines:** ~500

**Features:**
- Report type selector
- Date range filter
- Student selector
- Charts and graphs
- Export buttons

#### File: `statuses.php`
**Purpose:** Status management  
**Priority:** ⭐⭐ HIGH  
**Lines:** ~250

**Features:**
- Status list
- Add/edit/delete
- Color picker
- Points configuration
- Sort order

#### File: `logs.php`
**Purpose:** Audit logs viewer  
**Priority:** ⭐ MEDIUM  
**Lines:** ~200

**Features:**
- Log list with filters
- Action type filter
- User filter
- Date range
- Export

#### File: `flagged.php`
**Purpose:** Review flagged records  
**Priority:** ⭐ MEDIUM  
**Lines:** ~300

**Features:**
- Flagged records list
- Flag reasons
- Approve/reject buttons
- Bulk operations
- Notes

---

### Phase 4: Forms (Week 5) - HIGH

#### File: `classes/form/session_form.php`
**Purpose:** Add/edit session form  
**Priority:** ⭐⭐⭐ CRITICAL  
**Lines:** ~400

**Fields:**
- Date/time picker
- Duration
- Session type
- Description
- Self-service options
- QR settings
- Geo settings
- Window times

#### File: `classes/form/recurring_form.php`
**Purpose:** Recurring session form  
**Priority:** ⭐⭐ HIGH  
**Lines:** ~300

**Fields:**
- Frequency (daily/weekly/monthly)
- Interval
- Day of week/month
- Start/end dates
- Session template

#### File: `classes/form/status_form.php`
**Purpose:** Add/edit status form  
**Priority:** ⭐⭐ HIGH  
**Lines:** ~200

**Fields:**
- Short name
- Description
- Points
- Color
- Visible

#### File: `classes/form/take_attendance_form.php`
**Purpose:** Manual attendance form  
**Priority:** ⭐⭐⭐ CRITICAL  
**Lines:** ~250

**Fields:**
- Student list
- Status selectors
- Notes fields
- Submit button

---

### Phase 5: JavaScript/AMD Modules (Week 6) - MEDIUM

#### File: `amd/src/qr_scanner.js`
**Purpose:** QR code scanning  
**Priority:** ⭐⭐ HIGH  
**Lines:** ~200

**Features:**
- Camera initialization
- QR scanning
- AJAX verification
- Success/error display

#### File: `amd/src/qr_generator.js`
**Purpose:** QR code display  
**Priority:** ⭐⭐ HIGH  
**Lines:** ~150

**Features:**
- Generate QR image
- Auto-refresh
- Countdown timer

#### File: `amd/src/geolocation.js`
**Purpose:** Geolocation handling  
**Priority:** ⭐⭐ HIGH  
**Lines:** ~150

**Features:**
- Request location
- Verify distance
- Display map
- Error handling

#### File: `amd/src/session_form.js`
**Purpose:** Session form enhancements  
**Priority:** ⭐ MEDIUM  
**Lines:** ~200

**Features:**
- Dynamic field showing/hiding
- Validation
- Date picker
- Map picker for geo

#### File: `amd/src/take_attendance.js`
**Purpose:** Attendance taking UI  
**Priority:** ⭐⭐ HIGH  
**Lines:** ~250

**Features:**
- Quick actions
- AJAX save
- Real-time validation
- Keyboard shortcuts

#### File: `amd/src/charts.js`
**Purpose:** Chart.js integration  
**Priority:** ⭐ MEDIUM  
**Lines:** ~300

**Features:**
- Attendance charts
- Status distribution
- Trend lines
- Export chart

#### File: `amd/src/api_client.js`
**Purpose:** REST API client  
**Priority:** ⭐ MEDIUM  
**Lines:** ~200

**Features:**
- API wrapper
- Token management
- Error handling
- Rate limiting

---

### Phase 6: Templates (Week 7) - MEDIUM

Create 10 Mustache templates:

1. `templates/view_teacher.mustache` - Teacher dashboard
2. `templates/view_student.mustache` - Student dashboard
3. `templates/session_list.mustache` - Sessions table
4. `templates/session_form.mustache` - Session form
5. `templates/take_attendance.mustache` - Take attendance UI
6. `templates/mark_attendance.mustache` - Self-service UI
7. `templates/qr_display.mustache` - QR code display
8. `templates/report_student.mustache` - Student report
9. `templates/report_course.mustache` - Course report
10. `templates/statistics.mustache` - Statistics dashboard

**Each template:** ~50-150 lines

---

### Phase 7: Events (Week 8) - MEDIUM

Create 9 more event classes:

1. `classes/event/session_created.php`
2. `classes/event/session_updated.php`
3. `classes/event/session_deleted.php`
4. `classes/event/attendance_taken.php`
5. `classes/event/attendance_marked.php`
6. `classes/event/status_created.php`
7. `classes/event/status_updated.php`
8. `classes/event/report_exported.php`
9. `classes/event/record_flagged.php`

**Each event:** ~80-100 lines

---

### Phase 8: Scheduled Tasks (Week 9) - MEDIUM

#### File: `classes/task/refresh_qr_codes.php`
**Purpose:** Refresh dynamic QR codes  
**Priority:** ⭐⭐ HIGH  
**Schedule:** Every 1 minute

#### File: `classes/task/generate_recurring_sessions.php`
**Purpose:** Create recurring sessions  
**Priority:** ⭐⭐ HIGH  
**Schedule:** Daily at midnight

#### File: `classes/task/send_reminders.php`
**Purpose:** Send session reminders  
**Priority:** ⭐ MEDIUM  
**Schedule:** Every 15 minutes

#### File: `classes/task/detect_suspicious.php`
**Purpose:** Detect suspicious patterns  
**Priority:** ⭐ MEDIUM  
**Schedule:** Every 5 minutes

#### File: `classes/task/cleanup_old_data.php`
**Purpose:** Clean old records  
**Priority:** ⭐ LOW  
**Schedule:** Weekly

**Register in:** `db/tasks.php`

---

### Phase 9: Backup/Restore (Week 10) - MEDIUM

Create 4 backup/restore files:

1. `backup/moodle2/backup_attendance_plus_stepslib.php`
2. `backup/moodle2/backup_attendance_plus_settingslib.php`
3. `backup/moodle2/restore_attendance_plus_stepslib.php`
4. `backup/moodle2/restore_attendance_plus_settingslib.php`

**Total:** ~800 lines

---

### Phase 10: Testing (Week 11-12) - CRITICAL

#### PHPUnit Tests (10 files)

1. `tests/attendance_manager_test.php` - Manager tests
2. `tests/session_test.php` - Session tests
3. `tests/record_test.php` - Record tests
4. `tests/status_test.php` - Status tests
5. `tests/qr_generator_test.php` - QR tests
6. `tests/geolocation_test.php` - Geo tests
7. `tests/privacy_provider_test.php` - Privacy tests
8. `tests/external/create_session_test.php` - API tests
9. `tests/external/take_attendance_test.php` - API tests
10. `tests/lib_test.php` - Core function tests

**Target:** 70%+ code coverage

#### Behat Tests (7 files)

1. `tests/behat/create_session.feature`
2. `tests/behat/take_attendance.feature`
3. `tests/behat/self_service_qr.feature`
4. `tests/behat/self_service_geo.feature`
5. `tests/behat/reports.feature`
6. `tests/behat/statuses.feature`
7. `tests/behat/privacy.feature`

**Total:** ~50 scenarios

---

### Phase 11: Styles/Skins (Week 13) - LOW

Create 4 SCSS files:

1. `styles/main.scss` - Main styles
2. `styles/skins/classic.scss` - Classic skin
3. `styles/skins/modern.scss` - Modern skin
4. `styles/skins/minimal.scss` - Minimal skin

**Total:** ~1000 lines

---

## 📊 Implementation Summary

| Phase | Priority | Files | Est. Lines | Est. Time |
|-------|----------|-------|------------|-----------|
| 1. Core Classes | ⭐⭐⭐ | 5 | 1,550 | 1 week |
| 2. External API | ⭐⭐⭐ | 19 | 2,850 | 2 weeks |
| 3. View Pages | ⭐⭐⭐ | 7 | 2,300 | 1 week |
| 4. Forms | ⭐⭐ | 4 | 1,150 | 1 week |
| 5. JavaScript | ⭐⭐ | 7 | 1,450 | 1 week |
| 6. Templates | ⭐ | 10 | 1,000 | 1 week |
| 7. Events | ⭐ | 9 | 810 | 1 week |
| 8. Tasks | ⭐ | 5 | 500 | 1 week |
| 9. Backup | ⭐ | 4 | 800 | 1 week |
| 10. Testing | ⭐⭐⭐ | 17 | 3,000 | 2 weeks |
| 11. Styles | ⭐ | 4 | 1,000 | 1 week |
| **TOTAL** | - | **91** | **16,410** | **13 weeks** |

---

## 🎯 Quick Start for Developers

### Week 1: Core Classes

```bash
# Create class files
touch classes/attendance_manager.php
touch classes/session.php
touch classes/record.php
touch classes/status.php
touch classes/qr_generator.php

# Start with attendance_manager.php
# Use locallib.php functions
# Write unit tests as you go
```

### Week 2-3: External API

```bash
# Use get_sessions.php as template
# Copy and modify for each function
# Test with Postman
# Update openapi.yaml
```

### Week 4: View Pages

```bash
# Start with sessions.php
# Use view.php as reference
# Add forms
# Test UI
```

---

## ✅ Success Criteria

- [ ] All 91 files created
- [ ] PHPUnit coverage >70%
- [ ] All Behat tests pass
- [ ] Code style check passes
- [ ] Manual testing complete
- [ ] Documentation updated
- [ ] Demo data works
- [ ] API tested with Postman
- [ ] Security audit passed
- [ ] Performance optimized

---

## 📞 Support

Questions? Check:
- `docs/PROJECT_STRUCTURE.md` - Detailed implementation guide
- `docs/DEPLOYMENT.md` - Deployment procedures
- `docs/openapi.yaml` - API specification
- `README.md` - User documentation

---

**Created:** 2025-12-08  
**Status:** Roadmap Complete  
**Next Action:** Start Phase 1 - Core Classes
