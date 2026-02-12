<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tips - MindCare</title>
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
                    <h2>Tips 💡</h2>
                </div>
                <div class="header-actions">
                    <button onclick="toggleTheme()" class="icon-btn"><i class="fas fa-moon"></i></button>
                    <a href="logout.php" class="icon-btn logout-btn"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <div class="card" style="border-left: 5px solid #6f42c1; min-height: 180px;"> 
                <h3 style="color: #6f42c1;">💜 Encouragement</h3>
                <div id="quote-container" class="fade-content">
                    <div style="background-color: var(--background); padding: 20px; border-radius: 8px;">
                        <strong id="quote-title" style="font-size: 18px;">...</strong>
                        <p id="quote-body" style="margin: 10px 0 0;">...</p>
                    </div>
                </div>
                <div style="width: 100%; height: 4px; background: #eee; margin-top: 15px;">
                    <div id="progress-bar" style="width: 0%; height: 100%; background: #6f42c1; transition: width 6s linear;"></div>
                </div>
            </div>
            
            <div class="card">
                <h3>Standard Tips</h3>
                <ul>
                    <li>Drink Water</li>
                    <li>Take a walk</li>
                    <li>Sleep 8 hours</li>
                </ul>
            </div>
        </div>
    </div>
    <script src="js/script.js"></script>
    <script>
        const messages = [
            { title: "You are enough.", body: "Simply existing is enough." },
            { title: "This too shall pass.", body: "Bad days are temporary." },
            { title: "Breathe.", body: "Take it one step at a time." }
        ];
        let currentIndex = 0;
        const container = document.getElementById('quote-container');
        const bar = document.getElementById('progress-bar');
        
        function showMessage() {
            container.classList.add('fade-out');
            bar.style.width = '0%'; bar.style.transition = 'none';
            setTimeout(() => {
                document.getElementById('quote-title').innerText = messages[currentIndex].title;
                document.getElementById('quote-body').innerText = messages[currentIndex].body;
                currentIndex = (currentIndex + 1) % messages.length;
                container.classList.remove('fade-out');
                setTimeout(() => { bar.style.transition = 'width 6s linear'; bar.style.width = '100%'; }, 100);
            }, 1000);
        }
        showMessage(); setInterval(showMessage, 7000);
    </script>
</body>
</html>