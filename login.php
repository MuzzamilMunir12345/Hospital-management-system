<?php
require_once "db.php"; 

session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$action = $_REQUEST['action'] ?? '';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'create' || $action === 'update')) {
    $name    = trim($_POST['name'] ?? '');
    $short   = trim($_POST['short_desc'] ?? '');
    $details = trim($_POST['details'] ?? '');
    $badge   = trim($_POST['badge'] ?? '');

    if ($name === '') {
        $msg = 'Name required';
    } else {
        if ($action === 'create') {
            $stmt = $mysqli->prepare("INSERT INTO services (name, short_desc, details, badge) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $name, $short, $details, $badge);
            $stmt->execute();
            $msg = 'Service added successfully';
        } else {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $mysqli->prepare("UPDATE services SET name=?, short_desc=?, details=?, badge=? WHERE id=?");
                $stmt->bind_param('ssssi', $name, $short, $details, $badge, $id);
                $stmt->execute();
                $msg = 'Service updated successfully';
            } else {
                $msg = 'Invalid ID';
            }
        }
    }
}

// Delete Service
if ($action === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $stmt = $mysqli->prepare("DELETE FROM services WHERE id=?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $msg = 'Service deleted successfully';
    }
}

// Fetch All Services
$result = $mysqli->query("SELECT * FROM services ORDER BY id DESC");
$services = $result->fetch_all(MYSQLI_ASSOC);
?>
