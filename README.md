<div align="center">

# 🔍 cPanel Cron Job Helper

### 🎯 Server Info Checker & Cron Command Generator

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](https://opensource.org/licenses/MIT)
[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)](https://www.php.net/)
[![Version](https://img.shields.io/badge/version-1.0.0-green.svg)](https://github.com/trisindopanji/cpanel-cron-helper/releases)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](https://github.com/trisindopanji/cpanel-cron-helper/pulls)

**A simple, secure, and beautiful tool to help you setup cron jobs on cPanel hosting without SSH access!**

[Features](#-features) • [Demo](#-demo) • [Installation](#-installation) • [Usage](#-usage) • [FAQ](#-faq) • [Support](#-support)

<img src="https://img.shields.io/github/stars/trisindopanji/cpanel-cron-helper?style=social" alt="GitHub stars"/>
<img src="https://img.shields.io/github/forks/trisindopanji/cpanel-cron-helper?style=social" alt="GitHub forks"/>

</div>

---

## 📖 About

**cPanel Cron Job Helper** is a lightweight PHP script that helps developers and system administrators to easily setup cron jobs on shared hosting environments (especially cPanel) **without requiring SSH or terminal access**.

### The Problem It Solves:

❌ **Before:** You need SSH access to find server paths and PHP binary location  
❌ **Before:** Trial and error with different PHP paths in cPanel  
❌ **Before:** Confusing cron syntax and schedules  

✅ **After:** Upload one file, get all information instantly  
✅ **After:** Copy-paste ready cron command  
✅ **After:** Visual guide for cPanel setup  

---

## ✨ Features

- 🔍 **Auto-detect Server Paths** - Document root, project root, and script locations
- 🐘 **PHP Binary Detection** - Automatically finds PHP executable paths
- ✅ **Path Verification** - Shows which PHP versions are available on your server
- 📋 **One-Click Copy** - Copy commands with a single click
- 🎨 **Beautiful UI** - Modern gradient design with smooth animations
- 📱 **Responsive** - Works on desktop, tablet, and mobile devices
- ⚙️ **Smart Command Generation** - Detects CodeIgniter 4, Laravel, or custom scripts
- 🕐 **Cron Schedule Helper** - Visual cron syntax guide
- 📖 **Step-by-Step Instructions** - Complete setup guide included
- 🔧 **Troubleshooting Guide** - Common issues and solutions
- 🔒 **Security Conscious** - Reminds you to delete after use

---

## 🖼️ Demo

### Desktop View
![Desktop View](https://via.placeholder.com/800x500/667eea/ffffff?text=Desktop+View+Screenshot)

### Mobile View
![Mobile View](https://via.placeholder.com/400x800/764ba2/ffffff?text=Mobile+View+Screenshot)

> **Note:** Replace placeholder images with actual screenshots when deploying to GitHub

---

## 🚀 Quick Start

### Prerequisites

- PHP 7.4 or higher
- Web hosting with cPanel
- Basic knowledge of cPanel interface

### Installation

**Method 1: Direct Download**

1. Download [`check-server-info.php`](check-server-info.php)
2. Upload to your hosting `public_html` folder via cPanel File Manager or FTP
3. Access via browser: `https://yourdomain.com/check-server-info.php`

**Method 2: Via Git (if you have SSH)**

```bash
cd /home/username/public_html
wget https://raw.githubusercontent.com/trisindopanji/cpanel-cron-helper/main/check-server-info.php
```

---

## 💻 Usage

### Step 1: Upload & Access

Upload `check-server-info.php` to your web root and access it via browser.

### Step 2: Get Information

The script will automatically display:
- ✅ Your server paths
- ✅ Available PHP versions
- ✅ Generated cron command (copy-ready!)

### Step 3: Setup Cron in cPanel

1. Login to **cPanel**
2. Navigate to **Cron Jobs** (Advanced section)
3. Fill in the schedule:
   - Minute: `0`
   - Hour: `8` (for 8:00 AM)
   - Day: `*`
   - Month: `*`
   - Weekday: `*`
4. **Paste** the generated command in the Command field
5. Click **"Add New Cron Job"**

### Step 4: Delete the File ⚠️

**IMPORTANT:** After getting your information, delete `check-server-info.php` for security!

```bash
# Via SSH
rm /home/username/public_html/check-server-info.php

# Or use cPanel File Manager to delete it
```

---

## 📋 Supported Frameworks

| Framework | Auto-Detection | Sample Command |
|-----------|----------------|----------------|
| **CodeIgniter 4** | ✅ Yes | `php /path/to/spark command:name` |
| **Laravel** | ✅ Yes | `php /path/to/artisan schedule:run` |
| **Custom PHP** | ✅ Yes | `php /path/to/script.php` |

---

## 🕐 Common Cron Schedules

| Schedule | Minute | Hour | Day | Month | Weekday | Meaning |
|----------|--------|------|-----|-------|---------|---------|
| Daily 8 AM | `0` | `8` | `*` | `*` | `*` | Every day at 8:00 AM |
| Every 4 hours | `0` | `*/4` | `*` | `*` | `*` | 0:00, 4:00, 8:00, etc. |
| Every 30 min | `*/30` | `*` | `*` | `*` | `*` | Every 30 minutes |
| Every Monday 9 AM | `0` | `9` | `*` | `*` | `1` | Monday 9:00 AM |
| First day of month | `0` | `0` | `1` | `*` | `*` | Midnight, 1st of month |

---

## ❓ FAQ

### Q: Is this safe to use?
**A:** Yes! The script only reads server information, it doesn't modify anything. However, **delete it after use** as it exposes server paths.

### Q: My cron job isn't running. What should I do?
**A:** Check these:
1. ✓ Verify PHP path is correct (try other available paths shown in the script)
2. ✓ Ensure project path is accurate
3. ✓ Check file permissions (644 for files, 755 for directories)
4. ✓ Look at cron log file for error messages
5. ✓ Contact your hosting support

### Q: I don't have SSH access. Can I still use this?
**A:** Absolutely! That's exactly what this tool is for. Just upload via cPanel File Manager or FTP.

### Q: Can I use this for VPS/dedicated servers?
**A:** Yes, but it's designed primarily for shared hosting. On VPS/dedicated servers, you usually have direct SSH access.

### Q: Does this work with all hosting providers?
**A:** It works with most cPanel-based hosting. Some providers might have different PHP paths or cron implementations.

---

## 🛠️ Customization

### For CodeIgniter 4 Projects

The script auto-detects `spark` command:
```bash
/usr/bin/php /home/user/project/spark check:overdue >> /path/to/logs/cron.log 2>&1
```

### For Laravel Projects

The script auto-detects `artisan` command:
```bash
/usr/bin/php /home/user/project/artisan schedule:run >> /path/to/logs/cron.log 2>&1
```

### For Custom Scripts

Edit the command template in the script:
```php
echo "$phpPath $projectRoot/your-custom-script.php >> $projectRoot/logs/cron.log 2>&1";
```

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📝 License

This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.

```
MIT License - Free to use, modify, and distribute
Copyright (c) 2026 Panji R. Trisindo
```

---

## 💖 Support

If you find this tool helpful, please consider:

- ⭐ **Star this repository** on GitHub
- 🐛 **Report bugs** via Issues
- 💡 **Suggest features** via Issues
- ☕ **Buy me a coffee** at [Ko-fi](https://ko-fi.com/trisindopanji)
- 📢 **Share** with other developers

---

## 🔗 Links

- **GitHub Repository:** [github.com/trisindopanji/cpanel-cron-helper](https://github.com/trisindopanji/cpanel-cron-helper)
- **Report Issues:** [GitHub Issues](https://github.com/trisindopanji/cpanel-cron-helper/issues)
- **My Website:** [iStart Komputer](https://linktr.ee/istart)
- **LinkedIn:** [Panji R. Trisindo](https://linkedin.com/in/trisindopanji)

---

## 👨‍💻 Author

**Panji R. Trisindo**

- 🌐 Website: [linktr.ee/istart](https://linktr.ee/istart)
- 💼 LinkedIn: [@trisindopanji](https://linkedin.com/in/trisindopanji)
- 📷 Instagram: [@trisindopanji](https://instagram.com/trisindopanji)
- ☕ Ko-fi: [trisindopanji](https://ko-fi.com/trisindopanji)

---

## 📊 Project Stats

![GitHub last commit](https://img.shields.io/github/last-commit/trisindopanji/cpanel-cron-helper)
![GitHub issues](https://img.shields.io/github/issues/trisindopanji/cpanel-cron-helper)
![GitHub pull requests](https://img.shields.io/github/issues-pr/trisindopanji/cpanel-cron-helper)

---

<div align="center">

**Made with ❤️ by [Panji R. Trisindo](https://github.com/trisindopanji)**

*Helping developers setup cron jobs without SSH headaches since 2026*

[⬆ Back to Top](#-cpanel-cron-job-helper)

</div>
