<?php
session_start();
require_once '../includes/db_connect.php';
echo "<script src=\"https://cdn.jsdelivr.net/npm/sweetalert2@11\"></script>";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $contact_number = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $user_type = $_POST['user_type'];
    $service_id = isset($_POST['service_id']) ? $_POST['service_id'] : NULL;
    $expertise_proof = NULL;
    $approval_status = ($user_type === 'service_provider') ? 'pending' : 'approved';
    if ($password !== $confirm_password) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Mismatch!',
                    text: 'Passwords do not match.',
                    icon: 'error'
                }).then(() => window.history.back());
            });
        </script>";
        exit();
    }
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    if ($user_type == 'service_provider' && isset($_FILES['expertise_proof'])) {
        $target_dir = "../assets/uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_name = time() . '_' . basename($_FILES["expertise_proof"]["name"]);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES["expertise_proof"]["tmp_name"], $target_file)) {
            $expertise_proof = $file_name;
        }
    }
    $stmt = $conn->prepare("INSERT INTO users (full_name, contact_number, email, password, user_type, service_id, expertise_proof, approval_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssiss", $full_name, $contact_number, $email, $hashed_password, $user_type, $service_id, $expertise_proof, $approval_status);
    if ($stmt->execute()) {
        $msg = ($user_type === 'customer') ? "Welcome, $full_name! You can now log in." : "Your account is pending admin approval.";
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Success!',
                    text: '$msg',
                    icon: 'success'
                }).then(() => {
                    window.location.href = '../auth/login.php';
                });
            });
        </script>";
    } else {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'Registration failed. Email might already exist.',
                    icon: 'error'
                });
            });
        </script>";
    }
    $stmt->close();
    $conn->close();
}
?>
