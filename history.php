<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); }

$user_id = $_SESSION['user_id'];
$search_query = "";

// 1. Handle Delete
if (isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM moods WHERE id='$id_to_delete' AND user_id='$user_id'");
    header("Location: history.php");
}

// 2. Handle Search Logic
$sql = "SELECT * FROM moods WHERE user_id='$user_id'";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = mysqli_real_escape_string($conn, $_GET['search']);
    // Search in both 'mood_type' and 'note' columns
    $sql .= " AND (mood_type LIKE '%$search_query%' OR note LIKE '%$search_query%')";
}

$sql .= " ORDER BY created_at DESC"; // Always sort by newest first
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>History - MindCare</title>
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
                    <h2>Mood History 📅</h2>
                </div>
                <div class="header-actions">
                    <button onclick="toggleTheme()" class="icon-btn"><i class="fas fa-moon"></i></button>
                    <a href="logout.php" class="icon-btn logout-btn"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <!-- SEARCH BAR SECTION -->
            <div class="card" style="padding: 15px; margin-bottom: 20px;">
                <form method="GET" style="display: flex; gap: 10px; align-items: center;">
                    <input type="text" name="search" placeholder="Search notes or moods..." value="<?php echo htmlspecialchars($search_query); ?>" style="margin: 0;">
                    <button type="submit" style="width: auto; padding: 0 20px;"><i class="fas fa-search"></i> Search</button>
                    <?php if($search_query != "") { ?>
                        <a href="history.php" style="color: #e74a3b; text-decoration: none; font-weight: bold; margin-left: 10px;">Clear</a>
                    <?php } ?>
                </form>
            </div>

            <!-- TABLE -->
            <div class="card">
                <div class="table-responsive">
                    <table>
                        <tr><th>Date</th><th>Mood</th><th>Note</th><th>Action</th></tr>
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo date('M d, Y - h:i A', strtotime($row['created_at'])); ?></td>
                            <td>
                                <!-- Add color dot based on mood -->
                                <?php 
                                    $color = "#ccc";
                                    if($row['mood_type'] == 'Happy') $color="#1cc88a";
                                    if($row['mood_type'] == 'Sad') $color="#4e73df";
                                    if($row['mood_type'] == 'Anxious') $color="#f6c23e";
                                    if($row['mood_type'] == 'Stressed') $color="#e74a3b";
                                ?>
                                <span style="color:<?php echo $color; ?>;">●</span> <?php echo $row['mood_type']; ?>
                            </td>
                            <td><?php echo $row['note']; ?></td>
                            <td>
                                <a href="history.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this log?');" style="color: #e74a3b;">
                                   <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
                <?php if(mysqli_num_rows($result) == 0) echo "<p style='text-align:center; margin-top:20px; color:#888;'>No entries found matching your search.</p>"; ?>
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