<?php
$pageTitle = 'Students';
require_once 'config/database.php';
require_once 'includes/header.php';
$user = getUser();

// Handle delete
if (isset($_GET['delete']) && isAdmin()) {
    $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
    $stmt->execute([$_GET['delete']]);
    header('Location: students.php?msg=deleted');
    exit;
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin()) {
    $data = [
        trim($_POST['name']), $_POST['date_of_birth'], $_POST['gender'], trim($_POST['contact']),
        trim($_POST['address'] ?? ''), trim($_POST['department']), (int)$_POST['semester'],
        trim($_POST['admission_number']), $_POST['admission_date']
    ];
    if ($_POST['action'] === 'add') {
        $stmt = $pdo->prepare('INSERT INTO students (name,date_of_birth,gender,contact,address,department,semester,admission_number,admission_date) VALUES (?,?,?,?,?,?,?,?,?)');
        $stmt->execute($data);
        header('Location: students.php?msg=added');
    } elseif ($_POST['action'] === 'edit') {
        $data[] = $_POST['edit_id'];
        $stmt = $pdo->prepare('UPDATE students SET name=?,date_of_birth=?,gender=?,contact=?,address=?,department=?,semester=?,admission_number=?,admission_date=? WHERE id=?');
        $stmt->execute($data);
        header('Location: students.php?msg=updated');
    }
    exit;
}

