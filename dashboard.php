<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); }

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// Goals & Charts Logic (Same as before)
if (isset($_POST['update_goal'])) {
    $check = mysqli_query($conn, "SELECT * FROM daily_goals WHERE user_id='$user_id' AND log_date='$today'");
    if (mysqli_num_rows($check) == 0) { mysqli_query($conn, "INSERT INTO daily_goals (user_id, log_date) VALUES ('$user_id', '$today')"); }
    $field = $_POST['goal_type'];
    mysqli_query($conn, "UPDATE daily_goals SET $field = 1 WHERE user_id='$user_id' AND log_date='$today'");
}
$goals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM daily_goals WHERE user_id='$user_id' AND log_date='$today'")) ?? ['water'=>0, 'walk'=>0, 'sleep'=>0];
$chart_res = mysqli_query($conn, "SELECT mood_type, COUNT(*) as count FROM moods WHERE user_id='$user_id' GROUP BY mood_type");
$labels = []; $data = [];
while($row = mysqli_fetch_assoc($chart_res)){ $labels[] = $row['mood_type']; $data[] = $row['count']; }

// Fetch User for Dashboard Greeting
$dash_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT username, profile_pic FROM users WHERE id='$user_id'"));
$dash_img = "uploads/" . $dash_user['profile_pic'];
if($dash_user['profile_pic'] == 'default.png' || !file_exists($dash_img)) $dash_img = "https://ui-avatars.com/api/?name=".$dash_user['username'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - MindCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                    <h2>Dashboard</h2>
                </div>
                <div class="header-actions">
                    <!-- Small User Icon in Header -->
                    <img src="<?php echo $dash_img; ?>" style="width:40px; height:40px; border-radius:50%; object-fit:cover; border:1px solid var(--border);">
                    
                    <button onclick="toggleTheme()" class="icon-btn"><i class="fas fa-moon"></i></button>
                    <a href="logout.php" class="icon-btn logout-btn"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <div class="stats-grid">
                <div class="card">
                    <h3>Mood Analysis</h3>
                    <canvas id="moodChart" style="max-height: 200px;"></canvas>
                </div>
                <div class="card">
                    <h3>Daily Goals</h3>
                    <form method="POST">
                        <p><?php if($goals['water']) echo "✅"; else { ?><button name="update_goal" value="1"><input type="hidden" name="goal_type" value="water">💧 Drink Water</button><?php } ?></p>
                        <p><?php if($goals['walk']) echo "✅"; else { ?><button name="update_goal" value="1"><input type="hidden" name="goal_type" value="walk">🚶 Take a Walk</button><?php } ?></p>
                        <p><?php if($goals['sleep']) echo "✅"; else { ?><button name="update_goal" value="1"><input type="hidden" name="goal_type" value="sleep">😴 Sleep 8h</button><?php } ?></p>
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
    <script>
        new Chart(document.getElementById('moodChart'), {
            type: 'doughnut',
            data: { labels: <?php echo json_encode($labels); ?>, datasets: [{ data: <?php echo json_encode($data); ?>, backgroundColor: ['#4e73df', '#1cc88a', '#f6c23e', '#e74a3b', '#36b9cc'] }] }
        });
    </script>
</body>
</html>