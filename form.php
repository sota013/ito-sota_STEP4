<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>フォーム入力</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>フォーム入力</h1>
    <form action="confirm.php" method="post">
        <label for="username">名前:</label>
        <input type="text" id="username" name="username"><br>

        <label for="age">年齢:</label>
        <input type="number" id="age" name="age" min="0" max="150"><br>

        <label for="phone">電話番号:</label>
        <input type="text" id="phone" name="phone"><br>

        <label for="email">メールアドレス:</label>
        <input type="text" id="email" name="email"><br>

        <label for="address">住所:</label>
        <input type="text" id="address" name="address"><br>

        <label for="message">質問:</label>
        <textarea id="message" name="message" rows="1"></textarea><br>

        <label for="gender">性別</label>
        <select id="gender" name="gender">
            <option value="">選択してください</option>
            <option value="男性">男性</option>
            <option value="女性">女性</option>
        </select><br>
        
        <button type="submit">送信</button>
    </form>
</body>
</html>
