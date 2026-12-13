
<?php
require_once __DIR__ . '/includes/page_guard.php';
require_role(['admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Management - Timetable Management</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family:'Roboto',sans-serif;
    background:#f4f7fc;
    color:#18365d;
}

.topbar {
    height:65px;
    background:#173d69;
    color:white;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 25px;
    position:fixed;
    top:0;
    width:100%;
    z-index:1000;
}

.logo {
    font-size:20px;
    font-weight:700;
    display:flex;
    align-items:center;
    gap:10px;
}

.logo i { font-size:24px; }

.admin-info {
    display:flex;
    align-items:center;
    gap:12px;
    font-size:14px;
}

.sidebar {
    position:fixed;
    top:65px;
    left:0;
    width:230px;
    height:calc(100vh - 65px);
    background:#102b4c;
    padding:20px 0;
    overflow-y:auto;
    z-index:900;
}

.sidebar h3 {
    color:#9eb9d9;
    font-size:12px;
    padding:10px 22px;
    text-transform:uppercase;
    letter-spacing:1px;
}

.sidebar a {
    display:block;
    color:#dce8f7;
    text-decoration:none;
    padding:14px 22px;
    font-size:14px;
    transition:.3s;
}

.sidebar a i { width:30px; }

.sidebar a:hover,
.sidebar a.active {
    background:#168cff;
    color:white;
}

.logout {
    margin-top:25px;
    border-top:1px solid #36516f;
}

.main {
    margin-left:230px;
    padding:95px 30px 30px;
}

.page-heading { margin-bottom:25px; }
.page-heading h1 { font-size:27px; margin-bottom:7px; }
.page-heading p { color:#71849e; font-size:14px; }

.summary {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
    margin-bottom:25px;
}

.summary-card {
    background:white;
    padding:20px;
    border-radius:10px;
    border:1px solid #e2eaf4;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.summary-card h3 {
    color:#7589a3;
    font-size:14px;
    margin-bottom:10px;
}

.summary-card h2 { font-size:27px; }

.summary-icon {
    width:50px;
    height:50px;
    border-radius:10px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:22px;
}

.blue { background:#e2f0ff; color:#168cff; }
.green { background:#ddf7e9; color:#0b9c62; }
.purple { background:#eee8ff; color:#7450d8; }

.panel {
    background:white;
    padding:23px;
    border-radius:10px;
    border:1px solid #e2eaf4;
    margin-bottom:25px;
}

.panel h2 { font-size:19px; margin-bottom:20px; }

.form-grid {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:17px;
}

.form-group label {
    display:block;
    font-size:13px;
    font-weight:600;
    margin-bottom:8px;
}

.form-group input,
.form-group select {
    width:100%;
    padding:12px;
    border:1px solid #d8e2ef;
    border-radius:6px;
    outline:none;
    font-size:13px;
    background:white;
    color:#18365d;
}

.form-group input:focus,
.form-group select:focus { border-color:#168cff; }

.form-hint {
    display:block;
    color:#71849e;
    font-size:11px;
    margin-top:6px;
}

.form-buttons {
    margin-top:20px;
    display:flex;
    gap:10px;
}

.btn {
    padding:11px 19px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:600;
    font-size:13px;
}

.btn-primary { background:#168cff; color:white; }
.btn-secondary { background:#e8eef6; color:#173d69; }
.btn:hover { opacity:.88; }
.btn:disabled { opacity:.6; cursor:not-allowed; }

.controls-row {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    margin-bottom:18px;
    flex-wrap:wrap;
}

.search-filter-group {
    display:flex;
    gap:12px;
    align-items:center;
    flex:1;
    min-width:280px;
}

.search-filter-group input,
.search-filter-group select {
    padding:12px;
    border:1px solid #d8e2ef;
    border-radius:6px;
    outline:none;
    font-size:13px;
    background:white;
    color:#18365d;
}

.search-filter-group input { flex:1; }
.search-filter-group select { min-width:180px; }

#recordCount {
    font-size:13px;
    color:#71849e;
    font-weight:500;
}

.table-container { overflow-x:auto; }

table {
    width:100%;
    border-collapse:collapse;
    min-width:650px;
}

th,td {
    padding:14px 12px;
    text-align:left;
    border-bottom:1px solid #edf1f6;
    font-size:13px;
}

th {
    background:#f5f8fc;
    color:#7589a3;
    font-weight:600;
}

td { color:#425b7a; }

.action-btn {
    border:none;
    padding:7px 9px;
    border-radius:5px;
    cursor:pointer;
    margin-right:4px;
}

.delete-btn { background:#ffe6e6; color:#dc3545; }

.no-data {
    text-align:center;
    padding:25px;
    color:#8495aa;
}

@media(max-width:1100px) {
    .form-grid { grid-template-columns:repeat(2,1fr); }
}

@media(max-width:750px) {
    .sidebar { width:65px; }
    .sidebar h3,.sidebar a span { display:none; }
    .sidebar a { text-align:center; padding:16px 5px; }
    .sidebar a i { width:auto; }
    .main { margin-left:65px; padding:90px 15px 20px; }
    .summary,.form-grid { grid-template-columns:1fr; }
    .controls-row { flex-direction:column; align-items:stretch; }
    .search-filter-group {
        flex-direction:column;
        width:100%;
    }
    .search-filter-group input,
    .search-filter-group select { width:100%; }
}
</style>
</head>

<body>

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

<aside class="sidebar">
    <h3>Main Menu</h3>

    <a href="admin-dashboard.php">
        <i class="fa-solid fa-gauge"></i><span>Dashboard</span>
    </a>
    <a href="teachers.php">
        <i class="fa-solid fa-users"></i><span>Teachers</span>
    </a>
    <a href="subjects.php">
        <i class="fa-solid fa-book"></i><span>Subjects</span>
    </a>
    <a href="classes.php">
        <i class="fa-solid fa-graduation-cap"></i><span>Classes</span>
    </a>
    <a href="classrooms.php">
        <i class="fa-solid fa-door-open"></i><span>Classrooms</span>
    </a>
    <a href="students.php" class="active">
        <i class="fa-solid fa-user-graduate"></i><span>Students</span>
    </a>
    <a href="timetable.php">
        <i class="fa-regular fa-calendar-days"></i><span>Timetable</span>
    </a>

    <h3>Account</h3>
    <a href="profile.php">
        <i class="fa-solid fa-user-gear"></i><span>Profile / Settings</span>
    </a>
    <a href="auth/logout.php" class="logout">
        <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
    </a>
</aside>

<main class="main">

    <div class="page-heading">
        <h1>Student Management</h1>
        <p>Register students, assign their classes and manage student accounts.</p>
    </div>

    <section class="summary">

        <div class="summary-card">
            <div>
                <h3>Total Students</h3>
                <h2 id="totalStudents">0</h2>
            </div>
            <div class="summary-icon blue">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
        </div>

        <div class="summary-card">
            <div>
                <h3>Active Batches</h3>
                <h2 id="totalBatches">0</h2>
            </div>
            <div class="summary-icon purple">
                <i class="fa-solid fa-layer-group"></i>
            </div>
        </div>

        <div class="summary-card">
            <div>
                <h3>Account Password</h3>
                <h2 style="font-size:16px;color:#0b9c62;margin-top:5px;">
                    Temporary Password
                </h2>
            </div>
            <div class="summary-icon green">
                <i class="fa-solid fa-key"></i>
            </div>
        </div>

    </section>

    <section class="panel">
        <h2>Register New Student</h2>

        <form id="studentForm">
            <div class="form-grid">

                <div class="form-group">
                    <label for="studentName">Student Full Name</label>
                    <input type="text" id="studentName"
                           placeholder="Enter student name" required>
                </div>

                <div class="form-group">
                    <label for="rollNo">Roll Number / Unique ID</label>
                    <input type="text" id="rollNo"
                           placeholder="Example: 06-ITE-2024" required>
                </div>

                <div class="form-group">
                    <label for="batchSession">Batch / Session</label>
                    <input type="text" id="batchSession"
                           placeholder="Example: 2024-2028" required>
                </div>

                <div class="form-group">
                    <label for="studentClass">Assign Class</label>
                    <select id="studentClass" required>
                        <option value="">Loading classes...</option>
                    </select>
                    <span class="form-hint">
                        Select the student's department, semester and section.
                    </span>
                </div>

            </div>

            <div class="form-buttons">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fa-solid fa-plus"></i> Register Student
                </button>
                <button type="reset" class="btn btn-secondary">
                    Clear Form
                </button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Registered Students List</h2>

        <div class="controls-row">
            <div class="search-filter-group">
                <input type="text" id="searchInput"
                       placeholder="Search by name, ID...">

                <select id="batchFilter">
                    <option value="">Filter by Batch (All Batches)</option>
                </select>
            </div>

            <span id="recordCount">0 records</span>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Roll Number / ID</th>
                        <th>Student Name</th>
                        <th>Batch / Session</th>
                        <th>Account Password</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="studentsTable">
                    <tr>
                        <td colspan="5" class="no-data">Loading students...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

</main>

<script>
let students = [];
let classes = [];

const apiUrl = "api.php";


/* API REQUEST */
async function apiRequest(entity, action, method = "GET", data = {}) {

    const url =
        `${apiUrl}?entity=${encodeURIComponent(entity)}&action=${encodeURIComponent(action)}`;

    const options = {
        method: method,
        credentials: "same-origin",
        headers: {
            "Accept": "application/json"
        }
    };

    if (method === "POST") {
        options.headers["Content-Type"] = "application/json";
        options.body = JSON.stringify(data);
    }

    const response = await fetch(url, options);
    const responseText = await response.text();

    let result;

    try {
        result = JSON.parse(responseText);
    } catch (error) {
        console.error("Non-JSON server response:", responseText);
        throw new Error(
            "Server error (HTTP " + response.status + "). Check PHP error log."
        );
    }

    if (!response.ok || !result.success) {
        throw new Error(
            result.message || "Database request failed. HTTP " + response.status
        );
    }

    return result;
}


/* ESCAPE HTML */
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}


/* LOAD CLASS DROPDOWN */
function updateClassDropdown() {

    const dropdown = document.getElementById("studentClass");

    dropdown.innerHTML =
        '<option value="">Select Department / Semester / Section</option>';

    classes.forEach(cls => {

        const option = document.createElement("option");

        // Internal database ID; admin sees the class details instead.
        option.value = String(cls.id);

        option.textContent =
            `${cls.department} - Semester ${cls.semester} - Section ${cls.section}`;

        dropdown.appendChild(option);
    });

    if (classes.length === 0) {
        dropdown.innerHTML =
            '<option value="">No classes available. Create a class first.</option>';
    }
}


/* UPDATE BATCH FILTER */
function updateBatchDropdown() {

    const dropdown = document.getElementById("batchFilter");
    const selected = dropdown.value;

    const batches = [
        ...new Set(
            students.map(student => student.batch).filter(Boolean)
        )
    ].sort();

    dropdown.innerHTML =
        '<option value="">Filter by Batch (All Batches)</option>';

    batches.forEach(batch => {

        const option = document.createElement("option");

        option.value = batch;
        option.textContent = `Batch: ${batch}`;

        dropdown.appendChild(option);
    });

    if (batches.includes(selected)) {
        dropdown.value = selected;
    }
}


/* DISPLAY STUDENTS */
function displayStudents() {

    const table = document.getElementById("studentsTable");

    const search = document.getElementById("searchInput")
        .value.toLowerCase().trim();

    const selectedBatch =
        document.getElementById("batchFilter").value;

    const filtered = students.filter(student => {

        const matchesSearch =
            String(student.name || "").toLowerCase().includes(search) ||
            String(student.roll_no || "").toLowerCase().includes(search);

        const matchesBatch =
            !selectedBatch || student.batch === selectedBatch;

        return matchesSearch && matchesBatch;
    });

    table.innerHTML = "";

    filtered.forEach(student => {

        const tr = document.createElement("tr");

        tr.innerHTML = `
            <td><strong>${escapeHTML(student.roll_no)}</strong></td>
            <td>${escapeHTML(student.name)}</td>
            <td>
                <span style="
                    background:#e2f0ff;
                    color:#168cff;
                    padding:4px 8px;
                    border-radius:4px;
                    font-weight:600;
                ">
                    ${escapeHTML(student.batch || "N/A")}
                </span>
            </td>
            <td><code>Secure password issued</code></td>
            <td>
                <button
                    class="action-btn delete-btn"
                    onclick="deleteStudent(${Number(student.id)})"
                    title="Delete"
                >
                    <i class="fa-solid fa-trash"></i>
                </button>
            </td>
        `;

        table.appendChild(tr);
    });

    document.getElementById("recordCount").textContent =
        `${filtered.length} records`;

    document.getElementById("totalStudents").textContent =
        students.length;

    document.getElementById("totalBatches").textContent =
        new Set(students.map(student => student.batch).filter(Boolean)).size;

    if (filtered.length === 0) {

        table.innerHTML = `
            <tr>
                <td colspan="5" class="no-data">
                    No students found matching your criteria.
                </td>
            </tr>
        `;
    }
}


/* LOAD STUDENTS AND CLASSES */
async function loadStudents() {

    try {

        const [studentResult, classResult] = await Promise.all([
            apiRequest("students", "list"),
            apiRequest("classes", "list")
        ]);

        students = studentResult.data || [];
        classes = classResult.data || [];

        updateClassDropdown();
        updateBatchDropdown();
        displayStudents();

    } catch (error) {

        console.error("Loading error:", error);

        document.getElementById("studentsTable").innerHTML = `
            <tr>
                <td colspan="5" class="no-data">
                    Could not load students: ${escapeHTML(error.message)}
                </td>
            </tr>
        `;

        document.getElementById("studentClass").innerHTML =
            '<option value="">Could not load classes</option>';

        alert("Could not load student records: " + error.message);
    }
}


/* REGISTER NEW STUDENT */
document.getElementById("studentForm")
.addEventListener("submit", async function(e) {

    e.preventDefault();

    const name =
        document.getElementById("studentName").value.trim();

    const rollNo =
        document.getElementById("rollNo").value.trim();

    const batch =
        document.getElementById("batchSession").value.trim();

    const classId =
        document.getElementById("studentClass").value;

    if (!name || !rollNo || !batch || !classId) {
        alert("Please fill all fields and select a class.");
        return;
    }

    const selectedClass = classes.find(
        cls => String(cls.id) === String(classId)
    );

    if (!selectedClass) {
        alert("Please select a valid class.");
        return;
    }

    const duplicate = students.some(student =>
        String(student.roll_no).toLowerCase() === rollNo.toLowerCase()
    );

    if (duplicate) {
        alert("A student with this Roll Number already exists!");
        return;
    }

    const submitBtn = document.getElementById("submitBtn");

    submitBtn.disabled = true;
    submitBtn.textContent = "Registering...";

    try {

        const result = await apiRequest(
            "students",
            "save",
            "POST",
            {
                entity: "students",
                action: "save",
                name: name,
                rollNo: rollNo,
                batch: batch,

                // The selected class ID is saved internally in MySQL.
                class_id: Number(classId)
            }
        );

        this.reset();

        await loadStudents();

        alert(
            "Student registered successfully!\n\n" +
            "Roll Number: " + rollNo +
            "\nClass: Semester " + selectedClass.semester +
            " - Section " + selectedClass.section +
            "\nTemporary Password: " +
            (result.initial_password || "Check the API response") +
            "\n\nPlease provide this password securely to the student."
        );

    } catch (error) {

        console.error("Registration error:", error);
        alert("Registration failed: " + error.message);

    } finally {

        submitBtn.disabled = false;

        submitBtn.innerHTML =
            '<i class="fa-solid fa-plus"></i> Register Student';
    }
});


/* DELETE STUDENT */
async function deleteStudent(id) {

    if (!confirm("Are you sure you want to delete this student account?")) {
        return;
    }

    try {

        await apiRequest(
            "students",
            "delete",
            "POST",
            {
                entity: "students",
                action: "delete",
                id: Number(id)
            }
        );

        await loadStudents();

        alert("Student deleted successfully.");

    } catch (error) {

        console.error("Delete error:", error);
        alert("Delete failed: " + error.message);
    }
}


/* SEARCH AND FILTER */
document.getElementById("searchInput")
.addEventListener("input", displayStudents);

document.getElementById("batchFilter")
.addEventListener("change", displayStudents);


/* INITIAL LOAD */
loadStudents();

</script>

</body>
</html>
