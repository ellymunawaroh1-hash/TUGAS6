<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Volume Kubus (POST)</title>
    <style>
        body {
            background-color: #e6f7ff; /* biru pastel lembut */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #003366;
            padding: 30px;
        }

        h2 {
            color: #005580;
            text-align: center;
        }

        form {
            background-color: #f0faff;
            border: 2px solid #99d6ff;
            border-radius: 10px;
            padding: 20px;
            width: 300px;
            margin: 0 auto;
            box-shadow: 0 0 10px #b3e0ff;
        }

        input[type="number"], input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: 1px solid #99ccff;
            border-radius: 5px;
            font-size: 16px;
        }

        input[type="submit"] {
            background-color: #3399ff;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        input[type="submit"]:hover {
            background-color: #2b89e0;
        }

        p {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            color: #004466;
        }
    </style>
</head>
<body>
    <h2>Hitung Volume Kubus (POST)</h2>
    <form method="POST" action="">
        Sisi: <input type="number" name="sisi" required>
        <input type="submit" value="Hitung">
    </form>

    <?php
    if (isset($_POST['sisi'])) {
        $sisi = $_POST['sisi'];
        $volume = $sisi * $sisi * $sisi;
        echo "<p>Volume kubus = $volume</p>";
    }
    ?>
</body>
</html>