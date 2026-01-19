<?php
require 'db.php';
$result = $conn->query("SELECT * FROM ai_generated_content ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - AI Generated Content</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: #0f001e;
            font-family: 'Poppins', sans-serif;
            color: #fff;
            padding: 30px;
        }

        h1 {
            text-align: center;
            background: linear-gradient(to right, #ff00ff, #00fff7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 36px;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1a1a2b;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            text-align: left;
            font-size: 14px;
            vertical-align: top;
        }

        th {
            background-color: #292949;
            color: #00fff7;
        }

        tr:nth-child(even) {
            background-color: #202035;
        }

        tr:hover {
            background-color: #2e2e45;
        }

        .response-box {
            max-height: 100px;
            overflow-y: auto;
            white-space: pre-wrap;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            background: linear-gradient(to right, #ff00ff, #00fff7);
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .back-btn:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <a class="back-btn" href="index.php">← Back to Generator</a>
    <h1>📊 AI Content Logs</h1>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Prompt Type</th>
                <th>Prompt</th>
                <th>AI Response</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php $i = 1; while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= ucfirst($row['prompt_type']) ?></td>
                        <td><?= htmlspecialchars($row['prompt']) ?></td>
                        <td><div class="response-box"><?= htmlspecialchars($row['response']) ?></div></td>
                        <td><?= $row['created_at'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No content generated yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
