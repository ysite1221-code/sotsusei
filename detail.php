<?php
// 1. GETでidを取得
$id = $_GET["id"];

// 2. DB接続
include("function.php");
$pdo = db_conn();

// 3. データ取得SQL作成
// 1件だけ取得するので SELECT * FROM erapro WHERE id=:id
$sql = "SELECT * FROM erapro WHERE id=:id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$status = $stmt->execute();

// 4. データ表示
$row = "";
if ($status == false) {
    sql_error($stmt);
} else {
    // 1つのデータを取り出すときは fetch() でOK（ループ不要）
    $row = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERAPRO - Edit Profile</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="main-container">
        <header class="header">
            <h1 class="logo">ERAPRO</h1>
            <p class="tagline">プロフィール編集</p>
        </header>

        <form method="POST" action="update.php" class="form-container">
            
            <div class="form-group">
                <label for="name">Name <span class="label-jp">氏名</span></label>
                <input type="text" name="name" value="<?=h($row["name"])?>">
            </div>

            <div class="form-group">
                <label for="title">Title <span class="label-jp">キャッチコピー</span></label>
                <input type="text" name="title" value="<?=h($row["title"])?>">
            </div>

            <div class="form-group">
                <label for="story">My Story <span class="label-jp">原体験・物語</span></label>
                <textarea name="story" rows="5"><?=h($row["story"])?></textarea>
            </div>

            <div class="form-group">
                <label for="philosophy">Philosophy <span class="label-jp">価値観・哲学</span></label>
                <textarea name="philosophy" rows="5"><?=h($row["philosophy"])?></textarea>
            </div>

            <input type="hidden" name="id" value="<?=h($row["id"])?>">

            <div class="btn-container">
                <input type="submit" value="更新する" class="btn-primary">
            </div>

        </form>
        
        <div class="link-container">
            <a href="select.php" class="link-text">一覧に戻る</a>
        </div>
    </div>

</body>
</html>