
<?php
require_once __DIR__ . '/includes/page_guard.php';
require_role(['student']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Profile - Timetable Management</title>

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
    grid-template-columns: repeat(2, 1fr);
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

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

@media(max-width: 750px) {
    .sidebar { width: 65px; }
    .sidebar h3, .sidebar a span { display: none; }
    .sidebar a { text-align: center; padding: 16px 5px; }
    .sidebar a i { width: auto; }
    .main { margin-left: 65px; padding: 90px 15px 20px; }
    .form-grid { grid-template-columns: 1fr; }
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
        <span id="topbarStudentName">Student</span>
    </div>
</header>

<!-- SIDEBAR -->
<aside class="sidebar">

    <h3>Main Menu</h3>

    <a href="student-dashboard.php">
        <i class="fa-solid fa-gauge"></i>
        <span>My Timetable</span>
    </a>

    <h3>Account</h3>

    <a href="student-profile.php" class="active">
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
        <h1>Student Profile & Settings</h1>
        <p>Manage your account credentials and security settings.</p>
    </div>

    <!-- PROFILE HEADER -->
    <section class="profile-header">

        <div class="profile-avatar">
            <i class="fa-solid fa-user-graduate"></i>
        </div>

        <div class="profile-details">

            <h2 id="displayName">Loading...</h2>

            <p>
                <i class="fa-solid fa-id-badge"></i>
                Roll No / ID:
                <span id="displayRoll">Loading...</span>
            </p>

            <p>
                <i class="fa-solid fa-graduation-cap"></i>
                Class:
                <span id="displayClass">Loading...</span>
            </p>

        </div>

    </section>

    <!-- CHANGE PASSWORD -->
    <section class="panel">

        <h2>
            <i class="fa-solid fa-lock"></i>
            Change Password
        </h2>

        <form id="passwordForm">

            <div class="form-grid">

                <div class="form-group">
                    <label for="currentPassword">
                        Current Password
                    </label>

                    <input
                        type="password"
                        id="currentPassword"
                        placeholder="Enter current password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="newPassword">
                        New Password
                    </label>

                    <input
                        type="password"
                        id="newPassword"
                        placeholder="Enter new password (min 10 chars)"
                        minlength="10"
                        autocomplete="new-password"
                        required
                    >
                </div>

            </div>

            <div class="form-buttons">

                <button
                    type="submit"
                    class="btn btn-primary"
                    id="updatePasswordButton"
                >
                    <i class="fa-solid fa-key"></i>
                    Update Password
                </button>

                <button
                    type="reset"
                    class="btn btn-secondary"
                >
                    Cancel
                </button>

            </div>

        </form>

    </section>

</main>

<script>

/* =====================================
   LOAD STUDENT PROFILE
===================================== */

async function loadStudentProfile() {

    try {

        const response = await fetch(
            "api.php?entity=me&action=get"
        );

        const result = await response.json();

        if (!response.ok || !result.success || !result.data) {
            throw new Error(
                result.message || "Unable to load student profile."
            );
        }

        const student = result.data;

        const name =
            student.full_name || student.username || "Student";

        const rollNo =
            student.roll_no || student.username || "N/A";

        const className =
            student.class_name ||
            student.class_section ||
            student.class ||
            "Not Available";

        document.getElementById("displayName").textContent = name;

        document.getElementById("displayRoll").textContent = rollNo;

        document.getElementById("displayClass").textContent = className;

        document.getElementById("topbarStudentName").textContent = name;

    } catch (error) {

        console.error("Profile loading error:", error);

        document.getElementById("displayName").textContent =
            "Unable to load profile";

        document.getElementById("displayRoll").textContent = "N/A";

        document.getElementById("displayClass").textContent = "N/A";

        document.getElementById("topbarStudentName").textContent =
            "Student";

        alert(error.message);
    }
}


/* =====================================
   CHANGE STUDENT PASSWORD
===================================== */

document.getElementById("passwordForm").addEventListener(
    "submit",
    async function(event) {

        event.preventDefault();

        const currentPass =
            document.getElementById("currentPassword").value;

        const newPass =
            document.getElementById("newPassword").value;

        if (newPass.length < 10) {

            alert("New password must contain at least 10 characters.");

            return;
        }

        if (currentPass === newPass) {

            alert("New password must be different from current password.");

            return;
        }

        const button =
            document.getElementById("updatePasswordButton");

        button.disabled = true;

        button.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin"></i> Updating...';

        try {

            const response = await fetch("api.php", {

                method: "POST",

                headers: {
                    "Content-Type": "application/json"
                },

                body: JSON.stringify({

                    entity: "profile",

                    action: "password",

                    current_password: currentPass,

                    new_password: newPass

                })

            });

            const result = await response.json();

            if (!response.ok || !result.success) {

                throw new Error(
                    result.message || "Password update failed."
                );
            }

            alert(
                result.message || "Password changed successfully."
            );

            document.getElementById("passwordForm").reset();

        } catch (error) {

            console.error("Password update error:", error);

            alert(error.message);

        } finally {

            button.disabled = false;

            button.innerHTML =
                '<i class="fa-solid fa-key"></i> Update Password';
        }

    }
);


/* =====================================
   INITIALIZE PROFILE
===================================== */

loadStudentProfile();

</script>

</body>
</html>
