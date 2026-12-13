
<?php
require_once __DIR__ . '/includes/page_guard.php';
require_role(['admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Timetable Management - Timetable Management</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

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
    left: 0;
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
    padding: 14px 22px;
    text-decoration: none;
    font-size: 14px;
    transition: 0.2s;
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

.page-header {
    margin-bottom: 25px;
}

.page-header h1 {
    font-size: 27px;
    margin-bottom: 8px;
}

.page-header p {
    color: #71839c;
    font-size: 14px;
}

/* SUMMARY CARDS */
.summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.summary-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #e2eaf4;
    display: flex;
    align-items: center;
    gap: 16px;
}

.summary-card i {
    font-size: 25px;
    color: #168cff;
    background: #eaf4ff;
    padding: 15px;
    border-radius: 9px;
}

.summary-card h3 {
    font-size: 24px;
    margin-bottom: 5px;
}

.summary-card p {
    color: #71839c;
    font-size: 13px;
}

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
    margin-bottom: 8px;
}

.panel p {
    color: #71839c;
    font-size: 13px;
    margin-bottom: 18px;
}

/* FORM */
.form-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 17px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #d6e0ec;
    border-radius: 6px;
    outline: none;
    font-family: inherit;
    font-size: 13px;
    background: white;
    color: #18365d;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #168cff;
}

/* SEARCHABLE DROPDOWNS */
.select2-container {
    width: 100% !important;
    font-family: 'Roboto', sans-serif;
    font-size: 13px;
}

.select2-container .select2-selection--single {
    height: 43px !important;
    border: 1px solid #d6e0ec !important;
    border-radius: 6px !important;
    display: flex;
    align-items: center;
    background: white;
}

.select2-container--default .select2-selection--single
.select2-selection__rendered {
    color: #18365d;
    padding-left: 12px;
    line-height: 41px;
}

.select2-container--default .select2-selection--single
.select2-selection__arrow {
    height: 41px !important;
    right: 8px;
}

.select2-container--default.select2-container--open
.select2-selection--single {
    border-color: #168cff !important;
}

.select2-dropdown {
    border: 1px solid #d6e0ec;
    border-radius: 6px;
    z-index: 9999;
}

.select2-search--dropdown .select2-search__field {
    padding: 9px;
    border: 1px solid #d6e0ec;
    border-radius: 5px;
    outline: none;
    font-family: 'Roboto', sans-serif;
    font-size: 13px;
}

.select2-results__option {
    padding: 9px 12px;
}

/* TIME INPUTS */
.time-inputs {
    display: flex;
    gap: 8px;
}

.time-inputs input {
    flex: 1;
    min-width: 0;
}

.time-inputs select {
    width: 85px;
}

/* BUTTONS */
.form-buttons {
    margin-top: 20px;
    display: flex;
    gap: 10px;
}

.btn {
    padding: 11px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: #168cff;
    color: white;
}

.btn-secondary {
    background: #e8eef6;
    color: #18365d;
}

.btn:hover {
    opacity: 0.9;
}

/* SEARCH */
.search-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 18px;
}

.search-box input {
    width: 350px;
    max-width: 100%;
    padding: 12px;
    border: 1px solid #d6e0ec;
    border-radius: 6px;
    outline: none;
}

#recordCount {
    color: #71839c;
    font-size: 13px;
}

/* TABLE */
.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

th, td {
    padding: 14px 12px;
    border-bottom: 1px solid #e8eef6;
    text-align: left;
    font-size: 13px;
}

th {
    background: #f4f7fc;
    color: #526b89;
    font-weight: 700;
}

.action-btn {
    border: none;
    padding: 7px 9px;
    border-radius: 5px;
    cursor: pointer;
    margin-right: 4px;
}

.edit-btn {
    background: #e5f2ff;
    color: #0878d1;
}

.delete-btn {
    background: #ffe9e9;
    color: #d83232;
}

/* CLASS WISE MATRIX */
.matrix-controls {
    display: flex;
    gap: 12px;
    align-items: center;
    margin-bottom: 22px;
}

.matrix-controls .select2-container {
    flex: 1;
    max-width: 450px;
}

.matrix-table {
    min-width: 950px;
    table-layout: fixed;
}