// Search & pagination
$search = trim($_GET['name'] ?? '');
$deptFilter = trim($_GET['department'] ?? '');
$sortCol = in_array($_GET['sort'] ?? '', ['name','department','semester','admission_number']) ? $_GET['sort'] : 'name';
$sortDir = ($_GET['order'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

$where = '1=1';
$params = [];
if ($search) { $where .= ' AND name LIKE ?'; $params[] = "%$search%"; }
if ($deptFilter) { $where .= ' AND department = ?'; $params[] = $deptFilter; }

$total = $pdo->prepare("SELECT COUNT(*) FROM students WHERE $where");
$total->execute($params);
$totalRows = $total->fetchColumn();
$totalPages = ceil($totalRows / $limit);

$stmt = $pdo->prepare("SELECT * FROM students WHERE $where ORDER BY $sortCol $sortDir LIMIT $limit OFFSET $offset");
$stmt->execute($params);
$students = $stmt->fetchAll();

$departments = $pdo->query('SELECT DISTINCT department FROM students ORDER BY department')->fetchAll(PDO::FETCH_COLUMN);
$editStudent = null;
if (isset($_GET['edit'])) {
    $es = $pdo->prepare('SELECT * FROM students WHERE id = ?');
    $es->execute([$_GET['edit']]);
    $editStudent = $es->fetch();
}
$toggleOrder = $sortDir === 'ASC' ? 'desc' : 'asc';
?>

<div class="page-content fade-in">
    <div class="page-header">
        <div><h1>Students</h1><p><?= $totalRows ?> students total</p></div>
        <?php if (isAdmin()): ?>
        <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='flex'"><i class="fas fa-plus"></i> Add Student</button>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> Student <?= htmlspecialchars($_GET['msg']) ?> successfully!</div>
    <?php endif; ?>

    <form class="search-bar card" method="GET">
        <div class="search-inputs">
            <div class="input-icon-wrapper" style="flex:1;min-width:200px">
                <i class="fas fa-search input-icon"></i>
                <input class="form-control input-with-icon" name="name" placeholder="Search by name..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <select class="form-control" name="department" style="width:200px">
                <option value="">All Departments</option>
                <?php foreach ($departments as $d): ?>
                <option value="<?= htmlspecialchars($d) ?>" <?= $deptFilter === $d ? 'selected' : '' ?>><?= htmlspecialchars($d) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>

    <div class="card table-card">
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr>
                    <th><a href="?sort=name&order=<?= $toggleOrder ?>&name=<?= urlencode($search) ?>&department=<?= urlencode($deptFilter) ?>">Name <?php if($sortCol==='name') echo $sortDir==='ASC'?'↑':'↓'; ?></a></th>
                    <th><a href="?sort=admission_number&order=<?= $toggleOrder ?>">Adm No.</a></th>
                    <th><a href="?sort=department&order=<?= $toggleOrder ?>">Department</a></th>
                    <th><a href="?sort=semester&order=<?= $toggleOrder ?>">Sem</a></th>
                    <th>Contact</th>
                    <th>Actions</th>
                </tr></thead>
                <tbody>
                <?php if (empty($students)): ?>
                    <tr><td colspan="6" class="empty-state">No students found</td></tr>
                <?php else: foreach ($students as $s): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                        <td><?= htmlspecialchars($s['admission_number']) ?></td>
                        <td><?= htmlspecialchars($s['department']) ?></td>
                        <td><?= $s['semester'] ?></td>
                        <td><?= htmlspecialchars($s['contact']) ?></td>
                        <td class="action-cell">
                            <a href="student_profile.php?id=<?= $s['id'] ?>" class="btn-icon" style="color:var(--info)" title="View"><i class="fas fa-eye"></i></a>
                            <?php if (isAdmin()): ?>
                            <a href="?edit=<?= $s['id'] ?>" class="btn-icon" style="color:var(--warning)" title="Edit"><i class="fas fa-edit"></i></a>
                            <a href="?delete=<?= $s['id'] ?>" class="btn-icon" style="color:var(--danger)" title="Delete" onclick="return confirm('Delete <?= htmlspecialchars($s['name']) ?>?')"><i class="fas fa-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?><a href="?page=<?= $page-1 ?>&sort=<?= $sortCol ?>&order=<?= strtolower($sortDir) ?>&name=<?= urlencode($search) ?>&department=<?= urlencode($deptFilter) ?>" class="page-btn">Prev</a><?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>&sort=<?= $sortCol ?>&order=<?= strtolower($sortDir) ?>&name=<?= urlencode($search) ?>&department=<?= urlencode($deptFilter) ?>" class="page-btn <?= $i === $page ? 'page-active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?><a href="?page=<?= $page+1 ?>&sort=<?= $sortCol ?>&order=<?= strtolower($sortDir) ?>&name=<?= urlencode($search) ?>&department=<?= urlencode($deptFilter) ?>" class="page-btn">Next</a><?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal-overlay" id="addModal" style="display:<?= $editStudent ? 'flex' : 'none' ?>">
    <div class="modal-content fade-in">
        <div class="modal-header"><h3><?= $editStudent ? 'Edit' : 'Add' ?> Student</h3><button class="btn-icon btn-secondary" onclick="document.getElementById('addModal').style.display='none';<?= $editStudent ? "location.href='students.php'" : '' ?>"><i class="fas fa-times"></i></button></div>
        <div class="modal-body">
            <form method="POST">
                <input type="hidden" name="action" value="<?= $editStudent ? 'edit' : 'add' ?>">
                <?php if ($editStudent): ?><input type="hidden" name="edit_id" value="<?= $editStudent['id'] ?>"><?php endif; ?>
                <div class="form-grid">
                    <div class="form-group"><label>Name *</label><input class="form-control" name="name" required value="<?= htmlspecialchars($editStudent['name'] ?? '') ?>"></div>
                    <div class="form-group"><label>Admission No. *</label><input class="form-control" name="admission_number" required value="<?= htmlspecialchars($editStudent['admission_number'] ?? '') ?>"></div>
                    <div class="form-group"><label>Date of Birth *</label><input type="date" class="form-control" name="date_of_birth" required value="<?= $editStudent['date_of_birth'] ?? '' ?>"></div>
                    <div class="form-group"><label>Admission Date *</label><input type="date" class="form-control" name="admission_date" required value="<?= $editStudent['admission_date'] ?? '' ?>"></div>
                    <div class="form-group"><label>Gender *</label><select class="form-control" name="gender"><option <?= ($editStudent['gender'] ?? '') === 'Male' ? 'selected' : '' ?>>Male</option><option <?= ($editStudent['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option><option <?= ($editStudent['gender'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option></select></div>
                    <div class="form-group"><label>Department *</label><select class="form-control" name="department" required><option value="">Select</option><option <?= ($editStudent['department'] ?? '') === 'Computer Science' ? 'selected' : '' ?>>Computer Science</option><option <?= ($editStudent['department'] ?? '') === 'Electronics' ? 'selected' : '' ?>>Electronics</option><option <?= ($editStudent['department'] ?? '') === 'Mechanical' ? 'selected' : '' ?>>Mechanical</option><option <?= ($editStudent['department'] ?? '') === 'Civil' ? 'selected' : '' ?>>Civil</option><option <?= ($editStudent['department'] ?? '') === 'Electrical' ? 'selected' : '' ?>>Electrical</option></select></div>
                    <div class="form-group"><label>Semester *</label><input type="number" class="form-control" name="semester" min="1" max="8" required value="<?= $editStudent['semester'] ?? 1 ?>"></div>
                    <div class="form-group"><label>Contact *</label><input class="form-control" name="contact" required value="<?= htmlspecialchars($editStudent['contact'] ?? '') ?>"></div>
                    <div class="form-group full-width"><label>Address</label><input class="form-control" name="address" value="<?= htmlspecialchars($editStudent['address'] ?? '') ?>"></div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('addModal').style.display='none';<?= $editStudent ? "location.href='students.php'" : '' ?>">Cancel</button>
                    <button type="submit" class="btn btn-primary"><?= $editStudent ? 'Update' : 'Add Student' ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
