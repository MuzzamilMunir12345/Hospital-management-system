<?php
// api_chat.php
header('Content-Type: application/json; charset=utf-8');
session_start();
$REQ = json_decode(file_get_contents('php://input'), true) ?? [];

$action = $REQ['action'] ?? null;
$session_id = $REQ['session_id'] ?? ($_SESSION['chat_session_id'] ?? '');
$message = trim($REQ['message'] ?? '');

$dsn_host = '127.0.0.1';
$dsn_db   = 'hms_chat';
$dsn_user = 'root';
$dsn_pass = ''; // change if needed

$mysqli = new mysqli($dsn_host, $dsn_user, $dsn_pass, $dsn_db);
if ($mysqli->connect_error) {
    echo json_encode(['error'=>'DB connection failed: '.$mysqli->connect_error]); exit;
}

// helpers
function save_message($mysqli, $session_id, $role, $message, $meta=null) {
    $stmt = $mysqli->prepare("INSERT INTO chat_messages (session_id, role, message, meta) VALUES (?, ?, ?, ?)");
    $meta_json = $meta ? json_encode($meta, JSON_UNESCAPED_UNICODE) : null;
    $stmt->bind_param('ssss', $session_id, $role, $message, $meta_json);
    $stmt->execute();
    $stmt->close();
}

function count_messages($mysqli, $session_id) {
    $stmt = $mysqli->prepare("SELECT COUNT(*) FROM chat_messages WHERE session_id = ?");
    $stmt->bind_param('s', $session_id);
    $stmt->execute();
    $stmt->bind_result($c); $stmt->fetch(); $stmt->close();
    return (int)$c;
}

function fetch_history($mysqli, $session_id, $limit=200) {
    $stmt = $mysqli->prepare("SELECT role,message,created_at FROM chat_messages WHERE session_id = ? ORDER BY id ASC LIMIT ?");
    $stmt->bind_param('si', $session_id, $limit);
    $stmt->execute();
    $res = $stmt->get_result();
    $out = [];
    while ($row = $res->fetch_assoc()) { $out[] = ['role'=>$row['role'],'message'=>$row['message'],'created_at'=>$row['created_at']]; }
    $stmt->close();
    return $out;
}

// handle init (send previous messages and doctor list)
if ($action === 'init') {
    $history = fetch_history($mysqli, $session_id);
    // fetch doctors (if table exists)
    $doctors = [];
    $r = $mysqli->query("SHOW TABLES LIKE 'doctors'");
    if ($r && $r->num_rows) {
        $res = $mysqli->query("SELECT id,name,specialization,fee FROM doctors ORDER BY name LIMIT 50");
        while ($d = $res->fetch_assoc()) $doctors[] = $d;
    }
    $count = count_messages($mysqli, $session_id);
    echo json_encode(['history'=>$history,'doctors'=>$doctors,'meta'=>['count'=>$count]]);
    exit;
}

// handle message
if ($action === 'message' && $message !== '') {
    // save user message
    save_message($mysqli, $session_id, 'user', $message);

    // simple intent matching (lowercase)
    $m = mb_strtolower($message, 'UTF-8');
    $reply = "Sorry, I didn't understand. You can ask about appointments, doctors, services, timings or contact.";

    // appointment intent
    if (preg_match('/(appointment|book|reserve|schedule)/i', $m)) {
        $reply = "To book an appointment I can: 1) Collect details here or 2) Open the appointment page for you. Would you like to provide name + preferred dept + date/time now?";
    }
    // doctors list
    elseif (preg_match('/(doctor|doctors|specialist|cardio|cardiology|orthop|pediatric)/i', $m)) {
        // try fetch from DB
        $stmt = $mysqli->prepare("SELECT id,name,specialization,fee FROM doctors ORDER BY name LIMIT 10");
        if ($stmt) {
            $stmt->execute();
            $res = $stmt->get_result();
            $list = [];
            while ($d = $res->fetch_assoc()) {
                $list[] = "{$d['name']} ({$d['specialization']}) — Rs. {$d['fee']}";
            }
            if (count($list)) {
                $reply = "Here are some doctors:\n• " . implode("\n• ", $list) . "\nYou can type 'Book Dr. <name>' or click Book on the Doctors page.";
            } else {
                $reply = "No doctors found in the database. You can add doctors from admin panel.";
            }
            $stmt->close();
        }
    }
    // timings
    elseif (preg_match('/(timings|opd|hours|open|close)/i', $m)) {
        $reply = "OPD Timings: Mon–Sat 09:00–21:00, Sun 10:00–16:00. Emergency: 24/7.";
    }
    // contact
    elseif (preg_match('/(contact|phone|call|ambulance|emergency)/i', $m)) {
        $reply = "You can contact us at 021-111-000-999. Ambulance: 0300-1234567. Email: info@yourhospital.com";
    }
    // fee question
    elseif (preg_match('/(fee|charges|price|cost)/i', $m)) {
        $reply = "Consultation fees vary by doctor & department. For example, many consultants start at Rs. 1500–4000. Tell me a doctor's name to see exact fee.";
        // attempt to extract doctor name
        if (preg_match('/dr\.?\s+([a-z]+)/i', $m, $mm)) {
            $candidate = $mm[1];
            $s = $mysqli->prepare("SELECT name,fee FROM doctors WHERE name LIKE CONCAT('%',?,'%') LIMIT 1");
            if ($s) {
                $s->bind_param('s',$candidate);
                $s->execute();
                $res = $s->get_result();
                if ($d = $res->fetch_assoc()) {
                    $reply = "{$d['name']}'s consultation fee is Rs. {$d['fee']}.";
                }
                $s->close();
            }
        }
    }
    // booking direct pattern "book dr name on date"
    elseif (preg_match('/book\s+(dr\.?\s+)?([a-z\s]+)/i', $m, $mm)) {
        $name = trim($mm[2]);
        // try find doctor id
        $stmt = $mysqli->prepare("SELECT id,name FROM doctors WHERE name LIKE CONCAT('%',?,'%') LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $name);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($d = $res->fetch_assoc()) {
                $reply = "I found {$d['name']}. To complete booking please go to: appointment.php?doctor={$d['id']}";
            } else {
                $reply = "Couldn't find a doctor named '{$name}' in our database. You can view all doctors on the Doctors page.";
            }
            $stmt->close();
        }
    }

    // save bot reply
    save_message($mysqli, $session_id, 'bot', $reply);

    $count = count_messages($mysqli, $session_id);
    echo json_encode(['reply'=>$reply,'meta'=>['count'=>$count]]);
    exit;
}

// default
echo json_encode(['error'=>'invalid action']);
exit;
