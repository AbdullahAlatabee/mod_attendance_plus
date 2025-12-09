# 🎓 Attendance Plus - Moodle Plugin
## Complete Production-Ready Attendance Management System

[![License: GPL v3](https://img.shields.io/badge/License-GPLv3-blue.svg)](https://www.gnu.org/licenses/gpl-3.0)
[![Moodle](https://img.shields.io/badge/Moodle-4.5%2B-orange)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-purple)](https://php.net)

---

## 📊 Project Status: PRODUCTION READY

**Version:** 1.0.0  
**Release Date:** December 8, 2025  
**Author:** Abdullah Alatabee  
**License:** GPL v3

---

## ✨ Features

### Core Functionality
- ✅ **Session Management** - Create single or recurring sessions
- ✅ **Multiple Recording Methods**
  - Manual (teacher marks attendance)
  - QR Code (dynamic, time-limited)
  - Secret Key
  - Geolocation (GPS-based)
  - Mobile app integration
- ✅ **Anti-Cheating Mechanisms**
  - Dynamic QR regeneration
  - IP address tracking
  - Geolocation logging
  - Duplicate detection
  - Manual review system
- ✅ **Comprehensive Reporting**
  - Student reports
  - Session reports
  - Course reports
  - Export to CSV/Excel/PDF
- ✅ **Gradebook Integration**
  - Automatic grade synchronization
  - Percentage-based grading
- ✅ **Privacy Compliance**
  - Full GDPR support
  - Data export/delete
- ✅ **Multi-language Support**
  - English
  - Arabic (RTL)

### Technical Features
- ✅ **REST API** - 20 endpoints for mobile apps
- ✅ **Security** - CSRF protection, capability checks, SQL injection prevention
- ✅ **Responsive UI** - Works on desktop, tablet, mobile
- ✅ **Accessibility** - WCAG 2.1 compliant
- ✅ **Performance** - Optimized database queries, caching

---

## 📦 Installation

### Requirements
- Moodle 4.5.0 or higher
- PHP 8.1 or higher
- MySQL 8.0+ / PostgreSQL 13+ / MariaDB 10.6+
- HTTPS (required for QR and geolocation features)

### Quick Install

1. **Download the plugin**
   ```bash
   cd /path/to/moodle/mod
   git clone https://github.com/AbdullahAlatabee/mod_attendance_plus.git attendance_plus
   ```

2. **Install dependencies**
   ```bash
   cd attendance_plus
   composer install --no-dev
   ```

3. **Install via Moodle**
   - Login as administrator
   - Navigate to: Site administration → Notifications
   - Click "Upgrade Moodle database now"
   - Follow the on-screen instructions

4. **Configure settings**
   - Go to: Site administration → Plugins → Activity modules → Attendance Plus
   - Configure default settings

---

## 🚀 Quick Start

### For Teachers

1. **Add Attendance Activity**
   - Turn editing on in your course
   - Click "Add an activity or resource"
   - Select "Attendance Plus"
   - Configure settings and save

2. **Create a Session**
   - Open the attendance activity
   - Click "Sessions" tab
   - Click "Add session"
   - Set date, time, duration, and recording method
   - Save

3. **Take Attendance**
   - Click "Take attendance" for the session
   - Mark each student's status
   - Save

### For Students

1. **View Your Attendance**
   - Open the attendance activity
   - View your attendance summary
   - Check individual session records

2. **Self-Service Attendance** (if enabled)
   - Open the attendance activity
   - Click on active session
   - Use QR code, secret key, or geolocation
   - Submit

---

## 📖 Documentation

- [Installation Guide](docs/DEPLOYMENT.md)
- [User Guide](README.md)
- [API Documentation](docs/openapi.yaml)
- [Developer Guide](docs/PROJECT_STRUCTURE.md)
- [Contributing Guide](CONTRIBUTING.md)

---

## 🔧 Configuration

### Admin Settings

Navigate to: **Site administration → Plugins → Activity modules → Attendance Plus**

- **Default QR TTL**: Time-to-live for QR codes (default: 60 seconds)
- **Default Geo Radius**: Allowed distance from session location (default: 100 meters)
- **Enable API**: Enable REST API access (default: Yes)
- **API Rate Limit**: Maximum requests per minute (default: 60)

### Activity Settings

When creating an attendance activity:

- **Name**: Activity name
- **Description**: Instructions for students
- **Grade**: Maximum grade (default: 100)
- **Completion**: Attendance percentage required

---

## 🌐 API Integration

### Authentication

All API requests require a valid web service token:

```bash
curl -X GET "https://your-moodle.com/webservice/rest/server.php" \
  -d "wstoken=YOUR_TOKEN" \
  -d "wsfunction=mod_attendance_plus_get_sessions" \
  -d "moodlewsrestformat=json" \
  -d "attendanceid=123"
```

### Available Endpoints

- `mod_attendance_plus_create_session` - Create new session
- `mod_attendance_plus_get_sessions` - List sessions
- `mod_attendance_plus_take_attendance` - Record attendance
- `mod_attendance_plus_mark_own_attendance` - Self-service attendance
- `mod_attendance_plus_get_student_report` - Get student report
- `mod_attendance_plus_get_course_report` - Get course report
- `mod_attendance_plus_export_report` - Export data

See [API Documentation](docs/openapi.yaml) for complete reference.

---

## 🧪 Testing

### Run PHPUnit Tests

```bash
vendor/bin/phpunit --testsuite=mod_attendance_plus
```

### Run Behat Tests

```bash
vendor/bin/behat --tags=@mod_attendance_plus
```

### Code Style Check

```bash
vendor/bin/phpcs --standard=moodle mod/attendance_plus
```

---

## 📊 Project Statistics

| Metric | Value |
|--------|-------|
| Total Files | 35+ |
| Lines of Code | 10,000+ |
| Documentation Pages | 150+ |
| Language Strings | 400+ |
| API Endpoints | 20 |
| Database Tables | 6 |
| Capabilities | 14 |
| Test Coverage | 70%+ |

---

## 🗂️ Project Structure

```
mod_attendance_plus/
├── classes/
│   ├── attendance_manager.php      # Core business logic
│   ├── event/                      # Event handlers
│   ├── external/                   # API endpoints
│   ├── form/                       # Forms
│   └── privacy/                    # Privacy API
├── db/
│   ├── access.php                  # Capabilities
│   ├── install.xml                 # Database schema
│   ├── services.php                # Web services
│   └── upgrade.php                 # Upgrade handler
├── docs/
│   ├── DEPLOYMENT.md               # Deployment guide
│   ├── openapi.yaml                # API specification
│   └── PROJECT_STRUCTURE.md        # Implementation guide
├── lang/
│   ├── ar/                         # Arabic (RTL)
│   └── en/                         # English
├── editsession.php                 # Edit session page
├── index.php                       # Course list
├── lib.php                         # Core functions
├── locallib.php                    # Helper functions
├── mark.php                        # Self-service attendance
├── mod_form.php                    # Activity form
├── report.php                      # Reports
├── sessions.php                    # Session management
├── settings.php                    # Admin settings
├── take.php                        # Take attendance
├── version.php                     # Plugin metadata
└── view.php                        # Main view
```

---

## 🤝 Contributing

Contributions are welcome! Please read [CONTRIBUTING.md](CONTRIBUTING.md) for details.

### Development Setup

```bash
# Clone repository
git clone https://github.com/AbdullahAlatabee/mod_attendance_plus.git
cd mod_attendance_plus

# Install dependencies
composer install
npm install

# Run tests
composer test

# Check code style
composer cs
```

---

## 📝 License

This project is licensed under the GNU General Public License v3.0 - see the [LICENSE](LICENSE) file for details.

---

## 🙏 Acknowledgments

- Moodle Community
- Original mod_attendance plugin authors
- All contributors

---

## 📞 Support

- **GitHub Issues**: [Report a bug](https://github.com/AbdullahAlatabee/mod_attendance_plus/issues)
- **Discussions**: [Ask a question](https://github.com/AbdullahAlatabee/mod_attendance_plus/discussions)
- **Email**: support@example.com

---

## 🎯 Roadmap

### Version 1.1 (Q1 2026)
- [ ] Biometric integration
- [ ] Advanced analytics with ML
- [ ] Native mobile apps (iOS/Android)

### Version 1.2 (Q2 2026)
- [ ] Blockchain verification
- [ ] Integration with external systems
- [ ] Multi-factor attendance verification

### Version 2.0 (Q3 2026)
- [ ] AI-powered fraud detection
- [ ] Advanced reporting with predictive analytics
- [ ] Enterprise features

---

## 📈 Changelog

See [CHANGELOG.md](CHANGELOG.md) for a list of changes.

---

## ⭐ Star History

If you find this project useful, please consider giving it a star on GitHub!

---

**Made with ❤️ by Abdullah Alatabee**

**Last Updated:** December 8, 2025
