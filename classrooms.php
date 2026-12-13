<?php
require_once __DIR__ . '/includes/page_guard.php';
require_role(['admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Classroom Management - Timetable Management</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Roboto', sans-serif; background: #f4f7fc; color: #18365d; }

.topbar {
    height: 65px; background: #173d69; color: white; display: flex; align-items: center;
    justify-content: space-between; padding: 0 25px; position: fixed; top: 0; width: 100%; z-index: 1000;
}
.logo { font-size: 20px; font-weight: 700; display: flex; align-items: center; gap: 10px; }
.logo i { font-size: 24px; }
.admin-info { display: flex; align-items: center; gap: 12px; font-size: 14px; }

.sidebar {
    position: fixed; top: 65px; left: 0; width: 230px; height: calc(100vh - 65px);
    background: #102b4c; padding: 20px 0; overflow-y: auto; z-index: 900;
}
.sidebar h3 { color: #9eb9d9; font-size: 12px; padding: 10px 22px; text-transform: uppercase; letter-spacing: 1px; }
.sidebar a { display: block; color: #dce8f7; text-decoration: none; padding: 14px 22px; font-size: 14px; transition: 0.3s; }
.sidebar a i { width: 30px; }
.sidebar a:hover, .sidebar a.active { background: #168cff; color: white; }
.logout { margin-top: 25px; border-top: 1px solid #36516f; }

.main { margin-left: 230px; padding: 95px 30px 30px; }
.page-heading { margin-bottom: 25px; }
.page-heading h1 { font-size: 27px; margin-bottom: 7px; }
.page-heading p { color: #71849e; font-size: 14px; }

.summary { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 25px; }
.summary-card {
    background: white; padding: 20px; border-radius: 10px; border: 1px solid #e2eaf4;
    display: flex; justify-content: space-between; align-items: center;
}
.summary-card h3 { color: #7589a3; font-size: 14px; margin-bottom: 10px; }
.summary-card h2 { font-size: 27px; }
.summary-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; justify-content: center; align-items: center; font-size: 22px; }
.blue { background: #e2f0ff; color: #168cff; }
.green { background: #ddf7e9; color: #0b9c62; }
.purple { background: #eee8ff; color: #7450d8; }

.panel { background: white; padding: 23px; border-radius: 10px; border: 1px solid #e2eaf4; margin-bottom: 25px; }
.panel h2 { font-size: 19px; margin-bottom: 20px; }

.form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 17px; }
.form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; }
.form-group input, .form-group select {
    width: 100%; padding: 12px; border: 1px solid #d8e2ef; border-radius: 6px;
    outline: none; font-size: 13px; background: white; color: #18365d;
}
.form-group input:focus, .form-group select:focus { border-color: #168cff; }

.form-buttons { margin-top: 20px; display: flex; gap: 10px; }
.btn { padding: 11px 19px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 13px; }
.btn-primary { background: #168cff; color: white; }
.btn-secondary { background: #e8eef6; color: #173d69; }
.btn:hover { opacity: 0.88; }

.search-box { display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 18px; }
.search-box input { width: 350px; max-width: 100%; padding: 12px; border: 1px solid #d8e2ef; border-radius: 6px; outline: none; }
#recordCount { font-size: 13px; color: #71849e; }

.table-container { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; min-width: 650px; }
th, td { padding: 14px 12px; text-align: left; border-bottom: 1px solid #edf1f6; font-size: 13px; }
th { background: #f5f8fc; color: #7589a3; font-weight: 600; }
td { color: #425b7a; }

.action-btn { border: none; padding: 7px 9px; border-radius: 5px; cursor: pointer; margin-right: 4px; }
.edit-btn { background: #e2f0ff; color: #168cff; }
.delete-btn { background: #ffe6e6; color: #dc3545; }
.no-data { text-align: center; padding: 25px; color: #8495aa; }

@media(max-width: 1100px) { .form-grid { grid-template-columns: repeat(2, 1fr); } }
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

<header class="topbar">
    <div class="logo"><i class="fa-regular fa-calendar-days"></i> Timetable Management</div>
    <div class="admin-info"><i class="fa-solid fa-circle-user"></i> <span>Administrator</span></div>
</header>


<aside class="sidebar">
    <h3>Main Menu</h3>
    <a href="admin-dashboard.php"><i class="fa-solid fa-gauge"></i><span>Dashboard</span></a>
    <a href="teachers.php"><i class="fa-solid fa-users"></i><span>Teachers</span></a>
    <a href="subjects.php"><i class="fa-solid fa-book"></i><span>Subjects</span></a>
    <a href="classes.php"><i class="fa-solid fa-graduation-cap"></i><span>Classes</span></a>
    <a href="classrooms.php" class="active"><i class="fa-solid fa-door-open"></i><span>Classrooms</span></a>
    <a href="students.php"><i class="fa-solid fa-user-graduate"></i><span>Students</span></a>
    <a href="timetable.php"><i class="fa-regular fa-calendar-days"></i><span>Timetable</span></a>

    <h3>Account</h3>
    <a href="profile.php"><i class="fa-solid fa-user-gear"></i><span>Profile / Settings</span></a>
    <a href="auth/logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
</aside>


<main class="main">
    <div class="page-heading">
        <h1>Classroom Management</h1>
        <p>Add, manage and organize classrooms and lecture halls.</p>
    </div>

    <section class="summary">
        <div class="summary-card">
            <div><h3>Total Rooms</h3><h2 id="totalRooms">0</h2></div>
            <div class="summary-icon blue"><i class="fa-solid fa-door-open"></i></div>
        </div>
        <div class="summary-card">
            <div><h3>Total Capacity</h3><h2 id="totalCapacity">0</h2></div>
            <div class="summary-icon green"><i class="fa-solid fa-users"></i></div>
        </div>
        <div class="summary-card">
            <div><h3>Room Types</h3><h2 id="totalTypes">3</h2></div>
            <div class="summary-icon purple"><i class="fa-solid fa-layer-group"></i></div>
        </div>
    </section>

    <section class="panel">
        <h2 id="formTitle">Add New Classroom</h2>
        <form id="classroomForm">
            <div class="form-grid">
                <div class="form-group">
                    <label for="roomName">Room Name / Number</label>
                    <input type="text" id="roomName" placeholder="e.g. Room 101" required>
                </div>
                <div class="form-group">
                    <label for="building">Building / Block</label>
                    <input type="text" id="building" placeholder="e.g. Block A" required>
                </div>
                <div class="form-group">
                    <label for="roomType">Room Type</label>
                    <select id="roomType" required>
                        <option value="">Select Room Type</option>
                        <option value="Classroom">Classroom</option>
                        <option value="Laboratory">Laboratory</option>
                        <option value="Seminar Hall">Seminar Hall</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="capacity">Room Capacity</label>
                    <input type="number" id="capacity" placeholder="e.g. 60" min="1" required>
                </div>
            </div>
            <div class="form-buttons">
                <button type="submit" class="btn btn-primary" id="submitBtn"><i class="fa-solid fa-plus"></i> Add Classroom</button>
                <button type="reset" class="btn btn-secondary">Clear Form</button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Classrooms List</h2>
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search classrooms...">
            <span id="recordCount">0 records</span>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Room Name</th>
                        <th>Building</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="classroomsTable">
                    <tr><td colspan="5" class="no-data">No classrooms found.</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</main>


<script>
let classrooms = [];
let editId = null;

const form = document.getElementById("classroomForm");

async function apiRequest(action, method = "GET", data = {}) {
    const url = `api.php?entity=classrooms&action=${action}`;

    const options = {
        method,
        credentials: "same-origin",
        headers: {}
    };

    if (method === "POST") {
        options.headers["Content-Type"] = "application/json";
        options.body = JSON.stringify({
            entity: "classrooms",
            action,
            ...data
        });
    }

    const response = await fetch(url, options);
    const result = await response.json();

    if (!response.ok || result.success === false) {
        throw new Error(result.message || "Something went wrong.");
    }

    return result;
}

function displayClassrooms() {
    const table = document.getElementById("classroomsTable");
    const search = document.getElementById("searchInput").value.toLowerCase();

    table.innerHTML = "";

    const filtered = classrooms.filter(item =>
        [item.roomName, item.building, item.roomType, item.capacity]
            .some(value => String(value).toLowerCase().includes(search))
    );

    filtered.forEach(item => {
        const row = document.createElement("tr");

        row.innerHTML = `
            <td><strong>${item.roomName}</strong></td>
            <td>${item.building}</td>
            <td>${item.roomType}</td>
            <td>${item.capacity}</td>
            <td>
                <button class="action-btn edit-btn"
                    onclick="editClassroom(${item.id})" title="Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                </button>
                <button class="action-btn delete-btn"
                    onclick="deleteClassroom(${item.id})" title="Delete">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </td>
        `;

        table.appendChild(row);
    });

    document.getElementById("recordCount").textContent =
        `${filtered.length} records`;

    document.getElementById("totalRooms").textContent = classrooms.length;

    document.getElementById("totalCapacity").textContent =
        classrooms.reduce((total, room) => total + Number(room.capacity || 0), 0);

    document.getElementById("totalTypes").textContent =
        new Set(classrooms.map(room => room.roomType)).size;

    if (filtered.length === 0) {
        table.innerHTML =
            `<tr><td colspan="5" class="no-data">No classrooms found.</td></tr>`;
    }
}

async function loadClassrooms() {
    try {
        const result = await apiRequest("list");
        classrooms = result.data || [];

        // Transfer existing browser classrooms if MySQL is empty.
        const oldClassrooms =
            JSON.parse(localStorage.getItem("classrooms") || "[]");

        if (classrooms.length === 0 && oldClassrooms.length > 0) {
            for (const room of oldClassrooms) {
                const capacity = Number(room.capacity);

                if (!room.roomName || !room.building ||
                    !["Classroom", "Laboratory", "Seminar Hall"].includes(room.roomType) ||
                    !Number.isInteger(capacity) || capacity < 1) {
                    throw new Error("An existing classroom has invalid details. Please check it.");
                }

                await apiRequest("save", "POST", {
                    roomName: room.roomName,
                    building: room.building,
                    roomType: room.roomType,
                    capacity
                });
            }

            localStorage.removeItem("classrooms");

            const updated = await apiRequest("list");
            classrooms = updated.data || [];

            alert("Your existing classrooms have been transferred to MySQL.");
        }

        displayClassrooms();

    } catch (error) {
        alert("Could not load classrooms: " + error.message);
    }
}

form.addEventListener("submit", async function(e) {
    e.preventDefault();

    const roomName = document.getElementById("roomName").value.trim();
    const building = document.getElementById("building").value.trim();
    const roomType = document.getElementById("roomType").value;
    const capacity = Number(document.getElementById("capacity").value);

    if (!roomName || !building || !roomType ||
        !Number.isInteger(capacity) || capacity < 1) {
        alert("Please enter valid classroom details.");
        return;
    }

    const button = document.getElementById("submitBtn");
    button.disabled = true;

    try {
        const data = { roomName, building, roomType, capacity };

        if (editId !== null) {
            data.id = editId;
        }

        const result = await apiRequest("save", "POST", data);

        alert(result.message || "Classroom saved successfully.");

        editId = null;
        form.reset();

        document.getElementById("formTitle").textContent = "Add New Classroom";
        button.innerHTML = '<i class="fa-solid fa-plus"></i> Add Classroom';

        await loadClassrooms();

    } catch (error) {
        alert("Unable to save classroom: " + error.message);
    } finally {
        button.disabled = false;
    }
});

function editClassroom(id) {
    const room = classrooms.find(r => Number(r.id) === Number(id));

    if (!room) return;

    document.getElementById("roomName").value = room.roomName;
    document.getElementById("building").value = room.building;
    document.getElementById("roomType").value = room.roomType;
    document.getElementById("capacity").value = room.capacity;

    editId = room.id;

    document.getElementById("formTitle").textContent = "Edit Classroom";
    document.getElementById("submitBtn").innerHTML =
        '<i class="fa-solid fa-floppy-disk"></i> Update Classroom';

    window.scrollTo({ top: 0, behavior: "smooth" });
}

async function deleteClassroom(id) {
    if (!confirm("Are you sure you want to delete this classroom?")) return;

    try {
        const result = await apiRequest("delete", "POST", { id });

        alert(result.message || "Classroom deleted successfully.");

        await loadClassrooms();

    } catch (error) {
        alert("Unable to delete classroom: " + error.message);
    }
}

form.addEventListener("reset", function() {
    editId = null;

    document.getElementById("formTitle").textContent = "Add New Classroom";
    document.getElementById("submitBtn").innerHTML =
        '<i class="fa-solid fa-plus"></i> Add Classroom';
});

document.getElementById("searchInput").addEventListener("input", displayClassrooms);

loadClassrooms();
</script>


</body>
</html>