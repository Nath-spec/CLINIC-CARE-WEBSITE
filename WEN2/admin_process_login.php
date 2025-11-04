<?php
session_start();
include 'db_connect.php';
if (!isset($conn) || $conn->connect_error) {

    $error_msg = "Database connection failed. Please check 'db_connect.php'.";
    if (isset($conn)) {
        $error_msg .= " Error: " . $conn->connect_error;
    }
    error_log($error_msg);
    header("Location: admin_login.php?error=" . urlencode("A critical server error occurred."));
    exit;
}
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
        if ($_SESSION['role'] === 'admin') {
            header("Location: ADMIN/admin.php");
            exit;
        } elseif ($_SESSION['role'] === 'doctor') {
            header("Location: DOCTOR/doctor.php");
            exit;
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        header("Location: admin_login.php?error=" . urlencode("Username and password are required."));
        exit;
    }

    try {
        $sql = "SELECT id, fullname, password, role, profile_pic 
                FROM users 
                WHERE (username = ? OR email = ?) 
                AND (role = 'admin' OR role = 'doctor')";
        
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            throw new Exception("Database prepare() failed: " . $conn->error);
        }

        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                session_regenerate_id(true); 
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: ADMIN/admin.php");
                } elseif ($user['role'] === 'doctor') {
                    header("Location: DOCTOR/doctor.php");
                } else {
                    header("Location: admin_login.php?error=" . urlencode("Invalid user role for this login."));
                }
                exit;

            } else {
                header("Location: admin_login.php?error=" . urlencode("Invalid username or password."));
                exit;
            }
        } else {
            header("Location: admin_login.php?error=" . urlencode("Invalid username or password."));
            exit;
        }
        $stmt->close();

    } catch (Exception $e) {
        error_log("Admin/Doctor Login Error: " . $e->getMessage());
        header("Location: admin_login.php?error=" . urlencode("An error occurred. Please try again."));
        exit;
    } finally {
        if (isset($conn)) {
            $conn->close();
        }
    }

} else {
    header("Location: admin_login.php");
    exit;
}
?>