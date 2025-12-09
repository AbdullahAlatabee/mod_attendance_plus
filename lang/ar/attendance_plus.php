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
 * Arabic language strings for Attendance Plus
 *
 * @package    mod_attendance_plus
 * @copyright  2025 Your Name <your@email.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Plugin name.
$string['modulename'] = 'الحضور المتقدم';
$string['modulenameplural'] = 'الحضور المتقدم';
$string['pluginname'] = 'الحضور المتقدم';
$string['pluginadministration'] = 'إدارة الحضور المتقدم';

// Capabilities.
$string['attendance_plus:addinstance'] = 'إضافة نشاط حضور جديد';
$string['attendance_plus:view'] = 'عرض الحضور';
$string['attendance_plus:take'] = 'تسجيل الحضور';
$string['attendance_plus:managesessions'] = 'إدارة الجلسات';
$string['attendance_plus:managestatuses'] = 'إدارة الحالات';
$string['attendance_plus:viewreports'] = 'عرض التقارير';
$string['attendance_plus:viewownattendance'] = 'عرض الحضور الخاص';
$string['attendance_plus:markownattendance'] = 'تسجيل الحضور الذاتي';
$string['attendance_plus:export'] = 'تصدير بيانات الحضور';
$string['attendance_plus:override'] = 'تجاوز سجلات الحضور';
$string['attendance_plus:viewlogs'] = 'عرض سجلات التدقيق';
$string['attendance_plus:reviewflagged'] = 'مراجعة السجلات المعلمة';
$string['attendance_plus:manageapi'] = 'إدارة الوصول إلى API';
$string['attendance_plus:useapi'] = 'استخدام واجهة برمجة التطبيقات';

// General.
$string['name'] = 'الاسم';
$string['description'] = 'الوصف';
$string['settings'] = 'الإعدادات';
$string['save'] = 'حفظ';
$string['cancel'] = 'إلغاء';
$string['delete'] = 'حذف';
$string['edit'] = 'تعديل';
$string['add'] = 'إضافة';
$string['back'] = 'رجوع';
$string['continue'] = 'متابعة';
$string['confirm'] = 'تأكيد';
$string['yes'] = 'نعم';
$string['no'] = 'لا';
$string['all'] = 'الكل';
$string['none'] = 'لا شيء';
$string['select'] = 'اختيار';
$string['search'] = 'بحث';
$string['filter'] = 'تصفية';
$string['export'] = 'تصدير';
$string['import'] = 'استيراد';
$string['download'] = 'تحميل';
$string['upload'] = 'رفع';
$string['actions'] = 'الإجراءات';
$string['status'] = 'الحالة';
$string['date'] = 'التاريخ';
$string['time'] = 'الوقت';
$string['duration'] = 'المدة';
$string['from'] = 'من';
$string['to'] = 'إلى';
$string['total'] = 'المجموع';
$string['percentage'] = 'النسبة المئوية';
$string['points'] = 'النقاط';
$string['grade'] = 'الدرجة';

// Sessions.
$string['sessions'] = 'الجلسات';
$string['session'] = 'الجلسة';
$string['addsession'] = 'إضافة جلسة';
$string['editsession'] = 'تعديل الجلسة';
$string['deletesession'] = 'حذف الجلسة';
$string['sessiondate'] = 'تاريخ الجلسة';
$string['sessiontime'] = 'وقت الجلسة';
$string['sessionduration'] = 'المدة (بالدقائق)';
$string['sessiontype'] = 'نوع الجلسة';
$string['sessiontype_inperson'] = 'حضوري';
$string['sessiontype_online'] = 'عبر الإنترنت';
$string['sessiontype_hybrid'] = 'مختلط';
$string['nosessions'] = 'لا توجد جلسات';
$string['sessioncreated'] = 'تم إنشاء الجلسة بنجاح';
$string['sessionupdated'] = 'تم تحديث الجلسة بنجاح';
$string['sessiondeleted'] = 'تم حذف الجلسة بنجاح';
$string['sessionconfirmdelete'] = 'هل أنت متأكد من حذف هذه الجلسة؟';

// Recurring sessions.
$string['recurring'] = 'متكرر';
$string['addrecurringsession'] = 'إضافة جلسة متكررة';
$string['frequency'] = 'التكرار';
$string['frequency_daily'] = 'يومي';
$string['frequency_weekly'] = 'أسبوعي';
$string['frequency_monthly'] = 'شهري';
$string['interval'] = 'الفاصل الزمني';
$string['dayofweek'] = 'يوم الأسبوع';
$string['dayofmonth'] = 'يوم الشهر';
$string['startdate'] = 'تاريخ البدء';
$string['enddate'] = 'تاريخ الانتهاء';
$string['repeatevery'] = 'التكرار كل';
$string['days'] = 'أيام';
$string['weeks'] = 'أسابيع';
$string['months'] = 'أشهر';

