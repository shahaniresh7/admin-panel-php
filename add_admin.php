<?php
require_once 'config.php';
if ($_SESSION['admin']['username'] != 'MainAdmin') { 
    die('No Access'); 
}

$districts = [
    'Colombo','Gampaha','Kalutara','Kandy','Matale','Nuwara Eliya','Galle','Matara','Hambantota','Jaffna',
    'Kilinochchi','Mannar','Vavuniya','Mullaitivu','Batticaloa','Ampara','Trincomalee','Kurunegala',
    'Puttalam','Anuradhapura','Polonnaruwa','Badulla','Monaragala','Ratnapura','Kegalle'
];

if ($_POST) {
    $u = $_POST['username'];
    $p = $_POST['password'];
    $a = $_POST['area'];

    $conn->query("INSERT INTO admins(username,password,area) VALUES('$u','$p','$a')");
    header('Location: manage_admins.php'); 
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Add New Admin</title>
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
        margin: 0;
        padding: 0;
        background: linear-gradient(to right, #ebc5c5, #a3b8fd);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
        color: #333;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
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
        max-width: 400px; /* Reduced from 480px */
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
        padding: 25px; /* Reduced from 30px */
    }

    @keyframes fadeIn {
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .admin-form-box {
        width: 100%;
        padding: 15px; /* Reduced from 20px */
    }

    .admin-icon {
        text-align: center;
        margin-bottom: 15px; /* Reduced from 20px */
    }

    .admin-icon i {
        font-size: 50px; /* Reduced from 60px */
        color: #f8cd0bff;
        background: #162938;
        padding: 15px; /* Reduced from 20px */
        border-radius: 50%;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .admin-form-box h2 {
        font-size: 24px; /* Reduced from 28px */
        color: #162938;
        text-align: center;
        margin-bottom: 20px; /* Reduced from 25px */
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .admin-input-box {
        position: relative;
        width: 100%;
        height: 45px; /* Reduced from 50px */
        border-bottom: 2px solid #162938;
        margin: 20px 0; /* Reduced from 30px */
    }

    .admin-input-box label {
        position: absolute;
        top: -18px; /* Adjusted */
        left: 5px;
        font-size: 0.8em; /* Reduced from 0.9em */
        color: #162938;
        font-weight: 500;
        pointer-events: none;
        transition: .5s;
    }

    .admin-input-box input, .admin-input-box select {
        width: 100%;
        height: 100%;
        background: transparent;
        border: none;
        outline: none;
        font-size: 0.9em; /* Reduced from 1em */
        color: #162938;
        font-weight: 600;
        padding: 0 30px 0 5px; /* Reduced padding */
    }

    .admin-input-box .icon {
        position: absolute;
        right: 8px;
        font-size: 1.1em; /* Reduced from 1.2em */
        color: #162938;
        line-height: 45px; /* Adjusted */
    }

    .admin-select-box {
        position: relative;
        width: 100%;
        margin: 20px 0; /* Reduced from 30px */
    }

    .admin-select-box label {
        display: block;
        margin-bottom: 6px; /* Reduced from 8px */
        font-size: 0.8em; /* Reduced from 0.9em */
        color: #162938;
        font-weight: 500;
    }

    .admin-select-box select {
        width: 100%;
        height: 45px; /* Reduced from 50px */
        background: transparent;
        border: 2px solid #162938;
        outline: none;
        font-size: 0.9em; /* Reduced from 1em */
        color: #162938;
        font-weight: 600;
        padding: 0 12px; /* Reduced padding */
        border-radius: 8px;
        cursor: pointer;
        appearance: none;
    }

    .admin-select-box::after {
        content: '\f0a9';
        font-family: 'boxicons' !important;
        position: absolute;
        right: 12px; /* Adjusted */
        top: 55%;
        transform: translateY(-50%);
        color: #162938;
        font-size: 1.1em; /* Reduced from 1.2em */
        pointer-events: none;
    }

    .admin-btn {
        width: 100%;
        height: 40px; /* Reduced from 45px */
        background: linear-gradient(135deg, #162938, #2c3e99);
        border: none;
        outline: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1em; /* Reduced from 1.1em */
        color: #fff;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-top: 15px; /* Reduced from 20px */
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .admin-btn:hover {
        background: linear-gradient(135deg, #2c3e99, #162938);
        transform: translateY(-2px); /* Reduced from -3px */
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
    }

    .admin-btn:active {
        transform: translateY(0);
    }

    .back-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 10px; /* Reduced from 12px */
        margin-top: 12px; /* Reduced from 15px */
        color: #162938;
        text-align: center;
        text-decoration: none;
        font-weight: 600;
        border: 2px solid #162938;
        border-radius: 8px;
        transition: all 0.3s ease;
        background: transparent;
        font-size: 0.9em; /* Reduced */
    }

    .back-btn:hover {
        background: #162938;
        color: #fff;
        transform: translateY(-2px); /* Reduced from -2px */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .back-btn i {
        margin-right: 6px; /* Reduced from 8px */
        font-size: 1em; /* Reduced from 1.1em */
    }

    .security-notice {
        font-size: 11px; /* Reduced from 12px */
        color: #666;
        text-align: center;
        margin-top: 15px; /* Reduced from 20px */
        padding: 8px; /* Reduced from 10px */
        background: #f9f9f9;
        border-radius: 6px; /* Reduced from 8px */
    }

    @media (max-width: 480px) {
        .admin-wrapper {
            padding: 15px; /* Reduced from 20px */
            max-width: 350px;
        }
        
        .admin-form-box {
            padding: 10px; /* Reduced from 15px */
        }
        
        .admin-form-box h2 {
            font-size: 22px; /* Reduced from 24px */
        }
        
        .admin-icon i {
            font-size: 45px; /* Reduced from 50px */
            padding: 12px; /* Reduced from 15px */
        }
    }
</style>
</head>
<body>

<div class="admin-wrapper">
    <div class="admin-form-box">
        <div class="admin-icon">
            <i class='bx bxs-user-plus'></i>
        </div>
        <h2>Add New Admin</h2>

        <form method="post">
            <div class="admin-input-box">
                <input type="text" name="username" required>
                <label><i class='bx bxs-user'></i> Username</label>
                <i class='bx bxs-user-circle icon'></i>
            </div>
            
            <div class="admin-input-box">
                <input type="password" name="password" id="adminPassword" required>
                <label><i class='bx bxs-lock'></i> Password</label>
                <i class='bx bx-hide show-hide icon' id="toggleAdminPassword"></i>
            </div>

            <div class="admin-select-box">
                <label><i class='bx bxs-map'></i> Select Area</label>
                <select name="area" required>
                    <?php foreach ($districts as $d): ?>
                        <option value="<?= $d ?>"><?= $d ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="admin-btn">
                <i class='bx bx-user-plus'></i> Add Admin
            </button>
        </form>

        <a class="back-btn" href="manage_admins.php">
            <i class='bx bx-arrow-back'></i> Back to Admin List
        </a>

        <div class="security-notice">
            <i class='bx bx-info-circle'></i> Only authorized personnel can add new administrators.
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
    const inputs = document.querySelectorAll('.admin-input-box, .admin-select-box');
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