<?php
require_once("kobetsu_table.php"); // $pdo を取得

try {
    // kobetsu テーブルを削除
    $sql = "DROP TABLE IF EXISTS kobetsu";
    $pdo->exec($sql);
    echo "kobetsu テーブルを削除しました。";
} catch (PDOException $e) {
    echo "削除に失敗しました: " . $e->getMessage();
}
?>
