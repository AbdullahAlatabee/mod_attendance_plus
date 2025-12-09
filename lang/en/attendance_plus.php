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
 * English language strings for Attendance Plus
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Your Name <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Plugin name.
$string['modulename'] = 'Attendance Plus';
$string['modulenameplural'] = 'Attendance Plus';
$string['pluginname'] = 'Attendance Plus';
$string['pluginadministration'] = 'Attendance Plus administration';

// Capabilities.
$string['attendance_plus:addinstance'] = 'Add a new attendance activity';
$string['attendance_plus:view'] = 'View attendance';
$string['attendance_plus:take'] = 'Take attendance';
$string['attendance_plus:managesessions'] = 'Manage sessions';
$string['attendance_plus:managestatuses'] = 'Manage statuses';
$string['attendance_plus:viewreports'] = 'View reports';
$string['attendance_plus:viewownattendance'] = 'View own attendance';
$string['attendance_plus:markownattendance'] = 'Mark own attendance';
$string['attendance_plus:export'] = 'Export attendance data';
$string['attendance_plus:override'] = 'Override attendance records';
$string['attendance_plus:viewlogs'] = 'View audit logs';
$string['attendance_plus:reviewflagged'] = 'Review flagged records';
$string['attendance_plus:manageapi'] = 'Manage API access';
$string['attendance_plus:useapi'] = 'Use web services API';

// General.
$string['name'] = 'Name';
$string['description'] = 'Description';
$string['settings'] = 'Settings';
$string['save'] = 'Save';
$string['cancel'] = 'Cancel';
$string['delete'] = 'Delete';
$string['edit'] = 'Edit';
$string['add'] = 'Add';
$string['back'] = 'Back';
$string['continue'] = 'Continue';
$string['confirm'] = 'Confirm';
$string['yes'] = 'Yes';
$string['no'] = 'No';
$string['all'] = 'All';
$string['none'] = 'None';
$string['select'] = 'Select';
$string['search'] = 'Search';
$string['filter'] = 'Filter';
$string['export'] = 'Export';
$string['import'] = 'Import';
$string['download'] = 'Download';
$string['upload'] = 'Upload';
$string['actions'] = 'Actions';
$string['status'] = 'Status';
$string['date'] = 'Date';
$string['time'] = 'Time';
$string['duration'] = 'Duration';
$string['from'] = 'From';
$string['to'] = 'To';
$string['total'] = 'Total';
$string['percentage'] = 'Percentage';
$string['points'] = 'Points';
$string['grade'] = 'Grade';

// Sessions.
$string['sessions'] = 'Sessions';
$string['session'] = 'Session';
$string['addsession'] = 'Add session';
$string['editsession'] = 'Edit session';
$string['deletesession'] = 'Delete session';
$string['sessiondate'] = 'Session date';
$string['sessiontime'] = 'Session time';
$string['sessionduration'] = 'Duration (minutes)';
$string['sessiontype'] = 'Session type';
$string['sessiontype_inperson'] = 'In-person';
$string['sessiontype_online'] = 'Online';
$string['sessiontype_hybrid'] = 'Hybrid';
$string['nosessions'] = 'No sessions found';
$string['sessioncreated'] = 'Session created successfully';
$string['sessionupdated'] = 'Session updated successfully';
$string['sessiondeleted'] = 'Session deleted successfully';
$string['sessionconfirmdelete'] = 'Are you sure you want to delete this session?';

// Recurring sessions.
$string['recurring'] = 'Recurring';
$string['addrecurringsession'] = 'Add recurring session';
$string['frequency'] = 'Frequency';
$string['frequency_daily'] = 'Daily';
$string['frequency_weekly'] = 'Weekly';
$string['frequency_monthly'] = 'Monthly';
$string['interval'] = 'Interval';
$string['dayofweek'] = 'Day of week';
$string['dayofmonth'] = 'Day of month';
$string['startdate'] = 'Start date';
$string['enddate'] = 'End date';
$string['repeatevery'] = 'Repeat every';
$string['days'] = 'days';
$string['weeks'] = 'weeks';
$string['months'] = 'months';

// Recording methods.
$string['recordingmethod'] = 'Recording method';
$string['recordingmethod_manual'] = 'Manual (teacher marks)';
$string['recordingmethod_self'] = 'Self-service (students mark)';
$string['recordingmethod_mixed'] = 'Mixed (both)';

