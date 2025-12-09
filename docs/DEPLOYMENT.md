# Attendance Plus - Deployment Guide

This guide provides step-by-step instructions for deploying the Attendance Plus plugin in production environments.

## Table of Contents

1. [Pre-Deployment Checklist](#pre-deployment-checklist)
2. [Installation](#installation)
3. [Configuration](#configuration)
4. [Web Services Setup](#web-services-setup)
5. [Security Hardening](#security-hardening)
6. [Performance Optimization](#performance-optimization)
7. [Backup Strategy](#backup-strategy)
8. [Monitoring](#monitoring)
9. [Troubleshooting](#troubleshooting)

## Pre-Deployment Checklist

### System Requirements

- [ ] Moodle 4.5.0 or higher installed
- [ ] PHP 8.1 or higher with required extensions:
  - [ ] mbstring
  - [ ] gd (for QR code generation)
  - [ ] curl
  - [ ] json
  - [ ] openssl
  - [ ] zip
- [ ] Database: MySQL 8.0+ / PostgreSQL 13+ / MariaDB 10.6+
- [ ] Web server: Apache 2.4+ or Nginx 1.18+
- [ ] HTTPS enabled (required for QR and geolocation features)
- [ ] Minimum 256MB PHP memory limit (512MB recommended)
- [ ] 50MB free disk space for plugin files

### Pre-Installation Tasks

- [ ] Backup entire Moodle installation
- [ ] Backup database
- [ ] Test in staging environment first
- [ ] Review server logs for any existing issues
- [ ] Ensure maintenance window is scheduled
- [ ] Notify users of planned downtime

## Installation

### Method 1: Via Moodle Plugin Installer (Recommended)

1. **Download the plugin:**
   ```bash
   wget https://github.com/yourusername/mod_attendance_plus/releases/download/v1.0.0/attendance_plus.zip
   ```

2. **Login as administrator**

3. **Navigate to:**
   ```
   Site administration → Plugins → Install plugins
   ```

4. **Upload ZIP file**

5. **Click "Install plugin from the ZIP file"**

6. **Follow on-screen instructions**

7. **Verify installation:**
   ```
   Site administration → Plugins → Activity modules → Attendance Plus
   ```

### Method 2: Manual Installation

1. **Extract files:**
   ```bash
   cd /path/to/moodle
   unzip attendance_plus.zip -d mod/
   ```

2. **Set permissions:**
   ```bash
   chown -R www-data:www-data mod/attendance_plus
   chmod -R 755 mod/attendance_plus
   ```

3. **Login as administrator**

4. **Navigate to:**
   ```
   Site administration → Notifications
   ```

5. **Click "Upgrade Moodle database now"**

6. **Verify installation**

### Method 3: Git Clone (Development)

```bash
cd /path/to/moodle/mod
git clone https://github.com/yourusername/mod_attendance_plus.git attendance_plus
cd attendance_plus
git checkout v1.0.0
composer install --no-dev
npm install --production
npm run build
```

## Configuration

### Plugin Settings

Navigate to: **Site administration → Plugins → Activity modules → Attendance Plus**

#### Default QR TTL
```
Recommended: 60 seconds
Range: 30-300 seconds
```
- Lower values = more secure, more frequent refreshes
- Higher values = less secure, fewer refreshes

#### Default Geolocation Radius
```
Recommended: 100 meters
Range: 10-1000 meters
```
- Adjust based on your campus/classroom size
- Consider GPS accuracy limitations (typically 5-50 meters)

#### Enable API
```
Recommended: Yes (if using mobile apps)
Default: Yes
```

#### API Rate Limit
```
Recommended: 60 requests/minute
Range: 10-1000
```
- Adjust based on expected API usage
- Monitor and adjust as needed

### Course-Level Settings

When creating an attendance activity:

1. **Name:** Descriptive name (e.g., "CS101 Attendance")
2. **Description:** Course-specific instructions
3. **Grade:** Maximum grade (default: 100)
4. **Completion:** Set attendance percentage requirement

### Default Statuses

The plugin creates 4 default statuses:
- **Present (P):** 100 points, green
- **Late (L):** 75 points, yellow
- **Excused (E):** 100 points, blue
- **Absent (A):** 0 points, red

Customize these in each attendance activity as needed.

## Web Services Setup

### Enable Web Services

1. **Navigate to:**
   ```
   Site administration → Advanced features
   ```

2. **Enable:**
   - [x] Enable web services
   - [x] Enable mobile web services (if using mobile apps)

3. **Save changes**

### Create Service User (Recommended)

1. **Create dedicated user:**
   ```
   Site administration → Users → Add a new user
   ```
   - Username: `api_attendance`
   - Email: `api@yourdomain.com`
   - Password: Strong password (store securely)

2. **Assign role:**
   - Create custom role with only required capabilities
   - Or use existing role (e.g., Teacher)

### Generate Token

1. **Navigate to:**
   ```
   Site administration → Server → Manage tokens
   ```

2. **Create token:**
   - User: Select service user
   - Service: Attendance Plus API
   - Valid until: Set expiration (or leave empty)
   - IP restriction: Recommended for security

3. **Save token securely:**
   ```
   Token: abc123def456...
   ```

### Configure OAuth2 (Optional)

For more secure authentication:

1. **Navigate to:**
   ```
   Site administration → Server → OAuth 2 services
   ```

2. **Create new service**

3. **Configure client credentials**

4. **Test authentication**

### Test API

```bash
curl -X POST "https://your-moodle.com/webservice/rest/server.php" \
  -d "wstoken=YOUR_TOKEN" \
  -d "wsfunction=mod_attendance_plus_get_sessions" \
  -d "moodlewsrestformat=json" \
  -d "attendanceid=1"
```

Expected response:
```json
{
  "sessions": [],
  "total": 0
}
```

## Security Hardening

### HTTPS Configuration

**Apache:**
```apache
<VirtualHost *:443>
    ServerName your-moodle.com
    
    SSLEngine on
    SSLCertificateFile /path/to/cert.pem
    SSLCertificateKeyFile /path/to/key.pem
    
    # Force HTTPS
    Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
    
    # Other security headers
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-XSS-Protection "1; mode=block"
</VirtualHost>

<VirtualHost *:80>
    ServerName your-moodle.com
    Redirect permanent / https://your-moodle.com/
</VirtualHost>
```

**Nginx:**
```nginx
server {
    listen 443 ssl http2;
    server_name your-moodle.com;
    
    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/key.pem;
    
    # Force HTTPS
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
    
    # Other security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    
    # ... rest of configuration
}

server {
    listen 80;
    server_name your-moodle.com;
    return 301 https://$server_name$request_uri;
}
```

### IP Restrictions

Restrict API access by IP:

```php
// In config.php
$CFG->webserviceprotocols = ['rest'];
$CFG->webservice_rest_ipwhitelist = '192.168.1.0/24,10.0.0.0/8';
```

### Rate Limiting

**Nginx:**
```nginx
limit_req_zone $binary_remote_addr zone=api:10m rate=60r/m;

location /webservice/rest/server.php {
    limit_req zone=api burst=10 nodelay;
    # ... rest of configuration
}
```

**Apache (mod_ratelimit):**
```apache
<Location /webservice/rest/server.php>
    SetOutputFilter RATE_LIMIT
    SetEnv rate-limit 60
</Location>
```

### Database Security

1. **Use separate database user for Moodle**
2. **Grant only required privileges:**
   ```sql
   GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER 
   ON moodle.* TO 'moodleuser'@'localhost';
   ```
3. **Use strong passwords**
4. **Enable SSL for database connections**

## Performance Optimization

### Database Indexing

Indexes are created automatically during installation. Verify:

```sql
SHOW INDEX FROM mdl_attendance_plus_records;
SHOW INDEX FROM mdl_attendance_plus_sessions;
```

### Caching

Enable Moodle caching:

```
Site administration → Plugins → Caching → Configuration
```

Recommended cache stores:
- **Application:** File or Redis
- **Session:** Database or Redis
- **Request:** Static

### PHP OpCode Caching

Enable OPcache in `php.ini`:

```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000
opcache.revalidate_freq=60
```

### Database Query Optimization

Monitor slow queries:

```sql
-- MySQL
SET GLOBAL slow_query_log = 'ON';
SET GLOBAL long_query_time = 2;

-- PostgreSQL
ALTER SYSTEM SET log_min_duration_statement = 2000;
```

### CDN for Static Assets

Configure CDN for JavaScript and CSS:

```php
// In config.php
$CFG->themedir = 'https://cdn.yourdomain.com/theme';
```

## Backup Strategy

### Automated Backups

**Database:**
```bash
#!/bin/bash
# /usr/local/bin/backup-moodle-db.sh

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/moodle"
DB_NAME="moodle"
DB_USER="moodleuser"

mysqldump -u $DB_USER -p $DB_NAME | gzip > $BACKUP_DIR/moodle_db_$DATE.sql.gz

# Keep only last 30 days
find $BACKUP_DIR -name "moodle_db_*.sql.gz" -mtime +30 -delete
```

**Files:**
```bash
#!/bin/bash
# /usr/local/bin/backup-moodle-files.sh

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/moodle"
MOODLE_DIR="/var/www/html/moodle"
MOODLEDATA_DIR="/var/moodledata"

tar -czf $BACKUP_DIR/moodle_files_$DATE.tar.gz $MOODLE_DIR
tar -czf $BACKUP_DIR/moodledata_$DATE.tar.gz $MOODLEDATA_DIR

# Keep only last 30 days
find $BACKUP_DIR -name "moodle_*.tar.gz" -mtime +30 -delete
```

**Cron:**
```cron
# Daily at 2 AM
0 2 * * * /usr/local/bin/backup-moodle-db.sh
0 3 * * * /usr/local/bin/backup-moodle-files.sh
```

### Backup Verification

Test restore monthly:

```bash
# Test database restore
gunzip < moodle_db_20251208.sql.gz | mysql -u root -p moodle_test

# Test files restore
tar -xzf moodle_files_20251208.tar.gz -C /tmp/restore-test
```

## Monitoring

### Log Monitoring

**Monitor Moodle logs:**
```
Site administration → Reports → Logs
```

Filter by:
- Activity: Attendance Plus
- Actions: All actions
- Date: Last 7 days

**Monitor server logs:**
```bash
# Apache
tail -f /var/log/apache2/error.log | grep attendance_plus

# Nginx
tail -f /var/log/nginx/error.log | grep attendance_plus

# PHP
tail -f /var/log/php-fpm/error.log
```

### Performance Monitoring

**Enable Moodle performance info:**
```php
// In config.php (development only)
$CFG->perfdebug = 15;
$CFG->perfinfo = true;
```

**Database query monitoring:**
```
Site administration → Development → Debugging
```
- Debug messages: DEVELOPER
- Display debug messages: Yes

**Server monitoring tools:**
- New Relic
- Datadog
- Prometheus + Grafana

### Uptime Monitoring

Use external monitoring:
- Pingdom
- UptimeRobot
- StatusCake

Monitor endpoints:
```
https://your-moodle.com/
https://your-moodle.com/webservice/rest/server.php?wstoken=TEST
```

## Troubleshooting

### Common Issues

#### QR Code Not Scanning

**Symptoms:** QR code displays but won't scan

**Solutions:**
1. Verify HTTPS is enabled
2. Check browser console for errors
3. Test with different QR scanner app
4. Increase QR TTL if too short
5. Verify camera permissions granted

#### Geolocation Not Working

**Symptoms:** "Location unavailable" error

**Solutions:**
1. Verify HTTPS is enabled
2. Check browser location permissions
3. Test on different device
4. Increase location radius
5. Verify GPS is enabled on device

#### API Authentication Failing

**Symptoms:** "Invalid token" error

**Solutions:**
1. Verify token is correct
2. Check token hasn't expired
3. Verify web services are enabled
4. Check IP restrictions
5. Review server logs

#### Grades Not Syncing

**Symptoms:** Attendance recorded but grade not updated

**Solutions:**
1. Verify gradebook integration enabled
2. Run manual grade sync:
   ```
   Site administration → Grades → Grade item sync
   ```
3. Check user has required capability
4. Review error logs

### Debug Mode

Enable for troubleshooting:

```php
// In config.php
$CFG->debug = (E_ALL | E_STRICT);
$CFG->debugdisplay = 1;
@error_reporting(E_ALL | E_STRICT);
@ini_set('display_errors', '1');
```

**Remember to disable in production!**

### Support Resources

- **Documentation:** https://github.com/yourusername/mod_attendance_plus/wiki
- **Issues:** https://github.com/yourusername/mod_attendance_plus/issues
- **Forum:** https://moodle.org/plugins/mod_attendance_plus
- **Email:** support@example.com

## Post-Deployment Checklist

- [ ] Plugin installed successfully
- [ ] Default settings configured
- [ ] Web services enabled and tested
- [ ] HTTPS working correctly
- [ ] QR code generation tested
- [ ] Geolocation tested
- [ ] API endpoints tested
- [ ] Backups configured and tested
- [ ] Monitoring enabled
- [ ] Documentation provided to users
- [ ] Training conducted for teachers
- [ ] Support channels communicated

## Maintenance Schedule

### Daily
- Monitor error logs
- Check backup completion
- Review flagged attendance records

### Weekly
- Review performance metrics
- Check disk space
- Update documentation

### Monthly
- Test backup restoration
- Review and optimize database
- Update plugin if new version available
- Security audit

### Quarterly
- Full system review
- User feedback collection
- Feature planning

---

**Deployment Date:** _____________  
**Deployed By:** _____________  
**Version:** 1.0.0  
**Next Review:** _____________
