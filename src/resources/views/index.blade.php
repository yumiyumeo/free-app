<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <title>商品一覧</title>
</head>

<body>
    <header class="header">
        <div class="header_logo">
            COACHTECH
        </div>
        <div class="header_form">
            <form  class="search_box" action="" method="get">
                <input type="text" name="item" placeholder="なにをお探しですか？">
            </form>
        </div>
        <div class=submit_button>
            <div class="logout_button">
            <button class="logout_submit" type="submit">ログアウト</button>
            </div>
            <div class="mypage_button">
            <button class="mypage_submit" type="submit">マイページ</button>
            </div>
            <div class="exhibit_button">
            <button class="exhibit_submit" type="submit">出品</button>
            </div>
        </div>
    </header>
</body>
</html>