// Recording methods.
$string['recordingmethod'] = 'طريقة التسجيل';
$string['recordingmethod_manual'] = 'يدوي (المعلم يسجل)';
$string['recordingmethod_self'] = 'خدمة ذاتية (الطلاب يسجلون)';
$string['recordingmethod_mixed'] = 'مختلط (كلاهما)';

// Self-service.
$string['allowself'] = 'السماح بالخدمة الذاتية';
$string['selfservice'] = 'خدمة ذاتية';
$string['markattendance'] = 'تسجيل الحضور';
$string['attendancemarked'] = 'تم تسجيل الحضور بنجاح';
$string['attendancealreadymarked'] = 'لقد قمت بتسجيل حضورك لهذه الجلسة بالفعل';
$string['attendancewindow'] = 'نافذة الحضور';
$string['windowstart'] = 'بداية النافذة';
$string['windowend'] = 'نهاية النافذة';
$string['windowclosed'] = 'نافذة الحضور مغلقة';
$string['windownotopen'] = 'نافذة الحضور لم تفتح بعد';

// QR Code.
$string['qrcode'] = 'رمز QR';
$string['qrenabled'] = 'تفعيل رمز QR';
$string['qrttl'] = 'صلاحية رمز QR (بالثواني)';
$string['qrsecret'] = 'سر رمز QR';
$string['generateqr'] = 'إنشاء رمز QR';
$string['scanqr'] = 'مسح رمز QR';
$string['qrexpired'] = 'انتهت صلاحية رمز QR';
$string['qrinvalid'] = 'رمز QR غير صالح';
$string['qrscanned'] = 'تم مسح رمز QR بنجاح';

// Secret key.
$string['secretkey'] = 'المفتاح السري';
$string['secretkeyenabled'] = 'تفعيل المفتاح السري';
$string['entersecretkey'] = 'أدخل المفتاح السري';
$string['secretkeyinvalid'] = 'المفتاح السري غير صالح';
$string['secretkeyexpired'] = 'انتهت صلاحية المفتاح السري';

// Geolocation.
$string['geolocation'] = 'الموقع الجغرافي';
$string['geoenabled'] = 'تفعيل الموقع الجغرافي';
$string['locationlat'] = 'خط العرض';
$string['locationlon'] = 'خط الطول';
$string['locationradius'] = 'نطاق الموقع (بالمتر)';
$string['setlocation'] = 'تحديد الموقع';
$string['currentlocation'] = 'الموقع الحالي';
$string['locationdenied'] = 'تم رفض الوصول إلى الموقع';
$string['locationunavailable'] = 'الموقع غير متاح';
$string['locationtimeout'] = 'انتهت مهلة طلب الموقع';
$string['locationoutofrange'] = 'أنت خارج نطاق الموقع المسموح';
$string['locationverified'] = 'تم التحقق من الموقع بنجاح';

// Mobile.
$string['mobileonly'] = 'تطبيق الجوال فقط';
$string['mobileonly_help'] = 'تقييد الحضور على تطبيقات الجوال فقط';
$string['mobiledevicerequired'] = 'هذه الجلسة تتطلب جهاز جوال';

// IP restrictions.
$string['ipranges'] = 'نطاقات IP المسموحة';
$string['ipranges_help'] = 'قائمة مفصولة بفواصل من عناوين IP أو النطاقات المسموحة';
$string['ipnotallowed'] = 'عنوان IP الخاص بك غير مسموح';

// Late allowance.
$string['allowlate'] = 'السماح بالحضور المتأخر';
$string['lateminutes'] = 'مهلة التأخير (بالدقائق)';
$string['toolate'] = 'فات الأوان لتسجيل الحضور';

// Statuses.
$string['statuses'] = 'الحالات';
$string['addstatus'] = 'إضافة حالة';
$string['editstatus'] = 'تعديل الحالة';
$string['deletestatus'] = 'حذف الحالة';
$string['statusshortname'] = 'الاختصار';
$string['statusdescription'] = 'الوصف';
$string['statuspoints'] = 'النقاط';
$string['statuscolor'] = 'اللون';
$string['statusdefault'] = 'الحالة الافتراضية';
$string['statusvisible'] = 'مرئي';
$string['statuscreated'] = 'تم إنشاء الحالة بنجاح';
$string['statusupdated'] = 'تم تحديث الحالة بنجاح';
$string['statusdeleted'] = 'تم حذف الحالة بنجاح';
$string['statusconfirmdelete'] = 'هل أنت متأكد من حذف هذه الحالة؟';

