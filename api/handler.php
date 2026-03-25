<?php
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

$action = $_POST['action'];

if ($action === 'login') {
    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);
    $stmt  = $db->prepare("SELECT id, nama, email FROM users WHERE email=? AND password=?");
    $stmt->bind_param('ss', $email, $pass);
    $stmt->execute();
    $res  = $stmt->get_result();
    $user = $res->fetch_assoc();
    if ($user) {
        echo json_encode(['ok' => true, 'user' => $user]);
    } else {
        echo json_encode(['ok' => false, 'msg' => 'Email atau password salah.']);
    }
    exit;
}

if ($action === 'register') {
    $nama  = trim($_POST['nama']);
    $dob   = $_POST['dob'];
    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);
    $check = $db->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param('s', $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        echo json_encode(['ok' => false, 'msg' => 'Email sudah terdaftar.']);
        exit;
    }
    $stmt = $db->prepare("INSERT INTO users (nama, tanggal_lahir, email, password) VALUES (?,?,?,?)");
    $stmt->bind_param('ssss', $nama, $dob, $email, $pass);
    $stmt->execute();
    echo json_encode(['ok' => true]);
    exit;
}

if ($action === 'get_cycles') {
    $uid = intval($_POST['user_id']);
    $res = $db->query("SELECT * FROM siklus WHERE user_id=$uid ORDER BY tanggal_mulai ASC");
    $data = [];
    while ($row = $res->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode(['ok' => true, 'data' => $data]);
    exit;
}

if ($action === 'save_cycle') {
    $uid   = intval($_POST['user_id']);
    $id    = intval($_POST['id']);
    $start = $_POST['start'];
    $end   = $_POST['end'];
    $cycle = intval($_POST['cycle']);
    $sym   = $_POST['symptom'];
    $note  = $_POST['note'];
    if ($id) {
        $stmt = $db->prepare("UPDATE siklus SET tanggal_mulai=?,tanggal_selesai=?,siklus=?,gejala=?,catatan=? WHERE id=? AND user_id=?");
        $stmt->bind_param('ssissii', $start, $end, $cycle, $sym, $note, $id, $uid);
    } else {
        $stmt = $db->prepare("INSERT INTO siklus (user_id,tanggal_mulai,tanggal_selesai,siklus,gejala,catatan) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param('ississ', $uid, $start, $end, $cycle, $sym, $note);
    }
    $stmt->execute();
    echo json_encode(['ok' => true]);
    exit;
}

if ($action === 'delete_cycle') {
    $uid  = intval($_POST['user_id']);
    $id   = intval($_POST['id']);
    $stmt = $db->prepare("DELETE FROM siklus WHERE id=? AND user_id=?");
    $stmt->bind_param('ii', $id, $uid);
    $stmt->execute();
    echo json_encode(['ok' => true]);
    exit;
}

echo json_encode(['ok' => false, 'msg' => 'Aksi tidak dikenal.']);
exit;