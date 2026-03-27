<?php
include("../includes/db.php");
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$exam_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

/** * CHECKPOINT: RANDOM QUESTION GENERATOR LOGIC
 * We store the questions in a session so they don't change if the user refreshes.
 * We use ORDER BY RAND() to ensure the set is unique for every student.
 */
if (!isset($_SESSION['exam_questions']) || $_SESSION['current_exam_id'] != $exam_id) {
    $sections = [
        'EASY' => mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM questions WHERE difficulty='easy' ORDER BY RAND() LIMIT 10"), MYSQLI_ASSOC),
        'MEDIUM' => mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM questions WHERE difficulty='medium' ORDER BY RAND() LIMIT 10"), MYSQLI_ASSOC),
        'HARD' => mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM questions WHERE difficulty='hard' ORDER BY RAND() LIMIT 10"), MYSQLI_ASSOC)
    ];
    $_SESSION['exam_questions'] = $sections;
    $_SESSION['current_exam_id'] = $exam_id;
} else {
    $sections = $_SESSION['exam_questions'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Professional Exam Console</title>
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-family: 'Segoe UI', sans-serif; height: 100vh; margin: 0; overflow: hidden; }
        .exam-layout { display: flex; gap: 30px; padding: 40px; height: 85vh; justify-content: center; }
        
        .sidebar { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(15px); border-radius: 20px; padding: 25px; width: 280px; display: flex; flex-direction: column; align-items: center; border: 1px solid rgba(255,255,255,0.1); }
        .timer-box { background: rgba(0, 0, 0, 0.3); padding: 15px 40px; border-radius: 12px; font-size: 2.2em; color: #ff7675; margin-bottom: 20px; font-weight: bold; font-family: monospace; border: 1px solid rgba(255,118,117,0.3); }
        
        .q-palette { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin-top: 20px; }
        .pal-btn { width: 40px; height: 40px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.1); color: white; cursor: pointer; transition: 0.2s; }
        .pal-btn.active { border: 2px solid #fff; box-shadow: 0 0 10px #fff; transform: scale(1.1); }
        .pal-btn.answered { background: #2ecc71 !important; border: none; }
        .pal-btn.review { background: #ff9f43 !important; border: none; }

        .main-content { flex: 1; max-width: 800px; }
        .tabs { display: flex; gap: 10px; margin-bottom: 20px; }
        .tab { flex: 1; background: rgba(255,255,255,0.1); padding: 15px; text-align: center; border-radius: 10px; cursor: pointer; text-transform: uppercase; font-size: 0.8em; letter-spacing: 1px; transition: 0.3s; }
        .tab.active { background: white; color: #764ba2; font-weight: bold; }

        .q-card { background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(20px); border-radius: 25px; padding: 40px; display: none; min-height: 420px; border: 1px solid rgba(255,255,255,0.1); animation: fadeIn 0.3s ease; }
        .q-card.active { display: block; }
        
        .option { background: rgba(255, 255, 255, 0.08); padding: 18px; margin: 12px 0; border-radius: 12px; cursor: pointer; display: flex; align-items: center; transition: 0.2s; }
        .option:hover { background: rgba(255, 255, 255, 0.15); }
        input[type="radio"] { margin-right: 15px; transform: scale(1.3); accent-color: #fff; }
        
        .controls { display: flex; gap: 10px; margin-top: 20px; }
        .control-btn { flex: 1; padding: 12px; border-radius: 8px; border: none; cursor: pointer; color: white; font-weight: bold; font-size: 0.9em; transition: 0.3s; }
        .btn-review { background: #ff9f43; }
        .btn-clear { background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); }
        
        .finish-btn { margin-top: auto; background: #ff7675; border: none; color: white; padding: 18px; width: 100%; border-radius: 12px; cursor: pointer; font-weight: bold; font-size: 1.1em; transition: 0.3s; }
        .finish-btn:hover { background: #e84118; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body oncontextmenu="return false;">

<div class="exam-layout">
    <div class="sidebar">
        <div class="timer-box" id="timer">30:00</div>
        
        <div style="text-align: center; margin-bottom: 30px;">
            <small style="opacity: 0.7;">CANDIDATE</small><br>
            <strong><?= htmlspecialchars($_SESSION['student_name'] ?? 'User') ?></strong>
        </div>

        <div class="q-palette">
            <?php for($i=1; $i<=30; $i++): ?>
                <button class="pal-btn" id="pal-<?= $i ?>" onclick="jumpTo(<?= $i ?>)"><?= $i ?></button>
            <?php endfor; ?>
        </div>

        <button class="finish-btn" onclick="forceSubmit()">Finish Exam</button>
    </div>

    <div class="main-content">
        <div class="tabs">
            <div class="tab active" id="tab-EASY" onclick="showSection('EASY')">Easy Section</div>
            <div class="tab" id="tab-MEDIUM" onclick="showSection('MEDIUM')">Medium Section</div>
            <div class="tab" id="tab-HARD" onclick="showSection('HARD')">Hard Section</div>
        </div>

        <form id="examForm" action="submit_exam.php" method="POST">
            <input type="hidden" name="exam_id" value="<?= $exam_id ?>">
            <input type="hidden" name="cheat_count" id="cheat_count" value="0">
            
            <?php $n = 1; foreach($sections as $label => $qs): foreach($qs as $q): ?>
                <div class="q-card section-<?= $label ?>" id="q-<?= $n ?>">
                    <span style="color: #dfe6e9; font-size: 0.8em; font-weight: bold;"><?= $label ?> | QUESTION <?= $n ?></span>
                    <h2 style="margin: 20px 0;"><?= htmlspecialchars($q['question']) ?></h2>
                    
                    <?php foreach(['a','b','c','d'] as $o): ?>
                        <label class="option">
                            <input type="radio" name="ans[<?= $q['id'] ?>]" id="ans-<?= $q['id'] ?>-<?= $o ?>" value="<?= $o ?>" onchange="markAsAnswered(<?= $n ?>)">
                            <?= htmlspecialchars($q['option_'.$o]) ?>
                        </label>
                    <?php endforeach; ?>

                    <div class="controls">
                        <button type="button" class="control-btn btn-review" onclick="markForReview(<?= $n ?>)">Mark for Review</button>
                        <button type="button" class="control-btn btn-clear" onclick="clearResponse(<?= $n ?>, <?= $q['id'] ?>)">Clear Response</button>
                    </div>
                </div>
            <?php $n++; endforeach; endforeach; ?>
        </form>
    </div>
</div>

<script>
    let current = 1;
    let totalTime = 30 * 60; 
    let cheats = 0;
    let isFinished = false;

    function startTimer() {
        const display = document.getElementById('timer');
        const timerInterval = setInterval(() => {
            if (isFinished) { clearInterval(timerInterval); return; }
            let m = Math.floor(totalTime / 60);
            let s = totalTime % 60;
            display.innerText = `${m}:${s < 10 ? '0' : ''}${s}`;
            if (totalTime <= 0) { forceSubmit(true); }
            totalTime--;
        }, 1000);
    }

    function updateTabs(n) {
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        if (n <= 10) document.getElementById('tab-EASY').classList.add('active');
        else if (n <= 20) document.getElementById('tab-MEDIUM').classList.add('active');
        else document.getElementById('tab-HARD').classList.add('active');
    }

    function jumpTo(n) {
        document.querySelectorAll('.q-card').forEach(c => c.classList.remove('active'));
        document.querySelectorAll('.pal-btn').forEach(b => b.classList.remove('active'));
        
        const card = document.getElementById('q-' + n);
        if(card) {
            card.classList.add('active');
            document.getElementById('pal-' + n).classList.add('active');
            current = n;
            updateTabs(n);
        }
    }

    function showSection(label) {
        let start = (label === 'EASY' ? 1 : (label === 'MEDIUM' ? 11 : 21));
        jumpTo(start);
    }

    function markAsAnswered(n) {
        const btn = document.getElementById('pal-' + n);
        btn.classList.remove('review');
        btn.classList.add('answered');
    }

    function markForReview(n) {
        const btn = document.getElementById('pal-' + n);
        btn.classList.remove('answered');
        btn.classList.add('review');
    }

    function clearResponse(n, qid) {
        const radios = document.getElementsByName('ans[' + qid + ']');
        radios.forEach(r => r.checked = false);
        const btn = document.getElementById('pal-' + n);
        btn.classList.remove('answered', 'review');
    }

    document.addEventListener("visibilitychange", () => {
        if (document.hidden && !isFinished) {
            cheats++;
            document.getElementById('cheat_count').value = cheats;
            alert("Warning " + cheats + "/3: Tab switching is forbidden!");
            if (cheats >= 3) forceSubmit(true);
        }
    });

    function forceSubmit(auto = false) {
        isFinished = true;
        if(auto || confirm("Confirm exam submission?")) {
            document.getElementById('examForm').submit();
        } else {
            isFinished = false;
        }
    }

    window.onload = () => { startTimer(); jumpTo(1); };
</script>
</body>
</html>