// Default statuses.
$string['status_present'] = 'حاضر';
$string['status_late'] = 'متأخر';
$string['status_excused'] = 'معذور';
$string['status_absent'] = 'غائب';

// Taking attendance.
$string['takeattendance'] = 'تسجيل الحضور';
$string['attendancetaken'] = 'تم تسجيل الحضور بنجاح';
$string['selectstatus'] = 'اختر الحالة';
$string['note'] = 'ملاحظة';
$string['addnote'] = 'إضافة ملاحظة';
$string['savenote'] = 'حفظ الملاحظة';
$string['notesaved'] = 'تم حفظ الملاحظة';
$string['nostudents'] = 'لا يوجد طلاب مسجلين';
$string['allpresent'] = 'تعليم الكل حاضر';
$string['allabsent'] = 'تعليم الكل غائب';

// Reports.
$string['reports'] = 'التقارير';
$string['report'] = 'تقرير';
$string['viewreport'] = 'عرض التقرير';
$string['studentreport'] = 'تقرير الطالب';
$string['sessionreport'] = 'تقرير الجلسة';
$string['coursereport'] = 'تقرير المقرر';
$string['summaryreport'] = 'تقرير ملخص';
$string['detailedreport'] = 'تقرير مفصل';
$string['exportreport'] = 'تصدير التقرير';
$string['exportcsv'] = 'تصدير كـ CSV';
$string['exportexcel'] = 'تصدير كـ Excel';
$string['exportpdf'] = 'تصدير كـ PDF';
$string['noreports'] = 'لا توجد تقارير متاحة';

// Statistics.
$string['statistics'] = 'الإحصائيات';
$string['attendancepercentage'] = 'نسبة الحضور';
$string['sessionsattended'] = '{$a} جلسات حضور';
$string['totalsessions'] = 'إجمالي الجلسات';
$string['attendedsessions'] = 'الجلسات المحضورة';
$string['absentedsessions'] = 'الجلسات الغائبة';
$string['latesessions'] = 'الجلسات المتأخرة';
$string['excusedsessions'] = 'الجلسات المعذورة';
$string['topperformers'] = 'أفضل الطلاب';
$string['bottomperformers'] = 'أسوأ الطلاب';
$string['averageattendance'] = 'متوسط الحضور';

// Flagged records.
$string['flagged'] = 'معلّم';
$string['flaggedrecords'] = 'السجلات المعلمة';
$string['flagreason'] = 'سبب التعليم';
$string['reviewflagged'] = 'مراجعة المعلم';
$string['approve'] = 'موافقة';
$string['reject'] = 'رفض';
$string['reviewed'] = 'تمت المراجعة';
$string['reviewedby'] = 'راجعه';
$string['reviewtime'] = 'وقت المراجعة';
$string['noflaggedrecords'] = 'لا توجد سجلات معلمة';

// Anti-cheating.
$string['anticheating'] = 'مكافحة الغش';
$string['suspiciousactivity'] = 'تم اكتشاف نشاط مشبوه';
$string['duplicateip'] = 'عنوان IP مكرر';
$string['duplicatelocation'] = 'موقع مكرر';
$string['unusualpattern'] = 'تم اكتشاف نمط غير عادي';

// Audit logs.
$string['logs'] = 'سجلات التدقيق';
$string['viewlogs'] = 'عرض السجلات';
$string['action'] = 'الإجراء';
$string['user'] = 'المستخدم';
$string['target'] = 'الهدف';
$string['details'] = 'التفاصيل';
$string['ipaddress'] = 'عنوان IP';
$string['useragent'] = 'وكيل المستخدم';
$string['timestamp'] = 'الطابع الزمني';
$string['nologs'] = 'لا توجد سجلات';

// API.
$string['api'] = 'واجهة برمجة التطبيقات';
$string['apikey'] = 'مفتاح API';
$string['apitoken'] = 'رمز API';
$string['generatetoken'] = 'إنشاء رمز';
$string['revoketoken'] = 'إلغاء الرمز';
$string['apidocumentation'] = 'توثيق API';
$string['apiendpoint'] = 'نقطة نهاية API';
$string['apirequest'] = 'طلب API';
$string['apiresponse'] = 'استجابة API';

