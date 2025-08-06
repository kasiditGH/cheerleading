<?php
header('Content-Type: application/json');


// ตั้งค่าการเชื่อมต่อฐานข้อมูล
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'competition_registration';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'เชื่อมต่อฐานข้อมูลไม่สำเร็จ']);
    exit;
}


// รับข้อมูลจาก POST request
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'ไม่พบข้อมูลที่ส่งมา']);
    exit;
}


// แยกข้อมูล
$submission_uid = uniqid('reg_');
$info = $data['personalInfo'];
$role = $data['role']; // ค่าหลัก: 'competitor' หรือ 'coach'
$registrations = $data['registrations'];


// เตรียมคำสั่ง SQL
$stmt = $conn->prepare("
    INSERT INTO registrations (
        submission_uid, title, first_name, last_name, gender, dob,
        club_name, team_name, id_card_no, passport_no, role,
        trainer_phone, trainer_email, line_id,
        competition_date, division_type, division_age, teams, role_in_team,
        created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
");


if (!$stmt) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'เตรียม statement ไม่สำเร็จ: ' . $conn->error]);
    exit;
}


// วนลูปเพื่อบันทึกข้อมูลการลงทะเบียนแต่ละรายการ
foreach ($registrations as $r) {
    $trainerPhone = $r['trainerPhoneNumber'] ?? null;
    $trainerEmail = $r['trainerEmail'] ?? null;
    $lineId = $r['lineId'] ?? null;
    $teamsJson = json_encode($r['teams'] ?? []);
    // ดึงค่า 'ตัวจริง/ตัวสำรอง' จากโค้ดฝั่ง Client
    $roleInTeam = $r['role'] ?? null;


    // ✅ แก้ไขส่วนนี้: เปลี่ยนจำนวน 's' จาก 20 ตัว เป็น 19 ตัว
    $stmt->bind_param(
        'sssssssssssssssssss',
        $submission_uid,
        $info['title'],
        $info['firstName'],
        $info['lastName'],
        $info['gender'],
        $info['dob'],
        $info['clubName'],
        $info['teamName'],
        $info['idCardNo'],
        $info['passportNo'],
        $role, // บทบาทหลัก: 'competitor' หรือ 'coach'
        $trainerPhone,
        $trainerEmail,
        $lineId,
        $r['competitionDate'],
        $r['divisionType'],
        $r['divisionAge'],
        $teamsJson,
        $roleInTeam // บทบาทในทีม: 'ตัวจริง' หรือ 'ตัวสำรอง'
    );


    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'บันทึกข้อมูลไม่สำเร็จ: ' . $stmt->error]);
        exit;
    }
}


// ส่งการตอบกลับเมื่อสำเร็จ
echo json_encode([
    'status' => 'success',
    'message' => 'ลงทะเบียนสำเร็จ',
    'submission_uid' => $submission_uid
]);


// ปิดการเชื่อมต่อ
$stmt->close();
$conn->close();

