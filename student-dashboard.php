
<?php
require_once __DIR__ . '/includes/page_guard.php';
require_role(['student']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Portal - Timetable Management</title>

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
    gap: 10px;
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
    flex-wrap: wrap;
    gap: 15px;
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

/* CLASS SELECTOR BAR */
.class-selector-bar {
    background: white;
    padding: 18px 23px;
    border-radius: 10px;
    border: 1px solid #e2eaf4;
    margin-bottom: 25px;
    display: flex;
    gap: 15px;
    align-items: center;
    flex-wrap: wrap;
}

.class-selector-bar label {
    font-weight: 600;
    font-size: 13px;
}

.class-selector-bar select {
    flex: 1;
    min-width: 280px;
    padding: 10px 12px;
    border: 1px solid #d8e2ef;
    border-radius: 6px;
    outline: none;
    font-size: 13px;
}

/* SUMMARY CARDS */
.summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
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
    font-size: 14px;
    margin-bottom: 10px;
}

.summary-card h2 {
    font-size: 27px;
}

.summary-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 22px;
}

.blue { background: #e2f0ff; color: #168cff; }
.green { background: #ddf7e9; color: #0b9c62; }
.purple { background: #eee8ff; color: #7450d8; }

/* PANELS */
.panel {
    background: white;
    padding: 23px;
    border-radius: 10px;
    border: 1px solid #e2eaf4;
    margin-bottom: 25px;
}

.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 10px;
}

.panel-header h2 {
    font-size: 19px;
    margin-bottom: 0;
}

/* BUTTONS */
.btn {
    padding: 9px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.print-btn {
    background: #173d69;
    color: white;
}

.print-btn:hover {
    opacity: 0.9;
}

/* MATRIX TIMETABLE VIEW */
.weekly-container {
    overflow-x: auto;
}

.matrix-table {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse;
    table-layout: fixed;
}

.matrix-table th,
.matrix-table td {
    border: 1px solid #e2eaf4;
    vertical-align: middle;
    width: 14.28%;
    text-align: center;
    padding: 15px 10px;
    font-size: 12px;
}

.matrix-table th:first-child,
.matrix-table td:first-child {
    width: 150px;
    font-weight: 700;
    color: #183d68;
    background: #f7f9fc;
}

.matrix-table th {
    background: #edf4fc;
    color: #526b89;
    font-weight: 600;
}

.matrix-table td {
    color: #334e68;
}

.no-data {
    text-align: center;
    color: #71849e;
    padding: 30px;
}

/* PRINT STYLING */
@media print {
    .topbar,
    .sidebar,
    .page-heading,
    .class-selector-bar,
    .summary,
    .print-btn {
        display: none !important;
    }

    .main {
        margin: 0;
        padding: 0;
    }

    .panel {
        border: none;
        padding: 0;
    }
}

/* RESPONSIVE */
@media(max-width: 750px) {
    .sidebar { width: 65px; }
    .sidebar h3,
    .sidebar a span { display: none; }
    .sidebar a { text-align: center; padding: 16px 5px; }
    .sidebar a i { width: auto; }
    .main { margin-left: 65px; padding: 90px 15px 20px; }
    .summary { grid-template-columns: 1fr; }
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
        <span id="loggedInStudentName">Student</span>
    </div>
</header>

<!-- SIDEBAR -->
<aside class="sidebar">
    <h3>Main Menu</h3>

    <a href="student-dashboard.php" class="active">
        <i class="fa-solid fa-gauge"></i>
        <span>My Timetable</span>
    </a>

    <h3>Account</h3>

    <a href="student-profile.php">
        <i class="fa-solid fa-user-gear"></i>
        <span>Profile / Settings</span>
    </a>

    <a href="auth/logout.php" class="logout">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Logout</span>
    </a>
</aside>

<!-- MAIN CONTENT -->
<main class="main">

    <div class="page-heading">
        <div>
            <h1>My Class Timetable</h1>
            <p id="studentClassSub">
                Welcome back! Here is your scheduled weekly matrix.
            </p>
        </div>

        <div class="date-badge" id="currentDate"></div>
    </div>

    <!-- CLASS SELECTOR -->
    <section class="class-selector-bar">

        <label for="dashboardClassSelect">
            <i class="fa-solid fa-filter"></i>
            Your Assigned Class Section:
        </label>

        <select id="dashboardClassSelect" onchange="changeStudentClass(this.value)">
            <option value="">Loading your class...</option>
        </select>

    </section>

    <!-- SUMMARY CARDS -->
    <section class="summary">

        <div class="summary-card">
            <div>
                <h3>Total Weekly Lectures</h3>
                <h2 id="totalLectures">0</h2>
            </div>

            <div class="summary-icon blue">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
        </div>

        <div class="summary-card">
            <div>
                <h3>Active Class Days</h3>
                <h2 id="totalDays">0</h2>
            </div>

            <div class="summary-icon green">
                <i class="fa-solid fa-calendar-week"></i>
            </div>
        </div>

        <div class="summary-card">
            <div>
                <h3>Enrolled Subjects</h3>
                <h2 id="totalSubjects">0</h2>
            </div>

            <div class="summary-icon purple">
                <i class="fa-solid fa-book"></i>
            </div>
        </div>

    </section>

    <!-- MATRIX TIMETABLE VIEW -->
    <section class="panel">

        <div class="panel-header">
            <h2 id="tableTitle">Weekly Schedule Matrix</h2>

            <button class="btn print-btn" onclick="window.print()">
                <i class="fas fa-print"></i>
                Print Schedule
            </button>
        </div>

        <div class="weekly-container">

            <table class="matrix-table">

                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Monday</th>
                        <th>Tuesday</th>
                        <th>Wednesday</th>
                        <th>Thursday</th>
                        <th>Friday</th>
                        <th>Saturday</th>
                    </tr>
                </thead>

                <tbody id="studentWeeklyTable">
                    <tr>
                        <td colspan="7" class="no-data">
                            Loading your timetable...
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

    </section>

</main>

<script>

const days = [
    "Monday",
    "Tuesday",
    "Wednesday",
    "Thursday",
    "Friday",
    "Saturday"
];

let studentTimetable = [];

/* TIME CONVERSION */
function timeToMinutes(time) {
    if (!time) return NaN;

    const parts = time.split(":");

    return Number(parts[0]) * 60 + Number(parts[1]);
}

/* FORMAT TIME */
function formatTime(time) {
    if (!time) return "";

    const [hours, minutes] = time.split(":").map(Number);

    const period = hours >= 12 ? "PM" : "AM";
    const displayHour = hours % 12 || 12;

    return `${displayHour}:${String(minutes).padStart(2, "0")} ${period}`;
}

/* HTML ESCAPE */
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

/* LOAD STUDENT DETAILS */
async function loadStudentDetails() {

    const response = await fetch("api.php?entity=me&action=get");

    const result = await response.json();

    if (!response.ok || !result.success || !result.data) {
        throw new Error(
            result.message || "Unable to load student details."
        );
    }

    const student = result.data;

    document.getElementById("loggedInStudentName").textContent =
        student.full_name || "Student";

    return student;
}

/* LOAD STUDENT TIMETABLE */
async function loadStudentTimetable() {

    const response = await fetch(
        "api.php?entity=timetable&action=list"
    );

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(
            result.message || "Unable to load timetable."
        );
    }

    studentTimetable = Array.isArray(result.data)
        ? result.data
        : [];

    return studentTimetable;
}

/* POPULATE ASSIGNED CLASS */
function populateStudentClass() {

    const select = document.getElementById("dashboardClassSelect");

    select.innerHTML = "";

    const classes = [
        ...new Map(
            studentTimetable.map(item => [
                String(item.class_id),
                {
                    id: item.class_id,
                    name: item.class_name
                }
            ])
        ).values()
    ];

    if (classes.length === 0) {

        select.innerHTML =
            '<option value="">No timetable available</option>';

        document.getElementById("studentClassSub").textContent =
            "No timetable is currently available for your assigned class.";

        loadStudentSchedule("");

        return;
    }

    classes.forEach(cls => {

        const option = document.createElement("option");

        option.value = String(cls.id);
        option.textContent = cls.name || "Assigned Class";

        select.appendChild(option);

    });

    select.value = String(classes[0].id);

    loadStudentSchedule(classes[0].id);
}

/* CLASS SELECTOR */
function changeStudentClass(selectedClass) {
    loadStudentSchedule(selectedClass);
}

/* LOAD AND DISPLAY STUDENT SCHEDULE */
function loadStudentSchedule(targetClass) {

    const weeklyTable =
        document.getElementById("studentWeeklyTable");

    const selectedClass = targetClass ||
        document.getElementById("dashboardClassSelect").value;

    weeklyTable.innerHTML = "";

    const classEntries = studentTimetable.filter(item =>
        String(item.class_id) === String(selectedClass)
    );

    if (!selectedClass || classEntries.length === 0) {

        document.getElementById("totalLectures").textContent = "0";
        document.getElementById("totalDays").textContent = "0";
        document.getElementById("totalSubjects").textContent = "0";

        weeklyTable.innerHTML = `
            <tr>
                <td colspan="7" class="no-data">
                    No lectures scheduled for your class yet.
                </td>
            </tr>`;

        return;
    }

    const className =
        classEntries[0].class_name || "Assigned Class";

    document.getElementById("studentClassSub").textContent =
        `Class / Section: ${className}`;

    document.getElementById("tableTitle").textContent =
        `Schedule Matrix for ${className}`;

    /* SUMMARY CARDS */
    document.getElementById("totalLectures").textContent =
        classEntries.length;

    document.getElementById("totalDays").textContent =
        new Set(classEntries.map(item => item.day)).size;

    document.getElementById("totalSubjects").textContent =
        new Set(classEntries.map(item => item.subject_id)).size;

    /* UNIQUE TIME SLOTS */
    const slots = [
        ...new Set(
            classEntries.map(item =>
                `${item.start_time} - ${item.end_time}`
            )
        )
    ].sort((a, b) =>
        timeToMinutes(a.split(" - ")[0]) -
        timeToMinutes(b.split(" - ")[0])
    );

    /* BUILD WEEKLY MATRIX */
    slots.forEach(slot => {

        const row = document.createElement("tr");

        const timeCell = document.createElement("td");

        const [start, end] = slot.split(" - ");

        timeCell.textContent =
            `${formatTime(start)} - ${formatTime(end)}`;

        row.appendChild(timeCell);

        days.forEach(day => {

            const cell = document.createElement("td");

            const matches = classEntries.filter(item =>
                item.day === day &&
                `${item.start_time} - ${item.end_time}` === slot
            );

            if (matches.length === 0) {

                cell.textContent = "—";
                cell.style.color = "#b0bdcc";

            } else {

                cell.innerHTML = matches.map(match => {

                    const subject =
                        escapeHTML(match.subject_code || "Subject");

                    const teacher =
                        escapeHTML(match.teacher_name || "Instructor");

                    const room =
                        escapeHTML(match.room_name || "");

                    return `
                        <div>
                            <strong>${subject}</strong><br>

                            <span style="font-size:11px;color:#168cff;font-weight:600;">
                                ${teacher}
                            </span><br>

                            <span style="font-size:11px;color:#526b89;">
                                ${room}
                            </span>
                        </div>`;

                }).join(
                    "<hr style='border:0;border-top:1px dashed #dce8f7;margin:6px 0;'>"
                );

            }

            row.appendChild(cell);

        });

        weeklyTable.appendChild(row);

    });
}

/* INITIALIZE DASHBOARD */
async function initDashboard() {

    const weeklyTable =
        document.getElementById("studentWeeklyTable");

    document.getElementById("currentDate").textContent =
        new Date().toLocaleDateString("en-IN", {
            day: "numeric",
            month: "long",
            year: "numeric"
        });

    try {

        await loadStudentDetails();

        await loadStudentTimetable();

        populateStudentClass();

    } catch (error) {

        console.error("Student dashboard error:", error);

        weeklyTable.innerHTML = `
            <tr>
                <td colspan="7" class="no-data">
                    ${escapeHTML(error.message)}
                </td>
            </tr>`;

    }
}

initDashboard();

</script>

</body>
</html>
