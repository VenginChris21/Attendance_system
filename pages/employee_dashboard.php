<?php
session_start();
require_once __DIR__ . '/../classes/Users.php'; 

if (!isset($_SESSION['user_id'])) {
    $_SESSION['msg'] = "Please log in to access the dashboard.";
    header("Location: /new/index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$employee_id = $_SESSION['employee_id'];
$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);


$form_data = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_data']);


$users = new Users();


$employee_details = $users->getEmployee($employee_id);
$user_details = $users->getUser($user_id);


$latest_attendance = $users->getLatestAttendance($employee_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employee Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top" id="dashboardNavbar">
    <div class="container-fluid">
        <a class="navbar-brand text-white" href="/new/pages/dashboard.php">
            <i class="fas fa-chart-line me-2"></i> Dashboard
        </a>

        <span class="navbar-text ms-auto me-3 d-none d-sm-inline">
            Logged in as 
            <strong>
                <?php echo htmlspecialchars($employee_details['first_name'] . ' ' . $employee_details['last_name']); ?>
            </strong>
        </span>

        <a href="/new/handlers/logout.php" class="btn btn-danger btn-sm">
            <i class="fas fa-sign-out-alt me-1"></i> Logout
        </a>
    </div>
</nav>

<div class="dashboard-container">
    <div class="main-card">
        <h1>Welcome Back!</h1>

        <?php if ($msg): ?>
            <div class="message mb-4"><?php echo $msg; ?></div>
        <?php endif; ?>

        <div id="clock" class="fs-1 mb-4"></div>

        <div class="mb-4 button-group">
            <a href="/new/handlers/time_in.php" class="btn btn-success me-2">
                <i class="far fa-clock me-1"></i> TIME IN
            </a>
            <a href="/new/handlers/time_out.php" class="btn btn-danger">
                <i class="far fa-hand-paper me-1"></i> TIME OUT
            </a>
        </div>

        <h2>Your Profile</h2>
        <table class="table text-white">
            <tr><th>Name</th><td><?php echo $employee_details['first_name'] . ' ' . $employee_details['last_name']; ?></td></tr>
            <tr><th>Department</th><td><?php echo $employee_details['department_name']; ?></td></tr>
            <tr><th>Contact</th><td><?php echo $employee_details['contact_number']; ?></td></tr>
            <tr><th>Email</th><td><?php echo $employee_details['email']; ?></td></tr>
            <tr><th>Date Hired</th><td><?php echo $employee_details['date_hired']; ?></td></tr>
        </table>

        <a href="/new/pages/employee_dashboard.php?edit=1" class="btn btn-warning mt-3">
            <i class="fas fa-user-edit me-1"></i> Edit Profile
        </a>

        <?php if (isset($_GET['edit'])): ?>
        <h2 class="mt-4">Edit Profile</h2>
        <form method="POST" action="/new/handlers/update_profile.php" class="text-white">
            <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">

            <div class="mb-3">
                <label>Contact Number</label>
                <input type="text" name="contact_number" class="form-control" 
                       value="<?php echo htmlspecialchars($form_data['contact_number'] ?? $employee_details['contact_number']); ?>" required>
            </div>

            <div class="mb-3">
                <label>Email (Gmail only)</label>
                <input type="email" name="email" pattern="^[a-zA-Z0-9._%+-]+@gmail\.com$" class="form-control" 
                       value="<?php echo htmlspecialchars($form_data['email'] ?? $employee_details['email']); ?>" required>
            </div>

            <div class="mb-3">
                <label>New Password (leave blank to keep current)</label>
                <input type="password" name="password" class="form-control" placeholder="New Password">
            </div>

            <button class="btn btn-success w-100 mt-4">Save Changes</button>
        </form>
        <?php endif; ?>

        <h2 class="mt-5">Latest Attendance</h2>
        <?php if ($latest_attendance): ?>
        <table class="table text-white">
            <tr><th>Date</th><th>Check In</th><th>Check Out</th><th>Status</th><th>Remarks</th></tr>
            <tr class="latest-row">
                <td><?php echo $latest_attendance['date']; ?></td>
                <td><?php echo $latest_attendance['check_in']; ?></td>
                <td><?php echo $latest_attendance['check_out'] ?: '---'; ?></td>
                <td><?php echo $latest_attendance['status']; ?></td>
                <td><?php echo $latest_attendance['remarks']; ?></td>
            </tr>
        </table>
        <?php else: ?>
        <p>No attendance records found yet.</p>
        <?php endif; ?>
    </div>
</div>

<script>
function updateClock() {
    const now = new Date();
    document.getElementById("clock").textContent =
        now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
}
setInterval(updateClock, 1000);
updateClock();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
