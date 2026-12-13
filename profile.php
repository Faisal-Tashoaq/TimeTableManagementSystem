<?php
require_once __DIR__ . '/includes/page_guard.php';
require_role(['admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile & Settings - Timetable Management</title>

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

/* PROFILE HEADER */
.profile-header {
    background: white;
    border: 1px solid #e2eaf4;
    border-radius: 10px;
    padding: 25px;
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.profile-avatar {
    width: 85px;
    height: 85px;
    border-radius: 50%;
    background: #e2f0ff;
    color: #168cff;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 38px;
    flex-shrink: 0;
}

.profile-details h2 {
    font-size: 22px;
    margin-bottom: 8px;
}

.profile-details p {
    color: #71849e;
    font-size: 13px;
    margin-bottom: 6px;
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

.form-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #d8e2ef;
    border-radius: 6px;
    outline: none;
    font-size: 13px;
    background: white;
    color: #18365d;
}

.form-group input:focus {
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

.btn-primary {
    background: #168cff;
    color: white;
}

.btn-secondary {
    background: #e8eef6;
    color: #173d69;
}

.btn:hover {
    opacity: 0.88;
}

/* ACCOUNT INFORMATION */
.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 17px;
}

.info-card {
    background: #f5f8fc;
    border: 1px solid #e2eaf4;
    padding: 17px;
    border-radius: 7px;
}

.info-card p {
    color: #71849e;
    font-size: 12px;
    margin-bottom: 8px;
}

.info-card h3 {
    font-size: 14px;
    font-weight: 600;
}

/* RESPONSIVE */
@media(max-width: 1100px) {
    .form-grid { grid-template-columns: repeat(2, 1fr); }
}

@media(max-width: 750px) {
    .sidebar { width: 65px; }
    .sidebar h3, .sidebar a span { display: none; }
    .sidebar a { text-align: center; padding: 16px 5px; }
    .sidebar a i { width: auto; }
    .main { margin-left: 65px; padding: 90px 15px 20px; }
    .form-grid, .info-grid { grid-template-columns: 1fr; }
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
        <span id="topbarAdminName">Administrator</span>
    </div>
</header>

<!-- SIDEBAR -->

<aside class="sidebar">
    <h3>Main Menu</h3>
    <a href="admin-dashboard.php"><i class="fa-solid fa-gauge"></i><span>Dashboard</span></a>
    <a href="teachers.php"><i class="fa-solid fa-users"></i><span>Teachers</span></a>
    <a href="subjects.php"><i class="fa-solid fa-book"></i><span>Subjects</span></a>
    <a href="classes.php"><i class="fa-solid fa-graduation-cap"></i><span>Classes</span></a>
    <a href="classrooms.php"><i class="fa-solid fa-door-open"></i><span>Classrooms</span></a>
    <a href="students.php"><i class="fa-solid fa-user-graduate"></i><span>Students</span></a>
    <a href="timetable.php"><i class="fa-regular fa-calendar-days"></i><span>Timetable</span></a>

    <h3>Account</h3>
    <a href="profile.php" class="active"><i class="fa-solid fa-user-gear"></i><span>Profile / Settings</span></a>
    <a href="auth/logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
</aside>


<!-- MAIN CONTENT -->
<main class="main">

    <div class="page-heading">
        <h1>Profile & Settings</h1>
        <p>Manage your administrator profile and account settings.</p>
    </div>

    <!-- PROFILE HEADER -->
    <section class="profile-header">
        <div class="profile-avatar">
            <i class="fa-solid fa-user-shield"></i>
        </div>
        <div class="profile-details">
            <h2 id="displayName">Administrator</h2>
            <p><i class="fa-solid fa-user-gear"></i> System Administrator</p>
            <p><i class="fa-solid fa-envelope"></i> <span id="displayEmail">admin@example.com</span></p>
        </div>
    </section>

    <!-- EDIT PROFILE -->
    <section class="panel">
        <h2><i class="fa-solid fa-user-pen"></i> Edit Profile</h2>
        <form id="profileForm">
            <div class="form-grid">
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" placeholder="Enter full name" required>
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
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
                </button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </section>

    <!-- CHANGE PASSWORD -->
    <section class="panel">
        <h2><i class="fa-solid fa-lock"></i> Change Password</h2>
        <form id="passwordForm">
            <div class="form-grid">
                <div class="form-group">
                    <label for="currentPassword">Current Password</label>
                    <input type="password" id="currentPassword" placeholder="Enter current password" required>
                </div>
                <div class="form-group">
                    <label for="newPassword">New Password</label>
                    <input type="password" id="newPassword" placeholder="Enter new password" minlength="6" required>
                </div>
                <div class="form-group">
                    <label for="confirmPassword">Confirm New Password</label>
                    <input type="password" id="confirmPassword" placeholder="Confirm new password" minlength="6" required>
                </div>
            </div>
            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-key"></i> Update Password
                </button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </section>

    <!-- ACCOUNT INFORMATION -->
    <section class="panel">
        <h2><i class="fa-solid fa-circle-info"></i> Account Information</h2>
        <div class="info-grid">
            <div class="info-card">
                <p>Account Type</p>
                <h3>System Administrator</h3>
            </div>
            <div class="info-card">
                <p>Account Status</p>
                <h3>Active</h3>
            </div>
            <div class="info-card">
                <p>System Name</p>
                <h3>Timetable Management System</h3>
            </div>
            <div class="info-card">
                <p>Access Level</p>
                <h3>Full Access</h3>
            </div>
        </div>
    </section>

</main>

<script>
const defaultProfile = {
    fullName: "Administrator",
    email: "admin@example.com",
    phone: ""
};

let profile = JSON.parse(localStorage.getItem("adminProfile")) || defaultProfile;

function loadProfile() {
    document.getElementById("fullName").value = profile.fullName;
    document.getElementById("email").value = profile.email;
    document.getElementById("phone").value = profile.phone || "";

    document.getElementById("displayName").textContent = profile.fullName;
    document.getElementById("displayEmail").textContent = profile.email;
    document.getElementById("topbarAdminName").textContent = profile.fullName;
}

document.getElementById("profileForm").addEventListener("submit", function(event) {
    event.preventDefault();

    profile = {
        fullName: document.getElementById("fullName").value.trim(),
        email: document.getElementById("email").value.trim(),
        phone: document.getElementById("phone").value.trim()
    };

    localStorage.setItem("adminProfile", JSON.stringify(profile));
    loadProfile();
    alert("Admin profile updated successfully!");
});

document.getElementById("profileForm").addEventListener("reset", function() {
    setTimeout(loadProfile, 0);
});

document.getElementById("passwordForm").addEventListener("submit", function(event) {
    event.preventDefault();

    const currentPassword = document.getElementById("currentPassword").value;
    const newPassword = document.getElementById("newPassword").value;
    const confirmPassword = document.getElementById("confirmPassword").value;

    const savedPassword = localStorage.getItem("adminDemoPassword") || "admin@123";

    if (currentPassword !== savedPassword && currentPassword !== "admin123") {
        alert("Incorrect current password!");
        return;
    }

    if (newPassword !== confirmPassword) {
        alert("New password and confirm password do not match!");
        return;
    }

    if (newPassword.length < 6) {
        alert("Password must contain at least 6 characters.");
        return;
    }

    localStorage.setItem("adminDemoPassword", newPassword);
    alert("Password changed successfully!");
    document.getElementById("passwordForm").reset();
});

loadProfile();
</script>

</body>
</html>