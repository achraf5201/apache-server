<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

        function format1($date){
            $j = str_pad($date["jour"], 2, "0", STR_PAD_LEFT);
            $m = str_pad($date["mois"], 2, "0", STR_PAD_LEFT);
            $a = str_pad($date["annee"], 2, "0", STR_PAD_LEFT);
            return "{$j}/{$m}/{$a}";
        }
        function format2($date){
            $j = str_pad($date["jour"], 2, "0", STR_PAD_LEFT);
            $m = str_pad($date["mois"], 2, "0", STR_PAD_LEFT);
            $a = str_pad($date["annee"], 2, "0", STR_PAD_LEFT);
            return "{$j}-{$m}-{$a}";
        }
        function format3($date, $mois){
            $j = str_pad($date["jour"], 2, "0", STR_PAD_LEFT);
            $m = $mois[$date["mois"] - 1];
            $a = str_pad($date["annee"], 2, "0", STR_PAD_LEFT);
            return "{$j} {$m} {$a}";
        }
        function format4($date, $mois){
            $j = str_pad($date["jour"], 2, "0", STR_PAD_LEFT);
            $m = substr($mois[$date["mois"] - 1], 0, 3);
            $a = str_pad($date["annee"], 2, "0", STR_PAD_LEFT);
            return "{$j}/{$m}/{$a}";
        }

        $mois = ["Janvier", "Fevrier", "Mars", "Avril", "Mai", "Juin", "Juillet", "Aout", "Septembre", "Octobre", "Novembre", "Décembre"];
        $date = ["jour" => 30, "mois" => 9, "annee" => 2026];

        echo format1($date);
        echo "<br>";
        echo format2($date);
        echo "<br>";
        echo format3($date, $mois);
        echo "<br>";
        echo format4($date, $mois);
    ?>
</body>
</html>
