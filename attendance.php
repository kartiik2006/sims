<?php
$pageTitle = 'Attendance';
require_once 'config/database.php';
require_once 'includes/header.php';

// Handle mark attendance
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mark'])) {
        $check = $pdo->prepare('SELECT id FROM attendance WHERE student_id=? AND date=?');
        $check->execute([$_POST['student_id'], $_POST['date']]);
        if ($check->fetch()) {
            $msg = 'error&text=Attendance already recorded for this date';
        } else {
            $pdo->prepare('INSERT INTO attendance (student_id,date,status) VALUES (?,?,?)')->execute([$_POST['student_id'], $_POST['date'], $_POST['status']]);
            $msg = 'success&text=Attendance recorded';
        }
        header("Location: attendance.php?student_id={$_POST['student_id']}&msg=$msg"); exit;
    } elseif (isset($_POST['toggle'])) {
        $rec = $pdo->prepare('SELECT * FROM attendance WHERE id=?'); $rec->execute([$_POST['att_id']]); $rec = $rec->fetch();
        $newStatus = $rec['status'] === 'Present' ? 'Absent' : 'Present';
        $pdo->prepare('UPDATE attendance SET status=? WHERE id=?')->execute([$newStatus, $_POST['att_id']]);
        header("Location: attendance.php?student_id={$rec['student_id']}&msg=success&text=Attendance updated"); exit;
    }
}

$students = $pdo->query('SELECT * FROM students ORDER BY name')->fetchAll();
$selId = $_GET['student_id'] ?? '';
$records = []; $summary = null;

if ($selId) {
    $records = $pdo->prepare('SELECT * FROM attendance WHERE student_id=? ORDER BY date DESC');
    $records->execute([$selId]);
    $records = $records->fetchAll();
    $total = count($records);
    $present = count(array_filter($records, fn($r) => $r['status'] === 'Present'));
    $summary = ['total' => $total, 'present' => $present, 'absent' => $total - $present, 'percentage' => $total > 0 ? round(($present/$total)*100,1) : 0];
}
?>

<div class="page-content fade-in">
    <div class="page-header"><h1><i class="fas fa-check-square"></i> Attendance Management</h1></div>
    <?php if(isset($_GET['msg'])): ?>
    <div class="alert alert-<?= $_GET['msg'] ?>"><i class="fas fa-<?= $_GET['msg']==='success'?'check':'exclamation' ?>-circle"></i> <?= htmlspecialchars($_GET['text'] ?? '') ?></div>
    <?php endif; ?>

    <div class="attendance-layout">
        <div class="card">
            <h3>Select Student</h3>
            <div class="student-list">
                <?php foreach ($students as $s): ?>
                <a href="?student_id=<?= $s['id'] ?>" class="student-list-item <?= $selId == $s['id'] ? 'active' : '' ?>">
                    <div class="student-list-avatar"><?= strtoupper(substr($s['name'],0,1)) ?></div>
                    <div><strong><?= htmlspecialchars($s['name']) ?></strong><br><small class="text-muted"><?= $s['department'] ?> · Sem <?= $s['semester'] ?></small></div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="attendance-right">
            <?php if ($selId): ?>
            <div class="card">
                <h3><i class="fas fa-check-square"></i> Mark Attendance</h3>
                <form method="POST" class="mark-attendance-form">
                    <input type="hidden" name="student_id" value="<?= $selId ?>">
                    <div class="form-group"><label>Date</label><input type="date" class="form-control" name="date" value="<?= date('Y-m-d') ?>" required></div>
                    <div class="form-group"><label>Status</label><select class="form-control" name="status"><option value="Present">Present</option><option value="Absent">Absent</option></select></div>
                    <button name="mark" class="btn btn-primary">Record</button>
                </form>
            </div>

            <?php if ($summary): ?>
            <div class="card" style="margin-top:1rem">
                <h3>Summary</h3>
                <div class="att-summary-grid">
                    <div class="att-stat"><span class="att-stat-value"><?= $summary['total'] ?></span><span class="att-stat-label">Total</span></div>
                    <div class="att-stat"><span class="att-stat-value text-success"><?= $summary['present'] ?></span><span class="att-stat-label">Present</span></div>
                    <div class="att-stat"><span class="att-stat-value text-danger"><?= $summary['absent'] ?></span><span class="att-stat-label">Absent</span></div>
                    <div class="att-stat"><span class="att-stat-value" style="color:var(--primary)"><?= $summary['percentage'] ?>%</span><span class="att-stat-label">Percentage</span></div>
                </div>
            </div>

            <div class="card" style="margin-top:1rem">
                <h3>History</h3>
                <?php if (empty($records)): ?><p class="empty-state">No records yet</p>
                <?php else: ?>
                <table class="data-table">
                    <thead><tr><th>Date</th><th>Status</th><th>Toggle</th></tr></thead>
                    <tbody>
                    <?php foreach ($records as $r): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($r['date'])) ?></td>
                        <td><span class="badge badge-<?= strtolower($r['status']) ?>"><?= $r['status'] ?></span></td>
                        <td><form method="POST" style="display:inline"><input type="hidden" name="att_id" value="<?= $r['id'] ?>"><button name="toggle" class="btn btn-secondary btn-sm">Toggle</button></form></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
            <?php endif; endif; ?>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
