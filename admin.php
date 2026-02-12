<?php
session_start();
include 'db.php';
// Check Admin Role
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); }
$user_id = $_SESSION['user_id'];
$user_check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role FROM users WHERE id='$user_id'"));
if ($user_check['role'] !== 'admin') { 
    echo "<h1 style='text-align:center; margin-top:50px;'>Access Denied.</h1><p style='text-align:center;'><a href='dashboard.php'>Go Back</a></p>";
    exit(); 
}

if (isset($_GET['delete_user'])) {
    $uid = $_GET['delete_user'];
    mysqli_query($conn, "DELETE FROM moods WHERE user_id='$uid'");
    mysqli_query($conn, "DELETE FROM daily_goals WHERE user_id='$uid'");
    mysqli_query($conn, "DELETE FROM users WHERE id='$uid'");
    header("Location: admin.php");
}
$users = mysqli_query($conn, "SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - MindCare</title>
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
                    <h2>Admin Panel 👮‍♂️</h2>
                </div>
                <div class="header-actions">
                    <button onclick="toggleTheme()" class="icon-btn"><i class="fas fa-moon"></i></button>
                    <a href="logout.php" class="icon-btn logout-btn"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <div class="card">
                <h3>Registered Users</h3>
                <div class="table-responsive">
                    <table>
                        <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Action</th></tr>
                        <?php while ($row = mysqli_fetch_assoc($users)) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['role']; ?></td>
                            <td>
                                <?php if($row['role'] != 'admin') { ?>
                                <a href="admin.php?delete_user=<?php echo $row['id']; ?>" onclick="return confirm('Delete this user?')" style="color:#e74a3b; font-weight:bold;">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                                <?php } else { echo "Admin"; } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>

            <!-- FOOTER -->
            <div class="footer">
                <p>&copy; <?php echo date("Y"); ?> MindCare. Developed by Solesi Samuel Oluwatomisin</p>
            </div>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>
</html>