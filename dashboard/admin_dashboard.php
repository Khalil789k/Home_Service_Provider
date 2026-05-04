<?php session_start(); $base_path = "../"; ?>
<?php
session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../includes/db_connect.php';

$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM users WHERE user_type = 'customer') AS total_customers,
        (SELECT COUNT(*) FROM users WHERE user_type = 'service_provider') AS total_providers,
        (SELECT COUNT(*) FROM bookings) AS total_bookings
";
$stats_result = $conn->query($stats_query)->fetch_assoc();

$providers_query = "SELECT id, full_name, email FROM users WHERE user_type = 'service_provider' AND approval_status = 'pending'";
$providers_result = $conn->query($providers_query);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['approve'])) {
    $id = intval($_POST['user_id']);
    $status = $_POST['approve'];

    if (in_array($status, ['approved', 'rejected'])) {
        $stmt = $conn->prepare("UPDATE users SET approval_status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        header("Location: admin_dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Home Care</title>
    <style>
        :root { --primary: #1E2744; --accent: #EFC75E; --success: #2ecc71; --danger: #e74c3c; --bg: #f4f6f9; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; display: flex; }
        .sidebar { width: 260px; background: var(--primary); color: white; min-height: 100vh; padding: 30px 20px; position: fixed; }
        .sidebar h2 { font-size: 20px; color: var(--accent); margin-bottom: 40px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar a { color: rgba(255,255,255,0.8); text-decoration: none; display: block; padding: 12px; border-radius: 6px; margin-bottom: 10px; transition: 0.3s; }
        .sidebar a:hover { background: rgba(255,255,255,0.1); color: var(--accent); }
        .main { margin-left: 260px; flex: 1; padding: 40px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; }
        .stat-card h3 { font-size: 14px; color: #777; margin-bottom: 10px; text-transform: uppercase; }
        .stat-card p { font-size: 32px; font-weight: bold; color: var(--primary); }
        .table-container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; border-bottom: 2px solid #f0f0f0; color: var(--primary); }
        td { padding: 15px 12px; border-bottom: 1px solid #f0f0f0; }
        .btn { padding: 8px 16px; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; font-size: 13px; transition: 0.3s; }
        .btn-approve { background: var(--success); color: white; }
        .btn-reject { background: var(--danger); color: white; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="admin_dashboard.php">Dashboard Overview</a></li>
            <li><a href="../logic/generate_reports.php">System Reports</a></li>
            <li><a href="../index.php">View Site</a></li>
            <li><a href="../logic/logout.php" style="color: #ff7675; margin-top: 50px;">Logout</a></li>
        </ul>
    </div>

    <div class="main">
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Customers</h3>
                <p><?= $stats_result['total_customers']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Service Providers</h3>
                <p><?= $stats_result['total_providers']; ?></p>
            </div>
            <div class="stat-card">
                <h3>All Bookings</h3>
                <p><?= $stats_result['total_bookings']; ?></p>
            </div>
        </div>

        <div class="table-container">
            <h2>Pending Provider Verifications</h2>
            <?php if ($providers_result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Provider Name</th>
                            <th>Email Address</th>
                            <th>Verification Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $providers_result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['full_name']); ?></td>
                                <td><?= htmlspecialchars($row['email']); ?></td>
                                <td><span style="color: #f39c12; font-weight: 600;">Pending Approval</span></td>
                                <td>
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="user_id" value="<?= $row['id']; ?>">
                                        <button type="submit" name="approve" value="approved" class="btn btn-approve">Approve</button>
                                        <button type="submit" name="approve" value="rejected" class="btn btn-reject">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: #777; margin-top: 20px;">No pending provider approvals at this time.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>