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

        $etudiants["achraf"] = 20;
        $top_score = max($etudiants);
        $top_etudient = array_search($top_score, $etudiants);

        $moyenne = array_sum($etudiants) / count($etudiants);
        echo "Moyenne : " . $moyenne . "<br>";
        $sommeCarresEcarts = 0;
        foreach ($etudiants as $note) {
            $sommeCarresEcarts += ($note - $moyenne) ** 2;
        }

        $ecartType = sqrt($sommeCarresEcarts / count($etudiants));

        echo "Écart type : " . $ecartType;

        foreach ($etudiants as $etudiant => $note) {
            if ($note < 0 || $note > 20) {
                unset($etudiants[$etudiant]);
            }
        }
    ?>
</body>
</html>