<html lang="ja">
<head>
<meta charset="utf-8">
<meta name='viewport' content='width=320, initial-scale=1.0'>
<title>植物交流掲示板PB</title>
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
#container {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 20px;
}

/* 見出し */
h1, h2 {
    color: #00ff88;
    text-align: center;
    letter-spacing: 1px;
}

/* 警告メッセージ */
.warning {
    color: red;
    text-align: center;
    margin-bottom: 15px;
}

/* フォーム共通 */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    background: #111;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0,255,136,0.3);
    width: 320px;
    margin-bottom: 20px;
}

/* ラベル */
form strong {
    color: #ccc;
}

/* 入力欄 */
input[type="text"], input[type="password"], textarea {
    padding: 10px;
    font-size: 16px;
    border: 2px solid #00ff88;
    border-radius: 6px;
    background: #000;
    color: #00ff88;
    outline: none;
    transition: 0.3s;
}

/* フォーカス時 */
input[type="text"]:focus, input[type="password"]:focus, textarea:focus {
    box-shadow: 0 0 8px #00ff88;
}

/* 送信ボタン */
input[type="submit"] {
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
input[type="submit"]:hover {
    background: linear-gradient(135deg, #00ffaa, #009955);
    box-shadow: 0 0 12px #00ff88;
}

/* 投稿表示 */
.post {
    background: #111;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 10px;
    width: 320px;
    box-shadow: 0 0 10px rgba(0,255,136,0.2);
}

.post span {
    color: #00ff88;
}

hr {
    border: 0;
    height: 1px;
    background: #00ff88;
    margin: 10px 0;
}
/* ログイン画面に戻るリンクスタイル */
.back-link {
    color: #00ff88;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
}
.back-link:hover {
    color: #00ffaa;
    text-shadow: 0 0 5px #00ff88, 0 0 10px #00ff88, 0 0 15px #00ff88;
}
</style>
</head>
<body>
<div id="container">
    
    <div id="container">
  <!-- ログイン画面に戻るリンク -->
  <!-- ログイン画面に戻るリンク（中央寄せ） -->
<div style="width: 100%; text-align: center; margin-bottom: 10px;">
    <a href="kobetsu.php" class="back-link">ログイン画面に戻る</a>
</div>
<!-- 以下、既存のフォーム・投稿表示コード -->
<h1>植物交流掲示板PB (Plant-Bridge)</h1>
<span class="warning">パスワードは一度設定すると変更できません。ご注意ください。</span>

<?php
// サーバー接続
$dsn = 'mysql:dbname=dbname;host=localhost';
$user = 'username';
$password = 'password';
$pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING));

// 投稿処理
$id = "";
$name = "";
$comment = "";

if (!empty($_POST["name"]) && !empty($_POST["comment"]) && !empty($_POST["password"])) {
    $name = $_POST["name"];
    $comment = $_POST["comment"];
    $passwordHash = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $id = isset($_POST["ID"]) ? $_POST["ID"] : "";

    if ($id === "") {
        $sql = "INSERT INTO keiji (name, comment, password) VALUES (:name, :comment, :password)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':comment', $comment);
        $stmt->bindParam(':password', $passwordHash);
        $stmt->execute();
    } else {
        $sql = "UPDATE keiji SET name=:name, comment=:comment, time=NOW() WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':comment', $comment);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
}

// 削除処理
if(!empty($_POST["remove"]) && !empty($_POST["pass1"])) {
    $remove = $_POST["remove"];
    $pass1 = $_POST["pass1"];
    $sql = "SELECT password FROM keiji WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $remove, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && password_verify($pass1, $row['password'])) {
        $sql = "DELETE FROM keiji WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $remove, PDO::PARAM_INT);
        $stmt->execute();
        $pdo->query("ALTER TABLE keiji AUTO_INCREMENT = 1");
    }
}

// 編集フォーム
if(!empty($_POST["compile"]) && !empty($_POST["pass2"])) {
    $compile = $_POST["compile"];
    $pass2 = $_POST["pass2"];
    $sql = "SELECT * FROM keiji WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $compile, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && password_verify($pass2, $row['password'])) {
        $id = $row['id'];
        $name = $row['name'];
        $comment = $row['comment'];
    }
}
?>

<!-- 新規投稿フォーム -->
<form method="POST" action="">
<strong>件名：</strong>
<input type="text" name="name" value="<?php echo $name ?>"><br>

<strong>相談内容：</strong>
<textarea name="comment" rows="5" cols="35"><?php echo $comment ?></textarea><br>

<strong>パスワード：</strong>
<input type="password" name="password"><br>

<input type="submit" name="submit" value="送信">
<input type="hidden" name="ID" value="<?php echo $id ?>">
</form>

<!-- 削除フォーム -->
<form method="POST" action="">
<strong>削除番号：</strong>
<input type="text" name="remove"><br>
<strong>パスワード：</strong>
<input type="password" name="pass1"><br>
<input type="submit" name="submit" value="削除">
</form>

<!-- 編集フォーム -->
<form method="POST" action="">
<strong>編集番号：</strong>
<input type="text" name="compile"><br>
<strong>パスワード：</strong>
<input type="password" name="pass2"><br>
<input type="submit" name="submit" value="編集">
</form>

<?php
// 投稿表示
$sql = "SELECT * FROM keiji ORDER BY id ASC";
$stmt = $pdo->query($sql);
$results = $stmt->fetchAll();

foreach ($results as $row) {
    echo '<div class="post">';
    echo '<span>投稿番号:</span> '.$row['id'].'<br>';
    echo '<span>件名:</span> '.$row['name'].'<br>';
    echo '<span>相談内容:</span><br>'.nl2br(htmlspecialchars($row['comment'])).'<br>';
    echo '<span>時間:</span> '.$row['time'];
    echo '</div>';
}
?>

</div>
</body>
</html>