// Self-service.
$string['allowself'] = 'Allow self-service';
$string['selfservice'] = 'Self-service';
$string['markattendance'] = 'Mark attendance';
$string['attendancemarked'] = 'Attendance marked successfully';
$string['attendancealreadymarked'] = 'You have already marked your attendance for this session';
$string['attendancewindow'] = 'Attendance window';
$string['windowstart'] = 'Window start';
$string['windowend'] = 'Window end';
$string['windowclosed'] = 'Attendance window is closed';
$string['windownotopen'] = 'Attendance window is not open yet';

// QR Code.
$string['qrcode'] = 'QR Code';
$string['qrenabled'] = 'Enable QR code';
$string['qrttl'] = 'QR code validity (seconds)';
$string['qrsecret'] = 'QR secret';
$string['generateqr'] = 'Generate QR code';
$string['scanqr'] = 'Scan QR code';
$string['qrexpired'] = 'QR code has expired';
$string['qrinvalid'] = 'Invalid QR code';
$string['qrscanned'] = 'QR code scanned successfully';

// Secret key.
$string['secretkey'] = 'Secret key';
$string['secretkeyenabled'] = 'Enable secret key';
$string['entersecretkey'] = 'Enter secret key';
$string['secretkeyinvalid'] = 'Invalid secret key';
$string['secretkeyexpired'] = 'Secret key has expired';

// Geolocation.
$string['geolocation'] = 'Geolocation';
$string['geoenabled'] = 'Enable geolocation';
$string['locationlat'] = 'Latitude';
$string['locationlon'] = 'Longitude';
$string['locationradius'] = 'Radius (meters)';
$string['setlocation'] = 'Set location';
$string['currentlocation'] = 'Current location';
$string['locationdenied'] = 'Location access denied';
$string['locationunavailable'] = 'Location unavailable';
$string['locationtimeout'] = 'Location request timed out';
$string['locationoutofrange'] = 'You are outside the allowed location range';
$string['locationverified'] = 'Location verified successfully';

// Mobile.
$string['mobileonly'] = 'Mobile app only';
$string['mobileonly_help'] = 'Restrict attendance to mobile applications only';
$string['mobiledevicerequired'] = 'This session requires a mobile device';

// IP restrictions.
$string['ipranges'] = 'Allowed IP ranges';
$string['ipranges_help'] = 'Comma-separated list of allowed IP addresses or ranges';
$string['ipnotallowed'] = 'Your IP address is not allowed';

// Late allowance.
$string['allowlate'] = 'Allow late attendance';
$string['lateminutes'] = 'Late allowance (minutes)';
$string['toolate'] = 'Too late to mark attendance';

// Statuses.
$string['statuses'] = 'Statuses';
$string['addstatus'] = 'Add status';
$string['editstatus'] = 'Edit status';
$string['deletestatus'] = 'Delete status';
$string['statusshortname'] = 'Abbreviation';
$string['statusdescription'] = 'Description';
$string['statuspoints'] = 'Points';
$string['statuscolor'] = 'Color';
$string['statusdefault'] = 'Default status';
$string['statusvisible'] = 'Visible';
$string['statuscreated'] = 'Status created successfully';
$string['statusupdated'] = 'Status updated successfully';
$string['statusdeleted'] = 'Status deleted successfully';
$string['statusconfirmdelete'] = 'Are you sure you want to delete this status?';

// Default statuses.
$string['status_present'] = 'Present';
$string['status_late'] = 'Late';
$string['status_excused'] = 'Excused';
$string['status_absent'] = 'Absent';

// Taking attendance.
$string['takeattendance'] = 'Take attendance';
$string['attendancetaken'] = 'Attendance taken successfully';
$string['selectstatus'] = 'Select status';
$string['note'] = 'Note';
$string['addnote'] = 'Add note';
$string['savenote'] = 'Save note';
$string['notesaved'] = 'Note saved';
$string['nostudents'] = 'No students enrolled';
$string['allpresent'] = 'Mark all present';
$string['allabsent'] = 'Mark all absent';

// Reports.
$string['reports'] = 'Reports';
$string['report'] = 'Report';
$string['viewreport'] = 'View report';
$string['studentreport'] = 'Student report';
$string['sessionreport'] = 'Session report';
$string['coursereport'] = 'Course report';
$string['summaryreport'] = 'Summary report';
$string['detailedreport'] = 'Detailed report';
$string['exportreport'] = 'Export report';
$string['exportcsv'] = 'Export as CSV';
$string['exportexcel'] = 'Export as Excel';
$string['exportpdf'] = 'Export as PDF';
$string['noreports'] = 'No reports available';

