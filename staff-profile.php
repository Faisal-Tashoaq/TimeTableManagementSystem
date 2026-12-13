
<?php
require_once __DIR__ . '/includes/page_guard.php';
require_role(['staff']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Profile - Timetable Management</title>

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

.form-group input:disabled {
    background: #f1f4f8;
    cursor: not-allowed;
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

.form-message {
    margin-top: 15px;
    font-size: 13px;
    font-weight: 500;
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

<header class="topbar">
    <div class="logo">
        <i class="fa-regular fa-calendar-days"></i>
        Timetable Management
    </div>

    <div class="admin-info">
        <i class="fa-solid fa-circle-user"></i>
        <span id="topbarStaffName">Loading...</span>
    </div>
</header>

<aside class="sidebar">
    <h3>Main Menu</h3>

    <a href="staff-dashboard.php">
        <i class="fa-solid fa-gauge"></i>
        <span>My Timetable</span>
    </a>

    <a href="staff-department-timetable.php">
        <i class="fa-solid fa-building-columns"></i>
        <span>Department Timetable</span>
    </a>

    <h3>Account</h3>

    <a href="staff-profile.php" class="active">
        <i class="fa-solid fa-user-gear"></i>
        <span>Profile / Settings</span>
    </a>

    <a href="auth/logout.php" class="logout">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Logout</span>
    </a>
</aside>

<main class="main">

    <div class="page-heading">
        <h1>Staff Profile & Settings</h1>
        <p>Manage your personal profile and account credentials.</p>
    </div>

    <section class="profile-header">
        <div class="profile-avatar">
            <i class="fa-solid fa-chalkboard-user"></i>
        </div>

        <div class="profile-details">
            <h2 id="displayName">Loading...</h2>
            <p><i class="fa-solid fa-id-badge"></i> Faculty / Instructor</p>
            <p>
                <i class="fa-solid fa-envelope"></i>
                <span id="displayEmail">Loading...</span>
            </p>
        </div>
    </section>

    <section class="panel">
        <h2><i class="fa-solid fa-user-pen"></i> Edit Profile</h2>

        <form id="profileForm">

            <div class="form-grid">

                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" placeholder="Enter your phone number">
                </div>

                <div class="form-group">
                    <label for="department">Department</label>
                    <input type="text" id="department"
                           value="Managed by Admin" disabled>
                </div>

            </div>

            <div class="form-buttons">

                <button type="submit" class="btn btn-primary" id="saveProfileBtn">
                    <i class="fa-solid fa-floppy-disk"></i> Save Changes
                </button>

                <button type="reset" class="btn btn-secondary">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </button>

            </div>

            <div class="form-message" id="profileMessage"></div>

        </form>
    </section>

    <section class="panel">

        <h2><i class="fa-solid fa-lock"></i> Change Password</h2>

        <form id="passwordForm">

            <div class="form-grid">

                <div class="form-group">
                    <label for="currentPassword">Current Password</label>
                    <input type="password" id="currentPassword"
                           placeholder="Enter current password" required>
                </div>

                <div class="form-group">
                    <label for="newPassword">New Password</label>
                    <input type="password" id="newPassword"
                           placeholder="Minimum 10 characters"
                           minlength="10" required>
                </div>

            </div>

            <div class="form-buttons">

                <button type="submit" class="btn btn-primary" id="changePasswordBtn">
                    <i class="fa-solid fa-key"></i> Update Password
                </button>

            </div>

            <div class="form-message" id="passwordMessage"></div>

        </form>

    </section>

</main>

<script>
let originalProfile = null;

// API request helper
async function apiRequest(data = null, url = null) {

    const response = await fetch(
        url || "api.php",
        {
            method: data ? "POST" : "GET",
            headers: {
                "Content-Type": "application/json"
            },
            ...(data ? { body: JSON.stringify(data) } : {})
        }
    );

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(result.message || "Request failed.");
    }

    return result;
}

// Display messages
function showMessage(elementId, message, success = true) {

    const element = document.getElementById(elementId);

    element.textContent = message;
    element.style.color = success ? "#0b9c62" : "#dc3545";
}

// Load logged-in staff profile
async function loadStaffProfile() {

    try {

        const result = await apiRequest(
            null,
            "api.php?entity=me&action=get"
        );

        const user = result.data;

        originalProfile = {
            full_name: user.full_name || "",
            email: user.email || "",
            phone: user.phone || ""
        };

        document.getElementById("fullName").value =
            originalProfile.full_name;

        document.getElementById("email").value =
            originalProfile.email;

        document.getElementById("phone").value =
            originalProfile.phone;

        document.getElementById("displayName").textContent =
            originalProfile.full_name || user.username;

        document.getElementById("displayEmail").textContent =
            originalProfile.email || "No email available";

        document.getElementById("topbarStaffName").textContent =
            originalProfile.full_name || user.username;

    } catch (error) {

        alert("Unable to load profile: " + error.message);

    }
}

// Reset profile form to database values
document.getElementById("profileForm").addEventListener(
    "reset",
    function() {

        if (!originalProfile) return;

        setTimeout(() => {

            document.getElementById("fullName").value =
                originalProfile.full_name;

            document.getElementById("email").value =
                originalProfile.email;

            document.getElementById("phone").value =
                originalProfile.phone;

            showMessage("profileMessage", "");

        }, 0);

    }
);

// Update profile
document.getElementById("profileForm").addEventListener(
    "submit",
    async function(event) {

        event.preventDefault();

        const button = document.getElementById("saveProfileBtn");

        const updatedProfile = {
            full_name: document.getElementById("fullName").value.trim(),
            email: document.getElementById("email").value.trim(),
            phone: document.getElementById("phone").value.trim()
        };

        if (!updatedProfile.full_name || !updatedProfile.email) {
            showMessage(
                "profileMessage",
                "Name and email are required.",
                false
            );
            return;
        }

        button.disabled = true;
        button.textContent = "Saving...";

        try {

            await apiRequest({
                entity: "profile",
                action: "update",
                ...updatedProfile
            });

            await loadStaffProfile();

            showMessage(
                "profileMessage",
                "Profile updated successfully!"
            );

        } catch (error) {

            showMessage(
                "profileMessage",
                error.message,
                false
            );

        } finally {

            button.disabled = false;
            button.innerHTML =
                '<i class="fa-solid fa-floppy-disk"></i> Save Changes';

        }

    }
);

// Change password
document.getElementById("passwordForm").addEventListener(
    "submit",
    async function(event) {

        event.preventDefault();

        const button = document.getElementById("changePasswordBtn");

        const currentPassword =
            document.getElementById("currentPassword").value;

        const newPassword =
            document.getElementById("newPassword").value;

        if (newPassword.length < 10) {

            showMessage(
                "passwordMessage",
                "New password must contain at least 10 characters.",
                false
            );

            return;
        }

        if (currentPassword === newPassword) {

            showMessage(
                "passwordMessage",
                "New password must be different from current password.",
                false
            );

            return;
        }

        button.disabled = true;
        button.textContent = "Updating...";

        try {

            const result = await apiRequest({
                entity: "profile",
                action: "password",
                current_password: currentPassword,
                new_password: newPassword
            });

            showMessage(
                "passwordMessage",
                result.message || "Password updated successfully!"
            );

            document.getElementById("passwordForm").reset();

        } catch (error) {

            showMessage(
                "passwordMessage",
                error.message,
                false
            );

        } finally {

            button.disabled = false;
            button.innerHTML =
                '<i class="fa-solid fa-key"></i> Update Password';

        }

    }
);

// Load profile when page opens
loadStaffProfile();

</script>

</body>
</html>
