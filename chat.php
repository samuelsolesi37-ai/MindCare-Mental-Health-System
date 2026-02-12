<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>AI Companion - MindCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .chat-box { 
            height: 400px; border: 1px solid var(--border); border-radius: 10px; 
            padding: 20px; overflow-y: auto; margin-bottom: 20px; background: var(--background); 
            display: flex; flex-direction: column;
        }
        .message { margin-bottom: 15px; padding: 10px 15px; border-radius: 10px; max-width: 80%; line-height: 1.5; font-size: 14px; }
        .bot { background: var(--primary); color: white; align-self: flex-start; border-bottom-left-radius: 2px; }
        .user { background: var(--border); color: var(--text); align-self: flex-end; text-align: right; border-bottom-right-radius: 2px; }
        /* Typing animation dots */
        .typing { font-style: italic; color: var(--secondary); font-size: 12px; display: none; margin-bottom: 10px; }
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
                    <h2>AI Companion 🤖</h2>
                </div>
                <div class="header-actions">
                    <button onclick="toggleTheme()" class="icon-btn"><i class="fas fa-moon"></i></button>
                    <a href="logout.php" class="icon-btn logout-btn"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <div class="card">
                <div class="chat-box" id="chat-box">
                    <!-- History loads here via JS -->
                </div>
                <div class="typing" id="typing-indicator">MindBot is typing...</div>
                
                <div style="display:flex; gap:10px;">
                    <input type="text" id="user-input" placeholder="Type a message..." onkeypress="handleEnter(event)" autocomplete="off">
                    <button onclick="handleUserMessage()" style="width: auto;"><i class="fas fa-paper-plane"></i></button>
                </div>
            </div>

            <div class="footer">
                <p>&copy; <?php echo date("Y"); ?> MindCare. Developed by Solesi Samuel Oluwatomisin.</p>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script>
        // --- 1. THE ADVANCED BRAIN (Synonyms & Random Answers) ---
        const brain = {
            "sad": {
                keywords: ["sad", "depressed", "unhappy", "cry", "down", "blue", "bad day"],
                responses: [
                    "I'm sorry you're feeling this way. Would you like to try a breathing exercise?",
                    "It's okay not to be okay. I'm here to listen.",
                    "Sending you virtual strength. Remember, storms don't last forever."
                ]
            },
            "anxious": {
                keywords: ["anxious", "nervous", "scared", "panic", "worried", "stress", "tense"],
                responses: [
                    "Take a deep breath. Inhale... Exhale... You are safe.",
                    "Focus on right now. What is one thing you can see and touch?",
                    "Anxiety is lying to you. You are stronger than you think."
                ]
            },
            "sleep": {
                keywords: ["sleep", "tired", "insomnia", "awake", "exhausted"],
                responses: [
                    "Sleep is vital. Have you tried listening to the 'Rain Sounds' in the Relax section?",
                    "Try to avoid screens for 30 minutes. Your mind needs to cool down.",
                    "Resting is productive too. Don't feel guilty for needing rest."
                ]
            },
            "happy": {
                keywords: ["happy", "good", "great", "awesome", "excited", "better"],
                responses: [
                    "That makes me so happy to hear! Keep holding onto that feeling.",
                    "Yay! What made your day so good?",
                    "Wonderful! Remember this moment when things get tough."
                ]
            },
            "greeting": {
                keywords: ["hello", "hi", "hey", "morning", "evening"],
                responses: [
                    "Hello there! How are you feeling today?",
                    "Hi! I'm MindBot. I'm here to support you.",
                    "Hey! Nice to see you. What's on your mind?"
                ]
            },
            "suicide": {
                keywords: ["suicide", "kill", "die", "end it", "hurt myself"],
                responses: [
                    "🚨 I am just a bot, but your life matters deeply. Please call 112 or 988 immediately.",
                    "🚨 Please reach out to a human. You are loved and needed. Call emergency services now."
                ]
            }
        };

        // --- 2. DATABASE & UI FUNCTIONS ---

        // Load History on Page Load
        window.onload = function() {
            const formData = new FormData();
            formData.append('action', 'fetch');
            
            fetch('chat_handler.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                const chatBox = document.getElementById('chat-box');
                if(data.length === 0) {
                    addMessageToUI('bot', "Hello! I am MindBot. I remember our conversations. How are you?");
                } else {
                    data.forEach(chat => {
                        addMessageToUI(chat.sender, chat.message);
                    });
                }
            });
        };

        function handleUserMessage() {
            const input = document.getElementById('user-input');
            const text = input.value.trim();
            if(text === "") return;

            // 1. Show User Message
            addMessageToUI('user', text);
            saveToDB('user', text);
            input.value = "";

            // 2. Bot Thinking Delay
            document.getElementById('typing-indicator').style.display = 'block';
            document.getElementById('chat-box').scrollTop = document.getElementById('chat-box').scrollHeight;

            setTimeout(() => {
                document.getElementById('typing-indicator').style.display = 'none';
                const botReply = generateBotResponse(text.toLowerCase());
                addMessageToUI('bot', botReply);
                saveToDB('bot', botReply);
            }, 1000); // 1 second delay
        }

        function generateBotResponse(input) {
            // Check for keywords in brain
            for (let category in brain) {
                const topic = brain[category];
                // Check if any keyword matches input
                const match = topic.keywords.some(keyword => input.includes(keyword));
                
                if (match) {
                    // Pick Random Response
                    const randomIndex = Math.floor(Math.random() * topic.responses.length);
                    return topic.responses[randomIndex];
                }
            }
            return "I hear you. Tell me more about that, or try checking the Tips section.";
        }

        function addMessageToUI(sender, text) {
            const chatBox = document.getElementById('chat-box');
            chatBox.innerHTML += `<div class="message ${sender}">${text}</div>`;
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function saveToDB(sender, message) {
            const formData = new FormData();
            formData.append('action', 'save');
            formData.append('sender', sender);
            formData.append('message', message);
            fetch('chat_handler.php', { method: 'POST', body: formData });
        }

        function handleEnter(e) { if(e.key === 'Enter') handleUserMessage(); }
    </script>
</body>
</html>