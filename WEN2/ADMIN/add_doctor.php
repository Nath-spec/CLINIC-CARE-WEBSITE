<?php
session_start();
include '../db_connect.php';

$message = '';
$message_type = ''; 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $specialty = trim($_POST['specialty'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = 'doctor';
    if (empty($fullname) || empty($username) || empty($email) || empty($specialty) || empty($password)) {
        $message = 'Error: Please fill in all required fields.';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Error: Invalid email format.';
        $message_type = 'error';
    } 
    elseif (
        strlen($password) < 8 || 
        !preg_match('/[A-Z]/', $password) || 
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) || 
        !preg_match('/[^A-Za-z0-9]/', $password)
    ) {
        $message = 'Error: Password does not meet all requirements (min 8, 1 upper, 1 lower, 1 num, 1 special).';
        $message_type = 'error';
    }     
    else {
        try {
            $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $check_stmt->bind_param("ss", $username, $email);
            $check_stmt->execute();
            $check_stmt->store_result();

            if ($check_stmt->num_rows > 0) {
                $message = 'Error: Username or Email already exists.';
                $message_type = 'error';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $insert_stmt = $conn->prepare("INSERT INTO users (fullname, username, email, specialty, password, role) VALUES (?, ?, ?, ?, ?, ?)");
                $insert_stmt->bind_param("ssssss", $fullname, $username, $email, $specialty, $hashed_password, $role);

                if ($insert_stmt->execute()) {
                    $message = "Success! Doctor {$fullname} ({$specialty}) account has been created.";
                    $message_type = 'success';
                } else {
                    $message = 'Error: Could not create account. Please try again.';
                    $message_type = 'error';
                }
                $insert_stmt->close();
            }
            $check_stmt->close();

        } catch (Exception $e) {
            $message = 'Database Error: '. $e->getMessage();
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Create Doctor Account</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<style>
:root {
    --primary: #1f4e79;
    --secondary: #2a6fb0;
    --accent: #00b4d8; 
    --background: #f5f8ff; 
    --card-bg: white;
    --text-color: #333;
    --muted: #6b7280;
    --border: #e5e7eb;
    --shadow-md: 0 10px 25px rgba(0,0,0,0.1);
    --green-bg: #dcfce7;
    --green-text: #15803d;
    --red-bg: #fee2e2;
    --red-text: #b91c1c; 
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: var(--background);
    color: var(--text-color);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}
.form-container {
    background: var(--card-bg);
    padding: 40px;
    border-radius: 15px;
    width: 100%;
    max-width: 480px; 
    box-shadow: var(--shadow-md);
    text-align: center;
}

h2 {
    color: var(--primary);
    margin-bottom: 30px; 
    font-weight: 700;
    font-size: 26px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.form-group {
    text-align: left;
    margin-bottom: 20px;
    position: relative;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: var(--primary);
    font-size: 1rem;
}

.form-group input[type="text"],
.form-group input[type="email"],
.form-group input[type="password"] {
    width: 100%;
    padding: 14px;
    border: 1px solid var(--border);
    border-radius: 10px; 
    font-size: 1rem;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-group input:focus {
    border-color: var(--secondary);
    box-shadow: 0 0 0 3px rgba(42, 111, 176, 0.2);
    outline: none;
}
.btn {
    width: 100%;
    padding: 14px;
    font-size: 1.05rem;
    font-weight: 700;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    margin-top: 15px; 
    transition: background-color 0.3s, transform 0.1s;
    display: inline-block;
    text-align: center;
    text-decoration: none;
}

.btn.primary {
    background: var(--primary);
    color: white;
}

.btn.primary:hover {
    background: var(--secondary);
    transform: translateY(-1px);
}
.btn.primary:active {
    transform: translateY(0);
}

.btn.secondary {
    background: var(--background);
    color: var(--text-color);
    border: 1px solid var(--border);
}

.btn.secondary:hover {
    background: #e9efff;
}
.alert-message {
    margin-top: 20px;
    margin-bottom: 0; 
    padding: 15px;
    border-radius: 8px;
    font-weight: 600;
    text-align: left;
    display: flex; 
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: var(--green-bg); 
    color: var(--green-text); 
    border: 1px solid #4ade80;
}

.alert-error {
    background: var(--red-bg);
    color: var(--red-text); 
    border: 1px solid #f87171;
}
.password-wrapper {
    position: relative;
    width: 100%;
}
.password-wrapper input {
    padding-right: 45px !important;
}
.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #9ca3af;
    z-index: 2;
}
.form-error-message {
    font-size: 0.9rem;
    color: var(--red-text);
    font-weight: 600;
    margin-bottom: 15px;
    display: block;
    min-height: 1.2em; 
    text-align: left;
}
#password-validation {
    display: none; 
    text-align: left;
    margin-top: 10px; 
    margin-bottom: 15px;
    padding: 10px;
    background-color: var(--background);
    border-radius: 5px;
    border: 1px solid var(--border);
}
#password-validation ul {
    list-style: none;
    padding-left: 0;
    margin: 0;
}
#password-validation li {
    font-size: 0.8rem;
    font-weight: 500;
    padding: 3px 0 3px 25px;
    position: relative;
    transition: color 0.3s;
}
#password-validation li { color: var(--red-text); }
#password-validation li::before {
    content: "✖"; 
    position: absolute;
    left: 5px;
    top: 3px;
    font-weight: 700;
}
#password-validation li.valid { color: var(--green-text); }
#password-validation li.valid::before {
    content: "✔"; 
    color: var(--green-text); 
}
</style>
</head>
<body>

