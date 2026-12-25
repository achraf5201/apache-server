<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $monTableau = [3, -1, 8, 0, -5, 12, 7, -2];
        $monTableau = array_filter($monTableau, fn($x) => $x > 0);
        print_r($monTableau);
        $monTableau = array_map(fn($x) => $x ** 2, $monTableau);
        print_r($monTableau);
        echo array_reduce($monTableau, fn($s, $x) => $s += $x, 0);
        array_walk($monTableau, fn($x, $idx) => printf("%d -> %d<br>", $idx, $x));
    ?>
</body>
</html>