.matrix-table th,
.matrix-table td {
    border: 1px solid #e2eaf4;
    vertical-align: middle;
    width: 14.28%;
    text-align: center;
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
}

.matrix-table td {
    font-size: 12px;
    color: #334e68;
    padding: 15px 10px;
}

.no-data {
    text-align: center;
    color: #71839c;
    padding: 25px;
}

/* RESPONSIVE */
@media (max-width: 1100px) {
    .form-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 750px) {
    .sidebar {
        width: 65px;
    }

    .sidebar h3,
    .sidebar a span {
        display: none;
    }

    .sidebar a {
        text-align: center;
        padding: 16px 0;
    }

    .sidebar a i {
        width: auto;
        font-size: 18px;
    }

    .main {
        margin-left: 65px;
        padding: 90px 18px 25px;
    }

    .summary,
    .form-grid,
    .matrix-controls {
        grid-template-columns: 1fr;
        flex-direction: column;
        align-items: stretch;
    }

    .matrix-controls .select2-container {
        max-width: 100%;
    }
}
</style>
</head>

<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="logo">
        <i class="fa-regular fa-calendar-days"></i>
        Timetable Management
    </div>

    <div class="admin-info">
        <i class="fa-solid fa-circle-user"></i>
        <span>Administrator</span>
    </div>
</div>

<!-- SIDEBAR -->
<aside class="sidebar">
    <h3>Main Menu</h3>
    <a href="admin-dashboard.php"><i class="fa-solid fa-gauge"></i><span>Dashboard</span></a>
    <a href="teachers.php"><i class="fa-solid fa-users"></i><span>Teachers</span></a>
    <a href="subjects.php"><i class="fa-solid fa-book"></i><span>Subjects</span></a>
    <a href="classes.php"><i class="fa-solid fa-graduation-cap"></i><span>Classes</span></a>
    <a href="classrooms.php"><i class="fa-solid fa-door-open"></i><span>Classrooms</span></a>
    <a href="students.php"><i class="fa-solid fa-user-graduate"></i><span>Students</span></a>
    <a href="timetable.php" class="active"><i class="fa-regular fa-calendar-days"></i><span>Timetable</span></a>

    <h3>Account</h3>
    <a href="profile.php"><i class="fa-solid fa-user-gear"></i><span>Profile / Settings</span></a>
    <a href="auth/logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
</aside>

<!-- MAIN CONTENT -->
<div class="main">

    <div class="page-header">
        <h1>Timetable Management</h1>
        <p>Create, manage and organize class timetables.</p>
    </div>

    <!-- SUMMARY -->
    <div class="summary">
        <div class="summary-card">
            <i class="fas fa-calendar-check"></i>
            <div>
                <h3 id="totalEntries">0</h3>
                <p>Total Scheduled Classes</p>
            </div>
        </div>

        <div class="summary-card">
            <i class="fas fa-calendar-week"></i>
            <div>
                <h3 id="totalDays">0</h3>
                <p>Days Scheduled</p>
            </div>
        </div>

        <div class="summary-card">
            <i class="fas fa-book-open"></i>
            <div>
                <h3 id="totalSubjects">0</h3>
                <p>Subjects Scheduled</p>
            </div>
        </div>
    </div>

    <!-- ADD TIMETABLE FORM -->
    <div class="panel">
        <h2>Add New Timetable Entry</h2>
        <p>Fill in the schedule details to add a new lecture slot.</p>

        <form id="timetableForm">
            <div class="form-grid">

                <div class="form-group">
                    <label>Day</label>
                    <select id="day" required>
                        <option value="">Select Day</option>
                        <option>Monday</option>
                        <option>Tuesday</option>
                        <option>Wednesday</option>
                        <option>Thursday</option>
                        <option>Friday</option>
                        <option>Saturday</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Subject</label>
                    <select id="subject" required>
                        <option value="">Select Subject</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Teacher</label>
                    <select id="teacher" required>
                        <option value="">Select Teacher</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Class</label>
                    <select id="className" required>
                        <option value="">Select Class</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Classroom</label>
                    <select id="classroom" required>
                        <option value="">Select Classroom</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Start Time (AM/PM)</label>
                    <div class="time-inputs">
                        <input type="time" id="startTime" required>
                        <select id="startPeriod" required>
                            <option value="AM">AM</option>
                            <option value="PM">PM</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>End Time (AM/PM)</label>
                    <div class="time-inputs">
                        <input type="time" id="endTime" required>
                        <select id="endPeriod" required>
                            <option value="AM">AM</option>
                            <option value="PM">PM</option>
                        </select>
                    </div>
                </div>

            </div>

            <div class="form-buttons">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-plus"></i> Add Timetable Entry
                </button>
                <button type="reset" class="btn btn-secondary" id="resetBtn">Reset</button>
            </div>
        </form>
    </div>

    <!-- CLASS WISE MATRIX -->
    <div class="panel">
        <h2>Timetable - Class Wise</h2>
        <p>Select a class to view its weekly schedule matrix.</p>

        <div class="matrix-controls">
            <select id="matrixClassSelect">
                <option value="">Select Class</option>
            </select>

            <button class="btn btn-primary" onclick="displayClassWiseMatrix()">
                <i class="fas fa-eye"></i> View
            </button>
        </div>

        <div class="table-container">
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

                <tbody id="matrixTableBody">
                    <tr>
                        <td colspan="7" class="no-data">
                            Please select a class and click View to load the matrix schedule.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TIMETABLE LIST -->
    <div class="panel">
        <h2>Timetable List</h2>
        <p>Manage and search all stored master schedule entries.</p>

        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search timetable...">
            <span id="recordCount">0 records</span>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Subject</th>
                        <th>Teacher</th>
                        <th>Class</th>
                        <th>Classroom</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="timetableTable"></tbody>
            </table>
        </div>
    </div>

