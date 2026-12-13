<?php
require_once __DIR__ . '/includes/page_guard.php';
require_role(['admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Management - Timetable Management</title>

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
}

.page-heading h1 {
    font-size: 27px;
    margin-bottom: 7px;
}

.page-heading p {
    color: #71849e;
    font-size: 14px;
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

.panel h2 {
    font-size: 19px;
    margin-bottom: 20px;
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

.form-group input, .form-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #d8e2ef;
    border-radius: 6px;
    outline: none;
    font-size: 13px;
    background: white;
    color: #18365d;
}

.form-group input:focus, .form-group select:focus {
    border-color: #168cff;
}

.form-buttons {
    margin-top: 20px;
    display: flex;
    gap: 10px;
}

.btn {
    padding: 11px 19px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    font-size: 13px;
}

.btn-primary { background: #168cff; color: white; }
.btn-secondary { background: #e8eef6; color: #173d69; }
.btn:hover { opacity: 0.88; }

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
    border: 1px solid #d8e2ef;
    border-radius: 6px;
    outline: none;
}

#recordCount {
    font-size: 13px;
    color: #71849e;
}

/* TABLE */
.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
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

.action-btn {
    border: none;
    padding: 7px 9px;
    border-radius: 5px;
    cursor: pointer;
    margin-right: 4px;
}

.edit-btn { background: #e2f0ff; color: #168cff; }
.delete-btn { background: #ffe6e6; color: #dc3545; }

.no-data {
    text-align: center;
    padding: 25px;
    color: #8495aa;
}

@media(max-width: 1100px) {
    .form-grid { grid-template-columns: repeat(2, 1fr); }
}

@media(max-width: 750px) {
    .sidebar { width: 65px; }
    .sidebar h3, .sidebar a span { display: none; }
    .sidebar a { text-align: center; padding: 16px 5px; }
    .sidebar a i { width: auto; }
    .main { margin-left: 65px; padding: 90px 15px 20px; }
    .summary, .form-grid { grid-template-columns: 1fr; }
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
        <span>Administrator</span>
    </div>
</header>


<!-- SIDEBAR -->
<aside class="sidebar">
    <h3>Main Menu</h3>
    <a href="admin-dashboard.php"><i class="fa-solid fa-gauge"></i><span>Dashboard</span></a>
    <a href="teachers.php" class="active"><i class="fa-solid fa-users"></i><span>Teachers</span></a>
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
        <h1>Teacher Management</h1>
        <p>Add, manage and organize teachers and instructor credentials.</p>
    </div>

    <!-- SUMMARY -->
    <section class="summary">
        <div class="summary-card">
            <div>
                <h3>Total Teachers</h3>
                <h2 id="totalTeachers">0</h2>
            </div>
            <div class="summary-icon blue">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
        <div class="summary-card">
            <div>
                <h3>Default Password</h3>
                <h2 style="font-size: 16px; color: #0b9c62; margin-top: 5px;">staffbgsbu@123</h2>
            </div>
            <div class="summary-icon green">
                <i class="fa-solid fa-key"></i>
            </div>
        </div>
        <div class="summary-card">
            <div>
                <h3>Departments</h3>
                <h2 id="totalDepartments">0</h2>
            </div>
            <div class="summary-icon purple">
                <i class="fa-solid fa-layer-group"></i>
            </div>
        </div>
    </section>

    <!-- ADD TEACHER FORM -->
    <section class="panel">
        <h2 id="formTitle">Add New Teacher</h2>
        <form id="teacherForm">
            <div class="form-grid">
                <div class="form-group">
                    <label for="teacherName">Teacher Name</label>
                    <input type="text" id="teacherName" placeholder="Example: Rakesh sir" required>
                </div>
                <div class="file-group form-group">
                    <label for="teacherId">Teacher ID / Short Code</label>
                    <input type="text" id="teacherId" placeholder="Example: RS" required>
                </div>
                <div class="form-group">
                    <label for="department">Department</label>
                    <input type="text" id="department" placeholder="Example: Information Technology Engineering" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" placeholder="Enter email address" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" placeholder="Enter phone number">
                </div>
            </div>
            <div class="form-buttons">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fa-solid fa-plus"></i> Add Teacher & Set Default Password
                </button>
                <button type="reset" class="btn btn-secondary" id="resetBtn">Reset</button>
            </div>
        </form>
    </section>

    <!-- TEACHERS LIST -->
    <section class="panel">
        <h2>Teachers List</h2>
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search teachers...">
            <span id="recordCount">0 records</span>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Email</th>
                        <th>Default Password</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="teachersTable">
                    <tr><td colspan="6" class="no-data">No teachers found.</td></tr>
                </tbody>
            </table>
        </div>
    </section>

</main>


<script>
let teachers = [];
let editId = null;

const form = document.getElementById("teacherForm");

// API request helper
async function apiRequest(entity, action, data = null) {
    const options = {
        method: data ? "POST" : "GET",
        headers: {
            "Content-Type": "application/json"
        }
    };

    if (data) {
        options.body = JSON.stringify({
            entity,
            action,
            ...data
        });
    }

    const response = await fetch(
        data
            ? "api.php"
            : `api.php?entity=${entity}&action=${action}`,
        options
    );

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(result.message || "Something went wrong.");
    }

    return result;
}

// Prevent HTML injection in table values
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[char]);
}

// Load teachers from MySQL
async function loadTeachers() {
    try {
        const result = await apiRequest("teachers", "list");
        teachers = result.data || [];
        displayTeachers();
    } catch (error) {
        alert("Unable to load teachers: " + error.message);
    }
}

// Display teachers
function displayTeachers() {
    const table = document.getElementById("teachersTable");
    const search = document.getElementById("searchInput").value.toLowerCase();

    table.innerHTML = "";

    const filtered = teachers.filter(item =>
        Object.values(item).some(value =>
            String(value ?? "").toLowerCase().includes(search)
        )
    );

    filtered.forEach(item => {
        const row = document.createElement("tr");

        row.innerHTML = `
            <td><strong>${escapeHTML(item.teacher_id)}</strong></td>
            <td>${escapeHTML(item.name)}</td>
            <td>${escapeHTML(item.department)}</td>
            <td>${escapeHTML(item.email || "")}</td>
            <td><span>Set during account creation</span></td>
            <td>
                <button class="action-btn edit-btn"
                    onclick="editTeacher(${Number(item.id)})"
                    title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                </button>

                <button class="action-btn delete-btn"
                    onclick="deleteTeacher(${Number(item.id)})"
                    title="Delete">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </td>
        `;

        table.appendChild(row);
    });

    document.getElementById("recordCount").textContent =
        `${filtered.length} records`;

    document.getElementById("totalTeachers").textContent =
        teachers.length;

    document.getElementById("totalDepartments").textContent =
        new Set(teachers.map(t => t.department)).size;

    if (filtered.length === 0) {
        table.innerHTML =
            `<tr><td colspan="6" class="no-data">No teachers found.</td></tr>`;
    }
}

// Add or update teacher
form.addEventListener("submit", async function(event) {
    event.preventDefault();

    const name = document.getElementById("teacherName").value.trim();
    const teacherId = document.getElementById("teacherId").value.trim();
    const department = document.getElementById("department").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone = document.getElementById("phone").value.trim();

    const teacherData = {
        id: editId || 0,
        name,
        teacherId,
        department,
        email,
        phone
    };

    try {
        const result = await apiRequest(
            "teachers",
            "save",
            teacherData
        );

        if (editId === null && result.initial_password) {
            alert(
                "Teacher added successfully!\n\n" +
                "Teacher ID: " + teacherId + "\n" +
                "One-time password: " + result.initial_password +
                "\n\nGive this password securely to the teacher. " +
                "Ask them to change it after logging in."
            );
        } else {
            alert(result.message || "Teacher updated successfully!");
        }

        form.reset();
        editId = null;

        document.getElementById("formTitle").textContent =
            "Add New Teacher";

        document.getElementById("submitBtn").innerHTML =
            '<i class="fa-solid fa-plus"></i> Add Teacher & Set Default Password';

        await loadTeachers();

    } catch (error) {
        alert("Error: " + error.message);
    }
});

// Edit teacher
function editTeacher(id) {
    const item = teachers.find(t => Number(t.id) === Number(id));

    if (!item) return;

    document.getElementById("teacherName").value = item.name;
    document.getElementById("teacherId").value = item.teacher_id;
    document.getElementById("department").value = item.department;
    document.getElementById("email").value = item.email || "";
    document.getElementById("phone").value = item.phone || "";

    editId = item.id;

    document.getElementById("formTitle").textContent =
        "Edit Teacher";

    document.getElementById("submitBtn").innerHTML =
        '<i class="fa-solid fa-floppy-disk"></i> Update Teacher';

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
}

// Delete teacher
async function deleteTeacher(id) {
    if (!confirm("Are you sure you want to delete this teacher?")) {
        return;
    }

    try {
        const result = await apiRequest(
            "teachers",
            "delete",
            { id }
        );

        alert(result.message || "Teacher deleted successfully!");

        if (Number(editId) === Number(id)) {
            form.reset();
            editId = null;
        }

        await loadTeachers();

    } catch (error) {
        alert("Error: " + error.message);
    }
}

// Reset form
form.addEventListener("reset", function() {
    editId = null;

    document.getElementById("formTitle").textContent =
        "Add New Teacher";

    document.getElementById("submitBtn").innerHTML =
        '<i class="fa-solid fa-plus"></i> Add Teacher & Set Default Password';
});

// Search
document.getElementById("searchInput")
    .addEventListener("input", displayTeachers);

// Initial database loading
loadTeachers();

</script>


</body>
</html>