<?php
$pageTitle = 'Dashboard';
require_once 'config/database.php';
require_once 'includes/header.php';

// Fetch stats
$totalStudents = $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$totalCourses = $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
$attStats = $pdo->query("SELECT COUNT(*) as total, SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present FROM attendance")->fetch();
$avgAttendance = $attStats['total'] > 0 ? round(($attStats['present'] / $attStats['total']) * 100, 1) : 0;
$avgMarks = round($pdo->query('SELECT COALESCE(AVG(marks),0) FROM marks')->fetchColumn(), 1);
$recentStudents = $pdo->query('SELECT * FROM students ORDER BY created_at DESC LIMIT 5')->fetchAll();

// Attendance data for chart
$attPresent = $attStats['present'] ?? 0;
$attAbsent = ($attStats['total'] ?? 0) - $attPresent;

// Department-wise student count
$deptData = $pdo->query('SELECT department, COUNT(*) as cnt FROM students GROUP BY department ORDER BY cnt DESC')->fetchAll();
?>

<div class="page-content fade-in">
    <div class="page-header">
        <div><h1><i class="fas fa-home"></i> Dashboard</h1><p>Welcome to the Student Information Management System</p></div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(108,92,231,0.12);color:#6c5ce7"><i class="fas fa-users fa-lg"></i></div>
            <div class="stat-info"><h3 class="stat-value"><?= $totalStudents ?></h3><p class="stat-label">Total Students</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(0,206,201,0.12);color:#00cec9"><i class="fas fa-book fa-lg"></i></div>
            <div class="stat-info"><h3 class="stat-value"><?= $totalCourses ?></h3><p class="stat-label">Total Courses</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(0,184,148,0.12);color:#00b894"><i class="fas fa-check-square fa-lg"></i></div>
            <div class="stat-info"><h3 class="stat-value"><?= $avgAttendance ?>%</h3><p class="stat-label">Avg Attendance</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(253,121,168,0.12);color:#fd79a8"><i class="fas fa-award fa-lg"></i></div>
            <div class="stat-info"><h3 class="stat-value"><?= $avgMarks ?></h3><p class="stat-label">Avg Marks</p></div>
        </div>
    </div>

    <div class="charts-grid">
        <div class="card chart-card">
            <h3>Attendance Overview</h3>
            <div class="chart-container doughnut-container">
                <canvas id="attendanceChart"></canvas>
                <div class="doughnut-center"><span class="doughnut-value"><?= $avgAttendance ?>%</span><span class="doughnut-label">Present</span></div>
            </div>
        </div>
        <div class="card chart-card">
            <h3>Students by Department</h3>
            <div class="chart-container"><canvas id="deptChart"></canvas></div>
        </div>
    </div>

    <div class="card recent-card">
        <div class="card-header-row"><h3>Recent Students</h3><a href="students.php" class="btn btn-secondary btn-sm">View All</a></div>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Name</th><th>Admission No.</th><th>Department</th><th>Semester</th></tr></thead>
                <tbody>
                    <?php foreach ($recentStudents as $s): ?>
                    <tr onclick="location.href='student_profile.php?id=<?= $s['id'] ?>'" style="cursor:pointer">
                        <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                        <td><?= htmlspecialchars($s['admission_number']) ?></td>
                        <td><?= htmlspecialchars($s['department']) ?></td>
                        <td><?= $s['semester'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
new Chart(document.getElementById('attendanceChart'), {
    type: 'doughnut',
    data: { labels: ['Present','Absent'], datasets: [{ data: [<?= $attPresent ?>,<?= $attAbsent ?>], backgroundColor: ['#00b894','#e17055'], borderWidth: 0, cutout: '72%' }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
});
new Chart(document.getElementById('deptChart'), {
    type: 'bar',
    data: { labels: [<?= implode(',', array_map(fn($d) => "'" . $d['department'] . "'", $deptData)) ?>], datasets: [{ label: 'Students', data: [<?= implode(',', array_map(fn($d) => $d['cnt'], $deptData)) ?>], backgroundColor: 'rgba(108,92,231,0.7)', borderRadius: 6 }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.04)' } }, x: { grid: { display: false } } } }
});
</script>

<?php require_once 'includes/footer.php'; ?>
