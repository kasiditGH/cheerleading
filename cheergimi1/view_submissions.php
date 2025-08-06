<?php
// เชื่อมต่อฐานข้อมูล (Connect to the database)
$conn = new mysqli("localhost", "root", "", "competition_registration");
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error . " (Database connection failed: " . $conn->connect_error . ")");
}

// รับค่าจาก URL (Get values from URL)
$club_name = isset($_GET['club']) ? $conn->real_escape_string($_GET['club']) : '';
$team_name = isset($_GET['team']) ? $conn->real_escape_string($_GET['team']) : '';
$name_search = isset($_GET['name']) ? $conn->real_escape_string($_GET['name']) : '';

// สร้างเงื่อนไขการค้นหา (Build search conditions)
$where_clauses = [];
if ($club_name !== '') {
    $where_clauses[] = "club_name LIKE '%$club_name%'";
}
if ($team_name !== '') {
    $where_clauses[] = "team_name LIKE '%$team_name%'";
}
if ($name_search !== '') {
    $where_clauses[] = "(first_name LIKE '%$name_search%' OR last_name LIKE '%$name_search%')";
}

$where_sql = '';
if (!empty($where_clauses)) {
    $where_sql = ' WHERE ' . implode(' AND ', $where_clauses);
}

// คำสั่ง SQL (SQL query)
$sql = "SELECT * FROM registrations" . $where_sql . " ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ดูข้อมูลย้อนหลังทั้งหมด (View all historical data)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0056b3;
            --secondary-color: #f0f8ff;
            --text-color: #333;
            --header-bg-color: #1976d2;
            --border-color: #ddd;
            --shadow-color: rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Sarabun', sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f7f9;
            color: var(--text-color);
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px var(--shadow-color);
        }

        h2 {
            text-align: center;
            color: var(--header-bg-color);
            margin-bottom: 30px;
            font-weight: 600;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-color);
            display: inline-block;
            margin-left: 50%;
            transform: translateX(-50%);
        }
        
        /* ปรับปรุง CSS สำหรับฟอร์มค้นหา (Improved CSS for the search form) */
        .search-form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 25px;
            padding: 15px;
            background: var(--secondary-color);
            border-radius: 8px;
            gap: 15px;
        }

        .search-form .input-group {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            min-width: 220px;
        }

        .search-form .input-group label {
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--primary-color);
            white-space: nowrap;
        }

        .search-form input[type="text"] {
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            width: 100%;
            box-sizing: border-box; /* ทำให้ padding ไม่เพิ่มความกว้าง (Padding doesn't increase width) */
            font-size: 16px;
        }
        
        .search-form .button-group {
            display: flex;
            flex-grow: 1;
            gap: 10px;
            align-self: flex-end; /* จัดปุ่มให้ชิดด้านล่างของฟอร์ม (Align buttons to the bottom of the form) */
            margin-top: 25px; /* เพิ่มระยะห่างด้านบนเพื่อจัดแนวกับ input (Add top margin to align with inputs) */
        }
        
        .search-form button, .search-form a.button {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
            white-space: nowrap;
            transition: background-color 0.3s ease;
            flex-grow: 1;
            text-align: center;
        }

        .search-form button {
            background-color: var(--primary-color);
        }

        .search-form button:hover {
            background-color: #004494;
        }

        .search-form a.button.secondary {
            background-color: #6c757d;
        }

        .search-form a.button.secondary:hover {
            background-color: #5a6268;
        }

        .search-form a.button.export {
            background-color: #28a745;
        }

        .search-form a.button.export:hover {
            background-color: #218838;
        }

        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            min-width: 800px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px var(--shadow-color);
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
            white-space: nowrap;
        }

        th {
            background-color: var(--header-bg-color);
            color: white;
            font-weight: 600;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tr:hover {
            background-color: var(--secondary-color);
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            background: #fff;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 18px;
            color: #888;
        }

        .footer-links {
            text-align: center;
            margin-top: 30px;
        }

        .footer-links a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            text-decoration: underline;
            color: #004494;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📄 ข้อมูลการลงทะเบียนย้อนหลัง (Historical Registration Data)</h2>

    <form method="get" class="search-form">
        <div class="input-group">
            <label>ค้นหาชื่อผู้ลงทะเบียน: (Search by name)</label>
            <input type="text" name="name" value="<?= htmlspecialchars($name_search) ?>" placeholder="ระบุชื่อหรือนามสกุล... (Specify first or last name...)">
        </div>
        
        <div class="input-group">
            <label>ค้นหาชื่อสโมสร: (Search by club name)</label>
            <input type="text" name="club" value="<?= htmlspecialchars($club_name) ?>" placeholder="ระบุชื่อสโมสร... (Specify club name...)">
        </div>
        
        <div class="input-group">
            <label>ค้นหาชื่อทีม: (Search by team name)</label>
            <input type="text" name="team" value="<?= htmlspecialchars($team_name) ?>" placeholder="ระบุชื่อทีม... (Specify team name...)">
        </div>
        
        <div class="button-group">
            <button type="submit">🔍 ค้นหา (Search)</button>
            <a href="view_submissions.php" class="button secondary">แสดงข้อมูลทั้งหมด (Show all data)</a>
            <a href="export_excel.php" class="button export">📥 Export (Excel)</a>
        </div>
    </form>

    <div class="table-container">
        <?php
        if ($result->num_rows > 0) {
            echo "<table><thead><tr>";
            // แสดงชื่อ field ทั้งหมดจาก metadata (Show all field names from metadata)
            while ($fieldinfo = $result->fetch_field()) {
                echo "<th>" . htmlspecialchars($fieldinfo->name) . "</th>";
            }
            echo "</tr></thead><tbody>";

            // แสดงข้อมูล row-by-row (Display data row-by-row)
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                foreach ($row as $value) {
                    echo "<td>" . htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</td>";
                }
                echo "</tr>";
            }

            echo "</tbody></table>";
        } else {
            echo "<p class='no-data'>ไม่พบข้อมูลที่ตรงกับคำค้นหา (No data found matching the search criteria)</p>";
        }

        $conn->close();
        ?>
    </div>

    <p class="footer-links">
        🔙 <a href="index.html">กลับหน้าหลัก (ฟอร์มลงทะเบียน) (Back to main page (registration form))</a>
    </p>
</div>

</body>
</html>