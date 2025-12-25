# Contact Form Setup Guide

## Overview
This project includes two versions of the contact form:

1. **contact.php** - Production version (sends emails)
2. **contact-test.php** - Test version (logs to files)

## Files Created

### 1. contact.php
- **Purpose**: Production contact form that sends emails to praveennandipati@gmail.com
- **Features**:
  - Email validation
  - Input sanitization
  - Success/error messages
  - Professional HTML email template
  - Auto-dismissible alerts

### 2. contact-test.php
- **Purpose**: Development/testing version that logs submissions to files
- **Features**:
  - Same validation as production
  - Logs submissions to `logs/contact_submissions.log`
  - Creates JSON file at `logs/submissions.json`
  - Visual "TEST MODE" banner
  - Perfect for local testing without SMTP configuration

## Usage

### For Production (Live Server)
Use `contact.php` - this will send actual emails.

**Requirements:**
- PHP mail() function enabled
- Properly configured mail server

### For Local Development/Testing
Use `contact-test.php` - this will save submissions to log files.

**No requirements** - works out of the box!

## Navigation Updates
All navigation links across the website have been updated to point to `contact.php`:
- ✅ index.html
- ✅ overview.html
- ✅ core-values.html
- ✅ services.html
- ✅ products.html
- ✅ expertise.html
- ✅ leadership.html
- ✅ future-growth.html
- ✅ contact.html
- ✅ partials/header.html

## Testing Locally

### Using contact-test.php:
1. Navigate to: `http://localhost/projects/arix/contact-test.php`
2. Fill out and submit the form
3. Check the logs folder for:
   - `logs/contact_submissions.log` (text format)
   - `logs/submissions.json` (JSON format)

### Viewing Logs:
```bash
# View text log
cat logs/contact_submissions.log

# View JSON log (pretty formatted)
cat logs/submissions.json
```

## Email Configuration (For Production)

### On Shared Hosting
Most shared hosting providers have PHP mail() pre-configured. Just upload `contact.php` and it should work.

### On Local Server (XAMPP/WAMP)
You need to configure SMTP. Two options:

#### Option 1: Use Gmail SMTP
Edit `php.ini`:
```ini
[mail function]
SMTP = smtp.gmail.com
smtp_port = 587
sendmail_from = your-email@gmail.com
```

#### Option 2: Use a Test Service
- **Mailtrap**: https://mailtrap.io (recommended for testing)
- **MailHog**: Local email testing tool

## Form Fields

### Required Fields:
- **Name** - User's full name
- **Email** - Valid email address
- **Message** - User's message/inquiry

### Optional Fields:
- **Company** - Company name

## Security Features

✅ **Input Sanitization** - All inputs are sanitized using `htmlspecialchars()`  
✅ **Email Validation** - Uses `filter_var()` with FILTER_VALIDATE_EMAIL  
✅ **XSS Protection** - Prevents cross-site scripting attacks  
✅ **Required Field Validation** - Server-side validation  

## Email Template

The production version sends a beautifully formatted HTML email with:
- Professional styling
- Clear data presentation in table format
- Timestamp of submission
- Responsive design

## Troubleshooting

### Emails not sending?
1. Check if PHP mail() is enabled: `<?php phpinfo(); ?>`
2. Check server error logs
3. Verify email address is correct
4. Test with contact-test.php first

### Form not submitting?
1. Check browser console for JavaScript errors
2. Verify form action points to correct file
3. Check file permissions (755 for PHP files)

### Logs not creating?
1. Create `logs` directory manually
2. Set permissions: `chmod 755 logs`
3. Check PHP error logs

## File Permissions

```bash
# PHP files
chmod 644 contact.php
chmod 644 contact-test.php

# Logs directory (if using test version)
mkdir logs
chmod 755 logs
```

## Support

For issues or questions:
- Email: praveennandipati@gmail.com
- Check PHP error logs
- Verify server configuration

## Version History

- **v1.0** - Initial release with production and test versions
- Includes email functionality
- Includes file logging for testing
- All navigation links updated