// Errors.
$string['error'] = 'خطأ';
$string['erroroccurred'] = 'حدث خطأ';
$string['invaliddata'] = 'بيانات غير صالحة';
$string['invalidrequest'] = 'طلب غير صالح';
$string['accessdenied'] = 'تم رفض الوصول';
$string['notfound'] = 'غير موجود';
$string['alreadyexists'] = 'موجود بالفعل';
$string['cannotdelete'] = 'لا يمكن الحذف';
$string['cannotupdate'] = 'لا يمكن التحديث';
$string['cannotcreate'] = 'لا يمكن الإنشاء';

// Success messages.
$string['success'] = 'نجاح';
$string['changessaved'] = 'تم حفظ التغييرات بنجاح';
$string['recordcreated'] = 'تم إنشاء السجل بنجاح';
$string['recordupdated'] = 'تم تحديث السجل بنجاح';
$string['recorddeleted'] = 'تم حذف السجل بنجاح';

// Privacy.
$string['privacy:metadata:attendance_plus_records'] = 'معلومات حول سجلات حضور المستخدم';
$string['privacy:metadata:attendance_plus_records:userid'] = 'معرف المستخدم';
$string['privacy:metadata:attendance_plus_records:sessionid'] = 'معرف الجلسة';
$string['privacy:metadata:attendance_plus_records:statusid'] = 'حالة الحضور';
$string['privacy:metadata:attendance_plus_records:timetaken'] = 'وقت تسجيل الحضور';
$string['privacy:metadata:attendance_plus_records:ipaddress'] = 'عنوان IP المستخدم';
$string['privacy:metadata:attendance_plus_records:geolat'] = 'إحداثي خط العرض';
$string['privacy:metadata:attendance_plus_records:geolon'] = 'إحداثي خط الطول';
$string['privacy:metadata:attendance_plus_logs'] = 'سجل تدقيق إجراءات الحضور';
$string['privacy:metadata:attendance_plus_logs:userid'] = 'معرف المستخدم الذي قام بالإجراء';
$string['privacy:metadata:attendance_plus_logs:action'] = 'الإجراء المنفذ';
$string['privacy:metadata:attendance_plus_logs:timecreated'] = 'وقت تنفيذ الإجراء';

// Settings.
$string['defaultqrttl'] = 'صلاحية QR الافتراضية';
$string['defaultqrttl_desc'] = 'الوقت الافتراضي لصلاحية رموز QR بالثواني';
$string['defaultgeoradius'] = 'نطاق الموقع الافتراضي';
$string['defaultgeoradius_desc'] = 'النطاق الافتراضي للتحقق من الموقع الجغرافي بالمتر';
$string['enableapi'] = 'تفعيل API';
$string['enableapi_desc'] = 'تفعيل واجهة برمجة التطبيقات REST للتكاملات الخارجية';
$string['ratelimit'] = 'حد معدل API';
$string['ratelimit_desc'] = 'الحد الأقصى لطلبات API في الدقيقة لكل مستخدم';

// Completion.
$string['completionattendance'] = 'يجب على الطالب تحقيق نسبة حضور';
$string['completionattendance_help'] = 'الحد الأدنى لنسبة الحضور المطلوبة للإكمال';
$string['completiondetail:attendance'] = 'تحقيق نسبة حضور: {$a}%';

// View page.
$string['viewattendance'] = 'عرض الحضور';
$string['upcomingsessions'] = 'الجلسات القادمة';
$string['pastsessions'] = 'الجلسات السابقة';
$string['yourstatus'] = 'حالتك';
$string['yourattendance'] = 'حضورك';
$string['overallattendance'] = 'الحضور الإجمالي';

// Dashboard.
$string['dashboard'] = 'لوحة التحكم';
$string['teacherdashboard'] = 'لوحة تحكم المعلم';
$string['studentdashboard'] = 'لوحة تحكم الطالب';
$string['overview'] = 'نظرة عامة';
$string['recentactivity'] = 'النشاط الأخير';
$string['quickactions'] = 'إجراءات سريعة';

// Notifications.
$string['notification'] = 'إشعار';
$string['sessionreminder'] = 'تذكير بالجلسة';
$string['sessionstarting'] = 'الجلسة ستبدأ قريباً';
$string['attendancedue'] = 'الحضور مستحق';
$string['lowattendance'] = 'تحذير حضور منخفض';
$string['attendancewarning'] = 'حضورك أقل من {$a}%';

// Help.
$string['help'] = 'مساعدة';
$string['documentation'] = 'التوثيق';
$string['support'] = 'الدعم';
$string['about'] = 'حول';
$string['version'] = 'الإصدار';

