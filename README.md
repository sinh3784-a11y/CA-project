# Smart Attendance System
**PHP + MySQL + ESP32-CAM | Tailwind CSS**

---

## 📋 Requirements
- PHP 7.4+
- MySQL 5.7+
- Web Server: Apache/Nginx (XAMPP/WAMP recommended)
- ESP32-CAM module (optional for hardware QR scanning)

---

## 🚀 Installation

### 1. Copy Files
Place the `smart_attendance` folder inside your web server root:
- XAMPP: `C:/xampp/htdocs/smart_attendance`
- WAMP:  `C:/wamp64/www/smart_attendance`

### 2. Create Database
Open phpMyAdmin → New Database: `Smart_Attendance` → Run `database.sql`

Or use command line:
```bash
mysql -u root -p < database.sql
```

### 3. Configure Database
Edit `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');       // your MySQL password
define('DB_NAME', 'Smart_Attendance');
```

### 4. Create Images Folder
```bash
mkdir -p asset/images
chmod 777 asset/images   # Linux/Mac
```

### 5. Open in Browser
```
http://localhost/smart_attendance/
```

**Default Login:**
- Username: `admin`
- Password: `admin123`

---

## 📱 ESP32-CAM Setup

1. Open `esp32cam_qr_scanner.ino` in Arduino IDE
2. Update WiFi credentials and server URL:
   ```cpp
   const char* WIFI_SSID  = "YOUR_WIFI";
   const char* WIFI_PASS  = "YOUR_PASS";
   const char* SERVER_URL = "http://192.168.x.x/smart_attendance/api/attendance.php";
   ```
3. Select board: **AI Thinker ESP32-CAM**
4. Upload and monitor serial output

**API Endpoint:**
```
GET http://your-server/smart_attendance/api/attendance.php?student_code=ST001
```

**Response:**
```json
{
  "status": "success",
  "message": "Attendance saved",
  "student_code": "ST001",
  "name": "YI YONGSINH",
  "time": "08:00:12",
  "date": "2025-05-16"
}
```

---

## 📁 File Structure
```
smart_attendance/
├── config/           Database config
├── includes/         Shared components (header, sidebar, navbar)
├── admin/            Dashboard, Profile, Settings
├── students/         Add, Edit, List students
├── attendance/       Today, Report, Export
├── api/              ESP32-CAM API endpoints
├── asset/            Images, JS, CSS
├── login.php         Login page
├── logout.php        Logout
├── database.sql      Database setup
└── esp32cam_qr_scanner.ino  Arduino code
```

---

## ✨ Features
- 🔐 Secure Admin Login
- 📊 Real-time Dashboard with Charts
- 👥 Student Management (Add/Edit/Delete)
- 📷 Auto QR Code Generation per Student
- 📋 Today's Attendance View
- 📈 Attendance Reports with Date Filter
- 📥 Export to Excel (CSV)
- 🤖 REST API for ESP32-CAM
- 📱 Responsive Design with Tailwind CSS
