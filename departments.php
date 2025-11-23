<?php
// admin/departments.php
require_once __DIR__ . '/../db.php';
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

$action = $_REQUEST['action'] ?? '';
$msg = '';

// handle create/update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'create' || $action === 'update')) {
    $name = trim($_POST['name'] ?? '');
    $short = trim($_POST['short_desc'] ?? '');
    $details = trim($_POST['details'] ?? '');
    $badge = trim($_POST['badge'] ?? '');
    if ($name === '') {
        $msg = 'Name required';
    } else {
        if ($action === 'create') {
            $stmt = $mysqli->prepare("INSERT INTO departments (name, short_desc, details, badge) VALUES (?,?,?,?)");
            $stmt->bind_param('ssss', $name, $short, $details, $badge);
            $stmt->execute();
            $msg = 'Department added';
        } else {
            $id = (int)($_POST['id'] ?? 0);
            $stmt = $mysqli->prepare("UPDATE departments SET name=?, short_desc=?, details=?, badge=? WHERE id=?");
            $stmt->bind_param('ssssi', $name, $short, $details, $badge, $id);
            $stmt->execute();
            $msg = 'Department updated';
        }
    }
}

// delete
if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $mysqli->prepare("DELETE FROM departments WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: departments.php?msg=deleted');
    exit;
}

// fetch items
$departments = $mysqli->query("SELECT * FROM departments ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/header.php';
?>

<div class="d-flex justify-content-between align-items-center">
  <h4>Departments</h4>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#deptModal" onclick="openCreate()">Add Department</button>
</div>

<?php if($msg): ?>
  <div class="alert alert-success mt-2"><?=htmlspecialchars($msg)?></div>
<?php endif; ?>

<div class="mt-3">
  <input id="searchDept" class="form-control mb-3" placeholder="Search departments...">
  <div class="row row-cols-1 row-cols-md-3 g-3" id="deptList">
    <?php foreach($departments as $d): ?>
      <div class="col">
        <div class="card h-100 p-3">
          <div class="d-flex justify-content-between">
            <div>
              <h5><?=htmlspecialchars($d['name'])?></h5>
              <div class="small text-muted"><?=htmlspecialchars($d['short_desc'])?></div>
            </div>
            <div class="text-end">
              <span class="badge bg-info text-dark"><?=htmlspecialchars($d['badge'])?></span>
            </div>
          </div>
          <p class="mt-2" style="height:60px; overflow:hidden"><?=nl2br(htmlspecialchars($d['details']))?></p>
          <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" onclick='openEdit(<?=json_encode($d)?>)'>Edit</button>
            <a class="btn btn-sm btn-danger" href="departments.php?action=delete&id=<?= (int)$d['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- modal -->
<div class="modal fade" id="deptModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="deptForm" method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deptModalTitle">Add Department</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="deptId">
        <div class="mb-2">
          <label>Name</label>
          <input name="name" id="deptName" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Short description</label>
          <input name="short_desc" id="deptShort" class="form-control">
        </div>
        <div class="mb-2">
          <label>Badge (small)</label>
          <input name="badge" id="deptBadge" class="form-control">
        </div>
        <div class="mb-2">
          <label>Details</label>
          <textarea name="details" id="deptDetails" class="form-control" rows="6"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" id="deptSubmit" class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </form>
  </div>
</div>

<script>
const deptModal = new bootstrap.Modal(document.getElementById('deptModal'));
function openCreate(){
  document.getElementById('deptModalTitle').innerText = 'Add Department';
  document.getElementById('deptForm').action = 'departments.php?action=create';
  document.getElementById('deptId').value = '';
  document.getElementById('deptName').value = '';
  document.getElementById('deptShort').value = '';
  document.getElementById('deptBadge').value = '';
  document.getElementById('deptDetails').value = '';
  deptModal.show();
}
function openEdit(data){
  document.getElementById('deptModalTitle').innerText = 'Edit Department';
  document.getElementById('deptForm').action = 'departments.php?action=update';
  document.getElementById('deptId').value = data.id;
  document.getElementById('deptName').value = data.name;
  document.getElementById('deptShort').value = data.short_desc;
  document.getElementById('deptBadge').value = data.badge;
  document.getElementById('deptDetails').value = data.details;
  deptModal.show();
}

// search
document.getElementById('searchDept').addEventListener('input', (e)=>{
  const q = e.target.value.toLowerCase();
  document.querySelectorAll('#deptList .card').forEach(card => {
    const txt = card.innerText.toLowerCase();
    card.parentElement.style.display = (!q || txt.includes(q)) ? '' : 'none';
  });
});
</script>

<?php require __DIR__ . '/footer.php'; ?>
