<?php
$pageTitle = 'Student Profile';
require_once 'config/database.php';
require_once 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: students.php'); exit; }

// Handle enrollment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin()) {
    if (isset($_POST['enroll'])) {
        $stmt = $pdo->prepare('INSERT IGNORE INTO student_courses (student_id, course_id) VALUES (?,?)');
        $stmt->execute([$id, $_POST['course_id']]);
    } elseif (isset($_POST['unenroll'])) {
        $stmt = $pdo->prepare('DELETE FROM student_courses WHERE id = ?');
        $stmt->execute([$_POST['enrollment_id']]);
    }
    header("Location: student_profile.php?id=$id");
    exit;
}

$student = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$student->execute([$id]);
$student = $student->fetch();
if (!$student) { header('Location: students.php'); exit; }

$courses = $pdo->prepare('SELECT c.*, sc.id as enrollment_id FROM student_courses sc JOIN courses c ON sc.course_id=c.id WHERE sc.student_id=?');
$courses->execute([$id]);
$courses = $courses->fetchAll();

$att = $pdo->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present FROM attendance WHERE student_id=?");
$att->execute([$id]);
$att = $att->fetch();
$attPct = $att['total'] > 0 ? round(($att['present']/$att['total'])*100,1) : 0;

$marks = $pdo->prepare('SELECT * FROM marks WHERE student_id=? ORDER BY subject');
$marks->execute([$id]);
$marks = $marks->fetchAll();
$totalMarks = array_sum(array_column($marks, 'marks'));
$avgMarks = count($marks) > 0 ? round($totalMarks / count($marks), 1) : 0;

$allCourses = $pdo->query('SELECT * FROM courses ORDER BY course_name')->fetchAll();
$enrolledIds = array_column($courses, 'id');
?>

<div class="page-content fade-in">
    <a href="students.php" class="btn btn-secondary" style="margin-bottom:1rem"><i class="fas fa-arrow-left"></i> Back</a>

    <div class="profile-grid">
        <div class="card profile-main">
            <div class="profile-header-card">
                <div class="profile-avatar"><?= strtoupper(substr($student['name'],0,1)) ?></div>
                <div><h2><?= htmlspecialchars($student['name']) ?></h2><p class="text-muted"><?= $student['admission_number'] ?> · <?= $student['department'] ?></p></div>
            </div>
            <div class="profile-details">
                <div class="detail-item"><i class="fas fa-calendar"></i> <span>DOB:</span> <strong><?= date('d M Y', strtotime($student['date_of_birth'])) ?></strong></div>
                <div class="detail-item"><i class="fas fa-venus-mars"></i> <span>Gender:</span> <strong><?= $student['gender'] ?></strong></div>
                <div class="detail-item"><i class="fas fa-phone"></i> <span>Contact:</span> <strong><?= htmlspecialchars($student['contact']) ?></strong></div>
                <div class="detail-item"><i class="fas fa-map-marker-alt"></i> <span>Address:</span> <strong><?= htmlspecialchars($student['address'] ?: 'N/A') ?></strong></div>
                <div class="detail-item"><i class="fas fa-layer-group"></i> <span>Semester:</span> <strong><?= $student['semester'] ?></strong></div>
                <div class="detail-item"><i class="fas fa-calendar-check"></i> <span>Admitted:</span> <strong><?= date('d M Y', strtotime($student['admission_date'])) ?></strong></div>
            </div>
        </div>
        <div class="card">
            <h3>Attendance</h3>
            <div class="chart-container doughnut-container" style="height:200px">
                <canvas id="attChart"></canvas>
                <div class="doughnut-center"><span class="doughnut-value"><?= $attPct ?>%</span></div>
            </div>
            <div class="summary-row"><span>Total: <?= $att['total'] ?></span><span class="text-success">Present: <?= $att['present'] ?? 0 ?></span><span class="text-danger">Absent: <?= ($att['total'] ?? 0) - ($att['present'] ?? 0) ?></span></div>
        </div>
    </div>

    <div class="profile-grid" style="margin-top:1.5rem">
        <div class="card">
            <div class="card-header-row">
                <h3>Enrolled Courses (<?= count($courses) ?>)</h3>
                <?php if (isAdmin()): ?>
                <form method="POST" style="display:flex;gap:0.5rem">
                    <select name="course_id" class="form-control" style="width:200px" required>
                        <option value="">Select course...</option>
                        <?php foreach ($allCourses as $c): if (!in_array($c['id'], $enrolledIds)): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['course_name']) ?></option>
                        <?php endif; endforeach; ?>
                    </select>
                    <button name="enroll" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Enroll</button>
                </form>
                <?php endif; ?>
            </div>
            <?php if (empty($courses)): ?><p class="empty-state">No courses enrolled</p>
            <?php else: ?>
            <table class="data-table">
                <thead><tr><th>Course</th><?php if(isAdmin()): ?><th>Action</th><?php endif; ?></tr></thead>
                <tbody>
                <?php foreach ($courses as $c): ?>
                <tr><td><?= htmlspecialchars($c['course_name']) ?></td>
                <?php if(isAdmin()): ?><td><form method="POST" style="display:inline"><input type="hidden" name="enrollment_id" value="<?= $c['enrollment_id'] ?>"><button name="unenroll" class="btn-icon" style="color:var(--danger)" onclick="return confirm('Remove?')"><i class="fas fa-trash"></i></button></form></td><?php endif; ?>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
        <div class="card">
            <h3>Marks</h3>
            <?php if (empty($marks)): ?><p class="empty-state">No marks recorded</p>
            <?php else: ?>
            <table class="data-table">
                <thead><tr><th>Subject</th><th>Marks</th></tr></thead>
                <tbody>
                <?php foreach ($marks as $m): ?>
                <tr><td><?= htmlspecialchars($m['subject']) ?></td><td><strong><?= $m['marks'] ?></strong>/100</td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="summary-row" style="margin-top:1rem"><span>Total: <?= $totalMarks ?></span><span>Average: <strong><?= $avgMarks ?></strong></span></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
new Chart(document.getElementById('attChart'), {
    type: 'doughnut',
    data: { labels: ['Present','Absent'], datasets: [{ data: [<?= $att['present'] ?? 0 ?>,<?= ($att['total'] ?? 0) - ($att['present'] ?? 0) ?>], backgroundColor: ['#00b894','#e17055'], borderWidth: 0, cutout: '70%' }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
});
</script>
<?php require_once 'includes/footer.php'; ?>