</div>

<!-- jQuery and Select2 -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
const days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];

let timetable = [];
let subjects = [];
let teachers = [];
let classes = [];
let classrooms = [];
let editId = null;

const form = document.getElementById("timetableForm");

// API CONNECTION
async function apiRequest(entity, action = "list", method = "GET", data = {}) {
    const url = `api.php?entity=${encodeURIComponent(entity)}&action=${encodeURIComponent(action)}`;

    const options = { method };

    if (method === "POST") {
        options.headers = { "Content-Type": "application/json" };
        options.body = JSON.stringify({ entity, action, ...data });
    }

    const response = await fetch(url, options);
    const responseText = await response.text();

    let result;

    try {
        result = JSON.parse(responseText);
    } catch (error) {
        console.error("Invalid server response:", responseText);
        throw new Error("Server returned an invalid response. Check the PHP error log.");
    }

    if (!response.ok || result.success === false) {
        throw new Error(result.message || "Something went wrong.");
    }

    return result.data ?? result;
}

// HTML SAFETY
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

// SEARCHABLE DROPDOWN INITIALIZATION
function makeSearchableDropdown(selector, placeholder, searchPlaceholder) {

    const dropdown = $(selector);

    if (dropdown.hasClass("select2-hidden-accessible")) {
        dropdown.select2("destroy");
    }

    dropdown.select2({
        width: "100%",
        placeholder: placeholder,
        allowClear: true,
        minimumResultsForSearch: 0
    });

    // Set search placeholder when dropdown opens
    dropdown.on("select2:open", function() {
        setTimeout(() => {
            const searchField = document.querySelector(".select2-container--open .select2-search__field");

            if (searchField) {
                searchField.placeholder = searchPlaceholder;
            }
        }, 0);
    });
}

// DROPDOWNS
function fillDropdown(id, items, getValue, getLabel, placeholder) {

    const select = document.getElementById(id);
    const previous = select.value;

    select.innerHTML = `<option value="">${placeholder}</option>`;

    items.forEach(item => {
        const option = document.createElement("option");
        option.value = getValue(item);
        option.textContent = getLabel(item);
        select.appendChild(option);
    });

    if ([...select.options].some(option => option.value === previous)) {
        select.value = previous;
    }
}

