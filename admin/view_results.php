<?php
include("../includes/db.php");
session_start();
$res = mysqli_query($conn,"
    SELECT users.name, results.score, results.submitted_at
    FROM results
    JOIN users ON users.id = results.user_id
    ORDER BY results.submitted_at DESC
");
?>
<link rel="stylesheet" href="../assets/style.css">
<style>
    table { width: 100%; border-collapse: collapse; margin-top: 20px; color: white; }
    th { background: rgba(255,255,255,0.2); padding: 12px; text-align: left; }
    td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,0.1); }
    tr:hover { background: rgba(255,255,255,0.05); }
</style>
<body class="center">
<div class="glass-card" style="width: 80%; max-width: 900px;">
    <h2>Leaderboard / Results</h2>
    <table>
        <thead>
            <tr><th>Student Name</th><th>Score</th><th>Date & Time</th></tr>
        </thead>
        <tbody>
            <?php while($r=mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><strong><?= $r['name'] ?></strong></td>
                <td><?= $r['score'] ?> / 30</td>
                <td><?= date('M d, Y - H:i', strtotime($r['submitted_at'])) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <br><a href="dashboard.php" class="btn" style="text-decoration: none; display: inline-block; width: auto; padding: 10px 20px;">Return Home</a>
</div>
</body>