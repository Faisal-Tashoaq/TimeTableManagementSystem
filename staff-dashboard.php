
<?php
require_once __DIR__ . '/includes/page_guard.php';
require_role(['staff']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Portal - Timetable Management</title>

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
    .topbar, .sidebar, .page-heading, .summary, .print-btn {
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
    .sidebar h3, .sidebar a span { display: none; }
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
        <span id="loggedInStaffName">Loading...</span>
    </div>
</header>

<!-- SIDEBAR -->
<aside class="sidebar">
    <h3>Main Menu</h3>

    <a href="staff-dashboard.php" class="active">
        <i class="fa-solid fa-gauge"></i>
        <span>My Timetable</span>
    </a>

    <a href="staff-department-timetable.php">
        <i class="fa-solid fa-building-columns"></i>
        <span>Department Timetable</span>
    </a>

    <h3>Account</h3>

    <a href="staff-profile.php">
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
            <h1 id="pageTitle">My Teaching Schedule</h1>
            <p id="staffClassSub">
                Welcome back! Here is your assigned teaching matrix.
            </p>
        </div>

        <div class="date-badge" id="currentDate"></div>
    </div>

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
                <h3>Active Teaching Days</h3>
                <h2 id="totalDays">0</h2>
            </div>

            <div class="summary-icon green">
                <i class="fa-solid fa-calendar-week"></i>
            </div>
        </div>

        <div class="summary-card">
            <div>
                <h3>Assigned Classes</h3>
                <h2 id="totalClasses">0</h2>
            </div>

            <div class="summary-icon purple">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
        </div>

    </section>

    <!-- MATRIX TIMETABLE VIEW -->
    <section class="panel">

        <div class="panel-header">
            <h2 id="tableTitle">Teaching Schedule Matrix</h2>

            <button class="btn print-btn" onclick="window.print()">
                <i class="fas fa-print"></i> Print Schedule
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

                <tbody id="staffWeeklyTable">
                    <tr>
                        <td colspan="7" class="no-data">
                            Loading teaching schedule...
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

let loggedInUser = "";
let staffEntries = [];

// Convert MySQL time into readable time
function formatTime(time) {
    if (!time) return "";

    const parts = time.split(":");
    let hours = Number(parts[0]);
    const minutes = parts[1] || "00";

    const period = hours >= 12 ? "PM" : "AM";

    hours = hours % 12 || 12;

    return `${hours}:${minutes} ${period}`;
}

// Convert MySQL time into minutes
function timeToMinutes(time) {
    const parts = time.split(":");

    return Number(parts[0]) * 60 + Number(parts[1]);
}

// Load logged-in teacher and timetable
async function loadStaffSchedule() {

    const weeklyTable = document.getElementById("staffWeeklyTable");

    try {

        // Fetch logged-in user
        const userResponse = await fetch(
            "api.php?entity=me&action=get"
        );

        const userResult = await userResponse.json();

        if (!userResponse.ok || !userResult.success) {
            throw new Error(userResult.message || "Unable to load staff account.");
        }

        const user = userResult.data;

        loggedInUser = user.full_name || user.username || "Staff Member";

        // Display actual teacher name
        document.getElementById("loggedInStaffName").textContent =
            loggedInUser;

        document.getElementById("pageTitle").textContent =
            `Schedule for ${loggedInUser}`;

        document.getElementById("staffClassSub").textContent =
            "Welcome back! Here is your assigned teaching matrix.";

        // Current date
        document.getElementById("currentDate").textContent =
            new Date().toLocaleDateString("en-GB", {
                day: "numeric",
                month: "long",
                year: "numeric"
            });

        // Fetch timetable from MySQL
        const timetableResponse = await fetch(
            "api.php?entity=timetable&action=list"
        );

        const timetableResult = await timetableResponse.json();

        if (!timetableResponse.ok || !timetableResult.success) {
            throw new Error(
                timetableResult.message || "Unable to load timetable."
            );
        }

        // API already filters timetable entries for the logged-in staff user
        staffEntries = timetableResult.data || [];

        displayStaffSchedule();

    } catch (error) {

        console.error(error);

        weeklyTable.innerHTML = `
            <tr>
                <td colspan="7" class="no-data">
                    ${escapeHTML(error.message)}
                </td>
            </tr>
        `;
    }
}

// Escape dynamic text before inserting into HTML
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[char]);
}

// Display teacher timetable
function displayStaffSchedule() {

    const weeklyTable = document.getElementById("staffWeeklyTable");

    weeklyTable.innerHTML = "";

    // Summary cards
    document.getElementById("totalLectures").textContent =
        staffEntries.length;

    document.getElementById("totalDays").textContent =
        new Set(staffEntries.map(item => item.day)).size;

    document.getElementById("totalClasses").textContent =
        new Set(staffEntries.map(item => item.class_id)).size;

    // No timetable entries
    if (staffEntries.length === 0) {

        weeklyTable.innerHTML = `
            <tr>
                <td colspan="7" class="no-data">
                    No lectures scheduled for
                    ${escapeHTML(loggedInUser)} yet.
                </td>
            </tr>
        `;

        return;
    }

    // Generate unique time slots
    const slots = [
        ...new Set(
            staffEntries.map(item =>
                `${item.start_time} - ${item.end_time}`
            )
        )
    ].sort((a, b) => {

        return timeToMinutes(a.split(" - ")[0]) -
               timeToMinutes(b.split(" - ")[0]);

    });

    // Generate timetable rows
    slots.forEach(slot => {

        const row = document.createElement("tr");

        const times = slot.split(" - ");

        const timeCell = document.createElement("td");

        timeCell.textContent =
            `${formatTime(times[0])} - ${formatTime(times[1])}`;

        row.appendChild(timeCell);

        days.forEach(day => {

            const cell = document.createElement("td");

            const match = staffEntries.find(item =>
                item.day === day &&
                `${item.start_time} - ${item.end_time}` === slot
            );

            if (!match) {

                cell.textContent = "—";
                cell.style.color = "#b0bdcc";

            } else {

                const subjectCode =
                    match.subject_code || "Subject";

                let classShort = match.class_name || "Class";

                if (classShort.includes("Semester")) {
                    const parts = classShort.split(" Semester ");

                    classShort =
                        `Sem ${parts[1] || ""}`.trim();
                }

                const roomText = match.room_name || "";

                cell.innerHTML = `
                    <strong>${escapeHTML(subjectCode)}</strong>
                    <br>
                    <span style="font-size:11px;color:#168cff;font-weight:600;">
                        ${escapeHTML(classShort)}
                    </span>
                    ${roomText ? `
                        <br>
                        <span style="font-size:10px;color:#526b89;">
                            (${escapeHTML(roomText)})
                        </span>
                    ` : ""}
                `;
            }

            row.appendChild(cell);

        });

        weeklyTable.appendChild(row);

    });
}

// Start dashboard
loadStaffSchedule();

</script>

</body>
</html>