// LOAD DROPDOWNS
async function loadDropdowns() {

    [subjects, teachers, classes, classrooms] = await Promise.all([
        apiRequest("subjects"),
        apiRequest("teachers"),
        apiRequest("classes"),
        apiRequest("classrooms")
    ]);

    fillDropdown(
        "subject",
        subjects,
        item => item.id,
        item => `${item.code} - ${item.name}`,
        "Select Subject"
    );

    fillDropdown(
        "teacher",
        teachers,
        item => item.id,
        item => `${item.name} (${item.teacher_id})`,
        "Select Teacher"
    );

    fillDropdown(
        "className",
        classes,
        item => item.id,
        item => `${item.department} Semester ${item.semester} - ${item.section}`,
        "Select Class"
    );

    fillDropdown(
        "classroom",
        classrooms,
        item => item.id,
        item => `${item.roomName} (${item.building})`,
        "Select Classroom"
    );

    fillDropdown(
        "matrixClassSelect",
        classes,
        item => item.id,
        item => `${item.department} Semester ${item.semester} - ${item.section}`,
        "Select Class"
    );

    // INITIALIZE SEARCHABLE DROPDOWNS
    makeSearchableDropdown("#subject", "Select Subject", "Search subject...");
    makeSearchableDropdown("#teacher", "Select Teacher", "Search teacher...");
    makeSearchableDropdown("#className", "Select Class", "Search class...");
    makeSearchableDropdown("#classroom", "Select Classroom", "Search classroom...");
    makeSearchableDropdown("#matrixClassSelect", "Select Class", "Search class...");
}

// TIME FUNCTIONS
function timeToMinutes(time) {
    const parts = String(time).slice(0, 5).split(":").map(Number);

    if (parts.length !== 2 ||
        !Number.isFinite(parts[0]) ||
        !Number.isFinite(parts[1])) {
        return NaN;
    }

    return parts[0] * 60 + parts[1];
}

function get24HourTime(inputId, periodId) {
    const value = document.getElementById(inputId).value;
    const period = document.getElementById(periodId).value;

    if (!value) return "";

    let [hours, minutes] = value.split(":").map(Number);

    if (hours < 12 && period === "PM") hours += 12;
    if (hours === 12 && period === "AM") hours = 0;

    return `${String(hours).padStart(2, "0")}:${String(minutes).padStart(2, "0")}`;
}

function formatDisplayTime(time) {
    const [hours, minutes] = String(time).slice(0, 5).split(":").map(Number);

    const period = hours >= 12 ? "PM" : "AM";
    const displayHour = hours % 12 || 12;

    return `${displayHour}:${String(minutes).padStart(2, "0")} ${period}`;
}

function setTimeInput(inputId, periodId, time) {
    const [hours, minutes] = String(time).slice(0, 5).split(":").map(Number);

    const period = hours >= 12 ? "PM" : "AM";
    const displayHour = hours % 12 || 12;

    document.getElementById(inputId).value =
        `${String(displayHour).padStart(2, "0")}:${String(minutes).padStart(2, "0")}`;

    document.getElementById(periodId).value = period;
}

// LOAD TIMETABLE FROM MYSQL
async function loadTimetable() {

    const rows = await apiRequest("timetable");

    timetable = rows.map(item => {

        const subject = subjects.find(s => s.code === item.subject_code);
        const teacher = teachers.find(t => t.teacher_id === item.teacher_code);

        return {
            id: Number(item.id),
            day: item.day,
            startTime: item.start_time.slice(0, 5),
            endTime: item.end_time.slice(0, 5),
            subjectId: subject ? Number(subject.id) : null,
            teacherId: teacher ? Number(teacher.id) : null,
            classId: Number(item.class_id),
            classroomId: Number(item.classroom_id),
            subject: item.subject,
            teacher: item.teacher,
            className: item.class_name,
            classroom: item.classroom
        };
    });

    displayTimetable();
}

