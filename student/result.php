<?php
session_start();
include "../includes/db.php";
include "../includes/ai_explain.php";

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$uid = $_SESSION['user_id'];

// Get latest score
$res_query = mysqli_query($conn, "SELECT * FROM results WHERE user_id = $uid ORDER BY id DESC LIMIT 1");
$result_data = mysqli_fetch_assoc($res_query);

// Get responses - Added ORDER BY to keep question sequence
$ans_query = mysqli_query($conn, "SELECT q.*, r.selected_option 
            FROM responses r 
            JOIN questions q ON r.question_id = q.id 
            WHERE r.student_id = $uid
            ORDER BY r.id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exam Review | AI Academy</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        body { background: #0f0c29; color: white; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .layout { display: grid; grid-template-columns: 1fr 350px; height: 100vh; }
        .main-scroll { padding: 30px; overflow-y: auto; }
        
        .glass-card { 
            background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 15px; padding: 20px;
        }

        .score-banner { 
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            text-align: center; padding: 40px; margin-bottom: 30px;
        }

        .q-card { margin-bottom: 20px; border-left: 5px solid #ff4757; transition: 0.3s; }
        .q-card.correct { border-left-color: #2ed573; }
        .q-card:hover { background: rgba(255, 255, 255, 0.08); }

        .ai-box { 
            background: rgba(106, 17, 203, 0.15); border: 1px solid rgba(106, 17, 203, 0.3);
            padding: 15px; border-radius: 10px; margin-top: 15px;
        }

        .sidebar { background: rgba(0,0,0,0.3); border-left: 1px solid rgba(255,255,255,0.1); padding: 20px; }
        .chat-display { height: 75%; overflow-y: auto; background: rgba(0,0,0,0.2); border-radius: 10px; padding: 10px; margin-bottom: 10px; }
        
        .ai-btn { 
            background: #6a11cb; color: white; border: none; padding: 8px 15px; 
            border-radius: 5px; cursor: pointer; font-size: 0.85em; transition: 0.3s;
        }
        .ai-btn:hover { background: #a29bfe; transform: scale(1.05); }
    </style>
</head>
<body>

<div class="layout">
    <div class="main-scroll">
        <div class="glass-card score-banner">
            <h1 style="margin:0; font-size: 3.5em;"><?= $result_data['score'] ?? 0 ?> / 30</h1>
            <p style="opacity:0.8; letter-spacing: 2px; text-transform: uppercase;">Final Score</p>
            <p style="font-weight: bold;"><?= $result_data['status'] ?? 'Completed' ?></p>
        </div>

        <?php if(mysqli_num_rows($ans_query) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($ans_query)): 
                $is_correct = (strcasecmp(trim($row['selected_option']), trim($row['correct_option'])) == 0);
            ?>
                <div class="glass-card q-card <?= $is_correct ? 'correct' : '' ?>">
                    <h3 style="margin-top:0;"><?= htmlspecialchars($row['question']) ?></h3>
                    <p>Your Answer: <b style="color:<?= $is_correct ? '#2ed573' : '#ff4757' ?>"><?= strtoupper($row['selected_option'] ?? 'None') ?></b></p>
                    <p>Correct Answer: <b style="color:#2ed573"><?= strtoupper($row['correct_option']) ?></b></p>

                    <div class="ai-box">
                        <strong style="color: #a29bfe; font-size: 0.8em; display:block; margin-bottom:8px;">💡 AI TUTOR EXPLANATION</strong>
                        <div id="ai-res-<?= $row['id'] ?>">
                            <button class="ai-btn" onclick="fetchAI(<?= $row['id'] ?>, '<?= addslashes($row['question']) ?>', '<?= $row['correct_option'] ?>')">
                                Generate Explanation
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="glass-card" style="text-align:center;">
                <p>No response data found for this attempt.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="sidebar glass-card">
        <h3 style="text-align:center; color:#a29bfe;">Doubt Solver</h3>
        <div class="chat-display" id="chatbox">
            <p style="opacity:0.5; text-align:center; font-size: 0.9em; margin-top: 20px;">Ask me anything about your exam questions!</p>
        </div>
        <div style="display:flex; gap:5px;">
            <input type="text" id="uInput" placeholder="Ask AI..." style="flex:1; padding:12px; border-radius:5px; border:none; background:rgba(255,255,255,0.1); color:white;">
            <button onclick="askBot()" style="background:#6a11cb; border:none; color:white; padding:10px 15px; border-radius:5px; cursor:pointer;">Ask</button>
        </div>
    </div>
</div>

<script>
async function fetchAI(id, q, ans) {
    const div = document.getElementById('ai-res-' + id);
    div.innerHTML = "<span style='font-size:0.8em; opacity:0.6;'>AI is thinking...</span>";
    
    try {
        const response = await fetch('get_ai.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `q=${encodeURIComponent(q)}&a=${encodeURIComponent(ans)}`
        });
        const data = await response.json();
        div.innerHTML = `<p style="margin:0; font-size:0.95em; line-height:1.5; color:#ddd;">${data.text}</p>`;
    } catch (e) {
        div.innerHTML = "<button class='ai-btn' onclick='location.reload()'>Retry Connection</button>";
    }
}

async function askBot() {
    const input = document.getElementById('uInput');
    const box = document.getElementById('chatbox');
    if(!input.value) return;

    box.innerHTML += `<div style="text-align:right; margin:10px 0; font-size:0.9em;"><b>You:</b> ${input.value}</div>`;
    let msg = input.value; 
    input.value = '';

    try {
        const res = await fetch('chat_handler.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'message=' + encodeURIComponent(msg)
        });
        const data = await res.json();
        box.innerHTML += `<div style="color:#a29bfe; margin:10px 0; font-size:0.9em; border-left: 2px solid #6a11cb; padding-left: 10px;"><b>AI:</b> ${data.reply}</div>`;
        box.scrollTop = box.scrollHeight;
    } catch (e) {
        box.innerHTML += `<div style="color:#ff4757; font-size:0.8em;">Chat system offline.</div>`;
    }
}
</script>
</body>
</html>