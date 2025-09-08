<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Luas Segitiga (POST)</title>
    <style>
        body {
            background-color: #ffe6f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #660033;
            padding: 30px;
        }

        h2 {
            color: #cc0066;
            text-align: center;
        }

        form {
            background-color: #fff0f5;
            border: 2px solid #ff99cc;
            border-radius: 10px;
            padding: 20px;
            width: 300px;
            margin: 0 auto;
            box-shadow: 0 0 10px #ffb6c1;
        }

        input[type="number"], input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: 1px solid #ff99cc;
            border-radius: 5px;
            font-size: 16px;
        }

        input[type="submit"] {
            background-color: #ff66b2;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        input[type="submit"]:hover {
            background-color: #e0559e;
        }

        p {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            color: #99004d;
        }
    </style>
</head>
<body>
    <h2>Hitung Luas Segitiga (POST)</h2>
    <form method="POST" action="">
        Alas: <input type="number" name="alas" required>
        Tinggi: <input type="number" name="tinggi" required>
        <input type="submit" value="Hitung">
    </form>

    <?php
    if (isset($_POST['alas']) && isset($_POST['tinggi'])) {
        $alas = $_POST['alas'];
        $tinggi = $_POST['tinggi'];
        $luas = 0.5 * $alas * $tinggi;
        echo "<p>Luas segitiga = $luas</p>";
    }
    ?>
</body>
</html>