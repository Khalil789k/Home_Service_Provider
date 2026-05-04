<?php session_start(); $base_path = "../"; ?>
<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'service_provider') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../includes/db_connect.php';
$provider_id = $_SESSION['user_id'];

$profile_query = "SELECT profile_picture FROM users WHERE id = ?";
$profile_stmt = $conn->prepare($profile_query);
$profile_stmt->bind_param("i", $provider_id);
$profile_stmt->execute();
$profile_result = $profile_stmt->get_result()->fetch_assoc();
$profile_picture = $profile_result['profile_picture'] ?? "../assets/images/user.png";

$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM bookings WHERE provider_id = ? AND booking_status = 'completed') AS completed,
        (SELECT COUNT(*) FROM bookings WHERE provider_id = ? AND booking_status = 'pending') AS pending,
        (SELECT COUNT(*) FROM bookings WHERE provider_id = ?) AS total,
        (SELECT COUNT(*) FROM feedback WHERE provider_id = ?) AS feedback_count
";
$stats_stmt = $conn->prepare($stats_query);
$stats_stmt->bind_param("iiii", $provider_id, $provider_id, $provider_id, $provider_id);
$stats_stmt->execute();
$stats_result = $stats_stmt->get_result()->fetch_assoc();

$bookings_query = "
    SELECT b.id, s.service_name, u.full_name AS customer_name, b.booking_date, b.booking_status 
    FROM bookings b 
    JOIN services s ON b.service_id = s.id 
    JOIN users u ON b.customer_id = u.id 
    WHERE b.provider_id = ? 
    ORDER BY b.booking_date DESC
";
$bookings_stmt = $conn->prepare($bookings_query);
$bookings_stmt->bind_param("i", $provider_id);
$bookings_stmt->execute();
$bookings_result = $bookings_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Dashboard - Home Care</title>
    <style>
        :root { --primary: #1E2744; --accent: #EFC75E; --success: #2ecc71; --danger: #e74c3c; --info: #3498db; --bg: #f4f6f9; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; display: flex; }
        .sidebar { width: 260px; background: var(--primary); color: white; min-height: 100vh; padding: 30px 20px; position: fixed; }
        .sidebar h2 { font-size: 20px; color: var(--accent); margin-bottom: 40px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar a { color: rgba(255,255,255,0.8); text-decoration: none; display: block; padding: 12px; border-radius: 6px; margin-bottom: 10px; transition: 0.3s; }
        .sidebar a:hover { background: rgba(255,255,255,0.1); color: var(--accent); }
        .main { margin-left: 260px; flex: 1; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header h1 { font-size: 22px; color: var(--primary); margin: 0; }
        .profile-small { display: flex; align-items: center; gap: 12px; }
        .profile-small img { width: 40px; height: 40px; border-radius: 50%; border: 2px solid var(--accent); }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; }
        .stat-card h3 { font-size: 13px; color: #777; margin-bottom: 8px; text-transform: uppercase; }
        .stat-card p { font-size: 28px; font-weight: bold; color: var(--primary); margin: 0; }
        .table-container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; border-bottom: 2px solid #f0f0f0; color: var(--primary); font-size: 14px; }
        td { padding: 15px 12px; border-bottom: 1px solid #f0f0f0; font-size: 14px; color: #555; }
        .btn { padding: 8px 14px; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; font-size: 12px; transition: 0.3s; }
        .btn-success { background: var(--success); color: white; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-info { background: var(--info); color: white; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Provider Panel</h2>
        <ul>
            <li><a href="provider_dashboard.php">Dashboard</a></li>
            <li><a href="../logic/provider_profile.php">My Profile</a></li>
            <li><a href="../logic/provider_feedback.php">Client Feedback</a></li>
            <li><a href="../index.php">View Site</a></li>
            <li><a href="../logic/logout.php" style="color: #ff7675; margin-top: 50px;">Logout</a></li>
        </ul>
    </div>

    <div class="main">
        <div class="header">
            <h1>Welcome, <?= htmlspecialchars($_SESSION['full_name']); ?></h1>
            <div class="profile-small">
                <span><?= htmlspecialchars($_SESSION['full_name']); ?></span>
                <img src="<?= htmlspecialchars($profile_picture); ?>" alt="Profile">
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Bookings</h3>
                <p><?= $stats_result['total']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Pending</h3>
                <p><?= $stats_result['pending']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Completed</h3>
                <p><?= $stats_result['completed']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Feedback</h3>
                <p><?= $stats_result['feedback_count']; ?></p>
            </div>
        </div>

        <div class="table-container">
            <h2>Recent Service Requests</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Service</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($bookings_result->num_rows > 0): ?>
                        <?php while ($row = $bookings_result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= $row['id']; ?></td>
                                <td><?= htmlspecialchars($row['service_name']); ?></td>
                                <td><?= htmlspecialchars($row['customer_name']); ?></td>
                                <td><?= date('M d, Y', strtotime($row['booking_date'])); ?></td>
                                <td><?= ucfirst($row['booking_status']); ?></td>
                                <td>
                                    <?php if ($row['booking_status'] == 'pending'): ?>
                                        <form action="../logic/update_booking.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="booking_id" value="<?= $row['id']; ?>">
                                            <button type="submit" name="action" value="approved" class="btn btn-success">Accept</button>
                                            <button type="submit" name="action" value="rejected" class="btn btn-danger">Reject</button>
                                        </form>
                                    <?php elseif ($row['booking_status'] == 'approved'): ?>
                                        <form action="../logic/complete_booking.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="booking_id" value="<?= $row['id']; ?>">
                                            <button type="submit" name="action" value="completed" class="btn btn-info">Mark Completed</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #999; font-style: italic;">No actions</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">No service requests found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>