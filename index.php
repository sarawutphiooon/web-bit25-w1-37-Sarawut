<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>work 1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>งานที่ 1 ศรายุธ ผิวอ่อน เลขที่ 37 BIT.2/5</h1>

    <a href="while.php" class="nav-btn">While Loop →</a>

    <form action="">
        <label for="num">เลขแม่สูตรคูณ</label>
        <input type="number" name="num" id="num" placeholder="เช่น 3">
        <input type="submit" value="คำนวณ">
    </form>

    <?php
        if(isset($_GET["num"])){
            $num = $_GET["num"];

            $colors = ['#ff6b6b', '#ffa94d', '#ffd43b', '#69db7c', '#74c0fc', '#748ffc', '#da77f2'];
            shuffle($colors);

            echo '<p class="result-title">สูตรคูณแม่ ' . $num . '</p>';
            echo '<div class="result-grid">';

            for($i = 1; $i <= 12; $i++){
                $color = $colors[($i - 1) % 7];
                echo '<div class="result-box" style="background-color:' . $color . ';">';
                echo $num . " × " . $i . " = " . $num * $i;
                echo '</div>';
            }

            echo '</div>';
        }
    ?>

</body>
</html>