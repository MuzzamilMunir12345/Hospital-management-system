<?php
session_start();

  

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'medico';


$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_errno) {
    die("Database connection failed: " . $mysqli->connect_error);
}

// Ensure cart session
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

function fetch_medicines($mysqli) {
    $sql = "SELECT * FROM medicines ORDER BY name ASC";
    $res = $mysqli->query($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

function get_medicine($mysqli, $id) {
    $stmt = $mysqli->prepare("SELECT * FROM medicines WHERE id = ?");
    if (!$stmt) return null;
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $r = $stmt->get_result();
    return $r ? $r->fetch_assoc() : null;
}

function cart_summary($mysqli) {
    $sum = ['items'=>0,'qty'=>0,'total'=>0.0];
    foreach ($_SESSION['cart'] as $mid => $qty) {
        $m = get_medicine($mysqli, $mid);
        if (!$m) continue;
        $sum['items']++;
        $sum['qty'] += $qty;
        $sum['total'] += $qty * (float)$m['price'];
    }
    return $sum;
}


$action = $_REQUEST['action'] ?? '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    $med = get_medicine($mysqli, $id);
    if ($med) {
        $max = max(1, (int)$med['stock']);
        $qty = min($qty, $max);
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
        if ($_SESSION['cart'][$id] > $max) $_SESSION['cart'][$id] = $max;
    }
    header("Location: pharmacy.php");
    exit;
}

if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $qty = max(0, (int)($_POST['qty'] ?? 0));
    if ($qty <= 0) {
        unset($_SESSION['cart'][$id]);
    } else {
        $med = get_medicine($mysqli, $id);
        if ($med) {
            $max = max(1, (int)$med['stock']);
            $qty = min($qty, $max);
            $_SESSION['cart'][$id] = $qty;
        }
    }
    header("Location: pharmacy.php");
    exit;
}

if ($action === 'remove' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    unset($_SESSION['cart'][$id]);
    header("Location: pharmacy.php");
    exit;
}
if ($action === 'clear') {
    $_SESSION['cart'] = [];
    header("Location: pharmacy.php");
    exit;
}

// Checkout
$checkoutMsg = '';
$lastOrder = null;
if ($action === 'checkout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name  = trim($_POST['patient_name'] ?? '');
    $patient_email = trim($_POST['patient_email'] ?? '');
    $patient_phone = trim($_POST['patient_phone'] ?? '');
    $patient_age   = trim($_POST['patient_age'] ?? '');
    $patient_gender= trim($_POST['patient_gender'] ?? '');
    $address       = trim($_POST['address'] ?? '');
    $payment_method= trim($_POST['payment_method'] ?? 'Cash');

    if ($patient_name === '' || $patient_phone === '' || empty($_SESSION['cart'])) {
        $checkoutMsg = "Please provide patient name, phone and add at least one item to cart.";
    } else {
        $mysqli->begin_transaction();
        try {
            // compute totals and items
            $total = 0.0;
            $items = [];
            foreach ($_SESSION['cart'] as $mid => $qty) {
                $m = get_medicine($mysqli, $mid);
                if (!$m) continue;
                $price = (float)$m['price'];
                $subtotal = $price * $qty;
                $total += $subtotal;
                $items[] = ['id'=>$mid,'name'=>$m['name'],'qty'=>$qty,'price'=>$price,'subtotal'=>$subtotal];
            }
            if (empty($items)) throw new Exception("Cart empty");

            $stmt = $mysqli->prepare("INSERT INTO orders (patient_name, patient_email, patient_phone, patient_age, patient_gender, address, total, payment_method) VALUES (?,?,?,?,?,?,?,?)");
            if (!$stmt) throw new Exception($mysqli->error);
            $stmt->bind_param("sssissds", $patient_name, $patient_email, $patient_phone, $patient_age, $patient_gender, $address, $total, $payment_method);
            if (!$stmt->execute()) throw new Exception($stmt->error);
            $order_id = $stmt->insert_id;
            $stmt->close();

            $stmtItem = $mysqli->prepare("INSERT INTO order_items (order_id, medicine_id, name, qty, price, subtotal) VALUES (?,?,?,?,?,?)");
            if (!$stmtItem) throw new Exception($mysqli->error);
            foreach ($items as $it) {
                $stmtItem->bind_param("iisidd", $order_id, $it['id'], $it['name'], $it['qty'], $it['price'], $it['subtotal']);
                if (!$stmtItem->execute()) throw new Exception($stmtItem->error);
                // reduce stock
                $mysqli->query("UPDATE medicines SET stock = GREATEST(0, stock - ".(int)$it['qty'].") WHERE id = ".(int)$it['id']);
            }
            $stmtItem->close();
            $mysqli->commit();

            $_SESSION['last_order_id'] = $order_id;
            $_SESSION['cart'] = [];
            $checkoutMsg = "Order placed successfully. Order ID: #$order_id";
            // fetch order data for display
            $lastOrderId = $order_id;
            $lastOrder = $mysqli->query("SELECT * FROM orders WHERE id = $lastOrderId")->fetch_assoc();
            $lastItems = $mysqli->query("SELECT * FROM order_items WHERE order_id = $lastOrderId")->fetch_all(MYSQLI_ASSOC);
        } catch (Exception $e) {
            $mysqli->rollback();
            $checkoutMsg = "Checkout failed: " . $e->getMessage();
        }
    }
}


