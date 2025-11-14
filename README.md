# Student Attendance Management System

A comprehensive PHP-based attendance management system designed for educational institutions to efficiently track and manage student attendance records.

## 📋 Overview

This web application provides a complete solution for managing student attendance across different classes and terms. The system features role-based access with separate panels for administrators, teachers, and students, allowing each user type to manage attendance according to their responsibilities.

## ✨ Key Features

### Admin Panel
- **User Management**: Create and manage admin, teacher, and student accounts
- **Class Management**: Create and manage classes with different class arms/sections
- **Student Management**: Add and manage student records
- **Session & Term Management**: Configure academic sessions and terms
- **Complete Records Access**: View all student and teacher records
- **System Configuration**: Full control over system settings and data

### Teacher Panel
- **Attendance Marking**: Take and record student attendance for each class/subject
- **Attendance Viewing**: View attendance records for specific classes
- **Student Filtering**: Filter and search student data
- **Attendance Reports**: Generate and download attendance reports
- **Class Management**: View assigned classes and student information
- **Data Export**: Download attendance records in various formats

### Student Panel
- **Attendance Records**: View personal attendance history
- **Attendance Reports**: Access attendance statistics and reports
- **Profile Information**: View personal and class information
- **Read-Only Access**: Access to records without modification permissions

## 🏗️ System Architecture

```
Student-Attendance-System/
├── Admin/                    # Administrator dashboard and functions
├── ClassTeacher/            # Teacher portal and attendance management
├── Includes/                # Database and session configuration
├── scripts/                 # Backend PHP scripts
├── DATABASE FILE/           # Database schema and structure
├── css/                     # Stylesheets
├── js/                      # JavaScript files
├── font/                    # Font resources
├── img/                     # Images and logos
└── vendor/                  # Third-party libraries
```

## 🗄️ Database

- **Database Name**: `attendancemsystem` or `attendancesystem01`
- **Database Server**: MySQL/MariaDB
- **Main Tables**:
  - `tbladmin` - Administrator accounts
  - `tblattendance` - Attendance records
  - `tblstudents` - Student information
  - `tblclasses` - Class information
  - `tblclassarms` - Class sections/arms
  - `tblsessionterm` - Academic sessions and terms
  - `tblclassteachers` - Teacher assignments

## 🚀 Installation & Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL/MariaDB 5.7 or higher
- Web Server (Apache recommended)
- Composer (optional, for dependency management)

### Database Setup

1. **Import the Database Schema**:
   ```bash
   mysql -u root -p < "DATABASE FILE/attendancemsystem.sql"
   ```

2. **Create Database User** (optional, for security):
   ```sql
   CREATE USER 'attendance_user'@'localhost' IDENTIFIED BY 'your_secure_password';
   GRANT ALL PRIVILEGES ON attendancemsystem.* TO 'attendance_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

### Configuration

1. **Update Database Connection**:
   - Edit `Includes/dbcon.php`
   - Configure your database credentials:
     ```php
     $host = "localhost";
     $user = "root";        // Your database user
     $pass = "";            // Your database password
     $db = "attendancemsystem01";  // Your database name
     ```

2. **Verify Session Configuration**:
   - Check `Includes/session.php` for session settings

3. **Place Project in Web Root**:
   - Copy the project folder to your web server directory (e.g., `htdocs` for XAMPP)

### Starting the Application

1. Start your local web server (XAMPP, WAMP, etc.)
2. Start MySQL/MariaDB service
3. Navigate to: `http://localhost/Student-Attendance-System/`

## 🔐 Default Login Credentials

### Admin Login
- **Email**: `admin@mail.com`
- **Password**: Password@123
- **Access**: Full system administration

### Teacher Login
- **Email**: `zahid@gmail.com`
- **Password**: pass123
- **Access**: Attendance management for assigned classes

## 📊 Main Pages & Functions

### Admin Panel
- `/Admin/index.php` - Dashboard
- `/Admin/createUsers.php` - User account creation
- `/Admin/createClass.php` - Class management
- `/Admin/createClassArms.php` - Class sections management
- `/Admin/createStudents.php` - Student records management
- `/Admin/createSessionTerm.php` - Academic session management
- `/Admin/createClassTeacher.php` - Teacher assignment

### Teacher Panel
- `/ClassTeacher/index.php` - Dashboard
- `/ClassTeacher/takeAttendance.php` - Record attendance
- `/ClassTeacher/viewAttendance.php` - View attendance records
- `/ClassTeacher/viewStudents.php` - View class students
- `/ClassTeacher/viewStudentAttendance.php` - Individual student attendance
- `/ClassTeacher/downloadRecord.php` - Export attendance data

### User Authentication
- `/index.php` - Main login page
- `/classTeacherLogin.php` - Teacher login page
- `/forgotPassword.php` - Password recovery

## 📦 Technologies Used

- **Backend**: PHP
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap (for UI)
- **Template**: Ruang Admin Dashboard
- **Libraries**: AJAX, jQuery

## 📝 Database Tables Structure

Key tables included in the schema:

1. **tbladmin** - Admin users with authentication
2. **tblattendance** - Attendance records with student ID, class, date, and status
3. **tblstudents** - Student information and registration details
4. **tblclasses** - Class records
5. **tblclassarms** - Class sections/divisions
6. **tblsessionterm** - Academic sessions and terms
7. **tblclassteachers** - Teacher-class assignments
8. **tblclassarmstudents** - Student enrollment in class arms

## 🔧 Common Tasks

### Add New Student
1. Login as Admin
2. Navigate to "Create Students"
3. Fill in student details and class assignment
4. Submit

### Record Attendance
1. Login as Teacher
2. Select class and date
3. Mark attendance status for each student
4. Submit

### View Attendance Report
1. Login as Student/Teacher/Admin
2. Navigate to attendance section
3. Filter by date range or class
4. Download report if available

## ⚠️ Important Notes

- Ensure database credentials in `Includes/dbcon.php` match your setup
- Default password for demo users can be found in the accompanying YouTube tutorial
- Maintain regular database backups
- Use HTTPS in production environments
- Implement additional security measures for production deployment

## 📺 Video Tutorial

For detailed setup and demonstration:
- **Channel**: CodeCamp BD Official
- **YouTube**: https://www.youtube.com/@codecampbdofficial
- **Video**: https://www.youtube.com/watch?v=ra84Xw-dd4Y&t=74s

## 🤝 Contributing

Contributions are welcome! Please feel free to:
1. Fork the repository
2. Create a feature branch
3. Make your improvements
4. Submit a pull request

## 📄 License

This project is open source and available for educational purposes.

## ⚡ Troubleshooting

### Database Connection Error
- Verify MySQL/MariaDB is running
- Check database credentials in `Includes/dbcon.php`
- Ensure the database exists and is properly imported

### Login Issues
- Clear browser cache and cookies
- Verify database contains user records
- Check that `Includes/session.php` is properly configured

### Attendance Not Saving
- Verify JavaScript is enabled
- Check browser console for errors
- Ensure AJAX requests are working properly
- Verify database user has INSERT permissions

## 📞 Support

For issues and questions:
1. Check the video tutorial for setup guidance
2. Review the database schema for table structure
3. Verify all configurations are correct
4. Contact the development team or create an issue

## 🎯 Future Enhancements

Potential improvements for future versions:
- Email notifications for attendance alerts
- Mobile app version
- Advanced reporting and analytics
- Biometric integration
- Parent portal access
- SMS notifications
- API for third-party integration

---

**Version**: 1.0  
**Status**: Production Ready  
**Last Updated**: November 2025
