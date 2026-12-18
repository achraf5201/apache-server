<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

        $etudiants = [
            "Yassine" => 14,
            "Khadija" => 18,
            "Amine" => 12
        ];
        $nombre_character = [];
        $keys = array_keys($etudiants);
        foreach ($keys as $key) {
            $nombre_character[$key] = strlen($key);
        }

        echo "name with length <br>";
        foreach ($nombre_character as $key => $value) {
            echo $key . " => " . $value . "<br>";
        }
        echo "<br>name with length >= 6 <br>";
        foreach ($nombre_character as $key => $value) {
            if (strlen($key) >= 6) {
                echo $key . " => " . $value . "<br>";
            }
        }

    ?>
</body>
</html>