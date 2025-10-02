<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>登録成功</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
body {
  margin: 0;
  padding: 0;
  background: #0d0d0d;
  font-family: "Segoe UI", sans-serif;
  color: #eee;
}

#container {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100vh;
}

h2 {
  font-size: 28px;
  text-align: center;
  margin-bottom: 15px;
  color: #00ff88;
  letter-spacing: 2px;
}

.message {
  font-size: 18px;
  color: #00ff88;
  text-align: center;
  margin-bottom: 20px;
}

.back-link a {
  color: #00ff88;
  text-decoration: none;
  font-size: 16px;
  transition: 0.3s;
}

.back-link a:hover {
  text-decoration: underline;
  color: #00ffaa;
}
</style>
</head>
<body>
  <div id="container">
    <h2>登録成功！</h2>
    <div class="message">
      新規登録が完了しました。<br>
      ログイン画面からログインしてください。
    </div>
    <div class="back-link">
      <a href="kobetsu.php">ログイン画面に戻る</a>
    </div>
  </div>
</body>
</html>
