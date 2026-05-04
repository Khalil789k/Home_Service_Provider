<?php session_start(); $base_path = "../"; ?>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../includes/db_connect.php';
$customer_id = $_SESSION['user_id'];

$query = "SELECT b.id, s.service_name, u.full_name AS provider_name, b.booking_date, b.booking_status 
          FROM bookings b 
          JOIN services s ON b.service_id = s.id 
          JOIN users u ON b.provider_id = u.id 
          WHERE b.customer_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

$feedback_query = "SELECT f.rating, f.review, f.response, s.service_name, u.full_name AS provider_name 
                   FROM feedback f
                   JOIN bookings b ON f.booking_id = b.id
                   JOIN services s ON b.service_id = s.id
                   JOIN users u ON f.provider_id = u.id
                   WHERE f.customer_id = ?";
$stmt_feedback = $conn->prepare($feedback_query);
$stmt_feedback->bind_param("i", $customer_id);
$stmt_feedback->execute();
$feedback_result = $stmt_feedback->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - Home Care</title>
    <style>
        :root { --primary: #1E2744; --accent: #EFC75E; --danger: #e74c3c; --success: #2ecc71; --bg: #f4f6f9; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); display: flex; min-height: 100vh; margin: 0; }
        .sidebar { width: 260px; background: var(--primary); color: white; padding: 30px 20px; position: fixed; height: 100vh; }
        .sidebar h2 { font-size: 20px; margin-bottom: 40px; color: var(--accent); }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar li { margin-bottom: 15px; }
        .sidebar a { color: rgba(255,255,255,0.8); text-decoration: none; font-weight: 500; display: block; padding: 10px; border-radius: 6px; transition: 0.3s; }
        .sidebar a:hover { background: rgba(255,255,255,0.1); color: var(--accent); }
        .sidebar .logout { color: #ff7675; margin-top: 50px; }
        
        .main { margin-left: 260px; flex: 1; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .header h1 { font-size: 24px; color: var(--primary); }
        
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        h2 { font-size: 18px; margin-bottom: 20px; color: var(--primary); }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; background: #f9f9f9; color: var(--primary); font-size: 14px; }
        td { padding: 15px 12px; border-bottom: 1px solid #eee; font-size: 14px; color: #555; }
        
        .status { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .status-pending { background: #fff4de; color: #ff9f43; }
        .status-completed { background: #dff9ec; color: #2ecc71; }
        
        .btn { padding: 8px 15px; border-radius: 6px; border: none; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; transition: 0.3s; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-success { background: var(--success); color: white; }
        .btn:hover { opacity: 0.9; }
        .disabled { color: #999; font-style: italic; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Home Care</h2>
        <ul>
            <li><a href="customer_dashboard.php">Dashboard</a></li>
            <li><a href="../index.php">Back to Site</a></li>
            <li><a href="../logic/logout.php" class="logout">Logout Account</a></li>
        </ul>
    </div>

    <div class="main">
        <div class="header">
            <h1>Welcome back, <?= htmlspecialchars($_SESSION['full_name']); ?></h1>
        </div>

        <div class="card">
            <h2>Active Bookings</h2>
            <table>
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Provider</th>
                        <th>Scheduled Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['service_name']); ?></td>
                                <td><?= htmlspecialchars($row['provider_name']); ?></td>
                                <td><?= date('M d, Y', strtotime($row['booking_date'])); ?></td>
                                <td><span class="status status-<?= strtolower($row['booking_status']); ?>"><?= ucfirst($row['booking_status']); ?></span></td>
                                <td>
                                    <?php if ($row['booking_status'] == 'pending'): ?>
                                        <form action="../logic/cancel_booking.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="booking_id" value="<?= $row['id']; ?>">
                                            <button type="submit" class="btn btn-danger">Cancel</button>
                                        </form>
                                    <?php elseif ($row['booking_status'] == 'completed'): ?>
                                        <a href="../logic/submit_feedback.php?booking_id=<?= $row['id']; ?>" class="btn btn-success">Rate Service</a>
                                    <?php else: ?>
                                        <span class="disabled">No actions</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5">No bookings found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Recent Feedback</h2>
            <table>
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Rating</th>
                        <th>Review</th>
                        <th>Provider Response</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($feedback_result->num_rows > 0): ?>
                        <?php while ($row = $feedback_result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['service_name']); ?></td>
                                <td><?= $row['rating']; ?> / 5</td>
                                <td><?= htmlspecialchars($row['review']); ?></td>
                                <td>
                                    <?= !empty($row['response']) ? htmlspecialchars($row['response']) : '<span class="disabled">Pending response</span>'; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4">No feedback provided yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>