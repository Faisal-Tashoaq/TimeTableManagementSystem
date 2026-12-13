<?php
require_once __DIR__ . '/includes/page_guard.php';
require_role(['admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Timetable Management</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Roboto', sans-serif;
    background: #f4f7fc;
    color: #18365d;
}

/* TOPBAR */
.topbar {
    height: 65px;
    background: #173d69;
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 25px;
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 1000;
}

.logo {
    font-size: 20px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo i {
    font-size: 24px;
}

.admin-info {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
}

/* SIDEBAR */
.sidebar {
    position: fixed;
    top: 65px;
    left: 0;
    width: 230px;
    height: calc(100vh - 65px);
    background: #102b4c;
    padding: 20px 0;
    overflow-y: auto;
    z-index: 900;
}

.sidebar h3 {
    color: #9eb9d9;
    font-size: 12px;
    padding: 10px 22px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.sidebar a {
    display: block;
    color: #dce8f7;
    text-decoration: none;
    padding: 14px 22px;
    font-size: 14px;
    transition: 0.3s;
}

.sidebar a i {
    width: 30px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #168cff;
    color: white;
}

.logout {
    margin-top: 25px;
    border-top: 1px solid #36516f;
}

/* MAIN CONTENT */
.main {
    margin-left: 230px;
    padding: 95px 30px 30px;
}

.page-heading {
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.page-heading h1 {
    font-size: 27px;
    margin-bottom: 5px;
}

.page-heading p {
    color: #71849e;
    font-size: 14px;
}

.date-badge {
    background: white;
    border: 1px solid #e2eaf4;
    padding: 8px 15px;
    border-radius: 6px;
    font-size: 13px;
    color: #526b89;
    font-weight: 500;
}

/* SUMMARY CARDS */
.summary {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 15px;
    margin-bottom: 25px;
}

.summary-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #e2eaf4;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.summary-card h3 {
    color: #7589a3;
    font-size: 13px;
    margin-bottom: 8px;
}

.summary-card h2 {
    font-size: 24px;
}

.summary-icon {
    width: 45px;
    height: 45px;
    border-radius: 10px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 20px;
}

.blue { background: #e2f0ff; color: #168cff; }
.green { background: #ddf7e9; color: #0b9c62; }
.purple { background: #eee8ff; color: #7450d8; }
.orange { background: #ffe6d5; color: #f26419; }
.teal { background: #e0f4f1; color: #008080; }

/* PANELS */
.panel {
    background: white;
    padding: 23px;
    border-radius: 10px;
    border: 1px solid #e2eaf4;
    margin-bottom: 25px;
}

.panel h2 {
    font-size: 19px;
    margin-bottom: 20px;
}

/* QUICK ACTIONS GRID */
.quick-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}

.quick-card {
    background: #f8fbff;
    border: 1px solid #dce9f8;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    text-decoration: none;
    color: #18365d;
    transition: 0.2s;
}

.quick-card:hover {
    background: #168cff;
    color: white;
    transform: translateY(-3px);
}

.quick-card:hover i {
    color: white;
}

.quick-card i {
    font-size: 28px;
    color: #168cff;
    margin-bottom: 10px;
    display: block;
}

.quick-card span {
    font-size: 14px;
    font-weight: 600;
}

/* TABLE */
.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 14px 12px;
    text-align: left;
    border-bottom: 1px solid #edf1f6;
    font-size: 13px;
}

th {
    background: #f5f8fc;
    color: #7589a3;
    font-weight: 600;
}

.status-active {
    color: #0b9c62;
    font-weight: 600;
}

/* RESPONSIVE */
@media(max-width: 1200px) {
    .summary { grid-template-columns: repeat(3, 1fr); }
    .quick-grid { grid-template-columns: repeat(2, 1fr); }
}

@media(max-width: 750px) {
    .sidebar { width: 65px; }
    .sidebar h3, .sidebar a span { display: none; }
    .sidebar a { text-align: center; padding: 16px 5px; }
    .sidebar a i { width: auto; }
    .main { margin-left: 65px; padding: 90px 15px 20px; }
    .summary, .quick-grid { grid-template-columns: 1fr; }
}
</style>
</head>

<body>

<!-- TOPBAR -->
<header class="topbar">
    <div class="logo">
        <i class="fa-regular fa-calendar-days"></i>
        Timetable Management
    </div>
    <div class="admin-info">
        <i class="fa-solid fa-circle-user"></i>
        <span id="adminNameDisplay">Administrator</span>
    </div>
</header>


<!-- SIDEBAR -->
<aside class="sidebar">
    <h3>Main Menu</h3>
    <a href="admin-dashboard.php" class="active"><i class="fa-solid fa-gauge"></i><span>Dashboard</span></a>
    <a href="teachers.php"><i class="fa-solid fa-users"></i><span>Teachers</span></a>
    <a href="subjects.php"><i class="fa-solid fa-book"></i><span>Subjects</span></a>
    <a href="classes.php"><i class="fa-solid fa-graduation-cap"></i><span>Classes</span></a>
    <a href="classrooms.php"><i class="fa-solid fa-door-open"></i><span>Classrooms</span></a>
    <a href="students.php"><i class="fa-solid fa-user-graduate"></i><span>Students</span></a>
    <a href="timetable.php"><i class="fa-regular fa-calendar-days"></i><span>Timetable</span></a>

    <h3>Account</h3>
    <a href="profile.php"><i class="fa-solid fa-user-gear"></i><span>Profile / Settings</span></a>
    <a href="auth/logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
</aside>


<!-- MAIN CONTENT -->
<main class="main">

    <div class="page-heading">
        <div>
            <h1>Admin Dashboard</h1>
            <p id="welcomeMsg">Welcome back, Administrator! Here's your system overview.</p>
        </div>
        <div class="date-badge" id="currentDate">3 November 2026</div>
    </div>

    <!-- SUMMARY CARDS -->
    <section class="summary">
        <div class="summary-card">
            <div>
                <h3>Total Teachers</h3>
                <h2 id="totalTeachers">0</h2>
            </div>
            <div class="summary-icon blue"><i class="fa-solid fa-users"></i></div>
        </div>

        <div class="summary-card">
            <div>
                <h3>Total Subjects</h3>
                <h2 id="totalSubjects">0</h2>
            </div>
            <div class="summary-icon green"><i class="fa-solid fa-book"></i></div>
        </div>

        <div class="summary-card">
            <div>
                <h3>Total Classes</h3>
                <h2 id="totalClasses">0</h2>
            </div>
            <div class="summary-icon purple"><i class="fa-solid fa-graduation-cap"></i></div>
        </div>

        <div class="summary-card">
            <div>
                <h3>Classrooms</h3>
                <h2 id="totalClassrooms">0</h2>
            </div>
            <div class="summary-icon orange"><i class="fa-solid fa-door-open"></i></div>
        </div>

        <div class="summary-card">
            <div>
                <h3>Students</h3>
                <h2 id="totalStudents">0</h2>
            </div>
            <div class="summary-icon teal"><i class="fa-solid fa-user-graduate"></i></div>
        </div>
    </section>

    <!-- QUICK ACTIONS -->
    <section class="panel">
        <h2>Quick Actions</h2>
        <div class="quick-grid">
            <a href="teachers.html" class="quick-card">
                <i class="fa-solid fa-user-plus"></i>
                <span>Add Teacher</span>
            </a>
            <a href="subjects.html" class="quick-card">
                <i class="fa-solid fa-book-medical"></i>
                <span>Add Subject</span>
            </a>
            <a href="students.html" class="quick-card">
                <i class="fa-solid fa-user-graduate"></i>
                <span>Register Student</span>
            </a>
            <a href="timetable.html" class="quick-card">
                <i class="fa-regular fa-calendar-plus"></i>
                <span>Create Timetable</span>
            </a>
        </div>
    </section>

    <!-- SYSTEM OVERVIEW TABLE -->
    <section class="panel">
        <h2>System Overview</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Records Count</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Teachers Management</strong></td>
                        <td id="tableTeachersCount">0 records</td>
                        <td><span class="status-active">Active (Default pass: staffbgsbu@123)</span></td>
                    </tr>
                    <tr>
                        <td><strong>Subjects Management</strong></td>
                        <td id="tableSubjectsCount">0 records</td>
                        <td><span class="status-active">Active</span></td>
                    </tr>
                    <tr>
                        <td><strong>Classes Management</strong></td>
                        <td id="tableClassesCount">0 records</td>
                        <td><span class="status-active">Active</span></td>
                    </tr>
                    <tr>
                        <td><strong>Classrooms Management</strong></td>
                        <td id="tableClassroomsCount">0 records</td>
                        <td><span class="status-active">Active</span></td>
                    </tr>
                    <tr>
                        <td><strong>Student Management</strong></td>
                        <td id="tableStudentsCount">0 records</td>
                        <td><span class="status-active">Active (Default pass: bgsbu@123)</span></td>
                    </tr>
                    <tr>
                        <td><strong>Timetable Management</strong></td>
                        <td id="tableTimetableCount">0 records</td>
                        <td><span class="status-active">Active</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

</main>

<script>
function loadDashboardStats() {
    const teachers = JSON.parse(localStorage.getItem("teachers")) || [];
    const subjects = JSON.parse(localStorage.getItem("subjects")) || [];
    const classes = JSON.parse(localStorage.getItem("classes")) || [];
    const classrooms = JSON.parse(localStorage.getItem("classrooms")) || [];
    const students = JSON.parse(localStorage.getItem("students")) || [];
    const timetable = JSON.parse(localStorage.getItem("timetable")) || [];

    // Update Topbar & Welcome message based on admin profile
    const adminProfile = JSON.parse(localStorage.getItem("adminProfile")) || { fullName: "Administrator" };
    document.getElementById("adminNameDisplay").textContent = adminProfile.fullName;
    document.getElementById("welcomeMsg").textContent = `Welcome back, ${adminProfile.fullName}! Here's your system overview.`;

    // Summary Counts
    document.getElementById("totalTeachers").textContent = teachers.length;
    document.getElementById("totalSubjects").textContent = subjects.length;
    document.getElementById("totalClasses").textContent = classes.length;
    document.getElementById("totalClassrooms").textContent = classrooms.length;
    document.getElementById("totalStudents").textContent = students.length;

    // Table Counts
    document.getElementById("tableTeachersCount").textContent = `${teachers.length} records`;
    document.getElementById("tableSubjectsCount").textContent = `${subjects.length} records`;
    document.getElementById("tableClassesCount").textContent = `${classes.length} records`;
    document.getElementById("tableClassroomsCount").textContent = `${classrooms.length} records`;
    document.getElementById("tableStudentsCount").textContent = `${students.length} records`;
    document.getElementById("tableTimetableCount").textContent = `${timetable.length} records`;
}

loadDashboardStats();
</script>

</body>
</html>