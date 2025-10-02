<?php
require_once("kobetsu_table.php"); // これで $pdo が使えるようになる

$error = ""; // エラーメッセージ用

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $pass = $_POST["password"];

    // ユーザー検索（ID のみで確認）
    $sql = "SELECT * FROM kobetsu WHERE name = :name";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($pass, $user['password'])) {
        // ログイン成功 → m5_main.php にリダイレクト
        header("Location: keijiban.php");
        exit();
    } else {
        $error = "入力内容に間違いがあります";
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>ログインフォーム</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
/* 全体背景 */
body {
  margin: 0;
  padding: 0;
  background: #0d0d0d;
  font-family: "Segoe UI", sans-serif;
  color: #eee;
}

/* コンテナ中央配置 */
#contact-form {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100vh;
}

/* 見出し */
h2 {
  font-size: 28px;
  text-align: center;
  margin-bottom: 10px;
  color: #00ff88;
  letter-spacing: 2px;
}

/* エラーメッセージ */
#error-message {
  color: red;
  text-align: center;
  margin-bottom: 15px;
}

/* ログインフォーム */
#login {
  display: flex;
  flex-direction: column;
  gap: 18px;
  background: #111;
  padding: 40px;
  border-radius: 12px;
  box-shadow: 0 0 20px rgba(0,255,136,0.3);
  width: 300px;
}

/* ラベル */
#login label {
  font-weight: bold;
  color: #ccc;
  font-size: 14px;
}

/* 入力欄 */
#login input[type="text"],
#login input[type="password"] {
  padding: 10px;
  font-size: 16px;
  border: 2px solid #00ff88;
  border-radius: 6px;
  background: #000;
  color: #00ff88;
  outline: none;
  transition: 0.3s;
}

/* フォーカス時に光る */
#login input[type="text"]:focus,
#login input[type="password"]:focus {
  box-shadow: 0 0 8px #00ff88;
}

/* 送信ボタン */
#login input[type="submit"] {
  background: linear-gradient(135deg, #00ff88, #007744);
  color: black;
  font-weight: bold;
  border: none;
  padding: 12px;
  font-size: 16px;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.3s;
}

/* ボタンホバー */
#login input[type="submit"]:hover {
  background: linear-gradient(135deg, #00ffaa, #009955);
  box-shadow: 0 0 12px #00ff88;
}

/* 新規登録リンク */
.register-link {
  text-align: center;
  margin-top: 10px;
}

.register-link a {
  color: #00ff88;
  text-decoration: none;
  font-size: 14px;
  transition: 0.3s;
}

.register-link a:hover {
  text-decoration: underline;
  color: #00ffaa;
}
</style>
</head>
<body>
  <div id="contact-form">
    <h2>ログインフォーム</h2>

    <!-- エラーメッセージ表示 -->
    <?php if(!empty($error)): ?>
      <div id="error-message"><?php echo $error; ?></div>
    <?php endif; ?>

    <form id="login" method="POST" action="">
      <label for="name">ID:</label>
      <input type="text" id="name" name="name" required>

      <label for="password">パスワード：</label>
      <input type="password" id="password" name="password" required>
      
      <input type="submit" value="送信">

      <!-- 新規登録リンク -->
      <div class="register-link">
        <a href="shinkitouroku.php">新規登録はこちら</a>
      </div>
    </form>
  </div>
</body>
</html>
