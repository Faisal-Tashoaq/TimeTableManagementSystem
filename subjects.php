<?php
require_once __DIR__ . '/includes/page_guard.php';
require_role(['admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Subject Management - Timetable Management</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- PDF.js Library for Client-Side PDF Text Extraction -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
</script>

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
    grid-template-columns: repeat(2, 1fr);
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

.form-group input[type="file"] {
    border: 1px dashed #168cff;
    background: #f4f9ff;
    cursor: pointer;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #168cff;
}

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

.btn-success {
    background: #0b9c62;
    color: white;
}

.btn-danger {
    background: #ffe9e9;
    color: #d83232;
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
    flex-wrap: wrap;
}

.search-box input {
    width: 350px;
    max-width: 100%;
    padding: 12px;
    border: 1px solid #d6e0ec;
    border-radius: 6px;
    outline: none;
}

.search-actions {
    display: flex;
    align-items: center;
    gap: 12px;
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
    min-width: 750px;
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
    .form-grid {
        grid-template-columns: 1fr;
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
    <a href="subjects.php" class="active"><i class="fa-solid fa-book"></i><span>Subjects</span></a>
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

    <div class="page-header">
        <h1>Subject Management</h1>
        <p>Register subjects manually or auto-import them via syllabus PDF upload.</p>
    </div>

    <!-- SUMMARY -->
    <div class="summary">
        <div class="summary-card">
            <i class="fas fa-book"></i>
            <div>
                <h3 id="totalSubjects">0</h3>
                <p>Total Subjects Registered</p>
            </div>
        </div>

        <div class="summary-card">
            <i class="fas fa-layer-group"></i>
            <div>
                <h3 id="totalSemesters">0</h3>
                <p>Semesters Covered</p>
            </div>
        </div>
    </div>

    <!-- AUTO-IMPORT SYLLABUS PDF PANEL -->
    <section class="panel">
        <h2><i class="fas fa-file-pdf"></i> Auto-Import Syllabus PDF</h2>
        <p>Upload your department syllabus PDF file. The system will automatically extract all course codes (including dual/cross-listed codes) and semesters.</p>
        
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="syllabusPdfFile">Select Syllabus PDF File</label>
            <input type="file" id="syllabusPdfFile" accept=".pdf">
        </div>

        <button type="button" class="btn btn-success" onclick="parseAndImportSyllabusPdf()">
            <i class="fas fa-wand-magic-sparkles"></i> Upload & Auto-Parse PDF
        </button>
    </section>

    <!-- ADD SUBJECT FORM -->
    <section class="panel">
        <h2>Add New Subject</h2>
        <p>Fill in the subject details manually.</p>

        <form id="subjectForm">
            <div class="form-grid">
                <div class="form-group">
                    <label>Subject Code</label>
                    <input type="text" id="code" placeholder="e.g. PCC-ITE-521" required>
                </div>

                <div class="form-group">
                    <label>Subject Name</label>
                    <input type="text" id="name" placeholder="e.g. Theory of Computation" required>
                </div>

                <div class="form-group">
                    <label>Semester</label>
                    <select id="semester" required>
                        <option value="">Select Semester</option>
                        <option value="1">Semester 1</option>
                        <option value="2">Semester 2</option>
                        <option value="3">Semester 3</option>
                        <option value="4">Semester 4</option>
                        <option value="5">Semester 5</option>
                        <option value="6">Semester 6</option>
                        <option value="7">Semester 7</option>
                        <option value="8">Semester 8</option>
                    </select>
                </div>
            </div>

            <div class="form-buttons" style="margin-top: 20px;">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-plus"></i> Add Subject
                </button>
                <button type="reset" class="btn btn-secondary" id="resetBtn">Reset</button>
            </div>
        </form>
    </section>

    <!-- SUBJECTS LIST -->
    <section class="panel">
        <h2>Subjects List</h2>
        <p>Manage and search all registered subjects.</p>

        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search subjects...">
            <div class="search-actions">
                <button type="button" class="btn btn-danger" onclick="deleteSelectedSubjects()">
                    <i class="fas fa-trash-alt"></i> Delete Selected
                </button>
                <span id="recordCount">0 records</span>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 45px; text-align: center;">
                            <input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)" title="Select All">
                        </th>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Semester</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="subjectTable"></tbody>
            </table>
        </div>
    </section>

</main>

<script>

let subjects = [];
let editIndex = -1;

const form = document.getElementById("subjectForm");

async function apiRequest(entity, action, method = "GET", data = null) {
    const options = { method };

    if (data) {
        options.headers = { "Content-Type": "application/json" };
        options.body = JSON.stringify({ entity, action, ...data });
    }

    const url = method === "GET"
        ? `api.php?entity=${entity}&action=${action}`
        : "api.php";

    const response = await fetch(url, options);
    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(result.message || "Something went wrong.");
    }

    return result;
}

/* LOAD SUBJECTS FROM MYSQL */
async function loadSubjects() {
    const table = document.getElementById("subjectTable");

    try {
        const result = await apiRequest("subjects", "list");
        subjects = result.data || [];

        renderSubjects();

    } catch (error) {
        console.error(error);
        table.innerHTML = `
            <tr><td colspan="5" class="no-data">
                Unable to load subjects: ${escapeHTML(error.message)}
            </td></tr>`;
    }
}

/* DISPLAY SUBJECTS */
function renderSubjects() {
    const table = document.getElementById("subjectTable");
    const search = document.getElementById("searchInput").value.toLowerCase();

    table.innerHTML = "";

    const filtered = subjects
        .filter(item =>
            [item.code, item.name, item.semester]
                .some(value => String(value ?? "").toLowerCase().includes(search))
        )
        .sort((a, b) => Number(a.semester) - Number(b.semester));

    filtered.forEach(item => {
        const row = document.createElement("tr");

        const checkCell = document.createElement("td");
        checkCell.style.textAlign = "center";

        const checkbox = document.createElement("input");
        checkbox.type = "checkbox";
        checkbox.className = "subject-checkbox";
        checkbox.value = item.id;

        checkCell.appendChild(checkbox);
        row.appendChild(checkCell);

        const codeCell = document.createElement("td");
        codeCell.textContent = item.code;
        row.appendChild(codeCell);

        const nameCell = document.createElement("td");
        nameCell.textContent = item.name;
        row.appendChild(nameCell);

        const semCell = document.createElement("td");
        semCell.textContent = `Semester ${item.semester}`;
        row.appendChild(semCell);

        const actionCell = document.createElement("td");

        const editButton = document.createElement("button");
        editButton.className = "action-btn edit-btn";
        editButton.innerHTML = '<i class="fas fa-edit"></i>';
        editButton.title = "Edit";
        editButton.addEventListener("click", () => editSubject(item.id));

        const deleteButton = document.createElement("button");
        deleteButton.className = "action-btn delete-btn";
        deleteButton.innerHTML = '<i class="fas fa-trash"></i>';
        deleteButton.title = "Delete";
        deleteButton.addEventListener("click", () => deleteSubject(item.id));

        actionCell.append(editButton, deleteButton);
        row.appendChild(actionCell);

        table.appendChild(row);
    });

    document.getElementById("recordCount").textContent =
        `${filtered.length} records`;

    document.getElementById("selectAll").checked = false;

    if (filtered.length === 0) {
        table.innerHTML = `
            <tr>
                <td colspan="5" class="no-data">No subjects found.</td>
            </tr>`;
    }

    updateSummary();
}

/* SAFE HTML OUTPUT */
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

/* SUMMARY CARDS */
function updateSummary() {
    document.getElementById("totalSubjects").textContent = subjects.length;

    document.getElementById("totalSemesters").textContent =
        new Set(subjects.map(item => item.semester)).size;
}

/* SELECT ALL */
function toggleSelectAll(master) {
    document.querySelectorAll(".subject-checkbox").forEach(cb => {
        cb.checked = master.checked;
    });
}

/* ADD / UPDATE SUBJECT */
form.addEventListener("submit", async function(event) {
    event.preventDefault();

    const entry = {
        code: document.getElementById("code").value.trim().toUpperCase(),
        name: document.getElementById("name").value.trim(),
        semester: Number(document.getElementById("semester").value)
    };

    const existing = subjects.find(item =>
        item.code.toUpperCase() === entry.code &&
        item.id !== editIndex
    );

    if (existing) {
        alert("A subject with this code already exists.");
        return;
    }

    try {
        await apiRequest("subjects", "save", "POST", {
            id: editIndex === -1 ? 0 : editIndex,
            ...entry
        });

        alert(editIndex === -1
            ? "Subject added successfully!"
            : "Subject updated successfully!");

        editIndex = -1;
        form.reset();

        document.getElementById("submitBtn").innerHTML =
            '<i class="fas fa-plus"></i> Add Subject';

        await loadSubjects();

    } catch (error) {
        alert(error.message);
    }
});

/* EDIT SUBJECT */
function editSubject(id) {
    const item = subjects.find(subject => Number(subject.id) === Number(id));

    if (!item) return;

    document.getElementById("code").value = item.code;
    document.getElementById("name").value = item.name;
    document.getElementById("semester").value = item.semester;

    editIndex = Number(item.id);

    document.getElementById("submitBtn").innerHTML =
        '<i class="fas fa-save"></i> Update Subject';

    window.scrollTo({ top: 0, behavior: "smooth" });
}

/* DELETE ONE SUBJECT */
async function deleteSubject(id) {
    if (!confirm("Are you sure you want to delete this subject?")) return;

    try {
        await apiRequest("subjects", "delete", "POST", { id });

        alert("Subject deleted successfully!");
        await loadSubjects();

    } catch (error) {
        alert(error.message);
    }
}

/* DELETE SELECTED SUBJECTS */
async function deleteSelectedSubjects() {
    const checkboxes = [
        ...document.querySelectorAll(".subject-checkbox:checked")
    ];

    if (checkboxes.length === 0) {
        alert("Please select at least one subject.");
        return;
    }

    if (!confirm(`Delete ${checkboxes.length} selected subject(s)?`)) return;

    try {
        for (const checkbox of checkboxes) {
            await apiRequest("subjects", "delete", "POST", {
                id: Number(checkbox.value)
            });
        }

        alert("Selected subjects deleted successfully!");
        editIndex = -1;
        form.reset();

        document.getElementById("submitBtn").innerHTML =
            '<i class="fas fa-plus"></i> Add Subject';

        await loadSubjects();

    } catch (error) {
        alert("Some subjects could not be deleted: " + error.message);
        await loadSubjects();
    }
}

/* RESET FORM */
form.addEventListener("reset", function() {
    editIndex = -1;

    setTimeout(() => {
        document.getElementById("submitBtn").innerHTML =
            '<i class="fas fa-plus"></i> Add Subject';
    }, 0);
});

/* SEARCH */
document.getElementById("searchInput").addEventListener("input", renderSubjects);

/* PDF IMPORT */
async function parseAndImportSyllabusPdf() {
    const fileInput = document.getElementById("syllabusPdfFile");

    if (!fileInput.files || fileInput.files.length === 0) {
        alert("Please select a syllabus PDF file first.");
        return;
    }

    const file = fileInput.files[0];
    const reader = new FileReader();

    reader.onload = async function() {
        try {
            const pdf = await pdfjsLib.getDocument(
                new Uint8Array(this.result)
            ).promise;

            let fullText = "";

            for (let i = 1; i <= pdf.numPages; i++) {
                const page = await pdf.getPage(i);
                const content = await page.getTextContent();

                fullText += content.items.map(item => item.str).join(" ") + "\n";
            }

            fullText = fullText.replace(
                /([A-Z]+)\s*-\s*([A-Z]+)\s*-\s*([0-9X]{3})/g,
                "$1-$2-$3"
            );

            fullText = fullText.replace(
                /([A-Z0-9-]+)\s*\/\s*([A-Z0-9-]+)/g,
                "$1/$2"
            );

            const codeRegex =
                /\b([A-Z]{2,5}-[A-Z]{2,5}-[0-9X]{3}(?:\/[A-Z]{2,5}-[A-Z]{2,5}-[0-9X]{3})?)\b/g;

            const matches = [...fullText.matchAll(codeRegex)];

            const imported = [];

            for (let j = 0; j < matches.length; j++) {
                const fullCode = matches[j][1].toUpperCase();
                const startIndex = matches[j].index + matches[j][0].length;
                const endIndex = j + 1 < matches.length
                    ? matches[j + 1].index
                    : startIndex + 70;

                let name = fullText.substring(
                    startIndex,
                    Math.min(endIndex, startIndex + 70)
                ).trim();

                name = name.replace(/^[-–:\s]+/, "").trim();

                name = name.split(
                    /\s+\d+|\b(?:Hours|Duration|Max Marks|Internal|University|Credits|Course|Unit|Table|Total|Scheme|Type)\b/i
                )[0].trim();

                name = name.replace(/[-–:\s]+$/, "").trim();

                if (
                    name.length <= 2 ||
                    name.toLowerCase().includes("coordinator") ||
                    name.toLowerCase().includes("dean")
                ) continue;

                for (const code of fullCode.split("/")) {
                    const semesterMatch = code.match(/-[A-Z]*-(\d)[0-9X]{2}/i);
                    const semester = semesterMatch
                        ? Number(semesterMatch[1])
                        : 1;

                    const exists = subjects.some(
                        subject => subject.code.toUpperCase() === code
                    );

                    if (!exists && !imported.some(item => item.code === code)) {
                        imported.push({ code, name, semester });
                    }
                }
            }

            if (imported.length === 0) {
                alert("No new subjects found in the PDF.");
                return;
            }

            let count = 0;

            for (const item of imported) {
                await apiRequest("subjects", "save", "POST", item);
                count++;
            }

            fileInput.value = "";

            await loadSubjects();

            alert(`Successfully imported ${count} subjects into the database!`);

        } catch (error) {
            console.error("PDF Import Error:", error);
            alert("PDF import stopped: " + error.message);
            await loadSubjects();
        }
    };

    reader.readAsArrayBuffer(file);
}

/* MIGRATE OLD LOCALSTORAGE SUBJECTS TO MYSQL */
async function migrateOldSubjects() {
    const oldSubjects = JSON.parse(localStorage.getItem("subjects") || "[]");

    if (!Array.isArray(oldSubjects) || oldSubjects.length === 0) return;

    const existingCodes = new Set(
        subjects.map(item => item.code.toUpperCase())
    );

    const missingSubjects = oldSubjects.filter(item =>
        item.code &&
        item.name &&
        !existingCodes.has(item.code.toUpperCase())
    );

    if (missingSubjects.length === 0) return;

    const confirmMigration = confirm(
        `We found ${missingSubjects.length} old subjects saved in this browser. Transfer them into MySQL now?`
    );

    if (!confirmMigration) return;

    let count = 0;

    try {
        for (const item of missingSubjects) {
            await apiRequest("subjects", "save", "POST", {
                code: item.code,
                name: item.name,
                semester: Number(item.semester)
            });

            count++;
        }

        alert(`${count} old subjects successfully transferred to MySQL!`);

        await loadSubjects();

    } catch (error) {
        alert(
            `${count} subjects transferred before an error occurred: ${error.message}. Reload the page to continue.`
        );

        await loadSubjects();
    }
}

/* INITIALIZATION */
async function initializeSubjects() {
    await loadSubjects();
    await migrateOldSubjects();
}

initializeSubjects();

</script>

</body>
</html>