// DISPLAY TIMETABLE
function displayTimetable() {

    const table = document.getElementById("timetableTable");
    const search = document.getElementById("searchInput").value.toLowerCase();

    table.innerHTML = "";

    const filtered = timetable
        .filter(item =>
            Object.values(item).some(value =>
                String(value ?? "").toLowerCase().includes(search)
            )
        )
        .sort((a, b) => {
            const dayDifference = days.indexOf(a.day) - days.indexOf(b.day);

            return dayDifference ||
                timeToMinutes(a.startTime) - timeToMinutes(b.startTime);
        });

    filtered.forEach(item => {

        const row = document.createElement("tr");

        const values = [
            item.day,
            `${formatDisplayTime(item.startTime)} - ${formatDisplayTime(item.endTime)}`,
            item.subject,
            item.teacher,
            item.className,
            item.classroom
        ];

        values.forEach(value => {
            const cell = document.createElement("td");
            cell.textContent = value;
            row.appendChild(cell);
        });

        const actionCell = document.createElement("td");

        const editButton = document.createElement("button");
        editButton.className = "action-btn edit-btn";
        editButton.innerHTML = '<i class="fas fa-edit"></i>';
        editButton.title = "Edit";
        editButton.addEventListener("click", () => editTimetable(item.id));

        const deleteButton = document.createElement("button");
        deleteButton.className = "action-btn delete-btn";
        deleteButton.innerHTML = '<i class="fas fa-trash"></i>';
        deleteButton.title = "Delete";
        deleteButton.addEventListener("click", () => deleteTimetable(item.id));

        actionCell.append(editButton, deleteButton);
        row.appendChild(actionCell);
        table.appendChild(row);
    });

    document.getElementById("recordCount").textContent =
        `${filtered.length} records`;

    if (filtered.length === 0) {
        table.innerHTML = `
            <tr>
                <td colspan="7" class="no-data">No timetable entries found.</td>
            </tr>`;
    }

    updateSummary();
}

// SUMMARY
function updateSummary() {

    document.getElementById("totalEntries").textContent = timetable.length;

    document.getElementById("totalDays").textContent =
        new Set(timetable.map(item => item.day)).size;

    document.getElementById("totalSubjects").textContent =
        new Set(timetable.map(item => item.subject)).size;
}

// CONFLICT CHECK
function hasConflict(entry) {

    const newStart = timeToMinutes(entry.startTime);
    const newEnd = timeToMinutes(entry.endTime);

    return timetable.some(item => {

        if (item.id === editId) return false;
        if (item.day !== entry.day) return false;

        const oldStart = timeToMinutes(item.startTime);
        const oldEnd = timeToMinutes(item.endTime);

        const overlap = newStart < oldEnd && newEnd > oldStart;

        return overlap && (
            item.teacherId === entry.teacherId ||
            item.classId === entry.classId ||
            item.classroomId === entry.classroomId
        );
    });
}

// ADD / UPDATE TIMETABLE
form.addEventListener("submit", async function(event) {

    event.preventDefault();

    const startTime = get24HourTime("startTime", "startPeriod");
    const endTime = get24HourTime("endTime", "endPeriod");

    const startMinutes = timeToMinutes(startTime);
    const endMinutes = timeToMinutes(endTime);

    if (!startTime || !endTime || endMinutes <= startMinutes) {
        alert("Please select valid start and end times.");
        return;
    }

    const entry = {
        day: document.getElementById("day").value,
        subjectId: Number(document.getElementById("subject").value),
        teacherId: Number(document.getElementById("teacher").value),
        classId: Number(document.getElementById("className").value),
        classroomId: Number(document.getElementById("classroom").value),
        startTime,
        endTime
    };

    if (!entry.day || !entry.subjectId || !entry.teacherId ||
        !entry.classId || !entry.classroomId) {
        alert("Please select all timetable details.");
        return;
    }

    if (hasConflict(entry)) {
        alert("Timetable conflict! The teacher, classroom, or class is already scheduled during this time.");
        return;
    }

    const payload = {
        id: editId || 0,
        day: entry.day,
        subject_id: entry.subjectId,
        teacher_id: entry.teacherId,
        class_id: entry.classId,
        classroom_id: entry.classroomId,
        start_time: entry.startTime,
        end_time: entry.endTime
    };

    const submitBtn = document.getElementById("submitBtn");
    submitBtn.disabled = true;

    try {

        await apiRequest("timetable", "save", "POST", payload);

        alert(editId ?
            "Timetable updated successfully!" :
            "Timetable saved successfully!"
        );

        editId = null;
        form.reset();

        submitBtn.innerHTML =
            '<i class="fas fa-plus"></i> Add Timetable Entry';

        await loadTimetable();

        document.getElementById("matrixTableBody").innerHTML = `
            <tr>
                <td colspan="7" class="no-data">
                    Please select a class and click View to load the matrix schedule.
                </td>
            </tr>`;

    } catch (error) {
        alert(error.message);
    } finally {
        submitBtn.disabled = false;
    }
});

