<?php
$pageTitle = 'Marks';
require_once 'config/database.php';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_marks'])) {
        $check = $pdo->prepare('SELECT id FROM marks WHERE student_id=? AND subject=?');
        $check->execute([$_POST['student_id'], trim($_POST['subject'])]);
        if ($check->fetch()) { $msg = 'error&text=Marks already exist for this subject'; }
        else {
            $pdo->prepare('INSERT INTO marks (student_id,subject,marks) VALUES (?,?,?)')->execute([$_POST['student_id'], trim($_POST['subject']), (int)$_POST['marks']]);
            $msg = 'success&text=Marks added';
        }
        header("Location: marks.php?student_id={$_POST['student_id']}&msg=$msg"); exit;
    } elseif (isset($_POST['update_marks'])) {
        $pdo->prepare('UPDATE marks SET subject=?,marks=? WHERE id=?')->execute([trim($_POST['subject']), (int)$_POST['marks'], $_POST['mark_id']]);
        header("Location: marks.php?student_id={$_POST['student_id']}&msg=success&text=Marks updated"); exit;
    }
}

$students = $pdo->query('SELECT * FROM students ORDER BY name')->fetchAll();
$selId = $_GET['student_id'] ?? '';
$records = []; $summary = null;

if ($selId) {
    $records = $pdo->prepare('SELECT * FROM marks WHERE student_id=? ORDER BY subject'); $records->execute([$selId]); $records = $records->fetchAll();
    $total = array_sum(array_column($records, 'marks'));
    $avg = count($records) > 0 ? round($total / count($records), 1) : 0;
    $summary = ['subjects' => count($records), 'total' => $total, 'average' => $avg, 'highest' => $records ? max(array_column($records,'marks')) : 0];
}

function getGrade($m) {
    if ($m>=90) return ['A+','#00b894']; if ($m>=80) return ['A','#00cec9']; if ($m>=70) return ['B','#6c5ce7'];
    if ($m>=60) return ['C','#fdcb6e']; if ($m>=50) return ['D','#e17055']; return ['F','#d63031'];
}

$editMark = null;
if (isset($_GET['edit_mark'])) { $em = $pdo->prepare('SELECT * FROM marks WHERE id=?'); $em->execute([$_GET['edit_mark']]); $editMark = $em->fetch(); }
?>

<div class="page-content fade-in">
    <div class="page-header"><h1><i class="fas fa-award"></i> Marks Management</h1></div>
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
                    <div><strong><?= htmlspecialchars($s['name']) ?></strong><br><small class="text-muted"><?= $s['department'] ?></small></div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="attendance-right">
            <?php if ($selId): ?>
            <div class="card">
                <div class="card-header-row"><h3><i class="fas fa-award"></i> Marks</h3>
                <button class="btn btn-primary btn-sm" onclick="document.getElementById('markModal').style.display='flex'"><i class="fas fa-plus"></i> Add Marks</button></div>

                <?php if (empty($records)): ?><p class="empty-state">No marks recorded</p>
                <?php else: ?>
                <table class="data-table">
                    <thead><tr><th>Subject</th><th>Marks</th><th>Grade</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($records as $m): $g = getGrade($m['marks']); ?>
                    <tr>
                        <td><?= htmlspecialchars($m['subject']) ?></td>
                        <td><strong><?= $m['marks'] ?></strong>/100</td>
                        <td><span class="badge" style="background:<?= $g[1] ?>18;color:<?= $g[1] ?>"><?= $g[0] ?></span></td>
                        <td><a href="?student_id=<?= $selId ?>&edit_mark=<?= $m['id'] ?>" class="btn-icon" style="color:var(--warning)"><i class="fas fa-edit"></i></a></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>

            <?php if ($summary && $summary['subjects'] > 0): ?>
            <div class="card" style="margin-top:1rem">
                <h3>Summary</h3>
                <div class="att-summary-grid">
                    <div class="att-stat"><span class="att-stat-value"><?= $summary['subjects'] ?></span><span class="att-stat-label">Subjects</span></div>
                    <div class="att-stat"><span class="att-stat-value"><?= $summary['total'] ?></span><span class="att-stat-label">Total</span></div>
                    <div class="att-stat"><span class="att-stat-value" style="color:var(--primary)"><?= $summary['average'] ?></span><span class="att-stat-label">Average</span></div>
                    <div class="att-stat"><span class="att-stat-value text-success"><?= $summary['highest'] ?></span><span class="att-stat-label">Highest</span></div>
                </div>
            </div>
            <?php endif; endif; ?>
        </div>
    </div>
</div>

<!-- Add/Edit Marks Modal -->
<div class="modal-overlay" id="markModal" style="display:<?= $editMark ? 'flex' : 'none' ?>">
    <div class="modal-content fade-in">
        <div class="modal-header"><h3><?= $editMark ? 'Edit' : 'Add' ?> Marks</h3><button class="btn-icon btn-secondary" onclick="document.getElementById('markModal').style.display='none';<?= $editMark ? "location.href='marks.php?student_id=$selId'" : '' ?>"><i class="fas fa-times"></i></button></div>
        <div class="modal-body">
            <form method="POST">
                <input type="hidden" name="student_id" value="<?= $selId ?>">
                <?php if($editMark): ?><input type="hidden" name="mark_id" value="<?= $editMark['id'] ?>"><?php endif; ?>
                <div class="form-group"><label>Subject *</label><input class="form-control" name="subject" required value="<?= htmlspecialchars($editMark['subject'] ?? '') ?>" placeholder="e.g. Data Structures"></div>
                <div class="form-group"><label>Marks (0-100) *</label><input type="number" class="form-control" name="marks" min="0" max="100" required value="<?= $editMark['marks'] ?? '' ?>"></div>
                <div class="modal-actions"><button type="button" class="btn btn-secondary" onclick="document.getElementById('markModal').style.display='none';<?= $editMark ? "location.href='marks.php?student_id=$selId'" : '' ?>">Cancel</button><button name="<?= $editMark ? 'update_marks' : 'add_marks' ?>" class="btn btn-primary"><?= $editMark ? 'Update' : 'Add Marks' ?></button></div>
            </form>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
