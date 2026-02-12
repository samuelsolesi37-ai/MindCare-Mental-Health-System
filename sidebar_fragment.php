<?php
// Ensure DB connection exists
if(!isset($conn)) include 'db.php';

// Fetch User Info for Sidebar
if(isset($_SESSION['user_id'])) {
    $sid_uid = $_SESSION['user_id'];
    $sid_query = mysqli_query($conn, "SELECT username, role, profile_pic FROM users WHERE id='$sid_uid'");
    $sid_user = mysqli_fetch_assoc($sid_query);
    
    // Determine Image Path
    $profile_img = "uploads/" . $sid_user['profile_pic'];
    if($sid_user['profile_pic'] == 'default.png' || !file_exists($profile_img)) {
        // Fallback if image missing
        $profile_img = "https://ui-avatars.com/api/?name=".$sid_user['username']."&background=random";
    }
}
?>

<div class="sidebar" id="sidebar">
    <!-- NEW: Profile Section in Sidebar -->
    <div class="sidebar-profile">
        <img src="<?php echo $profile_img; ?>" class="sidebar-avatar" alt="Profile">
        <div class="sidebar-name"><?php echo $sid_user['username']; ?></div>
        <small style="color: rgba(255,255,255,0.6);"><?php echo ucfirst($sid_user['role']); ?></small>
    </div>

    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="mood_tracker.php"><i class="fas fa-smile"></i> Track Mood</a>
    <a href="history.php"><i class="fas fa-history"></i> History</a>
    <a href="chat.php"><i class="fas fa-robot"></i> AI Chat</a>
    <a href="tips.php"><i class="fas fa-lightbulb"></i> Tips</a>
    <a href="breathing.php"><i class="fas fa-lungs"></i> Breathe</a>
    <a href="relax.php"><i class="fas fa-music"></i> Relax Sounds</a>
    <a href="profile.php"><i class="fas fa-user"></i> Profile</a>

    <?php if($sid_user['role'] == 'admin') { ?>
        <a href="admin.php" style="color:#f6c23e;"><i class="fas fa-lock"></i> Admin Panel</a>
    <?php } ?>

    <a href="#" onclick="alert('EMERGENCY:\nCall 112 or 988 immediately.')" style="margin-top:auto; background:#e74a3b; color:white;">
        <i class="fas fa-phone-alt"></i> SOS
    </a>
</div>