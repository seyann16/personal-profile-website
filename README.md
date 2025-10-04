# Personal Profile Website

A professional personal portfolio website built with HTML, CSS, JavaScript, PHP, and MySQL. This full-stack application showcases my profile information, skills, and includes a functional contact form.

## 🚀 Features

- **Responsive Design** - Works on all devices
- **Dynamic Content** - Profile data loaded from MySQL database
- **Contact Form** - Functional contact form with PHP processing
- **Modern UI** - Clean and professional design
- **Multi-page Navigation** - Home, About, and Contact pages

## 🛠 Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Server**: Apache (XAMPP/WAMP/MAMP)

## 📁 Project Structure

```
project1-personal-profile/
├── index.php
├── about.php
├── contact.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── config.php
├── css/
│   └── style.css
├── js/
    └── script.js
```

## ⚡ Quick Start

### Prerequisites
- PHP 7.4+
- MySQL 5.7+
- Apache Web Server
- XAMPP/WAMP/MAMP (recommended)

### Installation

1. **Clone or download the project files**
   ```bash
   # Place files in your web server directory (htdocs/www)
   ```

2. **Set up the database**
   ```sql
   CREATE DATABASE personal_profile;
   USE personal_profile;
   
   CREATE TABLE profile_info (
       id INT PRIMARY KEY AUTO_INCREMENT,
       full_name VARCHAR(100),
       job_title VARCHAR(100),
       bio TEXT,
       email VARCHAR(100),
       location VARCHAR(100),
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   
   INSERT INTO profile_info (full_name, job_title, bio, email, location) 
   VALUES ('Your Name', 'Full-Stack Developer', 'Your bio...', 'your@email.com', 'Your Location');
   ```

3. **Configure database connection**
   ```php
   # Edit includes/config.php with your database credentials
   $host = 'localhost';
   $username = 'your_username';
   $password = 'your_password';
   ```

4. **Start your local server**
   - Start Apache and MySQL services
   - Navigate to `http://localhost/project1-personal-profile`

## 🔧 Configuration

Update the following files with your personal information:
- Database: Edit the SQL insert statement
- Styling: Modify `css/style.css`
- Content: Update profile data in the database

## 📞 Contact

For questions or feedback, please use the contact form on the website or reach out directly.

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

---

**Built as part of my full-stack development learning journey** 🚀