<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>

  <h1>
    <?php
    // 変数の頭には「$」をつける
    $isPremium = true;

    // if文の形はJSとほぼ一緒！
    if ($isPremium === true) {
      echo "プレミアム会員様、こんにちは！";
    } else {
      echo "ゲスト様、こんにちは！";
    }
    ?>
  </h1>

  <?php
  $a = 100;
  $b = 2;
  $str = "AAA" . ($a * $b);
  echo $str;
  ?>

</body>

</html>