<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แม่สูตรคูณ (While loop)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>งานที่ 1 ศรายุธ ผิวอ่อน เลขที่ 37 BIT.2/5</h2>

    <a href="index.php" class="nav-btn">← Index</a>

    <hr>

    <form method="get">
        <label for="num">กรอกแม่สูตรคูณ</label>
        <input type="number" name="num" id="num" required>
        <input type="submit" value="คำนวณ">
    </form>

    <hr>

    <?php

    if (isset($_GET["num"])) {
        $num = $_GET["num"];

        $colors = ['#ff6b6b', '#ffa94d', '#ffd43b', '#69db7c', '#74c0fc', '#748ffc', '#da77f2'];
        shuffle($colors);

        echo '<p class="result-title">สูตรคูณแม่ ' . $num . '</p>';
        echo '<div class="result-grid">';

        $i = 1;
        while ($i <= 12) {
            $result = $num * $i;
            $color = $colors[($i - 1) % 7];
            echo '<div class="result-box" style="background-color:' . $color . ';">';
            echo "$num × $i = $result";
            echo '</div>';
            $i++;
        }

        echo '</div>';
    }

    ?>

</body>
</html>