// نصوص إضافية للصفحات الجديدة.
$string['nostatuses'] = 'لا توجد حالات معرّفة';
$string['createdefaultstatuses'] = 'إنشاء الحالات الافتراضية';
$string['statusinuse'] = 'لا يمكن حذف الحالة - إنها قيد الاستخدام';
$string['shortname'] = 'الاسم المختصر';
$string['shortnamehelp'] = 'اختصار من 1-2 حرف (مثل: ح، م، ع، غ)';
$string['pointshelp'] = 'النقاط الممنوحة لهذه الحالة (0-100)';
$string['color'] = 'اللون';
$string['sessioninformation'] = 'معلومات الجلسة';
$string['selectmethod'] = 'اختر طريقة لتسجيل حضورك:';
$string['scanqrdescription'] = 'امسح رمز QR المعروض من معلمك أو أدخل الرمز يدوياً.';
$string['enterqrcode'] = 'أدخل رمز QR';
$string['usecamera'] = 'استخدم الكاميرا للمسح';
$string['entersecretkeydescription'] = 'أدخل المفتاح السري المقدم من معلمك.';
$string['geolocationdescription'] = 'اضغط على الزر أدناه للتحقق من موقعك.';
$string['allowedradius'] = 'النطاق المسموح';
$string['meters'] = 'متر';
$string['getlocation'] = 'الحصول على موقعي';
$string['gettinglocation'] = 'جارٍ الحصول على الموقع';
$string['pleasewait'] = 'يرجى الانتظار';
$string['locationobtained'] = 'تم الحصول على الموقع بنجاح!';
$string['geopermissiondenied'] = 'تم رفض إذن الموقع. يرجى السماح بالوصول إلى الموقع.';
$string['geopositionunavailable'] = 'معلومات الموقع غير متاحة.';
$string['geotimeout'] = 'انتهت مهلة طلب الموقع.';
$string['geounknownerror'] = 'حدث خطأ غير معروف أثناء الحصول على الموقع.';
$string['geonotsupported'] = 'الموقع الجغرافي غير مدعوم في متصفحك.';
$string['cameranotsupported'] = 'مسح الكاميرا غير مدعوم بعد في هذا المتصفح.';
$string['manualqrentry'] = 'يرجى إدخال رمز QR يدوياً باستخدام النموذج أعلاه.';
$string['attendancemarkedsuccess'] = 'تم تسجيل الحضور بنجاح!';
$string['recordflagged'] = 'تم تعليم سجلك للمراجعة بسبب نشاط مشبوه.';
$string['selfservicenotallowed'] = 'الحضور الذاتي غير مسموح لهذه الجلسة.';
$string['verificationfailed'] = 'فشل التحقق. يرجى المحاولة مرة أخرى أو الاتصال بمعلمك.';
$string['nostatusavailable'] = 'لا توجد حالة حضور متاحة. يرجى الاتصال بمعلمك.';
$string['norecords'] = 'لم يتم العثور على سجلات حضور.';
$string['detailedrecords'] = 'السجلات التفصيلية';
$string['present'] = 'حاضر';
$string['late'] = 'متأخر';
$string['absent'] = 'غائب';
$string['excused'] = 'معذور';
$string['allstudents'] = 'جميع الطلاب';
$string['selectstudent'] = 'اختر طالب';
$string['totalstudents'] = 'إجمالي الطلاب';
$string['exportallcsv'] = 'تصدير الكل كـ CSV';
$string['geolocationrequired'] = 'خط العرض وخط الطول مطلوبان عند تفعيل الموقع الجغرافي.';
$string['windowenderror'] = 'يجب أن يكون وقت نهاية النافذة بعد وقت بداية النافذة.';

// الأحداث.
$string['eventsessioncreated'] = 'تم إنشاء الجلسة';
$string['eventsessionupdated'] = 'تم تحديث الجلسة';
$string['eventsessiondeleted'] = 'تم حذف الجلسة';
$string['eventattendancetaken'] = 'تم تسجيل الحضور';
$string['eventattendancemarked'] = 'تم تعليم الحضور';

// المهام.
$string['taskrefreshqr'] = 'تحديث رموز QR';
$string['taskgeneraterecurring'] = 'إنشاء الجلسات المتكررة';
$string['tasksendreminders'] = 'إرسال تذكيرات الجلسات';
$string['taskcleanupdata'] = 'تنظيف البيانات القديمة';

// نصوص إضافية.
$string['notmarked'] = 'غير مسجل';
