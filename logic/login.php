<?php
session_start();
require_once '../includes/db_connect.php';
echo "<script src=\"https://cdn.jsdelivr.net/npm/sweetalert2@11\"></script>";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    if ($email === 'admin@gmail.com' && $password === 'admin') {
        $_SESSION['user_type'] = 'admin';
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Welcome Admin!',
                    text: 'Accessing administrative dashboard.',
                    icon: 'success'
                }).then(() => {
                    window.location.href = '../dashboard/admin_dashboard.php';
                });
            });
        </script>";
        exit();
    }
    $stmt = $conn->prepare("SELECT id, full_name, password, user_type, approval_status FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $full_name, $hashed_password, $user_type, $approval_status);
    if ($stmt->fetch() && password_verify($password, $hashed_password)) {
        if ($user_type === 'service_provider' && $approval_status !== 'approved') {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Account Pending',
                        text: 'Your provider account is currently under review by our team.',
                        icon: 'info'
                    }).then(() => {
                        window.location.href = '../auth/login.php';
                    });
                });
            </script>";
            exit();
        }
        $_SESSION['user_id'] = $id;
        $_SESSION['full_name'] = $full_name;
        $_SESSION['user_type'] = $user_type;
        $redirect = ($user_type === 'customer') ? '../index.php' : '../dashboard/provider_dashboard.php';
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Login Successful',
                    text: 'Welcome back, $full_name!',
                    icon: 'success'
                }).then(() => {
                    window.location.href = '$redirect';
                });
            });
        </script>";
    } else {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Authentication Failed',
                    text: 'Invalid email address or password.',
                    icon: 'error'
                }).then(() => {
                    window.location.href = '../auth/login.php';
                });
            });
        </script>";
    }
    $stmt->close();
    $conn->close();
}
?>
