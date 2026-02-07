<?php
/**
 * cPanel Cron Job Helper - Server Info Checker
 * 
 * @version     1.0.0
 * @author      Panji R. Trisindo (https://github.com/trisindopanji)
 * @license     MIT License
 * @link        https://github.com/trisindopanji/cpanel-cron-helper
 * 
 * INSTRUCTIONS:
 * 1. Upload this file to your hosting public_html folder
 * 2. Access via browser: https://yourdomain.com/check-server-info.php
 * 3. Copy the generated cron command
 * 4. Setup in cPanel Cron Jobs
 * 5. DELETE this file after getting the information (SECURITY!)
 */

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cPanel Cron Job Helper - Server Info Checker</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            animation: fadeInDown 0.6s ease-out;
        }
        
        .header h1 {
            font-size: 2.5em;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .header p {
            font-size: 1.1em;
            opacity: 0.95;
        }
        
        .header .version {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 20px;
            margin-top: 10px;
            font-size: 0.9em;
        }
        
        .box {
            background: white;
            padding: 25px;
            margin: 15px 0;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            animation: fadeInUp 0.6s ease-out;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .box:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        
        .box h3 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 1.5em;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .box h3::before {
            content: '';
            width: 4px;
            height: 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }
        
        .label {
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
            display: block;
        }
        
        .value {
            color: #667eea;
            font-family: 'Courier New', monospace;
            background: #f8f9ff;
            padding: 10px 15px;
            border-radius: 6px;
            display: inline-block;
            margin: 5px 0;
            border: 1px solid #e0e7ff;
            word-break: break-all;
        }
        
        .info-group {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .info-group:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffe7a0 100%);
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 8px;
            margin: 15px 0;
            animation: pulse 2s ease-in-out infinite;
        }
        
        .success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border-left: 4px solid #28a745;
            padding: 20px;
            border-radius: 8px;
            margin: 15px 0;
        }
        
        .copy-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 8px 20px;
            cursor: pointer;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-left: 10px;
            font-size: 0.9em;
        }
        
        .copy-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .copy-btn:active {
            transform: scale(0.95);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        
        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #e0e0e0;
        }
        
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
        }
        
        tr:nth-child(even) {
            background: #f8f9ff;
        }
        
        ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        
        li {
            margin: 8px 0;
            line-height: 1.6;
        }
        
        code {
            background: #f8f9ff;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            color: #667eea;
            font-size: 0.9em;
        }
        
        .footer {
            text-align: center;
            color: white;
            margin-top: 40px;
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.2);
            animation: fadeIn 1s ease-out;
        }
        
        .footer a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.3s;
        }
        
        .footer a:hover {
            opacity: 0.8;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.85em;
            font-weight: 600;
            margin-left: 10px;
        }
        
        .badge-success {
            background: #28a745;
            color: white;
        }
        
        .badge-gray {
            background: #e0e0e0;
            color: #666;
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
        
        @media (max-width: 768px) {
            .header h1 { font-size: 1.8em; }
            .box { padding: 15px; }
            .value { font-size: 0.85em; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔍 cPanel Cron Job Helper</h1>
            <p>Server Information & Cron Command Generator</p>
            <div class="version">v1.0.0</div>
        </div>
        
        <div class="warning">
            <strong>⚠️ SECURITY WARNING:</strong> Please <strong>DELETE</strong> this file after obtaining the required information!
            <br>This file exposes server paths and should not remain on production servers.
        </div>

    <div class="box">
        <h3>📍 Path Information</h3>
        <div class="info-group">
            <span class="label">Document Root (public_html):</span><br>
            <span class="value" id="docroot"><?php echo $_SERVER['DOCUMENT_ROOT']; ?></span>
            <button class="copy-btn" onclick="copyText('docroot')">📋 Copy</button>
        </div>
        <div class="info-group">
            <span class="label">Current Script Location:</span><br>
            <span class="value" id="scriptpath"><?php echo __FILE__; ?></span>
            <button class="copy-btn" onclick="copyText('scriptpath')">📋 Copy</button>
        </div>
        <div class="info-group">
            <span class="label">Project Root (spark/artisan location):</span><br>
            <span class="value" id="projroot"><?php echo dirname($_SERVER['DOCUMENT_ROOT']); ?></span>
            <button class="copy-btn" onclick="copyText('projroot')">📋 Copy</button>
        </div>
    </div>

    <div class="box">
        <h3>🐘 PHP Information</h3>
        <div class="info-group">
            <span class="label">PHP Version:</span>
            <span class="value"><?php echo PHP_VERSION; ?></span>
        </div>
        <div class="info-group">
            <span class="label">PHP Binary Path (for cron jobs):</span><br>
            <span class="value" id="phpbin"><?php echo PHP_BINARY; ?></span>
            <button class="copy-btn" onclick="copyText('phpbin')">📋 Copy</button>
        </div>
        <div class="info-group">
            <span class="label">Available PHP Paths on Server:</span>
            <ul style="margin-top: 10px;">
                <?php
                $commonPaths = [
                    '/usr/bin/php',
                    '/usr/local/bin/php',
                    '/usr/bin/php74',
                    '/usr/bin/php80',
                    '/usr/bin/php81',
                    '/usr/bin/php82',
                    '/usr/bin/php83',
                    '/opt/cpanel/ea-php74/root/usr/bin/php',
                    '/opt/cpanel/ea-php80/root/usr/bin/php',
                    '/opt/cpanel/ea-php81/root/usr/bin/php',
                    '/opt/cpanel/ea-php82/root/usr/bin/php',
                ];
                
                foreach ($commonPaths as $path) {
                    if (file_exists($path)) {
                        echo "<li>✅ <code>$path</code> <span class='badge badge-success'>EXISTS</span></li>";
                    } else {
                        echo "<li>⚪ <code>$path</code> <span class='badge badge-gray'>not found</span></li>";
                    }
                }
                ?>
            </ul>
        </div>
    </div>

    <div class="box">
        <h3>⚙️ Generated Cron Command</h3>
        <div class="success">
            <p style="margin-bottom: 10px;"><strong>📋 Ready-to-use cPanel Cron Command:</strong></p>
            <div style="background: #fff; padding: 15px; border-radius: 6px; border: 2px solid #28a745;">
                <code id="croncmd" style="display: block; font-size: 14px; line-height: 1.8; color: #333;">
                    <?php 
                    $phpPath = PHP_BINARY;
                    $projectRoot = dirname($_SERVER['DOCUMENT_ROOT']);
                    
                    // For CodeIgniter 4
                    if (file_exists($projectRoot . '/spark')) {
                        echo "$phpPath $projectRoot/spark check:overdue >> $projectRoot/writable/logs/cron-overdue.log 2>&1";
                    }
                    // For Laravel
                    elseif (file_exists($projectRoot . '/artisan')) {
                        echo "$phpPath $projectRoot/artisan schedule:run >> $projectRoot/storage/logs/cron.log 2>&1";
                    }
                    // Generic PHP script
                    else {
                        echo "$phpPath $projectRoot/your-script.php >> $projectRoot/logs/cron.log 2>&1";
                    }
                    ?>
                </code>
            </div>
            <button class="copy-btn" onclick="copyText('croncmd')" style="margin-top: 15px;">📋 Copy Command</button>
        </div>
        
        <div style="margin-top: 20px;">
            <p><strong>🕐 Recommended Cron Schedule:</strong></p>
            <table>
                <tr>
                    <th>Minute</th>
                    <th>Hour</th>
                    <th>Day</th>
                    <th>Month</th>
                    <th>Weekday</th>
                    <th>Meaning</th>
                </tr>
                <tr>
                    <td><strong>0</strong></td>
                    <td><strong>8</strong></td>
                    <td><strong>*</strong></td>
                    <td><strong>*</strong></td>
                    <td><strong>*</strong></td>
                    <td>Every day at 8:00 AM</td>
                </tr>
                <tr>
                    <td><strong>0</strong></td>
                    <td><strong>*/4</strong></td>
                    <td><strong>*</strong></td>
                    <td><strong>*</strong></td>
                    <td><strong>*</strong></td>
                    <td>Every 4 hours</td>
                </tr>
                <tr>
                    <td><strong>*/30</strong></td>
                    <td><strong>*</strong></td>
                    <td><strong>*</strong></td>
                    <td><strong>*</strong></td>
                    <td><strong>*</strong></td>
                    <td>Every 30 minutes</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="box">
        <h3>📖 Setup Instructions for cPanel</h3>
        <ol style="line-height: 2; margin: 15px 0;">
            <li><strong>Login to cPanel</strong> on your hosting account</li>
            <li>Find and click <strong>"Cron Jobs"</strong> (usually under Advanced section)</li>
            <li>In the "Add New Cron Job" form:
                <ul style="margin: 10px 0;">
                    <li><strong>Common Settings:</strong> Select "Once Per Day" or custom</li>
                    <li><strong>Minute:</strong> <code>0</code></li>
                    <li><strong>Hour:</strong> <code>8</code> (or your preferred time)</li>
                    <li><strong>Day:</strong> <code>*</code></li>
                    <li><strong>Month:</strong> <code>*</code></li>
                    <li><strong>Weekday:</strong> <code>*</code></li>
                    <li><strong>Command:</strong> Paste the generated command from the green box above ☝️</li>
                </ul>
            </li>
            <li>Click <strong>"Add New Cron Job"</strong> button</li>
            <li>Done! Your cron job is now scheduled ✅</li>
        </ol>
    </div>

    <div class="box">
        <h3>🔧 Troubleshooting Guide</h3>
        <div class="info-group">
            <strong>❌ Cron job not running?</strong>
            <ul style="margin-top: 10px;">
                <li>✓ Check if PHP path is correct (try other paths marked with ✅ above)</li>
                <li>✓ Verify the project path points to correct directory</li>
                <li>✓ Ensure file permissions are correct (usually 644 for files, 755 for folders)</li>
                <li>✓ Check cron log file for error messages</li>
                <li>✓ Contact hosting support to confirm PHP path and cron capabilities</li>
            </ul>
        </div>
        <div class="info-group">
            <strong>❌ Permission denied errors?</strong>
            <ul style="margin-top: 10px;">
                <li>✓ Make sure log directory is writable</li>
                <li>✓ Check file ownership (should match your hosting user)</li>
            </ul>
        </div>
        <div class="info-group">
            <strong>❌ Command not found?</strong>
            <ul style="margin-top: 10px;">
                <li>✓ Verify <code>spark</code> or <code>artisan</code> file exists in project root</li>
                <li>✓ Double-check paths are absolute, not relative</li>
            </ul>
        </div>
    </div>

    <div class="footer">
        <p>
            <strong>cPanel Cron Job Helper</strong> v1.0.0
        </p>
        <p style="margin: 10px 0;">
            Created with ❤️ by <a href="https://github.com/trisindopanji" target="_blank">Panji R. Trisindo</a>
        </p>
        <p style="font-size: 0.9em; opacity: 0.9;">
            <a href="https://github.com/trisindopanji/cpanel-cron-helper" target="_blank">⭐ Star on GitHub</a> | 
            <a href="https://ko-fi.com/trisindopanji" target="_blank">☕ Buy Me a Coffee</a>
        </p>
        <p style="margin-top: 15px; font-size: 0.85em; opacity: 0.8;">
            Open Source • MIT License • Free to Use
        </p>
    </div>
</div>

    <script>
        function copyText(elementId) {
            const element = document.getElementById(elementId);
            const text = element.innerText || element.textContent;
            
            // Create temporary textarea
            const textarea = document.createElement('textarea');
            textarea.value = text.trim();
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            
            try {
                document.execCommand('copy');
                const btn = event.target;
                const originalText = btn.innerHTML;
                const originalBg = btn.style.background;
                
                btn.innerHTML = '✅ Copied!';
                btn.style.background = '#28a745';
                
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.style.background = originalBg;
                }, 2000);
            } catch (err) {
                alert('Copy failed. Please select and copy manually.');
            } finally {
                document.body.removeChild(textarea);
            }
        }
        
        // Smooth scroll animation
        document.addEventListener('DOMContentLoaded', function() {
            const boxes = document.querySelectorAll('.box');
            boxes.forEach((box, index) => {
                box.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>
