<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Relaxation Zone - MindCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .audio-card {
            text-align: center;
            background: var(--card-bg);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-top: 5px solid var(--primary);
            transition: transform 0.3s;
        }
        .audio-card:hover { transform: translateY(-5px); }
        .audio-icon {
            font-size: 50px;
            margin-bottom: 20px;
            color: var(--primary);
        }
        audio {
            width: 100%;
            margin-top: 15px;
            outline: none;
        }
    </style>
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
                    <h2>Relaxation Zone 🎵</h2>
                </div>
                <div class="header-actions">
                    <button onclick="toggleTheme()" class="icon-btn"><i class="fas fa-moon"></i></button>
                    <a href="logout.php" class="icon-btn logout-btn"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <p style="margin-bottom: 30px;">Put on your headphones, close your eyes, and listen to calming sounds.</p>

            <div class="stats-grid">
                <!-- Sound 1: Rain -->
                <div class="audio-card">
                    <i class="fas fa-cloud-showers-heavy audio-icon" style="color: #36b9cc;"></i>
                    <h3>Rain Sounds</h3>
                    <p style="color:var(--secondary); font-size:14px;">For focus and sleep</p>
                    <!-- Make sure you have rain.mp3 in a 'sounds' folder -->
                    <audio controls loop>
                        <source src="sounds/rain.mp3" type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>
                </div>

                <!-- Sound 2: Forest -->
                <div class="audio-card">
                    <i class="fas fa-tree audio-icon" style="color: #1cc88a;"></i>
                    <h3>Forest Nature</h3>
                    <p style="color:var(--secondary); font-size:14px;">Birds and wind</p>
                    <audio controls loop>
                        <source src="sounds/forest.mp3" type="audio/mpeg">
                    </audio>
                </div>

                <!-- Sound 3: Ocean -->
                <div class="audio-card">
                    <i class="fas fa-water audio-icon" style="color: #4e73df;"></i>
                    <h3>Ocean Waves</h3>
                    <p style="color:var(--secondary); font-size:14px;">Deep relaxation</p>
                    <audio controls loop>
                        <source src="sounds/ocean.mp3" type="audio/mpeg">
                    </audio>
                </div>
                
                <!-- Sound 4: White Noise -->
                <div class="audio-card">
                    <i class="fas fa-wind audio-icon" style="color: #858796;"></i>
                    <h3>White Noise</h3>
                    <p style="color:var(--secondary); font-size:14px;">Block out distractions</p>
                    <audio controls loop>
                        <source src="sounds/whitenoise.mp3" type="audio/mpeg">
                    </audio>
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