// Statistics.
$string['statistics'] = 'Statistics';
$string['attendancepercentage'] = 'Attendance percentage';
$string['sessionsattended'] = '{$a} sessions attended';
$string['totalsessions'] = 'Total sessions';
$string['attendedsessions'] = 'Attended sessions';
$string['absentedsessions'] = 'Absent sessions';
$string['latesessions'] = 'Late sessions';
$string['excusedsessions'] = 'Excused sessions';
$string['topperformers'] = 'Top performers';
$string['bottomperformers'] = 'Bottom performers';
$string['averageattendance'] = 'Average attendance';

// Flagged records.
$string['flagged'] = 'Flagged';
$string['flaggedrecords'] = 'Flagged records';
$string['flagreason'] = 'Flag reason';
$string['reviewflagged'] = 'Review flagged';
$string['approve'] = 'Approve';
$string['reject'] = 'Reject';
$string['reviewed'] = 'Reviewed';
$string['reviewedby'] = 'Reviewed by';
$string['reviewtime'] = 'Review time';
$string['noflaggedrecords'] = 'No flagged records';

// Anti-cheating.
$string['anticheating'] = 'Anti-cheating';
$string['suspiciousactivity'] = 'Suspicious activity detected';
$string['duplicateip'] = 'Duplicate IP address';
$string['duplicatelocation'] = 'Duplicate location';
$string['unusualpattern'] = 'Unusual pattern detected';

// Audit logs.
$string['logs'] = 'Audit logs';
$string['viewlogs'] = 'View logs';
$string['action'] = 'Action';
$string['user'] = 'User';
$string['target'] = 'Target';
$string['details'] = 'Details';
$string['ipaddress'] = 'IP address';
$string['useragent'] = 'User agent';
$string['timestamp'] = 'Timestamp';
$string['nologs'] = 'No logs found';

// API.
$string['api'] = 'API';
$string['apikey'] = 'API key';
$string['apitoken'] = 'API token';
$string['generatetoken'] = 'Generate token';
$string['revoketoken'] = 'Revoke token';
$string['apidocumentation'] = 'API documentation';
$string['apiendpoint'] = 'API endpoint';
$string['apirequest'] = 'API request';
$string['apiresponse'] = 'API response';

// Errors.
$string['error'] = 'Error';
$string['erroroccurred'] = 'An error occurred';
$string['invaliddata'] = 'Invalid data';
$string['invalidrequest'] = 'Invalid request';
$string['accessdenied'] = 'Access denied';
$string['notfound'] = 'Not found';
$string['alreadyexists'] = 'Already exists';
$string['cannotdelete'] = 'Cannot delete';
$string['cannotupdate'] = 'Cannot update';
$string['cannotcreate'] = 'Cannot create';

// Success messages.
$string['success'] = 'Success';
$string['changessaved'] = 'Changes saved successfully';
$string['recordcreated'] = 'Record created successfully';
$string['recordupdated'] = 'Record updated successfully';
$string['recorddeleted'] = 'Record deleted successfully';

// Privacy.
$string['privacy:metadata:attendance_plus_records'] = 'Information about user attendance records';
$string['privacy:metadata:attendance_plus_records:userid'] = 'The ID of the user';
$string['privacy:metadata:attendance_plus_records:sessionid'] = 'The ID of the session';
$string['privacy:metadata:attendance_plus_records:statusid'] = 'The attendance status';
$string['privacy:metadata:attendance_plus_records:timetaken'] = 'The time attendance was taken';
$string['privacy:metadata:attendance_plus_records:ipaddress'] = 'The IP address used';
$string['privacy:metadata:attendance_plus_records:geolat'] = 'The latitude coordinate';
$string['privacy:metadata:attendance_plus_records:geolon'] = 'The longitude coordinate';
$string['privacy:metadata:attendance_plus_logs'] = 'Audit log of attendance actions';
$string['privacy:metadata:attendance_plus_logs:userid'] = 'The ID of the user who performed the action';
$string['privacy:metadata:attendance_plus_logs:action'] = 'The action performed';
$string['privacy:metadata:attendance_plus_logs:timecreated'] = 'The time the action was performed';

// Settings.
$string['defaultqrttl'] = 'Default QR TTL';
$string['defaultqrttl_desc'] = 'Default time-to-live for QR codes in seconds';
$string['defaultgeoradius'] = 'Default geolocation radius';
$string['defaultgeoradius_desc'] = 'Default radius for geolocation verification in meters';
$string['enableapi'] = 'Enable API';
$string['enableapi_desc'] = 'Enable REST API for external integrations';
$string['ratelimit'] = 'API rate limit';
$string['ratelimit_desc'] = 'Maximum API requests per minute per user';

// Completion.
$string['completionattendance'] = 'Student must achieve attendance percentage';
$string['completionattendance_help'] = 'Minimum attendance percentage required for completion';
$string['completiondetail:attendance'] = 'Achieve attendance percentage: {$a}%';

