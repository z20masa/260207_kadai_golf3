<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン | ゴルフスコア管理</title>
    <link rel="stylesheet" href="css/style.css"> <style>
        body { background: #f4f7f6; font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 90%; max-width: 400px; }
        h2 { color: #2c3e50; text-align: center; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; color: #666; font-size: 0.9rem; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2c3e50; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem; margin-top: 1rem; transition: background 0.3s; }
        button:hover { background: #34495e; }
        .toggle-link { text-align: center; margin-top: 1.5rem; font-size: 0.85rem; }
        .toggle-link a { color: #3498db; text-decoration: none; font-weight: bold; }
        .error-msg { color: #e74c3c; background: #fadbd8; padding: 10px; border-radius: 5px; font-size: 0.8rem; margin-bottom: 1rem; text-align: center; }
    </style>
</head>
<body>

<div class="container">
    <h2>⛳️ スコア管理</h2>

<?php if(isset($_GET['success'])): ?>
    <div style="color: #27ae60; text-align: center; margin-bottom: 10px;">登録が完了しました！</div>
<?php endif; ?>

    <?php if(isset($_GET['error'])): ?>
        <div class="error-msg">IDまたはパスワードが違います</div>
    <?php endif; ?>

    <div id="login-form">
        <form action="login_act.php" method="post">
            <div class="form-group">
                <label>ログインID</label>
                <input type="text" name="lid" required>
            </div>
            <div class="form-group">
                <label>パスワード</label>
                <input type="password" name="lpw" required>
            </div>
            <button type="submit">ログイン</button>
        </form>
        <div class="toggle-link">
            初めての方はこちら：<br>
            <a href="user_registration.php">新規ユーザー登録</a>
        </div>
    </div>
</div>

</body>
</html>