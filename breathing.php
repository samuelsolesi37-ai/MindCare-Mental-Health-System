<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Breathing - MindCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .breathing-container { display: flex; flex-direction: column; align-items: center; padding: 40px; text-align: center; }
        #breathing-circle {
            width: 200px; height: 200px; background-color: #1cc88a; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 24px; font-weight: bold; transition: all 4s ease-in-out; margin: 30px 0;
        }
        .grow { transform: scale(1.5); background-color: #4e73df !important; }
        .shrink { transform: scale(1.0); background-color: #1cc88a !important; }
        .controls { display: flex; gap: 15px; }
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
                    <h2>Breathing 🧘</h2>
                </div>
                <div class="header-actions">
                    <button onclick="toggleTheme()" class="icon-btn"><i class="fas fa-moon"></i></button>
                    <a href="logout.php" class="icon-btn logout-btn"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <div class="card breathing-container">
                <p>Inhale as it grows, Exhale as it shrinks.</p>
                <div id="breathing-circle">Ready?</div>
                <h3 id="instruction" style="color:var(--primary); height:30px;">Press Start</h3>
                <div class="controls">
                    <button onclick="startBreathing()" style="background:#4e73df; width:120px;">Start</button>
                    <button onclick="stopBreathing()" style="background:#e74a3b; width:120px;">Stop</button>
                </div>
            </div>
        </div>
    </div>
    <script src="js/script.js"></script>
    <script>
        let intervalID = null, timeout1, timeout2;
        function startBreathing() {
            stopBreathing(false);
            const circle = document.getElementById('breathing-circle');
            const text = document.getElementById('instruction');
            text.innerText = "Get Ready..."; circle.innerText = "Ready";
            
            function breatheCycle() {
                text.innerText = "Breathe In..."; circle.className = "grow"; circle.innerText = "Inhale";
                timeout1 = setTimeout(() => {
                    text.innerText = "Hold..."; circle.innerText = "Hold";
                    timeout2 = setTimeout(() => {
                        text.innerText = "Breathe Out..."; circle.className = "shrink"; circle.innerText = "Exhale";
                    }, 4000);
                }, 4000);
            }
            breatheCycle();
            intervalID = setInterval(breatheCycle, 10000);
        }
        function stopBreathing(updateText = true) {
            clearInterval(intervalID); clearTimeout(timeout1); clearTimeout(timeout2);
            const circle = document.getElementById('breathing-circle');
            const text = document.getElementById('instruction');
            circle.className = "";
            if(updateText) { circle.innerText = "Relax"; text.innerText = "Stopped"; }
        }
    </script>
</body>
</html>