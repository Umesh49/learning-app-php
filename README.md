# Learning App

Full-stack PHP & MySQL student course and learning management portal built with Bootstrap.

## Installation & Setup

### 1. Clone/Download the Project
Download or clone this project to your local machine.

### 2. Setup Local Server
- Install XAMPP (recommended) from [https://www.apachefriends.org/](https://www.apachefriends.org/)
- Start Apache and MySQL services from XAMPP Control Panel

### 3. Database Setup
1. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
2. Create a new database or import the provided SQL file:
   - Import `learningapp.sql` file
   - Or manually create database using the SQL commands in the file

### 4. Project Deployment
1. Copy the project folder to your web server directory:
   - **XAMPP**: `C:\xampp\htdocs\learning-app\`
   - **WAMP**: `C:\wamp64\www\learning-app\`
   - **LAMP**: `/var/www/html/learning-app/`

2. Update database connection settings in `db-connection.php` if needed:
   ```php
   $servername = "localhost";
   $username = "root";
   $password = "";
   $dbname = "learningapp";
   ```

### 5. Access the Application
Open your web browser and navigate to:
```
http://localhost/learning-app/index.php
```

## User Credentials

### Admin Accounts
| Email | Password | Role | Description |
|-------|----------|------|-------------|
| `admin@learningapp.com` | `admin@123` | Admin | Primary administrator account |
| `mark@learningapp.com` | `mark@123` | Admin | Secondary administrator account |

### Student Account
| Email | Password | Role | Description |
|-------|----------|------|-------------|
| `a@gmail.com` | `ans@123` | Student | Sample student account |

## How to Use

### As an Administrator
1. **Login**: Use admin credentials to access admin features
2. **Manage Students**: 
   - Add new students via "Add Student" page
   - Delete existing students via "Delete Student" page
3. **Manage Courses**:
   - Create new subjects using the modal on homepage
   - Add external resources via "Manage Course Details"
4. **Enrollment Management**:
   - Enroll students in subjects
   - Unenroll students from subjects

### As a Student
1. **Login**: Use student credentials
2. **View Subjects**: See enrolled subjects on the subjects page
3. **Access Content**: Click on subjects to view topics and learning materials
4. **Learn**: Navigate through topics and access external resources

## Database Schema

The application uses the following main tables:
- **user**: Store user information
- **user_role**: Define user roles (Student, Admin)
- **subject**: Store subject/course information
- **subject_enrollment**: Track student enrollments
- **topics**: Store topic information for subjects
- **webpages**: Store learning content for topics
- **courses**: Store course information
- **course_details**: Store external learning resources