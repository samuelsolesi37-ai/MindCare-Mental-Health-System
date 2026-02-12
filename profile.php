<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); }

$user_id = $_SESSION['user_id'];
$msg = ""; $msg_color = "";

// 1. Handle Image Upload
if (isset($_FILES['profile_image']['name']) && $_FILES['profile_image']['name'] != "") {
    $filename = "user_" . $user_id . "_" . time() . ".jpg"; // Unique name
    $target = "uploads/" . $filename;
    $file_type = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
    
    // Check valid extensions
    if(in_array($file_type, ['jpg', 'jpeg', 'png'])) {
        if(move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
            mysqli_query($conn, "UPDATE users SET profile_pic='$filename' WHERE id='$user_id'");
            $msg = "Photo updated!"; $msg_color = "green";
        } else {
            $msg = "Upload failed."; $msg_color = "red";
        }
    } else {
        $msg = "Only JPG/PNG files allowed."; $msg_color = "red";
    }
}

// 2. Handle Text Updates
if (isset($_POST['update_profile'])) {
    $new_user = mysqli_real_escape_string($conn, $_POST['username']);
    $new_email = mysqli_real_escape_string($conn, $_POST['email']);
    if (mysqli_query($conn, "UPDATE users SET username='$new_user', email='$new_email' WHERE id='$user_id'")) {
        $_SESSION['username'] = $new_user;
        $msg = "Details updated!"; $msg_color = "green";
    }
}

// 3. Handle Password
if (isset($_POST['update_password'])) {
    $new_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    if (mysqli_query($conn, "UPDATE users SET password='$new_pass' WHERE id='$user_id'")) {
        $msg = "Password changed!"; $msg_color = "green";
    }
}

// Fetch Data
$current_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));
$img_src = "uploads/" . $current_user['profile_pic'];
if($current_user['profile_pic'] == 'default.png' || !file_exists($img_src)) {
    $img_src = "https://ui-avatars.com/api/?name=".$current_user['username']."&background=random&size=200";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile - MindCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>
    <div class="wrapper">
        <?php include 'sidebar_fragment.php'; ?>
        <div class="main-content">
            <!-- TOP BAR -->
            <div class="top-bar">
                <div style="display:flex; align-items:center;">
                    <button class="menu-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                    <h2>My Profile 👤</h2>
                </div>
                <div class="header-actions">
                    <button onclick="toggleTheme()" class="icon-btn"><i class="fas fa-moon"></i></button>
                    <a href="logout.php" class="icon-btn logout-btn"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <?php if($msg != "") { echo "<p style='color:white; background:".($msg_color=='green'?'#1cc88a':'#e74a3b')."; padding:10px; border-radius:5px;'>$msg</p>"; } ?>

            <div class="profile-container">
                <!-- LEFT: Photo Card -->
                <div class="profile-card">
                    <img src="<?php echo $img_src; ?>" class="profile-avatar" alt="User">
                    <h3><?php echo $current_user['username']; ?></h3>
                    <p style="color:var(--secondary);"><?php echo $current_user['email']; ?></p>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <div class="upload-btn-wrapper">
                            <button class="btn-upload"><i class="fas fa-camera"></i> Change Photo</button>
                            <input type="file" name="profile_image" onchange="this.form.submit()">
                        </div>
                    </form>
                </div>

                <!-- RIGHT: Settings Card -->
                <div class="settings-card">
                    <h3 style="border-bottom:1px solid var(--border); padding-bottom:10px;">Account Settings</h3>
                    
                    <form method="POST">
                        <label>Username</label>
                        <input type="text" name="username" value="<?php echo $current_user['username']; ?>" required>
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $current_user['email']; ?>" required>
                        <button type="submit" name="update_profile" style="margin-top: 10px;">Save Changes</button>
                    </form>

                    <br><br>
                    <h3 style="border-bottom:1px solid var(--border); padding-bottom:10px; color:#e74a3b;">Security</h3>
                    <form method="POST">
                        <label>New Password</label>
                        <input type="password" name="password" placeholder="Enter new password" required>
                        <button type="submit" name="update_password" style="background-color: #e74a3b; margin-top: 10px;">Update Password</button>
                    </form>
                </div>
            </div>

            <!-- FOOTER -->
            <div class="footer">
                <p>&copy; <?php echo date("Y"); ?> MindCare. Developed by Solesi Samuel Oluwatomisin.</p>
            </div>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>
</html>