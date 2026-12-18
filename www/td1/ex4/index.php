<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        function anonymiserEmail($email) {
            $parties = explode("@", $email);
            $name = $parties[0];
            $domaine = $parties[1];
            if (strlen($name) > 5) {
                $part1 = substr($name, 0, 2);
                $part2 = substr($name, strlen($name) - 2, 2);
                return $part1 . "*******" . $part2 . $domaine;
            }
            else {
                $part1 = substr($name, 0, 2);
                return $part1 . "*******" . $domaine;
            }
        }
        echo anonymiserEmail("achraf@gmail.com");
        echo "<br>";
        echo anonymiserEmail("achra@gmail.com");

    ?>
</body>
</html>