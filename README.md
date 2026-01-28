Notice and Announcement Management System
A web-based application designed to streamline the communication of notices within a university environment. This system allows administrators to manage and publish announcements based on faculty and urgency, while students can easily access relevant updates.

📖 Description
The Notice and Announcement Management System simplifies the dissemination of information in educational institutions. It provides a centralized platform where administrators can post notices categorized by faculty and urgency (e.g., Urgent, General). Students can log in to view notices relevant to them, ensuring they never miss critical updates.

✨ Key Features
Admin Dashboard:

Secure login for administrators.

Create and publish notices tailored to specific faculties.

Categorize notices (e.g., Urgent, General) for better organization.

Register new student accounts directly from the dashboard.

Student Portal:

Secure login for students.

View notices and announcements.

Role-Based Access Control: Distinct functionalities for Admins and Students.

🛠️ Technologies Used
Frontend: HTML, CSS, JavaScript

Backend: PHP

Database: MySQL

⚙️ Prerequisites
Before you begin, ensure you have the following installed on your local machine:

XAMPP (or any local server environment containing Apache and MySQL)

Git (optional, for cloning the repository)

Web Browser

🚀 Installation & Setup
Clone the Repository Download the project files or clone the repository using Git:

Bash
git clone https://github.com/your-username/your-repo-name.git
(Replace the URL above with your actual GitHub repository link)

Move Files to Server Directory

Copy the project folder.

Paste it into the htdocs directory of your XAMPP installation (usually located at C:\xampp\htdocs).

Start the Server

Open the XAMPP Control Panel.

Start Apache and MySQL.

Database Setup

Open your browser and navigate to http://localhost/phpmyadmin.

Create a new database (e.g., named notice_system).

Import the SQL file provided in the project folder (usually database.sql or similar) into this new database.

Configuration (If applicable)

Check if there is a database connection file (e.g., db_conn.php or config.php) and ensure the database name matches the one you created.

Run the Application

Open your browser and visit:

http://localhost/your-project-folder-name
🔐 Default Credentials
Use the following credentials to access the Admin system for the first time:

Administrator:

Username: admin

Password: admin123

Note: Admins must log in first to register student accounts.
