CloudBox
Secure Cloud File Storage & Sharing Platform
Built for Isaac Arch
📌 PROJECT OVERVIEW
CloudBox is a modern, web-based cloud storage system that allows users to upload, store, organize, download, and share files securely online, similar to Google Drive and Dropbox.
The platform is designed for individuals, teams, and organizations that need centralized file access without relying on third-party cloud services.
CloudBox runs on XAMPP using PHP, MySQL, HTML, CSS, and JavaScript, making it easy to deploy on local or cloud servers.
🎯 KEY OBJECTIVES
Provide secure online file storage
Enable public and private file sharing
Track uploaded files and storage usage
Offer admin-level monitoring and control
Build a scalable foundation for future SaaS expansion
🧠 CORE FEATURES
👤 User Features
User registration and login
Secure password hashing
Upload files of different formats
Download files anytime
Generate public shareable links
View uploaded file history
Logout and session control
🔗 File Sharing
Unique token-based public links
Download without login via share link
Private file access by default
🛡 Admin Features
View all registered users
Monitor uploaded files
Basic platform oversight
Extendable for moderation and analytics
🏗️ TECHNOLOGY STACK
Layer
Technology
Frontend
HTML5, CSS3, JavaScript
Backend
PHP (Procedural)
Database
MySQL
Server
Apache (XAMPP)
OS
Windows / Linux / macOS
📂 PROJECT FOLDER STRUCTURE
Copy code

cloudbox/
│
├── admin/              → Admin dashboard files
├── assets/             → CSS & JavaScript files
├── auth/               → Authentication system
├── config/             → Database connection
├── uploads/            → Uploaded files storage
│
├── index.php           → Landing page
├── dashboard.php       → User dashboard
├── upload.php          → File upload logic
├── files.php           → User file list
├── share.php           → File sharing
├── download.php        → File downloads
├── delete.php          → File removal
│
├── database.sql        → Database schema
└── README.md
⚙️ INSTALLATION & SETUP GUIDE (VERY IMPORTANT)
🔧 STEP 1: Install XAMPP
Download and install XAMPP from:
https://www.apachefriends.org
Start:
✅ Apache
✅ MySQL
📁 STEP 2: Project Setup
Navigate to:
Copy code

C:\xampp\htdocs\
Create a folder named:
Copy code

cloudbox
Copy all project files into this folder
🗄 STEP 3: Database Setup
Open browser and go to:
Copy code

http://localhost/phpmyadmin
Click New
Create database named:
Copy code

cloudbox
Click Import
Select database.sql
Click Go
🔌 STEP 4: Database Connection Check
Open:
Copy code

config/db.php
Ensure credentials match your system:
Copy code
Php
$conn = new mysqli("localhost", "root", "", "cloudbox");
▶️ STEP 5: Run the Application
Open your browser and visit:
Copy code

http://localhost/cloudbox
🧪 HOW TO USE THE SYSTEM
📝 User Registration
Click Register
Enter name, email, password
Login after registration
📤 Uploading Files
Go to Dashboard
Click Upload File
Select file
Submit
Files are stored securely in the uploads/ folder.
📁 Managing Files
View all uploaded files
Download files anytime
Generate share links
Share links work without login
🔐 Admin Access
Open database
Set role to admin for any user
Visit:
Copy code

/admin/dashboard.php
🔒 SECURITY NOTES
Passwords are hashed using password_hash()
SQL queries can be upgraded to prepared statements
Public sharing uses token-based access
File access controlled by user sessions
🚀 FUTURE IMPROVEMENTS
Folder & sub-folder system
Drag-and-drop uploads
File preview (PDF, images, video)
Storage quota per user
Activity logs
Cloud deployment (AWS, DigitalOcean)
Team collaboration
🧾 LICENSE
This project is built exclusively for Isaac Arch.
You are free to modify, extend, and deploy it commercially.
👨‍💻 AUTHOR
Isaac Arch Tech Projects
Cloud solutions, software systems, and modern web platforms.