// View page.
$string['viewattendance'] = 'View attendance';
$string['upcomingsessions'] = 'Upcoming sessions';
$string['pastsessions'] = 'Past sessions';
$string['yourstatus'] = 'Your status';
$string['yourattendance'] = 'Your attendance';
$string['overallattendance'] = 'Overall attendance';

// Dashboard.
$string['dashboard'] = 'Dashboard';
$string['teacherdashboard'] = 'Teacher dashboard';
$string['studentdashboard'] = 'Student dashboard';
$string['overview'] = 'Overview';
$string['recentactivity'] = 'Recent activity';
$string['quickactions'] = 'Quick actions';

// Notifications.
$string['notification'] = 'Notification';
$string['sessionreminder'] = 'Session reminder';
$string['sessionstarting'] = 'Session starting soon';
$string['attendancedue'] = 'Attendance due';
$string['lowattendance'] = 'Low attendance warning';
$string['attendancewarning'] = 'Your attendance is below {$a}%';

// Help.
$string['help'] = 'Help';
$string['documentation'] = 'Documentation';
$string['support'] = 'Support';
$string['about'] = 'About';
$string['version'] = 'Version';

// Additional strings for new pages.
$string['nostatuses'] = 'No statuses defined';
$string['createdefaultstatuses'] = 'Create default statuses';
$string['statusinuse'] = 'Cannot delete status - it is in use';
$string['shortname'] = 'Short name';
$string['shortnamehelp'] = '1-2 character abbreviation (e.g., P, L, A, E)';
$string['pointshelp'] = 'Points awarded for this status (0-100)';
$string['color'] = 'Color';
$string['sessioninformation'] = 'Session information';
$string['selectmethod'] = 'Select a method to mark your attendance:';
$string['scanqrdescription'] = 'Scan the QR code displayed by your teacher or enter the code manually.';
$string['enterqrcode'] = 'Enter QR code';
$string['usecamera'] = 'Use camera to scan';
$string['entersecretkeydescription'] = 'Enter the secret key provided by your teacher.';
$string['geolocationdescription'] = 'Click the button below to verify your location.';
$string['allowedradius'] = 'Allowed radius';
$string['meters'] = 'meters';
$string['getlocation'] = 'Get my location';
$string['gettinglocation'] = 'Getting location';
$string['pleasewait'] = 'Please wait';
$string['locationobtained'] = 'Location obtained successfully!';
$string['geopermissiondenied'] = 'Location permission denied. Please allow location access.';
$string['geopositionunavailable'] = 'Location information unavailable.';
$string['geotimeout'] = 'Location request timed out.';
$string['geounknownerror'] = 'An unknown error occurred while getting location.';
$string['geonotsupported'] = 'Geolocation is not supported by your browser.';
$string['cameranotsupported'] = 'Camera scanning is not yet supported in this browser.';
$string['manualqrentry'] = 'Please enter the QR code manually using the form above.';
$string['attendancemarkedsuccess'] = 'Attendance marked successfully!';
$string['recordflagged'] = 'Your record has been flagged for review due to suspicious activity.';
$string['selfservicenotallowed'] = 'Self-service attendance is not allowed for this session.';
$string['verificationfailed'] = 'Verification failed. Please try again or contact your teacher.';
$string['nostatusavailable'] = 'No attendance status available. Please contact your teacher.';
$string['norecords'] = 'No attendance records found.';
$string['detailedrecords'] = 'Detailed records';
$string['present'] = 'Present';
$string['late'] = 'Late';
$string['absent'] = 'Absent';
$string['excused'] = 'Excused';
$string['allstudents'] = 'All students';
$string['selectstudent'] = 'Select student';
$string['totalstudents'] = 'Total students';
$string['exportallcsv'] = 'Export all as CSV';
$string['geolocationrequired'] = 'Latitude and longitude are required when geolocation is enabled.';
$string['windowenderror'] = 'Window end time must be after window start time.';

// Events.
$string['eventsessioncreated'] = 'Session created';
$string['eventsessionupdated'] = 'Session updated';
$string['eventsessiondeleted'] = 'Session deleted';
$string['eventattendancetaken'] = 'Attendance taken';
$string['eventattendancemarked'] = 'Attendance marked';

// Tasks.
$string['taskrefreshqr'] = 'Refresh QR codes';
$string['taskgeneraterecurring'] = 'Generate recurring sessions';
$string['tasksendreminders'] = 'Send session reminders';
$string['taskcleanupdata'] = 'Cleanup old data';

// Additional strings.
$string['notmarked'] = 'Not marked';
