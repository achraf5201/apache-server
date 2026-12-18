


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #1e293b;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            width: 350px;
            padding: 35px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        h1 {
            color: #1e293b;
            margin-bottom: 20px;
        }

        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 15px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        a {
            display: block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        a:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

    <?php
        function read_from_file($filename){
            $json = file_get_contents($filename);
            return json_decode($json, true) ?? [];
        }

        function write_in_file($filename, $data){
            $data = json_encode($data, JSON_PRETTY_PRINT);
            file_put_contents($filename, $data);
        }

        $message = "";
        $status = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") { 

            $filename = "data.json";
            $data = read_from_file($filename);

            $existingNames = array_column($data, "name");

            if (in_array($_POST["name"], $existingNames)){
                $message = "This name already exists.";
                $status = "error";
            }
            else{
                $data[] = $_POST;
                write_in_file($filename, $data);

                $message = "Your request was submitted successfully!";
                $status = "success";
            }
        }
        else {
            header("Location: index.html");
            exit;
        }
    ?>

    <div class="container">

        <h1>Registration Result</h1>

        <div class="message <?= $status ?>">
            <?= htmlspecialchars($message) ?>
        </div>

        <a href="index.html">Go Back</a>

    </div>

</body>
</html>
