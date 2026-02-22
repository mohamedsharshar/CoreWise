# Scripts Directory

This directory contains utility scripts for testing, maintenance, and development tasks.

## Testing Scripts

### test_n8n_connection.php
Tests the connection to n8n webhook endpoint.

**Usage:**
```bash
php scripts/test_n8n_connection.php
```

### test_full_integration.php
Tests the full integration between Laravel and n8n.

**Usage:**
```bash
php scripts/test_full_integration.php
```

### test_send_to_n8n.php
Sends test applicant data to n8n webhook.

**Usage:**
```bash
php scripts/test_send_to_n8n.php
```

### test_broadcast.php
Tests the broadcasting functionality for real-time chat.

**Usage:**
```bash
php scripts/test_broadcast.php
```

## Maintenance Scripts

### apply_translations.php
Helper script for applying translations to HR documents views.

**Usage:**
```bash
php scripts/apply_translations.php
```

### fix_n8n_job.php
Fixes n8n job data in the database.

**Usage:**
```bash
php scripts/fix_n8n_job.php
```

## Notes

- These scripts are for development and testing purposes only
- Do not run in production environment without proper review
- Make sure to configure environment variables before running
- Some scripts require Laravel to be running
