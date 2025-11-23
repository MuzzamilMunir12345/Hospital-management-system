<?php

include 'dbs.php';
session_start();

// --- Handle booking test ---
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_test'])) {
    $patient = trim($_POST['patient']);
    $test_id = (int)$_POST['test_id'];

    if ($patient !== '' && $test_id > 0) {
        $stmt = $conn->prepare("INSERT INTO lab_bookings(patient_name, test_id, status) VALUES(?, ?, 'Pending')");
        $stmt->bind_param('si', $patient, $test_id);
        if ($stmt->execute()) {
            $msg = "Lab Test booked successfully!";
        } else {
            $msg = "Error booking test.";
        }
        $stmt->close();
    }
}

// --- Fetch available tests ---
$tests = $conn->query("SELECT * FROM lab_tests ORDER BY category, name")->fetch_all(MYSQLI_ASSOC);

// --- Fetch bookings ---
$bookings = $conn->query("
    SELECT b.id, b.patient_name, b.status, b.report_file, 
           t.name as test_name, t.category, t.fees 
    FROM lab_bookings b
    JOIN lab_tests t ON b.test_id = t.id
    ORDER BY b.id DESC
")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Lab Tests — HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
 body{background:#f8f9fb}
 .card{border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,.05)}
 .badge-pending{background:#ffc107}
 .badge-done{background:#28a745}
</style>
</head>
<body>
<div class="container py-4">
  <h2 class="mb-3">Laboratory Module</h2>

  <?php if($msg): ?>
    <div class="alert alert-info"><?=$msg?></div>
  <?php endif; ?>

  <!-- Book Test -->
  <div class="card p-3 mb-4">
    <h5>Book a Lab Test</h5>
    <form method="post">
      <div class="row g-2 align-items-end">
        <div class="col-md-4">
          <label class="form-label">Patient Name</label>
          <input name="patient" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Select Test</label>
          <select name="test_id" class="form-select" required>
            <option value="">-- Choose Test --</option>
            <?php foreach($tests as $t): ?>
              <option value="<?=$t['id']?>"><?=htmlspecialchars($t['category'])?> - <?=htmlspecialchars($t['name'])?> (Rs <?=$t['fees']?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2">
          <button class="btn btn-primary w-100" name="book_test">Book</button>
        </div>
      </div>
    </form>
  </div>

  <!-- Bookings -->
  <div class="card p-3">
    <h5>Test Bookings</h5>
    <table class="table table-bordered mt-2">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Patient</th>
          <th>Test</th>
          <th>Category</th>
          <th>Fees</th>
          <th>Status</th>
          <th>Report</th>
        </tr>
      </thead>
      <tbody>
        <?php if(!$bookings): ?>
          <tr><td colspan="7" class="text-center">No tests booked yet.</td></tr>
        <?php endif; ?>
        <?php foreach($bookings as $b): ?>
          <tr>
            <td><?=$b['id']?></td>
            <td><?=htmlspecialchars($b['patient_name'])?></td>
            <td><?=htmlspecialchars($b['test_name'])?></td>
            <td><?=htmlspecialchars($b['category'])?></td>
            <td>Rs <?=number_format($b['fees'])?></td>
            <td>
              <?php if($b['status']==='Pending'): ?>
                <span class="badge badge-pending">Pending</span>
              <?php else: ?>
                <span class="badge badge-done">Completed</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if($b['report_file']): ?>
                <a href="uploads/reports/<?=$b['report_file']?>" target="_blank" class="btn btn-sm btn-success">View</a>
              <?php else: ?>
                <em>No report</em>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
