<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        function prixPhotocopiesIf($nombre) {
            if ($nombre <= 10) {
                return $nombre * 0.60;
            } elseif ($nombre <= 30) {
                return 10 * 0.60 + ($nombre - 10) * 0.50;
            } else {
                return 10 * 0.60 + 20 * 0.50 + ($nombre - 30) * 0.40;
            }
        }
        function prixPhotocopiesSwitch($nombre) {
            switch (true) {
                case ($nombre <= 10):
                    return $nombre * 0.60;

                case ($nombre <= 30):
                    return 10 * 0.60 + ($nombre - 10) * 0.50;

                default:
                    return 10 * 0.60 + 20 * 0.50 + ($nombre - 30) * 0.40;
            }
        }
        function prixPhotocopiesMatch($nombre) {
            return match (true) {
                $nombre <= 10 => $nombre * 0.60,
                $nombre <= 30 => 10 * 0.60 + ($nombre - 10) * 0.50,
                default       => 10 * 0.60 + 20 * 0.50 + ($nombre - 30) * 0.40,
            };
        }
    ?>
</body>
</html>