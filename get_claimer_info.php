<?php
include 'db.php';
session_start();

if (!isset($_POST['claimer_id'])) {
    echo json_encode(['error' => 'Invalid request']);
    exit();
}

$claimer_id = intval($_POST['claimer_id']);

$sql = "SELECT id, name, email, contact_info, profile_picture 
        FROM users 
        WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $claimer_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode(['error' => 'Claimer not found']);
    exit();
}

$user = $res->fetch_assoc();

echo json_encode([
    'name'   => $user['name'],
    'email'  => $user['email'],
    'contact'=> $user['contact_info'],
    'photo'  => !empty($user['profile_picture']) ? $user['profile_picture'] : ''
]);
