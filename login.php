<?php
require_once 'config.php';
$msg = '';

if ($_POST) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $res = $conn->query("SELECT * FROM admins WHERE username='$u' AND password='$p'");
    
    if ($res->num_rows == 1) {
        $row = $res->fetch_assoc();
        $_SESSION['admin'] = $row;
        header('Location: dashboard.php'); 
        exit;
    } else {
        $msg = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      background: linear-gradient(to right, #ebc5c5, #a3b8fd);
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
      color: #333;
      padding: 20px;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .admin-wrapper {
      position: relative;
      width: 100%;
      max-width: 420px;
      height: auto;
      background: rgba(255, 255, 255, 0.02);
      border: 2px solid rgba(255, 255, 255, 0.5);
      border-radius: 20px;
      backdrop-filter: blur(20px);
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
      opacity: 0;
      transform: scale(0.9);
      animation: fadeIn 0.5s forwards;
      padding: 30px;
    }

    @keyframes fadeIn {
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    .admin-form-box {
      width: 100%;
      padding: 20px;
    }

    .admin-icon {
      text-align: center;
      margin-bottom: 20px;
    }

    .admin-icon i {
      font-size: 60px;
      color: #f8cd0bff;
      background: #162938;
      padding: 20px;
      border-radius: 50%;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .admin-form-box h2 {
      font-size: 28px;
      color: #162938;
      text-align: center;
      margin-bottom: 25px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .admin-input-box {
      position: relative;
      width: 100%;
      height: 50px;
      border-bottom: 2px solid #162938;
      margin: 30px 0;
    }

    .admin-input-box label {
      position: absolute;
      top: 50%;
      left: 5px;
      transform: translateY(-50%);
      font-size: 1em;
      color: #162938;
      font-weight: 500;
      pointer-events: none;
      transition: .5s;
    }

    .admin-input-box input:focus ~ label,
    .admin-input-box input:valid ~ label {
      top: -5px;
    }
      
    .admin-input-box input {
      width: 100%;
      height: 100%;
      background: transparent;
      border: none;
      outline: none;
      font-size: 1em;
      color: #162938;
      font-weight: 600;
      padding: 0 35px 0 5px;
    }

    .admin-input-box .icon {
      position: absolute;
      right: 8px;
      font-size: 1.2em;
      color: #162938;
      line-height: 57px;
    }

    .admin-btn {
      width: 100%;
      height: 45px;
      background: linear-gradient(135deg, #162938, #2c3e99);
      border: none;
      outline: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 1.1em;
      color: #fff;
      font-weight: 600;
      transition: all 0.3s ease;
      margin-top: 20px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .admin-btn:hover {
      background: linear-gradient(135deg, #2c3e99, #162938);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    .admin-btn:active {
      transform: translateY(0);
    }

    .admin-msg {
      text-align: center; 
      font-size: 14px; 
      padding: 12px;
      margin: 15px 0;
      border-radius: 8px;
      animation: slideIn 0.5s forwards;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .admin-error { 
      color: #721c24; 
      background-color: #f8d7da;
      border: 1px solid #f5c6cb;
    }

    .security-notice {
      font-size: 12px;
      color: #666;
      text-align: center;
      margin-top: 20px;
      padding: 10px;
      background: #f9f9f9;
      border-radius: 8px;
    }

    @media (max-width: 480px) {
      .admin-wrapper {
        padding: 20px;
      }
      
      .admin-form-box {
        padding: 15px;
      }
      
      .admin-form-box h2 {
        font-size: 24px;
      }
      
      .admin-icon i {
        font-size: 50px;
        padding: 15px;
      }
    }
  </style>
</head>
<body>
<div class="admin-wrapper">
  <div class="admin-form-box">
    <div class="admin-icon">
      <i class='bx bxs-shield'></i>
    </div>
    <h2>Admin Login</h2>
    <form method="post" autocomplete="off" id="adminLoginForm">
      <div class="admin-input-box">
        <input type="text" name="username" required>
        <label>Username</label>
        <i class='bx bxs-user-circle icon'></i>
      </div>
      
      <div class="admin-input-box">
        <input type="password" name="password" id="adminPassword" required>
        <label>Password</label>
        <i class='bx bx-hide show-hide icon' id="toggleAdminPassword"></i>
      </div>
      
      <button type="submit" name="login" class="admin-btn">
        <i class='bx bx-log-in'></i> Login
      </button>
    </form>
    
    <?php if($msg): ?>
      <p class="admin-msg admin-error"><?= $msg ?></p>
    <?php endif; ?>
    
    <div class="security-notice">
      <i class='bx bx-info-circle'></i> Restricted access. All login attempts are logged.
    </div>
  </div>
</div>

<script>
// Toggle password visibility
document.getElementById('toggleAdminPassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('adminPassword');
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    
    // Toggle eye icon
    this.classList.toggle('bx-hide');
    this.classList.toggle('bx-show');
});

// Animate inputs on page load
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.admin-input-box');
    inputs.forEach((input, index) => {
        setTimeout(() => {
            input.style.opacity = '1';
            input.style.transform = 'translateY(0)';
        }, 100 * index);
    });
});
</script>
</body>
</html>