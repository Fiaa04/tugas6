<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Luas Segitiga</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 320px;
            text-align: center;
        }
        h2 {
            color: #333;
        }
        input[type="number"] {
            width: 90%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        input[type="submit"] {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        input[type="submit"]:hover {
            background: #0056b3;
        }
        .hasil {
            margin-top: 15px;
            padding: 12px;
            background: #e9f7ef;
            border: 1px solid #28a745;
            border-radius: 8px;
            color: #155724;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hitung Luas Segitiga</h2>
        <form method="GET">
            <input type="number" name="alas" placeholder="Masukkan Alas" min="1" step="any" required><br>
            <input type="number" name="tinggi" placeholder="Masukkan Tinggi" min="1" step="any" required><br>
            <input type="submit" value="Hitung">
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['alas']) && isset($_GET['tinggi'])) {
            $alas = floatval($_GET['alas']);
            $tinggi = floatval($_GET['tinggi']);

            if ($alas > 0 && $tinggi > 0) {
                $luas = 0.5 * $alas * $tinggi;
                echo "<div class='hasil'>Luas Segitiga = " . htmlspecialchars($luas) . "</div>";
            } else {
                echo "<div class='hasil' style='background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;'>Masukkan angka yang valid!</div>";
            }
        }
        ?>
    </div>
</body>
</html>
