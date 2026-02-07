# 📚 cPanel Cron Job Helper - Complete Documentation

**Version:** 1.0.0  
**Last Updated:** February 7, 2026  
**Author:** Panji R. Trisindo

---

## 📑 Table of Contents

1. [Introduction](#introduction)
2. [Installation Guide](#installation-guide)
3. [Usage Guide](#usage-guide)
4. [Framework Integration](#framework-integration)
5. [Cron Syntax Guide](#cron-syntax-guide)
6. [Troubleshooting](#troubleshooting)
7. [Security Best Practices](#security-best-practices)
8. [FAQ](#faq)
9. [Advanced Usage](#advanced-usage)

---

## Introduction

### What is cPanel Cron Job Helper?

cPanel Cron Job Helper is a lightweight, single-file PHP tool designed to simplify the process of setting up cron jobs on shared hosting environments, particularly those using cPanel. It eliminates the need for SSH access by providing all necessary server information through a web interface.

### Why Use This Tool?

**Problem:** Setting up cron jobs on shared hosting can be challenging because:
- You don't have SSH access to run terminal commands
- Finding the correct PHP binary path requires trial and error
- Understanding cron syntax is confusing for beginners
- Server paths are not obvious without filesystem access

**Solution:** This tool provides:
- ✅ Automatic detection of all server paths
- ✅ Visual identification of available PHP versions
- ✅ Copy-ready cron commands
- ✅ Beautiful, easy-to-use interface
- ✅ Step-by-step setup instructions

---

## Installation Guide

### Method 1: Manual Upload (Recommended)

**Step 1:** Download the file
```bash
# Download from GitHub
wget https://raw.githubusercontent.com/trisindopanji/cpanel-cron-helper/main/check-server-info.php
```

Or download via browser from the [GitHub repository](https://github.com/trisindopanji/cpanel-cron-helper).

**Step 2:** Upload to your hosting

1. Login to **cPanel**
2. Open **File Manager**
3. Navigate to `public_html` directory
4. Click **Upload** button
5. Select `check-server-info.php` from your computer
6. Wait for upload to complete

**Step 3:** Access via browser
```
https://yourdomain.com/check-server-info.php
```

### Method 2: Via FTP

If you prefer using FTP clients (FileZilla, WinSCP, etc.):

1. Connect to your server via FTP
2. Navigate to `/public_html` directory
3. Upload `check-server-info.php`
4. Set permissions to `644` (if needed)
5. Access via browser

### Method 3: Via SSH (if available)

```bash
# Navigate to web root
cd /home/username/public_html

# Download directly
wget https://raw.githubusercontent.com/trisindopanji/cpanel-cron-helper/main/check-server-info.php

# Or use curl
curl -O https://raw.githubusercontent.com/trisindopanji/cpanel-cron-helper/main/check-server-info.php

# Set proper permissions
chmod 644 check-server-info.php
```

---

## Usage Guide

### Basic Workflow

```mermaid
graph TD
    A[Upload Script] --> B[Access via Browser]
    B --> C[View Server Info]
    C --> D[Copy Generated Command]
    D --> E[Setup in cPanel]
    E --> F[Delete Script]
```

### Step-by-Step Instructions

#### Step 1: Access the Script

Open your browser and navigate to:
```
https://yourdomain.com/check-server-info.php
```

#### Step 2: Review Information

The script displays:

1. **Path Information**
   - Document Root (usually `/home/username/public_html`)
   - Project Root (parent directory)
   - Current script location

2. **PHP Information**
   - Current PHP version
   - PHP binary path
   - Available PHP versions on server

3. **Generated Cron Command**
   - Ready-to-use command
   - Automatically detects your framework

#### Step 3: Copy the Command

Click the **"Copy Command"** button in the green success box. The command will be copied to your clipboard.

Example command:
```bash
/usr/bin/php /home/username/project/spark check:overdue >> /home/username/project/writable/logs/cron-overdue.log 2>&1
```

#### Step 4: Setup in cPanel

1. Login to **cPanel**
2. Search for **"Cron Jobs"** in the search bar
3. Scroll to **"Add New Cron Job"** section
4. Fill in the schedule:
   - **Minute:** `0`
   - **Hour:** `8` (for 8 AM)
   - **Day:** `*`
   - **Month:** `*`
   - **Weekday:** `*`
5. **Paste** the copied command in the **Command** field
6. Click **"Add New Cron Job"**

#### Step 5: Verify Setup

After adding the cron job:
- Check the "Current Cron Jobs" list
- You should see your newly added job
- Note the schedule and command

#### Step 6: Delete the Script ⚠️

**CRITICAL:** Delete `check-server-info.php` immediately after use!

**Why?** The script exposes server paths and configuration, which is a security risk if left accessible.

**How to delete:**
- Via cPanel File Manager: Navigate to file → Delete
- Via FTP: Connect and delete the file
- Via SSH: `rm /home/username/public_html/check-server-info.php`

---

## Framework Integration

### CodeIgniter 4

The script automatically detects CodeIgniter 4 projects by checking for the `spark` file.

**Generated Command:**
```bash
/usr/bin/php /path/to/project/spark command:name >> /path/to/logs/cron.log 2>&1
```

**Example Commands:**

```bash
# Run check overdue items daily
/usr/bin/php /home/user/ptms/spark check:overdue

# Clear cache daily
/usr/bin/php /home/user/ptms/spark cache:clear

# Database migrations (with caution!)
/usr/bin/php /home/user/ptms/spark migrate
```

### Laravel

The script automatically detects Laravel projects by checking for the `artisan` file.

**Generated Command:**
```bash
/usr/bin/php /path/to/project/artisan schedule:run >> /path/to/logs/cron.log 2>&1
```

**Laravel Best Practice:**
```bash
# Schedule runner (runs every minute)
* * * * * /usr/bin/php /home/user/project/artisan schedule:run >> /dev/null 2>&1
```

Then define schedules in `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('emails:send')->daily();
    $schedule->command('backup:clean')->weekly();
}
```

### Custom PHP Scripts

For standalone PHP scripts:

**Manual Command Format:**
```bash
/usr/bin/php /path/to/your-script.php >> /path/to/logs/cron.log 2>&1
```

**Example:**
```bash
# Run backup script daily at 2 AM
0 2 * * * /usr/bin/php /home/user/scripts/backup.php >> /home/user/logs/backup.log 2>&1
```

### WordPress

For WordPress cron jobs:

```bash
# Standard WordPress cron (runs every 15 minutes)
*/15 * * * * wget -q -O - https://yourdomain.com/wp-cron.php?doing_wp_cron >/dev/null 2>&1

# Or using curl
*/15 * * * * curl https://yourdomain.com/wp-cron.php?doing_wp_cron >/dev/null 2>&1

# Or using PHP
*/15 * * * * /usr/bin/php /home/user/public_html/wp-cron.php >/dev/null 2>&1
```

---

## Cron Syntax Guide

### Cron Format

```
* * * * * command-to-execute
│ │ │ │ │
│ │ │ │ └─── Day of Week (0-7, 0 and 7 = Sunday)
│ │ │ └───── Month (1-12)
│ │ └─────── Day of Month (1-31)
│ └───────── Hour (0-23)
└─────────── Minute (0-59)
```

### Common Examples

| Schedule | Cron Syntax | Description |
|----------|-------------|-------------|
| Every minute | `* * * * *` | Runs every minute |
| Every 5 minutes | `*/5 * * * *` | Every 5 minutes |
| Every 15 minutes | `*/15 * * * *` | Every 15 minutes |
| Every 30 minutes | `*/30 * * * *` | Every 30 minutes |
| Every hour | `0 * * * *` | At minute 0 of every hour |
| Every 2 hours | `0 */2 * * *` | 0:00, 2:00, 4:00, etc. |
| Every 4 hours | `0 */4 * * *` | 0:00, 4:00, 8:00, etc. |
| Every 6 hours | `0 */6 * * *` | 0:00, 6:00, 12:00, 18:00 |
| Daily at midnight | `0 0 * * *` | 12:00 AM every day |
| Daily at 8 AM | `0 8 * * *` | 8:00 AM every day |
| Daily at noon | `0 12 * * *` | 12:00 PM every day |
| Daily at 6 PM | `0 18 * * *` | 6:00 PM every day |
| Twice a day | `0 9,18 * * *` | 9:00 AM and 6:00 PM |
| Weekly (Monday 9 AM) | `0 9 * * 1` | Every Monday at 9 AM |
| Monthly (1st at midnight) | `0 0 1 * *` | 1st day of month at midnight |
| Yearly (Jan 1 at midnight) | `0 0 1 1 *` | January 1st at midnight |
| Weekdays only (Mon-Fri) | `0 9 * * 1-5` | 9 AM on weekdays |
| Weekends only (Sat-Sun) | `0 10 * * 6,0` | 10 AM on weekends |

### Special Characters

- `*` - Any value
- `,` - List of values (e.g., `1,15,30`)
- `-` - Range of values (e.g., `1-5` for Mon-Fri)
- `/` - Step values (e.g., `*/15` for every 15 minutes)

### Examples with Explanations

```bash
# Run every weekday at 9 AM
0 9 * * 1-5 /usr/bin/php /path/to/script.php

# Run every 10 minutes during business hours (9 AM - 5 PM)
*/10 9-17 * * * /usr/bin/php /path/to/script.php

# Run at 2:30 AM every Sunday
30 2 * * 0 /usr/bin/php /path/to/script.php

# Run every 3 hours on the 1st and 15th of each month
0 */3 1,15 * * /usr/bin/php /path/to/script.php
```

---

## Troubleshooting

### Issue 1: Cron Job Not Running

**Symptoms:**
- No output in log file
- Expected actions not happening
- No errors visible

**Solutions:**

1. **Check PHP Path**
   ```bash
   # Test PHP path manually via SSH (if available)
   /usr/bin/php -v
   
   # Try alternative paths
   /usr/local/bin/php -v
   /opt/cpanel/ea-php80/root/usr/bin/php -v
   ```

2. **Verify File Paths**
   - Ensure all paths are absolute (start with `/`)
   - Check for typos in directory names
   - Verify files exist: `ls -la /path/to/file`

3. **Check Permissions**
   ```bash
   # Files should be readable
   chmod 644 /path/to/script.php
   
   # Directories should be executable
   chmod 755 /path/to/directory
   
   # Log directory must be writable
   chmod 755 /path/to/logs
   ```

4. **Test Command Manually**
   ```bash
   # Run the exact command via SSH
   /usr/bin/php /home/user/project/spark check:overdue
   
   # Check for errors
   ```

### Issue 2: Permission Denied Errors

**Error Message:**
```
Permission denied: cannot open log file
```

**Solutions:**

1. **Make log directory writable**
   ```bash
   chmod 755 /path/to/writable/logs
   chmod 644 /path/to/writable/logs/*.log
   ```

2. **Check file ownership**
   ```bash
   # View current owner
   ls -la /path/to/file
   
   # Change owner (if needed and you have permission)
   chown username:username /path/to/file
   ```

### Issue 3: Command Not Found

**Error Message:**
```
spark: command not found
```

**Solutions:**

1. **Use absolute paths**
   ```bash
   # Wrong (relative path)
   php spark check:overdue
   
   # Correct (absolute path)
   /usr/bin/php /home/username/project/spark check:overdue
   ```

2. **Verify file exists**
   ```bash
   ls -la /home/username/project/spark
   ```

### Issue 4: Wrong PHP Version

**Symptoms:**
- Syntax errors for modern PHP code
- Missing extensions

**Solutions:**

1. **Use specific PHP version**
   ```bash
   # PHP 8.0
   /opt/cpanel/ea-php80/root/usr/bin/php /path/to/script.php
   
   # PHP 8.1
   /opt/cpanel/ea-php81/root/usr/bin/php /path/to/script.php
   ```

2. **Check available versions**
   - Use the cPanel Cron Helper to see all available PHP paths
   - Try each path marked with ✅ EXISTS

### Issue 5: No Output in Log File

**Symptoms:**
- Log file is empty or doesn't exist
- Can't see what's happening

**Solutions:**

1. **Ensure logging is enabled**
   ```bash
   # Correct format with output redirection
   command >> /path/to/log.log 2>&1
   ```

2. **Test log writing**
   ```bash
   # Create test log
   echo "Test" >> /path/to/logs/test.log
   
   # Check if it worked
   cat /path/to/logs/test.log
   ```

3. **Create log directory if missing**
   ```bash
   mkdir -p /path/to/writable/logs
   chmod 755 /path/to/writable/logs
   ```

---

## Security Best Practices

### 1. Delete the Script After Use ⚠️

**Why?** The script exposes:
- Server directory structure
- PHP versions and paths
- Project locations

**How?**
```bash
# Via SSH
rm /home/username/public_html/check-server-info.php

# Via cPanel File Manager
# Navigate to file → Select → Delete
```

### 2. Protect Cron Log Files

Logs may contain sensitive information:

```bash
# Create .htaccess in logs directory
echo "Deny from all" > /path/to/logs/.htaccess

# Or move logs outside public_html
/home/username/logs/  # ✅ Not web-accessible
/home/username/public_html/logs/  # ❌ Potentially accessible
```

### 3. Use Strong File Permissions

```bash
# Scripts: readable and executable
chmod 644 script.php

# Directories: readable and listable
chmod 755 directory/

# Config files: owner-only readable
chmod 600 .env
```

### 4. Limit Cron Email Notifications

Prevent inbox spam:

```bash
# Redirect all output to log file
command >> /path/to/log.log 2>&1

# Or suppress all output
command > /dev/null 2>&1

# Send email only on errors
command 2>&1 | grep -i error | mail -s "Cron Error" email@domain.com
```

### 5. Monitor Cron Execution

Set up monitoring:

```bash
# Log execution time
date >> /path/to/cron-execution.log
/usr/bin/php /path/to/script.php >> /path/to/cron-execution.log 2>&1
```

---

## FAQ

### General Questions

**Q: Do I need SSH access to use this tool?**
A: No! That's the whole point. This tool is designed for shared hosting without SSH.

**Q: Is this tool safe?**
A: Yes, it only reads server information. However, delete it after use as it exposes server paths.

**Q: Does this work on all hosting providers?**
A: It works on most cPanel-based shared hosting. Some VPS/dedicated servers might have different configurations.

**Q: Can I use this for multiple websites?**
A: Yes! Upload it to each website's public folder and run it separately for each.

### Technical Questions

**Q: What PHP version do I need?**
A: PHP 7.4 or higher. The script will show you what versions are available on your server.

**Q: My hosting uses Plesk, not cPanel. Will this work?**
A: The script will work for path detection, but Plesk has a different cron interface. Use the information provided and adapt for Plesk.

**Q: Can I customize the generated command?**
A: Yes! After copying the command, you can edit it before pasting into cPanel.

**Q: How do I know if my cron job is working?**
A: Check these:
1. Look at the cron log file specified in your command
2. Check if the expected action occurred (emails sent, database updated, etc.)
3. Some cPanel setups send emails when cron jobs run

### Framework-Specific Questions

**Q: I'm using CodeIgniter 3. Will this work?**
A: The script is optimized for CI4, but you can modify the command:
```bash
/usr/bin/php /path/to/index.php controller method
```

**Q: How do I setup Laravel task scheduling?**
A: Add this cron job (runs every minute):
```bash
* * * * * /usr/bin/php /path/to/artisan schedule:run >> /dev/null 2>&1
```
Then define tasks in your `Kernel.php`.

**Q: Can I use this for WordPress?**
A: Yes! The script will give you paths. Use them in WordPress cron commands.

---

## Advanced Usage

### Multiple Cron Jobs

You can setup multiple cron jobs with different schedules:

```bash
# Backup daily at 2 AM
0 2 * * * /usr/bin/php /home/user/scripts/backup.php

# Send emails every 5 minutes
*/5 * * * * /usr/bin/php /home/user/scripts/send-emails.php

# Clean logs weekly on Sunday
0 3 * * 0 /usr/bin/php /home/user/scripts/clean-logs.php
```

### Conditional Execution

Run cron only on specific conditions:

```bash
# Run only if specific file exists
* * * * * [ -f /path/to/lock.file ] && /usr/bin/php /path/to/script.php

# Run only during business hours
0 9-17 * * 1-5 /usr/bin/php /path/to/business-hours-task.php
```

### Chaining Commands

Execute multiple commands in sequence:

```bash
# Run command 1, then command 2
0 2 * * * /usr/bin/php /path/to/script1.php && /usr/bin/php /path/to/script2.php

# Run command 2 only if command 1 succeeds
0 2 * * * /usr/bin/php /path/to/script1.php && /usr/bin/php /path/to/script2.php

# Run command 2 only if command 1 fails
0 2 * * * /usr/bin/php /path/to/script1.php || /usr/bin/php /path/to/fallback.php
```

### Logging Best Practices

Separate logs for different purposes:

```bash
# Standard output to one file, errors to another
command >> /path/to/output.log 2>> /path/to/error.log

# Append timestamp to logs
0 2 * * * echo "===== $(date) =====" >> /path/to/log && /usr/bin/php /path/to/script.php >> /path/to/log 2>&1

# Rotate logs automatically
0 0 * * 0 mv /path/to/cron.log /path/to/cron.log.old && touch /path/to/cron.log
```

---

## Support & Contributing

### Need Help?

- 📖 Read the [README](README.md)
- 🐛 Report issues on [GitHub Issues](https://github.com/trisindopanji/cpanel-cron-helper/issues)
- 💬 Ask questions in [Discussions](https://github.com/trisindopanji/cpanel-cron-helper/discussions)

### Contributing

Contributions are welcome! See our [Contributing Guide](CONTRIBUTING.md) for details.

### Support the Project

If you find this helpful:
- ⭐ Star the repository
- 🐛 Report bugs
- 💡 Suggest features
- ☕ [Buy me a coffee](https://ko-fi.com/trisindopanji)

---

**Made with ❤️ by [Panji R. Trisindo](https://github.com/trisindopanji)**

*Last updated: February 7, 2026*
