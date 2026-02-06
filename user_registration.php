<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新規登録 | ゴルフスコア管理</title>
    <style>
        body { background: #f4f7f6; font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 90%; max-width: 400px; }
        h2 { color: #27ae60; text-align: center; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; color: #666; font-size: 0.9rem; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem; margin-top: 1rem; }
        .back-link { text-align: center; margin-top: 1.5rem; font-size: 0.85rem; }
    </style>
</head>
<body>
<div class="container">
    <h2>👤 新規ユーザー登録</h2>
    <form action="user_insert.php" method="post">
        <div class="form-group">
            <label>お名前</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>ログインID</label>
            <input type="text" name="lid" required>
        </div>
        <div class="form-group">
            <label>パスワード</label>
            <input type="password" name="lpw" required>
        </div>
        <input type="hidden" name="kanri_flg" value="0">
        <button type="submit" class="btn">新規登録</button>
    </form>
    <div class="back-link">
        <a href="login.php" style="color: #7f8c8d; text-decoration: none;">← ログイン画面に戻る</a>
    </div>
</div>
</body>
</html>