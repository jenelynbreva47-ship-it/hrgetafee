<?php
require_once 'config.php';
require_once 'auth.php';
require_login();
$pdo = db();

$employee_id = isset($_POST['employee_id']) ? intval($_POST['employee_id']) : 0;
$employee_number = trim($_POST['employee_number'] ?? '');
$action = $_POST['action'] ?? '';
$date = date('Y-m-d');

if (!$employee_id && $employee_number !== '') {
    $stmt = $pdo->prepare("SELECT id FROM employees WHERE employee_number = :num LIMIT 1");
    $stmt->execute(['num'=>$employee_number]);
    $row = $stmt->fetch();
    if ($row) $employee_id = $row['id'];
    else {
        echo json_encode(['status'=>'error','message'=>'Employee number not found']);
        exit;
    }
}

if (!$employee_id) {
    echo json_encode(['status'=>'error','message'=>'Employee not specified']);
    exit;
}

if ($action === 'timein') {
    $stmt = $pdo->prepare("SELECT id FROM attendance WHERE employee_id=:e AND date=:d");
    $stmt->execute(['e'=>$employee_id,'d'=>$date]);
    $row = $stmt->fetch();
    if ($row) {
        $stmt = $pdo->prepare("UPDATE attendance SET time_in = :t, recorded_by = :r WHERE id = :id");
        $stmt->execute(['t'=>date('H:i:s'),'r'=>current_user_id(),'id'=>$row['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO attendance (employee_id,date,time_in,recorded_by) VALUES (:e,:d,:t,:r)");
        $stmt->execute(['e'=>$employee_id,'d'=>$date,'t'=>date('H:i:s'),'r'=>current_user_id()]);
    }
    echo json_encode(['status'=>'ok','action'=>'timein','time'=>date('H:i:s')]);
    exit;
} elseif ($action === 'timeout') {
    $stmt = $pdo->prepare("SELECT id FROM attendance WHERE employee_id=:e AND date=:d");
    $stmt->execute(['e'=>$employee_id,'d'=>$date]);
    $row = $stmt->fetch();
    if ($row) {
        $stmt = $pdo->prepare("UPDATE attendance SET time_out = :t, recorded_by = :r WHERE id = :id");
        $stmt->execute(['t'=>date('H:i:s'),'r'=>current_user_id(),'id'=>$row['id']]);
        echo json_encode(['status'=>'ok','action'=>'timeout','time'=>date('H:i:s')]);
    } else {
        // insert with time_out only
        $stmt = $pdo->prepare("INSERT INTO attendance (employee_id,date,time_out,recorded_by) VALUES (:e,:d,:t,:r)");
        $stmt->execute(['e'=>$employee_id,'d'=>$date,'t'=>date('H:i:s'),'r'=>current_user_id()]);
        echo json_encode(['status'=>'ok','action'=>'timeout','time'=>date('H:i:s')]);
    }
    exit;
} else {
    echo json_encode(['status'=>'error','message'=>'Invalid action']);
    exit;
}
?>