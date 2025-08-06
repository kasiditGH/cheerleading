<?php
// เชื่อมต่อฐานข้อมูล
$host = "localhost";
$username = "root";
$password = "";
$database = "competition_registration";




$conn = new mysqli($host, $username, $password, $database);
$conn->set_charset("utf8"); // รองรับภาษาไทย




if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}




// ตั้งค่า Header สำหรับ Excel
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=registrations_full_export.xls");
header("Pragma: no-cache");
header("Expires: 0");




// ใส่ BOM เพื่อให้ Excel อ่าน UTF-8 ได้
echo "\xEF\xBB\xBF";




// สร้างหัวตาราง
echo "<table border='1'>";
echo "<tr>
    <th>#</th>
    <th>submission_uid</th>
    <th>title</th>
    <th>first_name</th>
    <th>last_name</th>
    <th>gender</th>
    <th>dob</th>
    <th>club_name</th>
    <th>team_name</th>
    <th>id_card_no</th>
    <th>passport_no</th>
    <th>role</th>
    <th>trainer_phone</th>
    <th>trainer_email</th>
    <th>line_id</th>
    <th>competition_date</th>
    <th>division_type</th>
    <th>division_age</th>
    <th>teams</th>
    <th>role_in_team</th> <th>created_at</th>
</tr>";




// ดึงข้อมูลจากฐานข้อมูล
$sql = "SELECT * FROM registrations ORDER BY id ASC";
$result = $conn->query($sql);




$i = 1;
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$i}</td>
        <td>{$row['submission_uid']}</td>
        <td>{$row['title']}</td>
        <td>{$row['first_name']}</td>
        <td>{$row['last_name']}</td>
        <td>{$row['gender']}</td>
        <td>{$row['dob']}</td>
        <td>{$row['club_name']}</td>
        <td>{$row['team_name']}</td>
        <td>=\"{$row['id_card_no']}\"</td>
        <td>=\"{$row['passport_no']}\"</td>
        <td>{$row['role']}</td>
        <td>{$row['trainer_phone']}</td>
        <td>{$row['trainer_email']}</td>
        <td>{$row['line_id']}</td>
        <td>{$row['competition_date']}</td>
        <td>{$row['division_type']}</td>
        <td>{$row['division_age']}</td>
        <td>{$row['teams']}</td>
        <td>{$row['role_in_team']}</td> <td>{$row['created_at']}</td>
    </tr>";
    $i++;
}




echo "</table>";
$conn->close();
?>

