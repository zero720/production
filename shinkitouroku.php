<?php
$dsn = 'mysql:dbname=dbname;host=localhost';
$user = 'username';
$password = 'password';
$pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING));

$error = ""; // エラーメッセージ用

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $pass = $_POST["password"];

    if (!empty($name) && !empty($pass)) {
        // パスワードをハッシュ化
        $hashedPass = password_hash($pass, PASSWORD_DEFAULT);

        // データベースに保存
        $sql = "INSERT INTO kobetsu (name, password) VALUES (:name, :password)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':password', $hashedPass, PDO::PARAM_STR);

        try {
            $stmt->execute();
            // 登録成功 → seikou.php にリダイレクト
            header("Location: seikou.php");
            exit();
        } catch (PDOException $e) {
            $error = "IDが既に存在します";
        }
    } else {
        $error = "入力内容に漏れがあります";
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>新規登録フォーム</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
body {
  margin: 0;
  padding: 0;
  background: #0d0d0d;
  font-family: "Segoe UI", sans-serif;
  color: #eee;
}

#contact-form {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100vh;
}

h2 {
  font-size: 28px;
  text-align: center;
  margin-bottom: 10px;
  color: #00ff88;
  letter-spacing: 2px;
}

#error-message {
  color: red;
  text-align: center;
  margin-bottom: 15px;
}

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

#login label {
  font-weight: bold;
  color: #ccc;
  font-size: 14px;
}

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

#login input[type="text"]:focus,
#login input[type="password"]:focus {
  box-shadow: 0 0 8px #00ff88;
}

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

#login input[type="submit"]:hover {
  background: linear-gradient(135deg, #00ffaa, #009955);
  box-shadow: 0 0 12px #00ff88;
}

.back-link {
  text-align: center;
  margin-top: 10px;
}

.back-link a {
  color: #00ff88;
  text-decoration: none;
  font-size: 14px;
  transition: 0.3s;
}

.back-link a:hover {
  text-decoration: underline;
  color: #00ffaa;
}
</style>
</head>
<body>
  <div id="contact-form">
    <h2>新規登録フォーム</h2>

    <?php if(!empty($error)): ?>
      <div id="error-message"><?php echo $error; ?></div>
    <?php endif; ?>

    <form id="login" method="POST" action="">
      <label for="name">ID:</label>
      <input type="text" id="name" name="name" required>

      <label for="password">パスワード：</label>
      <input type="password" id="password" name="password" required>

      <input type="submit" value="送信">

      <div class="back-link">
        <a href="kobetsu.php">ログイン画面に戻る</a>
      </div>
    </form>
  </div>
</body>
</html>
