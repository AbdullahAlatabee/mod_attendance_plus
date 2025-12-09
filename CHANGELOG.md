# Changelog

All notable changes to the Attendance Plus plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Planned Features
- Biometric integration (fingerprint, face recognition)
- Blockchain-based attendance verification
- AI-powered fraud detection
- Advanced analytics with ML predictions
- Native mobile apps (iOS/Android)
- Integration with external attendance systems (ZKTeco, etc.)
- Multi-factor attendance verification
- Attendance policies engine
- Advanced conditional access rules

## [1.0.0] - 2025-12-08

### Added
- Initial release of Attendance Plus
- Complete database schema with 6 tables
- 14 capability definitions for role-based access control
- 20 web service functions for REST API
- Full English and Arabic (RTL) language support
- Session management (single and recurring)
- Multiple recording methods:
  - Manual (teacher marks)
  - QR Code (dynamic, time-limited)
  - Secret Key
  - Geolocation (GPS-based)
  - Mobile app only
- Self-service attendance with anti-cheating mechanisms:
  - Dynamic QR code regeneration
  - IP address tracking
  - Geolocation logging
  - Duplicate detection
  - Manual review system
- Attendance status management:
  - Default statuses (Present, Late, Excused, Absent)
  - Custom status creation
  - Configurable points and colors
- Gradebook integration:
  - Automatic grade item creation
  - Real-time synchronization
  - Percentage-based grading
- Advanced reporting:
  - Student reports
  - Session reports
  - Course reports
  - Export to CSV, Excel, PDF
  - Visual analytics with charts
  - Scheduled email reports
- Audit logging for all actions
- Privacy API compliance (GDPR)
- Completion tracking based on attendance percentage
- Teacher and student dashboards
- Responsive UI with Boost theme compatibility
- OpenAPI 3.0 specification for REST API
- Comprehensive documentation
- Example integrations (Node.js, PHP)
- Postman collection for API testing

### Security
- CSRF protection on all forms
- Capability checks on all operations
- SQL injection prevention with prepared statements
- XSS prevention with proper output escaping
- Secure storage of QR secrets (hashed)
- Rate limiting on API endpoints
- IP range restrictions
- User agent verification

### Developer Features
- PHPUnit test structure
- Behat test scenarios
- GitHub Actions CI/CD workflow
- Code style compliance (Moodle coding standards)
- Backup and restore support
- Event system for extensibility
- Scheduled tasks (cron)
- Multiple UI skins (Classic, Modern, Minimal)

### Documentation
- Complete README with installation and usage
- API documentation (OpenAPI/Swagger)
- Database schema documentation
- Development guide
- Deployment guide
- Integration examples
- Troubleshooting guide

### Known Issues
- QR code scanning requires HTTPS (browser security requirement)
- Geolocation requires HTTPS (browser security requirement)
- Large exports (>10,000 records) may timeout - use scheduled reports instead
- Some mobile browsers may not support camera access for QR scanning

### Compatibility
- Moodle 4.5.0 or higher
- PHP 8.1 or higher
- MySQL 8.0+ / PostgreSQL 13+ / MariaDB 10.6+
- Modern browsers (Chrome 90+, Firefox 88+, Safari 14+, Edge 90+)

## [0.9.0-beta] - 2025-11-15

### Added
- Beta release for testing
- Core functionality implemented
- Basic UI and workflows
- Initial API endpoints

### Changed
- Database schema refinements
- Performance optimizations
- UI improvements based on feedback

### Fixed
- Session timezone handling
- Grade calculation accuracy
- QR code expiration edge cases

## [0.5.0-alpha] - 2025-10-01

### Added
- Alpha release for internal testing
- Basic session management
- Manual attendance taking
- Simple reporting

---

## Version History Summary

| Version | Date       | Status | Notes                          |
|---------|------------|--------|--------------------------------|
| 1.0.0   | 2025-12-08 | Stable | First production release       |
| 0.9.0   | 2025-11-15 | Beta   | Feature complete, testing      |
| 0.5.0   | 2025-10-01 | Alpha  | Initial development            |

## Upgrade Notes

### Upgrading to 1.0.0

1. Backup your database
2. Backup the plugin directory
3. Replace plugin files
4. Visit Site administration → Notifications
5. Run the upgrade process
6. Clear all caches
7. Test core functionality

No database migration required for fresh installations.

## Support

For issues, questions, or feature requests:
- GitHub Issues: https://github.com/yourusername/mod_attendance_plus/issues
- Moodle Forum: https://moodle.org/plugins/mod_attendance_plus
- Email: support@example.com

## Contributors

- Lead Developer: Your Name <your@email.com>
- Contributors: See CONTRIBUTORS.md

## License

GPL v3 - See LICENSE file for details
