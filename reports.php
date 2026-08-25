<?php
$pageTitle = 'Reports';
require_once 'config/database.php';
require_once 'includes/header.php';

$students = $pdo->query('SELECT * FROM students ORDER BY name')->fetchAll();
$selId = $_GET['student_id'] ?? '';
$report = null;

if ($selId) {
    $st = $pdo->prepare('SELECT * FROM students WHERE id=?'); $st->execute([$selId]); $student = $st->fetch();
    $courses = $pdo->prepare('SELECT c.* FROM student_courses sc JOIN courses c ON sc.course_id=c.id WHERE sc.student_id=?'); $courses->execute([$selId]); $courses = $courses->fetchAll();
    $att = $pdo->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as present FROM attendance WHERE student_id=?"); $att->execute([$selId]); $att = $att->fetch();
    $attPct = $att['total'] > 0 ? round(($att['present']/$att['total'])*100,1) : 0;
    $marks = $pdo->prepare('SELECT * FROM marks WHERE student_id=? ORDER BY subject'); $marks->execute([$selId]); $marks = $marks->fetchAll();
    $totalM = array_sum(array_column($marks,'marks'));
    $avgM = count($marks) > 0 ? round($totalM/count($marks),1) : 0;
    $report = compact('student','courses','att','attPct','marks','totalM','avgM');
}
$colors = ['#6c5ce7','#00cec9','#fd79a8','#00b894','#fdcb6e','#74b9ff','#e17055','#a29bfe'];
?>

<div class="page-content fade-in">
    <div class="page-header"><h1><i class="fas fa-file-alt"></i> Reports</h1></div>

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
            <?php if ($report): ?>
            <div class="card">
                <div class="card-header-row"><h3>Student Report — <?= htmlspecialchars($report['student']['name']) ?></h3>
                <button class="btn btn-secondary btn-sm" onclick="window.print()"><i class="fas fa-print"></i> Print</button></div>
                <div class="report-info-grid">
                    <div><span class="text-muted">Admission No.</span><strong><?= $report['student']['admission_number'] ?></strong></div>
                    <div><span class="text-muted">Department</span><strong><?= $report['student']['department'] ?></strong></div>
                    <div><span class="text-muted">Semester</span><strong><?= $report['student']['semester'] ?></strong></div>
                    <div><span class="text-muted">Gender</span><strong><?= $report['student']['gender'] ?></strong></div>
                    <div><span class="text-muted">Contact</span><strong><?= $report['student']['contact'] ?></strong></div>
                    <div><span class="text-muted">DOB</span><strong><?= date('d M Y',strtotime($report['student']['date_of_birth'])) ?></strong></div>
                </div>
            </div>

            <div class="report-charts-grid" style="margin-top:1rem">
                <div class="card">
                    <h3>Attendance (<?= $report['attPct'] ?>%)</h3>
                    <?php if($report['att']['total']>0): ?>
                    <div class="chart-container doughnut-container" style="height:220px">
                        <canvas id="rAttChart"></canvas>
                        <div class="doughnut-center"><span class="doughnut-value"><?= $report['attPct'] ?>%</span></div>
                    </div>
                    <?php else: ?><p class="empty-state">No attendance data</p><?php endif; ?>
                    <div class="summary-row" style="margin-top:0.5rem"><span>Total: <?= $report['att']['total'] ?></span><span class="text-success">P: <?= $report['att']['present']??0 ?></span><span class="text-danger">A: <?= ($report['att']['total']??0)-($report['att']['present']??0) ?></span></div>
                </div>
                <div class="card">
                    <h3>Marks (Avg: <?= $report['avgM'] ?>)</h3>
                    <?php if($report['marks']): ?>
                    <div class="chart-container" style="height:220px"><canvas id="rMarksChart"></canvas></div>
                    <?php else: ?><p class="empty-state">No marks data</p><?php endif; ?>
                </div>
            </div>

            <div class="report-charts-grid" style="margin-top:1rem">
                <div class="card">
                    <h3>Enrolled Courses (<?= count($report['courses']) ?>)</h3>
                    <?php if($report['courses']): ?><ul class="report-list"><?php foreach($report['courses'] as $c): ?><li><?= htmlspecialchars($c['course_name']) ?></li><?php endforeach; ?></ul>
                    <?php else: ?><p class="empty-state">No courses</p><?php endif; ?>
                </div>
                <div class="card">
                    <h3>Marks Breakdown</h3>
                    <?php if($report['marks']): ?>
                    <table class="data-table">
                        <thead><tr><th>Subject</th><th>Marks</th></tr></thead>
                        <tbody>
                        <?php foreach($report['marks'] as $m): ?><tr><td><?= htmlspecialchars($m['subject']) ?></td><td><strong><?= $m['marks'] ?></strong>/100</td></tr><?php endforeach; ?>
                        <tr style="background:var(--bg-input)"><td><strong>Average</strong></td><td><strong><?= $report['avgM'] ?></strong></td></tr>
                        </tbody>
                    </table>
                    <?php else: ?><p class="empty-state">No marks</p><?php endif; ?>
                </div>
            </div>

            <script>
            <?php if($report['att']['total']>0): ?>
            new Chart(document.getElementById('rAttChart'),{type:'doughnut',data:{labels:['Present','Absent'],datasets:[{data:[<?= $report['att']['present']??0 ?>,<?= ($report['att']['total']??0)-($report['att']['present']??0) ?>],backgroundColor:['#00b894','#e17055'],borderWidth:0,cutout:'70%'}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom'}}}});
            <?php endif; if($report['marks']): ?>
            new Chart(document.getElementById('rMarksChart'),{type:'bar',data:{labels:[<?= implode(',',array_map(fn($m)=>"'".substr($m['subject'],0,15)."'",$report['marks'])) ?>],datasets:[{label:'Marks',data:[<?= implode(',',array_column($report['marks'],'marks')) ?>],backgroundColor:[<?= implode(',',array_map(fn($i)=>"'".$colors[$i%8]."'",array_keys($report['marks']))) ?>],borderRadius:6}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,max:100,grid:{color:'rgba(0,0,0,0.04)'}},x:{grid:{display:false}}}}});
            <?php endif; ?>
            </script>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
