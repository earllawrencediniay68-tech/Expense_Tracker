<?php
// ============================================================
// hash.php — Password Hash Generator (Utility Tool)
// ============================================================
// Use this to generate a bcrypt hash for any password.
// IMPORTANT: Delete this file from your server after use!
// ============================================================

$hashed = '';
$password = 'earl123';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if ($password !== '') {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Hash Generator</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1rem;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 2rem;
            width: 100%;
            max-width: 520px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        }
        h2 {
            font-size: 1.4rem;
            margin-bottom: .3rem;
            color: #1a1a1a;
        }
        p.sub {
            font-size: .85rem;
            color: #777;
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            font-size: .85rem;
            font-weight: 600;
            margin-bottom: .4rem;
            color: #333;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: .65rem .9rem;
            border: 1.5px solid #ddd;
            border-radius: 8px;
            font-size: .95rem;
            margin-bottom: 1rem;
            outline: none;
            transition: border-color .2s;
        }
        input:focus { border-color: #c84b11; }
        button {
            width: 100%;
            padding: .7rem;
            background: #c84b11;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }
        button:hover { background: #a83a0d; }
        .result {
            margin-top: 1.5rem;
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 1rem;
        }
        .result label {
            font-size: .8rem;
            color: #555;
            margin-bottom: .4rem;
        }
        .hash-box {
            font-family: 'Courier New', monospace;
            font-size: .82rem;
            word-break: break-all;
            background: #1a1a1a;
            color: #4ade80;
            padding: .75rem 1rem;
            border-radius: 6px;
            margin-bottom: .75rem;
            user-select: all;
        }
        .copy-btn {
            width: auto;
            padding: .4rem 1rem;
            font-size: .82rem;
            background: #333;
            border-radius: 6px;
        }
        .copy-btn:hover { background: #555; }
        .warning {
            margin-top: 1.25rem;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 8px;
            padding: .75rem 1rem;
            font-size: .8rem;
            color: #92400e;
        }
        .warning strong { display: block; margin-bottom: .2rem; }

        /* how-to-use box */
        .howto {
            margin-top: 1.5rem;
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 8px;
            padding: .9rem 1rem;
            font-size: .82rem;
            color: #0c4a6e;
        }
        .howto strong { display: block; margin-bottom: .4rem; }
        .howto code {
            background: #e0f2fe;
            padding: .1rem .35rem;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
<div class="card">
    <h2>🔐 Password Hash Generator</h2>
    <p class="sub">Generates a secure bcrypt hash for use in your database.</p>

    <form method="POST" action="hash.php">
        <label for="password">Enter Password</label>
        <input type="text" id="password" name="password"
               placeholder="e.g. password123"
               value="<?= htmlspecialchars($password) ?>"
               autocomplete="off" required>
        <button type="submit">Generate Hash</button>
    </form>

    <?php if ($hashed !== ''): ?>
    <div class="result">
        <label>Bcrypt Hash (copy this into your database):</label>
        <div class="hash-box" id="hashOutput"><?= htmlspecialchars($hashed) ?></div>
        <button class="copy-btn" onclick="copyHash()">📋 Copy Hash</button>
    </div>

    <div class="howto">
        <strong>How to use this hash:</strong>
        Run this SQL in pgAdmin or psql to update your user's password:
        <br><br>
        <code>UPDATE users SET password = '<?= htmlspecialchars($hashed) ?>' WHERE username = 'demo_user';</code>
        <br><br>
        Or insert a new user:<br>
        <code>INSERT INTO users (username, password, full_name) VALUES ('your_username', '<?= htmlspecialchars($hashed) ?>', 'Your Name');</code>
    </div>
    <?php endif; ?>

    <div class="warning">
        <strong>⚠ Security Reminder:</strong>
        Delete <code>hash.php</code> from your server once you are done using it.
        Never leave utility scripts like this publicly accessible.
    </div>
</div>

<script>
function copyHash() {
    const text = document.getElementById('hashOutput').innerText;
    navigator.clipboard.writeText(text).then(() => {
        const btn = document.querySelector('.copy-btn');
        btn.textContent = '✅ Copied!';
        setTimeout(() => btn.textContent = '📋 Copy Hash', 2000);
    });
}
</script>
</body>
</html>