$medicines = fetch_medicines($mysqli);
$summary = cart_summary($mysqli);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Pharmacy — Healthcare Hospital</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    :root{
      --brand:#0d6efd;
      --muted:#6c757d;
      --bg:#f6f9fc;
      --card:#fff;
      --radius:12px;
    }
    *{box-sizing:border-box}
    body{font-family: Inter, "Segoe UI", Roboto, Arial; background:var(--bg); margin:0; color:#222}
    header{background:linear-gradient(90deg,var(--brand),#0b5ed7); color:#fff; padding:26px 16px}
    .wrap{max-width:1200px;margin:18px auto;padding:0 16px}
    .topbar{display:flex;align-items:center;gap:12px;justify-content:space-between}
    .logo{font-weight:700;font-size:22px}
    nav a{color:#fff;margin-left:12px;text-decoration:none;opacity:.95}
    .grid{display:grid;grid-template-columns:1fr 380px;gap:20px;margin-top:18px}
    .catalog{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:18px}
    .card{background:var(--card);border-radius:var(--radius);padding:12px;box-shadow:0 10px 28px rgba(13,110,253,.06);display:flex;flex-direction:column;gap:8px}
    .card img{width:100%;height:160px;object-fit:cover;border-radius:10px}
    .card h4{margin:6px 0;font-size:18px;color:#0d6efd}
    .card .desc{color:var(--muted);font-size:13px;height:40px;overflow:hidden}
    .price{font-weight:700;font-size:16px}
    .controls{display:flex;gap:8px;align-items:center;margin-top:auto}
    .btn{background:var(--brand);color:#fff;padding:8px 12px;border-radius:8px;cursor:pointer;border:0}
    .btn.secondary{background:#f1f5ff;color:#084298;border:1px solid rgba(13,110,253,.08)}
    .qty{width:64px;padding:8px;border-radius:8px;border:1px solid #ddd}
    .sidebar{background:var(--card);padding:16px;border-radius:var(--radius);position:sticky;top:24px;height:fit-content;box-shadow:0 8px 24px rgba(0,0,0,.06)}
    .cart-item{display:flex;gap:8px;align-items:center;padding:8px 0;border-bottom:1px dashed #eee}
    .cart-item img{width:64px;height:48px;object-fit:cover;border-radius:6px}
    .muted{color:var(--muted);font-size:13px}
    .total{font-weight:800;font-size:20px;margin-top:12px}
    .form-row{margin-bottom:10px}
    input[type=text],input[type=email],textarea,select{width:100%;padding:10px;border-radius:8px;border:1px solid #ddd}
    .small{font-size:13px;color:var(--muted)}
    footer{padding:22px;text-align:center;color:#6c757d;font-size:14px;margin-top:30px}
    .filters{display:flex;gap:10px;flex-wrap:wrap}
    .badge{padding:6px 10px;border-radius:999px;background:#eef5ff;color:#0b5ed7;font-weight:600;font-size:13px}
    @media(max-width:980px){ .grid{grid-template-columns:1fr} .sidebar{position:static;margin-top:18px} }
      nav {
      background-color: #0d6efd;
      padding: 15px 40px;
      display: flex;
      justify-content: center;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .logo {
      position: absolute;
      left: 40px;
      color: white;
      font-size: 24px;
      font-weight: bold;
    }

    .nav-links {
      display: flex;
      gap: 30px;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-size: 16px;
      position: relative;
      transition: 0.3s ease;
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      width: 0%;
      height: 2px;
      bottom: -4px;
      left: 0;
      background-color: white;
      transition: 0.3s ease;
    }

    .nav-links a:hover {
      color: #ffd700;
    }

    .nav-links a:hover::after {
      width: 100%;
    }

    /* Responsive */
    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        align-items: flex-start;
        padding: 15px 20px;
      }

      .logo {
        position: static;
        margin-bottom: 10px;
      }

      .nav-links {
        flex-direction: column;
        width: 100%;
        gap: 15px;
      }

      .nav-links a {
        padding: 10px 0;
        width: 100%;
      }
    }
    .appointment-btn {
  background-color: #ffffffff;
  color: #0d6efd;
  padding: 8px 16px;
  margin-left: 20px;
  border-radius: 20px;
  font-weight: bold;
  text-decoration: none;
  transition: 0.3s ease;
}

.appointment-btn:hover {
  background-color: smoke white ;
  color: #0d6efd;
}
  </style>
</head>
<body>
  <header>
  <nav>
    <div class="logo">HospitalCare</div>
    <div class="nav-links">
      <a href="home.php">Home</a>
      <a href="about.php">About</a>
      <a href="services.php">Services</a>
      <a href="doctors.php">Doctors</a> 
      <a href="register.php">Register</a>
      <a href="contact.php">Contact</a>
    </div>
     </div>
  <a href="pharmacy.php" class="appointment-btn">pharmacy</a>
  </nav>
      <div style="text-align:right">
        <div class="small">Call: +92 300 123 4567</div>
        <div class="small">Delivery • Secure payments • Licensed</div>
      </div>
    </div>
  </header>

  <main class="wrap">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
      <h2 style="margin:0">Pharmacy Catalog</h2>
      <div style="display:flex;align-items:center;gap:10px">
        <div class="small">Products: <?=count($medicines)?></div>
        <div class="badge"><?= $summary['qty'] ?> in cart</div>
      </div>
    </div>

    <div class="grid">
      <section>
        <!-- Search + filters -->
        <div style="margin-top:12px;margin-bottom:12px;display:flex;justify-content:space-between;gap:12px;align-items:center">
          <input id="searchInput" type="text" placeholder="Search medicines, e.g. Paracetamol" style="flex:1;padding:10px;border-radius:10px;border:1px solid #ddd">
          <select id="filterStock" style="padding:10px;border-radius:10px;border:1px solid #ddd">
            <option value="all">All stock</option>
            <option value="in">In stock</option>
            <option value="out">Out of stock</option>
          </select>
          <select id="filterCategory" style="padding:10px;border-radius:10px;border:1px solid #ddd">
            <option value="">All categories</option>
            <option value="medicine">Medicine</option>
            <option value="supplement">Supplement</option>
            <option value="device">Device</option>
            <option value="lab">Lab Equipment</option>
          </select>
          <button class="btn secondary" onclick="location.href=pharmacy.php?action=clear'">Clear Cart</button>
        </div>

        <div class="catalog" id="catalog">
          <?php foreach ($medicines as $m): 
               $category = $m['category'] ?? 'medicine';
          ?>
          <article class="card product" 
                   data-name="<?=htmlspecialchars(strtolower($m['name']))?>" 
                   data-stock="<?=($m['stock']>0?'in':'out')?>"
                   data-category="<?=htmlspecialchars(strtolower($category))?>">
            <img src="<?=htmlspecialchars($m['image'] ?: 'https://via.placeholder.com/400x240?text=No+Image')?>" alt="<?=htmlspecialchars($m['name'])?>">
            <h4><?=htmlspecialchars($m['name'])?></h4>
            <div class="desc"><?=htmlspecialchars($m['description'] ?: '—')?></div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
              <div class="price">Rs <?=number_format($m['price'],2)?></div>
              <div class="muted">Stock: <?= (int)$m['stock'] ?></div>
            </div>

            <div class="controls">
              <form method="post" action="pharmacy.php?action=add" style="display:flex;gap:8px;align-items:center;margin:0;width:100%">
                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                <input class="qty" type="number" name="qty" value="1" min="1" max="<?= (int)max(1,$m['stock']) ?>">
                <button class="btn" type="submit" <?= $m['stock']<=0 ? 'disabled' : '' ?>>Add</button>
              </form>
              <a class="btn secondary" href="pharmacy.php?id=<?= (int)$m['id'] ?>" style="text-decoration:none;padding:8px 10px">View</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <aside class="sidebar">
        <h3>Cart</h3>
        <div class="muted" id="cartSummary"><?= $summary['qty'] ?> item(s) • Rs <?=number_format($summary['total'],2)?></div>
        <div style="margin-top:12px">
          <?php if(empty($_SESSION['cart'])): ?>
            <div class="muted">Cart is empty. Add items to proceed.</div>
          <?php else: ?>
            <?php foreach($_SESSION['cart'] as $mid=>$qty): 
              $m = get_medicine($mysqli, $mid); if (!$m) continue;
            ?>
              <div class="cart-item">
                <img src="<?=htmlspecialchars($m['image'] ?: 'https://via.placeholder.com/120x80')?>" alt="">
                <div style="flex:1">
                  <div style="display:flex;justify-content:space-between;align-items:center">
                    <div><strong><?=htmlspecialchars($m['name'])?></strong></div>
                    <div class="muted">Rs <?=number_format($m['price'],2)?></div>
                  </div>
                  <div style="display:flex;gap:8px;align-items:center;margin-top:6px">
                    <form method="post" action="pharmacy.php?action=update" style="display:flex;gap:8px;align-items:center">
                      <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                      <input type="number" class="qty" name="qty" value="<?= (int)$qty ?>" min="0" max="<?= (int)max(1,$m['stock']) ?>">
                      <button class="btn secondary" type="submit" style="padding:6px 8px">Update</button>
                    </form>
                    <a class="btn" href="pharmacy.php?action=remove&id=<?= (int)$m['id'] ?>" style="background:#dc3545">Remove</a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>

            <div class="total">Total: Rs <?=number_format($summary['total'],2)?></div>
            <hr style="margin:12px 0;border:none;border-top:1px solid #eee">

            <h4 style="margin:8px 0">Patient & Delivery</h4>
            <?php if($checkoutMsg): ?>
              <div style="background:#e9f7ef;color:#065f46;padding:10px;border-radius:8px;margin-bottom:8px"><?=htmlspecialchars($checkoutMsg)?></div>
            <?php endif; ?>
            <form method="post" action="pharmacy.php?action=checkout">
              <div class="form-row"><input type="text" name="patient_name" placeholder="Full name" required></div>
              <div class="form-row"><input type="email" name="patient_email" placeholder="Email (optional)"></div>
              <div class="form-row"><input type="text" name="patient_phone" placeholder="Phone (required)" required></div>
              <div class="form-row" style="display:flex;gap:8px">
                <input type="text" name="patient_age" placeholder="Age" style="flex:1">
                <select name="patient_gender" style="flex:1">
                  <option value="">Gender</option>
                  <option>Male</option>
                  <option>Female</option>
                  <option>Other</option>
                </select>
              </div>
              <div class="form-row"><textarea name="address" placeholder="Delivery address (optional)"></textarea></div>
              <div class="form-row">
                <select name="payment_method">
                  <option>Cash on delivery</option>
                  <option>Card / Online</option>
                </select>
              </div>
              <div style="display:flex;gap:8px">
                <button class="btn" type="submit">Place Order</button>
                <a class="btn secondary" href="pharmacy.php?action=clear" style="text-decoration:none;padding:10px 12px">Clear</a>
              </div>
            </form>

          <?php ?>
        </div>
    
          
          </div>
        <?php endif; ?>
        <hr>

<hr>
<h4>Last Order</h4>
<?php if ($lastOrder): ?>
  <div class="muted">
    Order #<?= (int)$lastOrder['id'] ?> — Rs <?= number_format($lastOrder['total'], 2) ?>
  </div>
  <div style="margin-top:8px">
    <?php foreach($lastItems as $it): ?>
      <div style="display:flex;justify-content:space-between">
        <div><?= htmlspecialchars($it['name']) ?> x<?= (int)$it['qty'] ?></div>
        <div>Rs <?= number_format($it['subtotal'],2) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="muted">No recent order.</div>
<?php endif; ?>


      </aside>
    </div>

    <footer>
      © <?=date('Y')?> Lifeline Pharmacy — Secure orders · Fast delivery · Licensed medicines
    </footer>
  </main>

  <script>
    const search = document.getElementById('searchInput');
    const filterStock = document.getElementById('filterStock');
    const filterCat = document.getElementById('filterCategory');
    const products = document.querySelectorAll('.product');

    function applyFilter(){
      const q = search.value.trim().toLowerCase();
      const st = filterStock.value;
      const cat = filterCat.value;
      products.forEach(p=>{
        const name = p.dataset.name;
        const stock = p.dataset.stock;
        const category = p.dataset.category;
        const okText = !q || name.includes(q);
        const okStock = st === 'all' || (st==='in' && stock==='in') || (st==='out' && stock==='out');
        const okCat = !cat || category === cat;
        p.style.display = (okText && okStock && okCat) ? '' : 'none';
      });
    }
    search.addEventListener('input', applyFilter);
    filterStock.addEventListener('change', applyFilter);
    filterCat.addEventListener('change', applyFilter);
  </script>
</body>
</html>
