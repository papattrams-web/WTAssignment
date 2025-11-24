/public_html/attendance_manager/
├── .env                <-- Credentials (GitIgnore this!)
├── db_connection.php   <-- Handles DB connection
├── index.php           <-- Landing page (redirects)
├── assets/
│   ├── css/
│   └── js/
│       ├── auth.js     <-- Login/Signup logic
│       └── logout.js
├── api/                <-- Backend Logic
│   ├── signup.php
│   ├── login.php
│   ├── logout.php
│   ├── create_course.php
│   └── enroll_course.php
└── pages/              <-- Frontend Views
    ├── login.php
    ├── signup.php
    ├── faculty_dashboard.php
    └── student_dashboard.php