# Contributing to Attendance Plus

Thank you for considering contributing to Attendance Plus! This document provides guidelines and instructions for contributing to the project.

## Table of Contents

- [Code of Conduct](#code-of-conduct)
- [Getting Started](#getting-started)
- [Development Workflow](#development-workflow)
- [Coding Standards](#coding-standards)
- [Testing](#testing)
- [Submitting Changes](#submitting-changes)
- [Reporting Bugs](#reporting-bugs)
- [Feature Requests](#feature-requests)
- [Documentation](#documentation)

## Code of Conduct

### Our Pledge

We pledge to make participation in our project a harassment-free experience for everyone, regardless of age, body size, disability, ethnicity, gender identity and expression, level of experience, nationality, personal appearance, race, religion, or sexual identity and orientation.

### Our Standards

**Positive behavior includes:**
- Using welcoming and inclusive language
- Being respectful of differing viewpoints
- Gracefully accepting constructive criticism
- Focusing on what is best for the community
- Showing empathy towards other community members

**Unacceptable behavior includes:**
- Trolling, insulting/derogatory comments, and personal attacks
- Public or private harassment
- Publishing others' private information without permission
- Other conduct which could reasonably be considered inappropriate

## Getting Started

### Prerequisites

- Moodle 4.5+ development environment
- PHP 8.1+
- Composer
- Node.js and npm (for JavaScript development)
- Git

### Setting Up Development Environment

1. **Clone Moodle:**
```bash
git clone https://github.com/moodle/moodle.git
cd moodle
git checkout MOODLE_405_STABLE
```

2. **Install Moodle:**
```bash
php admin/cli/install.php \
  --wwwroot=http://localhost/moodle \
  --dataroot=/path/to/moodledata \
  --dbtype=pgsql \
  --dbhost=localhost \
  --dbname=moodle \
  --dbuser=moodle \
  --dbpass=password \
  --fullname="Moodle Dev" \
  --shortname="dev" \
  --adminuser=admin \
  --adminpass=Admin123! \
  --agree-license \
  --non-interactive
```

3. **Clone the plugin:**
```bash
cd mod
git clone https://github.com/yourusername/mod_attendance_plus.git attendance_plus
cd ..
```

4. **Initialize testing:**
```bash
php admin/tool/phpunit/cli/init.php
php admin/tool/behat/cli/init.php
```

5. **Install dependencies:**
```bash
cd mod/attendance_plus
composer install
npm install
```

## Development Workflow

### Branching Strategy

We use Git Flow:

- `main` - Production-ready code
- `develop` - Integration branch for features
- `feature/*` - New features
- `bugfix/*` - Bug fixes
- `hotfix/*` - Urgent production fixes
- `release/*` - Release preparation

### Creating a Feature Branch

```bash
git checkout develop
git pull origin develop
git checkout -b feature/your-feature-name
```

### Making Changes

1. Make your changes
2. Follow coding standards (see below)
3. Write/update tests
4. Update documentation
5. Commit with meaningful messages

### Commit Messages

Follow the [Conventional Commits](https://www.conventionalcommits.org/) specification:

```
<type>(<scope>): <subject>

<body>

<footer>
```

**Types:**
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation only
- `style`: Code style changes (formatting, etc.)
- `refactor`: Code refactoring
- `test`: Adding or updating tests
- `chore`: Maintenance tasks

**Examples:**
```
feat(sessions): add recurring session support

Implemented weekly and monthly recurring sessions with
configurable end dates and session templates.

Closes #123
```

```
fix(qr): resolve QR code expiration edge case

Fixed issue where QR codes would not refresh properly
when TTL was less than 30 seconds.

Fixes #456
```

## Coding Standards

### PHP

Follow [Moodle Coding Style](https://moodledev.io/general/development/policies/codingstyle):

**Key points:**
- Indentation: 4 spaces (no tabs)
- Line length: 132 characters max
- Braces: Opening brace on same line
- Naming: lowercase_with_underscores for functions/variables
- Classes: CamelCase
- Constants: UPPERCASE_WITH_UNDERSCORES

**Check your code:**
```bash
vendor/bin/phpcs --standard=moodle mod/attendance_plus
```

**Auto-fix issues:**
```bash
vendor/bin/phpcbf --standard=moodle mod/attendance_plus
```

### JavaScript

Follow [Moodle JavaScript guidelines](https://moodledev.io/general/development/policies/javascript):

- Use AMD modules
- ES6+ syntax
- JSDoc comments
- ESLint compliance

**Check your code:**
```bash
npm run lint
```

### Database

- Use XMLDB for schema definitions
- Always use prepared statements
- Index frequently queried fields
- Use appropriate data types
- Add helpful comments

### Security

**Always:**
- Validate and sanitize all input
- Use `required_param()` and `optional_param()`
- Check capabilities before operations
- Use `$DB` API (never raw SQL)
- Escape output with `s()`, `p()`, etc.
- Add CSRF tokens to forms
- Log security-relevant actions

**Never:**
- Trust user input
- Use string concatenation for SQL
- Store passwords in plain text
- Expose sensitive data in logs
- Use `eval()` or similar

## Testing

### PHPUnit Tests

**Run all tests:**
```bash
vendor/bin/phpunit --testsuite mod_attendance_plus_testsuite
```

**Run specific test:**
```bash
vendor/bin/phpunit mod/attendance_plus/tests/attendance_manager_test.php
```

**Test structure:**
```php
<?php
namespace mod_attendance_plus;

class attendance_manager_test extends \advanced_testcase {
    
    public function setUp(): void {
        $this->resetAfterTest();
    }

    public function test_create_session() {
        // Arrange
        $course = $this->getDataGenerator()->create_course();
        $attendance = $this->getDataGenerator()->create_module('attendance_plus', 
            ['course' => $course->id]);
        
        // Act
        $manager = new attendance_manager($attendance->id);
        $sessionid = $manager->create_session([
            'sessdate' => time(),
            'duration' => 3600,
        ]);
        
        // Assert
        $this->assertNotEmpty($sessionid);
        $session = $DB->get_record('attendance_plus_sessions', ['id' => $sessionid]);
        $this->assertNotFalse($session);
    }
}
```

### Behat Tests

**Run all scenarios:**
```bash
vendor/bin/behat --tags=@mod_attendance_plus
```

**Run specific feature:**
```bash
vendor/bin/behat mod/attendance_plus/tests/behat/take_attendance.feature
```

**Scenario structure:**
```gherkin
@mod @mod_attendance_plus @javascript
Feature: Take attendance
  In order to track student attendance
  As a teacher
  I need to be able to mark students present or absent

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher1 | Teacher   | 1        | teacher1@example.com |
      | student1 | Student   | 1        | student1@example.com |
    And the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
      | student1 | C1     | student        |

  Scenario: Teacher marks student as present
    Given I log in as "teacher1"
    And I am on "Course 1" course homepage
    And I add a "Attendance Plus" to section "1" and I fill the form with:
      | Name | Test Attendance |
    And I follow "Test Attendance"
    And I follow "Add session"
    And I set the following fields to these values:
      | Session date | ##today## |
      | Duration     | 60        |
    And I press "Save"
    When I click on "Take attendance" "link"
    And I set the field "student1 status" to "Present"
    And I press "Save attendance"
    Then I should see "Attendance taken successfully"
```

### Code Coverage

Aim for >70% code coverage:

```bash
vendor/bin/phpunit --coverage-html coverage/
```

## Submitting Changes

### Pull Request Process

1. **Update your branch:**
```bash
git checkout develop
git pull origin develop
git checkout your-feature-branch
git rebase develop
```

2. **Run tests:**
```bash
vendor/bin/phpunit
vendor/bin/behat
vendor/bin/phpcs --standard=moodle mod/attendance_plus
```

3. **Push your branch:**
```bash
git push origin your-feature-branch
```

4. **Create Pull Request:**
   - Go to GitHub repository
   - Click "New Pull Request"
   - Select your branch
   - Fill in the template:

```markdown
## Description
Brief description of changes

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Testing
- [ ] PHPUnit tests pass
- [ ] Behat tests pass
- [ ] Code style check passes
- [ ] Manual testing completed

## Checklist
- [ ] Code follows Moodle coding standards
- [ ] Tests added/updated
- [ ] Documentation updated
- [ ] CHANGELOG.md updated
- [ ] No breaking changes (or documented)

## Related Issues
Closes #123
```

5. **Code Review:**
   - Address reviewer feedback
   - Update PR as needed
   - Maintain professional communication

6. **Merge:**
   - Maintainer will merge when approved
   - Delete your feature branch after merge

## Reporting Bugs

### Before Reporting

1. Check existing issues
2. Verify it's not a configuration issue
3. Test on latest version
4. Reproduce in clean environment

### Bug Report Template

```markdown
**Describe the bug**
Clear and concise description

**To Reproduce**
Steps to reproduce:
1. Go to '...'
2. Click on '...'
3. See error

**Expected behavior**
What you expected to happen

**Screenshots**
If applicable

**Environment:**
- Moodle version: [e.g., 4.5.0]
- Plugin version: [e.g., 1.0.0]
- PHP version: [e.g., 8.1.0]
- Database: [e.g., PostgreSQL 13]
- Browser: [e.g., Chrome 120]

**Additional context**
Any other relevant information
```

## Feature Requests

### Feature Request Template

```markdown
**Is your feature request related to a problem?**
Clear description of the problem

**Describe the solution you'd like**
Clear description of what you want

**Describe alternatives you've considered**
Other solutions you've thought about

**Additional context**
Mockups, examples, etc.

**Willingness to contribute**
- [ ] I can implement this feature
- [ ] I can help test this feature
- [ ] I can help document this feature
```

## Documentation

### Types of Documentation

1. **Code Comments:**
   - PHPDoc for all functions/classes
   - Inline comments for complex logic
   - TODO/FIXME for known issues

2. **User Documentation:**
   - README.md
   - User guides
   - Video tutorials

3. **Developer Documentation:**
   - API documentation
   - Architecture diagrams
   - Database schema

4. **Language Strings:**
   - Add to `lang/en/attendance_plus.php`
   - Use descriptive keys
   - Provide context in comments

### Documentation Standards

- Write in clear, simple English
- Use examples
- Keep up-to-date with code changes
- Include screenshots where helpful
- Link to related documentation

## Questions?

- **Moodle Forum:** https://moodle.org/plugins/mod_attendance_plus
- **GitHub Discussions:** https://github.com/yourusername/mod_attendance_plus/discussions
- **Email:** dev@example.com

## License

By contributing, you agree that your contributions will be licensed under the GPL v3 License.

---

**Thank you for contributing to Attendance Plus!** 🎉
