# IIS Deployment Guide for Bheng's Korean Food Application

## Overview
This PHP application has been converted to use XML storage instead of MySQL and has internet dependencies removed (reCAPTCHA and mailer), but still uses Bootstrap CDN for styling.

## Prerequisites
- Windows Server with IIS installed
- PHP 7.4 or higher installed and configured for IIS
- IIS URL Rewrite Module installed

## Installation Steps

### 1. Install PHP for IIS
1. Download PHP from https://windows.php.net/download/
2. Extract to `C:\PHP`
3. Copy `php.ini.example` to `C:\PHP\php.ini`
4. Configure PHP extensions in `php.ini`:
   - Uncomment: `extension=pdo_mysql`, `extension=mysqli`, `extension=gd`, `extension=curl`
   - Set `session.save_path = "C:\Windows\Temp"`
   - Set `date.timezone = "Asia/Manila"`

### 2. Configure IIS
1. Open IIS Manager
2. Create a new Application Pool:
   - Name: `BhengsAppPool`
   - .NET CLR Version: `No Managed Code`
   - Managed Pipeline Mode: `Integrated`
3. Create a new Website:
   - Site Name: `BhengsKoreanFood`
   - Physical Path: `C:\inetpub\wwwroot\WstFinal_Proj_final`
   - Application Pool: `BhengsAppPool`
   - Port: `80` (or your preferred port)

### 3. Configure PHP Handler
1. In IIS Manager, select your website
2. Double-click "Handler Mappings"
3. Add Module Mapping:
   - Request Path: `*.php`
   - Module: `FastCgiModule`
   - Executable: `C:\PHP\php-cgi.exe`
   - Name: `PHP_via_FastCGI`

### 4. Set Permissions
1. Right-click the application folder in Windows Explorer
2. Properties → Security → Edit
3. Add `IIS_IUSRS` with "Full control" permissions
4. Add `IUSR` with "Read & execute" permissions

### 5. Deploy Application
1. Copy all application files to `C:\inetpub\wwwroot\WstFinal_Proj_final`
2. Ensure the `data` folder exists and is writable
3. The `web.config` file is already included for IIS configuration

## Default Login Credentials
- **Admin Email**: `admin@example.com`
- **Admin Password**: `admin123`

## Features
- ✅ XML-based user storage (no MySQL required)
- ✅ Offline-capable (no email verification needed)
- ✅ Bootstrap CDN for styling
- ✅ User registration and authentication
- ✅ Shopping cart functionality
- ✅ Admin panel for user management
- ✅ Product management
- ✅ Order history

## File Structure
```
WstFinal_Proj_final/
├── data/
│   ├── users.xml          # User data storage
│   ├── transactions.xml   # Order data storage
│   ├── products.xml        # Product catalog
│   └── img/               # Images
├── product_images/        # Product images
├── xml_db.php            # XML database class
├── web.config            # IIS configuration
├── error.php             # Custom error page
└── [other PHP files]
```

## Troubleshooting
1. **500 Error**: Check PHP configuration and file permissions
2. **404 Error**: Ensure URL Rewrite Module is installed
3. **Permission Denied**: Check folder permissions for IIS_IUSRS
4. **PHP Not Working**: Verify PHP handler mapping in IIS

## Security Notes
- Change default admin password after first login
- Consider using HTTPS in production
- Regularly backup the `data` folder
- The application auto-verifies users (no email verification)

## Support
The application is now ready for offline deployment on IIS with XML storage instead of MySQL.