<div class="form-container">
    <h2><i class="fa-solid fa-user-doctor" style="color:var(--accent)"></i> Create Doctor Account</h2>
    
    <form id="addDoctorForm" method="POST" action="add_doctor.php">
        
        <div class="form-group">
            <label for="docFullname">Full Name</label>
            <input type="text" name="fullname" id="docFullname" placeholder="Dr. John Smith" required>
        </div>

        <div class="form-group">
            <label for="docUsername">Username (Login)</label>
            <input type="text" name="username" id="docUsername" placeholder="john.smith" required>
        </div>

        <div class="form-group">
            <label for="docEmail">Email Address</label>
            <input type="email" name="email" id="docEmail" placeholder="john.smith@clinic.com" required>
        </div>

        <div class="form-group">
            <label for="docSpecialty">Specialty</label>
            <input type="text" name="specialty" id="docSpecialty" placeholder="Cardiology / Pediatrics" required>
        </div>

        <div class="form-group">
            <label for="docPassword">Initial Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="docPassword" placeholder="Enter password" required>
                <i class="fa-solid fa-eye toggle-password"></i>
            </div>
        </div>

        <div id="password-validation">
            <ul>
              <li id="pass-length">At least 8 characters</li>
              <li id="pass-capital">At least 1 uppercase letter (A-Z)</li>
              <li id="pass-small">At least 1 lowercase letter (a-z)</li>
              <li id="pass-number">At least 1 number (0-9)</li>
              <li id="pass-special">At least 1 special character (!@#...)</li>
            </ul>
        </div>
        
        <div class="form-error-message" id="password-error"></div>
        
        <?php if (!empty($message)): ?>
            <div class="alert-message <?php echo ($message_type === 'success') ? 'alert-success' : 'alert-error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <button type="submit" class="btn primary">
            <i class="fa-solid fa-plus-circle" style="margin-right:8px;"></i> Create Doctor
        </button>
        
    </form>
    
    <a href="admin.php" class="btn secondary" style="margin-top: 10px;">
        Cancel
    </a>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const toggleIcons = document.querySelectorAll('.toggle-password');
    
    toggleIcons.forEach(icon => {
        icon.addEventListener('click', function() {
            const inputField = this.previousElementSibling;

            if (inputField.type === 'password') {
                inputField.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else {
                inputField.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });
    });
    const passwordForm = document.getElementById('addDoctorForm');
    const newPassInput = document.getElementById('docPassword');
    const validationBox = document.getElementById('password-validation');
    const errorDiv = document.getElementById('password-error');
    const reqs = {
        length: document.getElementById('pass-length'),
        capital: document.getElementById('pass-capital'),
        small: document.getElementById('pass-small'),
        number: document.getElementById('pass-number'),
        special: document.getElementById('pass-special')
    };
    function validatePassword() {
        const pass = newPassInput.value;
        let allValid = true;
        if (pass.length >= 8) { reqs.length.classList.add('valid'); } 
        else { reqs.length.classList.remove('valid'); allValid = false; }
        if (/[a-z]/.test(pass)) { reqs.small.classList.add('valid'); }
        else { reqs.small.classList.remove('valid'); allValid = false; }
        if (/[A-Z]/.test(pass)) { reqs.capital.classList.add('valid'); }
        else { reqs.capital.classList.remove('valid'); allValid = false; }
        if (/\d/.test(pass)) { reqs.number.classList.add('valid'); }
        else { reqs.number.classList.remove('valid'); allValid = false; }
        if (/[^A-Za-z0-9]/.test(pass)) { reqs.special.classList.add('valid'); }
        else { reqs.special.classList.remove('valid'); allValid = false; }
        
        return allValid;
    }

    if (newPassInput) {
        newPassInput.addEventListener('focus', function() {
            validationBox.style.display = 'block';
        });
        newPassInput.addEventListener('input', validatePassword);
    }
    
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            
            errorDiv.textContent = '';
            const isStrong = validatePassword();
            
            if (!isStrong) {
                e.preventDefault();
                errorDiv.textContent = 'Error: Password does not meet all requirements.';
            }
        });
    }
});
</script>

</body>
</html>