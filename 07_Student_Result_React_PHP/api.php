<?php
// CORS Headers - MUST be before any output
if (isset($_SERVER['HTTP_ORIGIN'])) {
    header('Access-Control-Allow-Origin: ' . $_SERVER['HTTP_ORIGIN']);
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
    header('Access-Control-Allow-Headers: Content-Type, Accept, Authorization');
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Max-Age: 86400');
}

header('Content-Type: application/json');

// Handle OPTIONS preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit(json_encode(['status' => 'ok']));
}

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'vit_results';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Connection failed: ' . $conn->connect_error]);
    exit();
}

$conn->set_charset("utf8");
$conn->query("CREATE DATABASE IF NOT EXISTS vit_results");
$conn->select_db('vit_results');

$conn->query("CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    course VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject VARCHAR(50),
    mse INT,
    ese INT,
    total INT,
    status VARCHAR(10),
    FOREIGN KEY(student_id) REFERENCES students(id)
)");

$action = $_GET['action'] ?? '';

if ($action === 'save') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $name = $conn->real_escape_string($data['name']);
    $course = $conn->real_escape_string($data['course']);
    $marks = $data['marks'];
    
    $conn->query("INSERT INTO students (name, course) VALUES ('$name', '$course')");
    $student_id = $conn->insert_id;
    
    foreach ($marks as $subject => $values) {
        $mse = (int)$values[0];
        $ese = (int)$values[1];
        $total = $mse + $ese;
        $status = $total >= 40 ? 'Pass' : 'Fail';
        
        $conn->query("INSERT INTO results (student_id, subject, mse, ese, total, status) 
                    VALUES ($student_id, '$subject', $mse, $ese, $total, '$status')");
    }
    
    echo json_encode(['success' => true, 'student_id' => $student_id]);
}

elseif ($action === 'get_results') {
    $student_id = (int)($_GET['id'] ?? 0);
    
    $student = $conn->query("SELECT * FROM students WHERE id=$student_id")->fetch_assoc();
    $results = $conn->query("SELECT * FROM results WHERE student_id=$student_id")->fetch_all(MYSQLI_ASSOC);
    
    echo json_encode(['student' => $student, 'results' => $results]);
}

elseif ($action === 'list_results') {
    $results = $conn->query("SELECT * FROM students ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
    echo json_encode(['results' => $results]);
}

$conn->close();
?>
