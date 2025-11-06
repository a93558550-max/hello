<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบคำนวณค่าไฟ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: #fff;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 100%;
            text-align: center;
        }
        h1 {
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 8px;
        }
        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
        h2 {
            color: #333;
            margin-top: 20px;
        }
        .result {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ระบบคำนวณค่าไฟ</h1>
        <form method="post" action="">
            <label for="unit">กรอกหน่วยการใช้ไฟฟ้า:</label>
            <input type="number" id="unit" name="unit" step="0.01" required>
            <input type="submit" value="คำนวณ">
        </form>
        <a href="yy.php" class="button logout-button">logout</a>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {   
            $unit = $_POST['unit'];
            
            
            $rate_per_unit = 4.50; 
            
           // คำนวณค่าไฟ
            $total_cost = $unit * $rate_per_unit;
            
           // แสดงผลลัพธ์
            echo "<div class='result'>";
            echo "<h2>ผลลัพธ์:</h2>";
            echo "<p>จำนวนหน่วยที่ใช้: " . htmlspecialchars($unit) . " kWh</p>";
            echo "<p>อัตราค่าไฟฟ้า: " . number_format($rate_per_unit, 2) . " บาทต่อหน่วย</p>";
            echo "<p>ค่าไฟฟ้ารวม: " . number_format($total_cost, 2) . " บาท</p>";
            echo "</div>";
        }
        ?>
    </div> 
</body>
</html>