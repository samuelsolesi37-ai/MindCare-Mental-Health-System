<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); }

$msg = "";
if (isset($_POST['save_mood'])) {
    $user_id = $_SESSION['user_id'];
    $mood = $_POST['mood'];
    $note = $_POST['note'];

    $sql = "INSERT INTO moods (user_id, mood_type, note) VALUES ('$user_id', '$mood', '$note')";
    if (mysqli_query($conn, $sql)) {
        $msg = "Mood saved successfully!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Track Mood - MindCare</title>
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
                    <h2>Track Mood 📝</h2>
                </div>
                <div class="header-actions">
                    <button onclick="toggleTheme()" class="icon-btn"><i class="fas fa-moon"></i></button>
                    <a href="logout.php" class="icon-btn logout-btn"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <div class="card" style="max-width: 600px; margin: 0 auto;">
                <?php if($msg) echo "<p style='color:green; font-weight:bold; background:#e6fffa; padding:10px; border-radius:5px;'>$msg</p>"; ?>
                
                <form method="POST">
                    <label>Select Mood:</label>
                    <select name="mood" required>
                        <option value="Happy">😊 Happy</option>
                        <option value="Calm">😌 Calm</option>
                        <option value="Anxious">😰 Anxious</option>
                        <option value="Sad">😢 Sad</option>
                        <option value="Stressed">😫 Stressed</option>
                    </select>
                    
                    <label>Add a Note (Optional):</label>
                    <textarea name="note" rows="4" placeholder="Why do you feel this way?"></textarea>
                    
                    <button type="submit" name="save_mood"><i class="fas fa-save"></i> Save Entry</button>
                </form>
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