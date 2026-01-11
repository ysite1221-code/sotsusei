<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERAPRO - Professional Registration</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

    <div class="main-container">
        
        <header class="header">
            <h1 class="logo">ERAPRO</h1>
            <p class="tagline">The New Era of Professional</p>
            <p class="description">
                保険は、商品ではなく「人」で選ぶ時代へ。<br>
                あなたの物語と哲学を登録してください。
            </p>
        </header>

        <form method="POST" action="insert.php" class="form-container">
            
            <div class="form-group">
                <label for="name">Name <span class="label-jp">氏名</span></label>
                <input type="text" name="name" id="name" placeholder="例：山田 太郎" required>
            </div>

            <div class="form-group">
                <label for="title">Title <span class="label-jp">キャッチコピー</span></label>
                <input type="text" name="title" id="title" placeholder="例：人生を救う最後の砦" required>
                <p class="help-text">あなたを一言で表すプロフェッショナルとしての称号</p>
            </div>

            <div class="form-group">
                <label for="story">My Story <span class="label-jp">原体験・物語</span></label>
                <textarea name="story" id="story" rows="5" placeholder="なぜこの仕事を選んだのか？ あなたの原体験を教えてください。" required></textarea>
            </div>

            <div class="form-group">
                <label for="philosophy">Philosophy <span class="label-jp">価値観・哲学</span></label>
                <textarea name="philosophy" id="philosophy" rows="5" placeholder="顧客とどう向き合うか？ あなたの信念を記してください。" required></textarea>
            </div>

            <div class="btn-container">
                <input type="submit" value="プロフェッショナルとして登録" class="btn-primary">
            </div>

        </form>
        
        <div class="link-container">
            <a href="select.php" class="link-text">登録済みプロフェッショナル一覧へ</a>
        </div>
    </div>

</body>
</html>