// EDIT TIMETABLE
function editTimetable(id) {

    const item = timetable.find(entry => entry.id === id);

    if (!item) return;

    editId = id;

    document.getElementById("day").value = item.day;

    // Update searchable dropdowns
    $("#subject").val(item.subjectId || "").trigger("change");
    $("#teacher").val(item.teacherId || "").trigger("change");
    $("#className").val(item.classId).trigger("change");
    $("#classroom").val(item.classroomId).trigger("change");

    setTimeInput("startTime", "startPeriod", item.startTime);
    setTimeInput("endTime", "endPeriod", item.endTime);

    document.getElementById("submitBtn").innerHTML =
        '<i class="fas fa-save"></i> Update Timetable Entry';

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
}

// DELETE TIMETABLE
async function deleteTimetable(id) {

    if (!confirm("Are you sure you want to delete this timetable entry?")) {
        return;
    }

    try {

        await apiRequest("timetable", "delete", "POST", { id });

        if (editId === id) {
            editId = null;
            form.reset();

            document.getElementById("submitBtn").innerHTML =
                '<i class="fas fa-plus"></i> Add Timetable Entry';
        }

        await loadTimetable();

    } catch (error) {
        alert(error.message);
    }
}

// RESET FORM
form.addEventListener("reset", function() {

    editId = null;

    setTimeout(() => {

        // Reset searchable dropdowns
        $("#subject, #teacher, #className, #classroom")
            .val("")
            .trigger("change");

        document.getElementById("submitBtn").innerHTML =
            '<i class="fas fa-plus"></i> Add Timetable Entry';

    }, 0);
});

// CLASS-WISE MATRIX
function displayClassWiseMatrix() {

    const selectedClass =
        Number(document.getElementById("matrixClassSelect").value);

    const tbody = document.getElementById("matrixTableBody");

    tbody.innerHTML = "";

    if (!selectedClass) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="no-data">
                    Please select a class first.
                </td>
            </tr>`;
        return;
    }

    const entries = timetable.filter(item =>
        item.classId === selectedClass
    );

    if (!entries.length) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="no-data">
                    No scheduled classes found for this class.
                </td>
            </tr>`;
        return;
    }

    const slots = [...new Set(
        entries.map(item => `${item.startTime}|${item.endTime}`)
    )].sort((a, b) =>
        timeToMinutes(a.split("|")[0]) -
        timeToMinutes(b.split("|")[0])
    );

    slots.forEach(slot => {

        const [start, end] = slot.split("|");

        const row = document.createElement("tr");

        const timeCell = document.createElement("td");

        timeCell.textContent =
            `${formatDisplayTime(start)} - ${formatDisplayTime(end)}`;

        row.appendChild(timeCell);

        days.forEach(day => {

            const cell = document.createElement("td");

            const match = entries.find(item =>
                item.day === day &&
                item.startTime === start &&
                item.endTime === end
            );

            if (!match) {

                cell.textContent = "—";
                cell.style.color = "#b0bdcc";

            } else {

                cell.innerHTML = `
                    <strong>
                        ${escapeHTML(match.subject.split(" - ")[0])}
                        - ${escapeHTML(match.teacher.split(" (")[0])}
                    </strong>
                    <br>
                    <span style="font-size:11px;color:#526b89;">
                        (${escapeHTML(match.classroom.split(" (")[0])})
                    </span>`;
            }

            row.appendChild(cell);
        });

        tbody.appendChild(row);
    });
}

// TIMETABLE LIST SEARCH
document.getElementById("searchInput")
    .addEventListener("input", displayTimetable);

// INITIAL LOAD
async function initializeTimetable() {

    try {

        await loadDropdowns();
        await loadTimetable();

    } catch (error) {

        console.error(error);

        alert("Could not load timetable data: " + error.message);
    }
}

initializeTimetable();
</script>

</body>
</html>
