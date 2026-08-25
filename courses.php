<?php
$pageTitle = 'Courses';
require_once 'config/database.php';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin()) {
    if ($_POST['action'] === 'add') {
        $pdo->prepare('INSERT INTO courses (course_name) VALUES (?)')->execute([trim($_POST['course_name'])]);
    } elseif ($_POST['action'] === 'edit') {
        $pdo->prepare('UPDATE courses SET course_name=? WHERE id=?')->execute([trim($_POST['course_name']), $_POST['edit_id']]);
    }
    header('Location: courses.php?msg=saved'); exit;
}
if (isset($_GET['delete']) && isAdmin()) {
    $pdo->prepare('DELETE FROM courses WHERE id=?')->execute([$_GET['delete']]);
    header('Location: courses.php?msg=deleted'); exit;
}

$courses = $pdo->query('SELECT c.*, COUNT(sc.id) as enrollment_count FROM courses c LEFT JOIN student_courses sc ON c.id=sc.course_id GROUP BY c.id ORDER BY c.course_name')->fetchAll();
$editCourse = null;
if (isset($_GET['edit'])) { $ec = $pdo->prepare('SELECT * FROM courses WHERE id=?'); $ec->execute([$_GET['edit']]); $editCourse = $ec->fetch(); }
?>

<div class="page-content fade-in">
    <div class="page-header">
        <div><h1>Courses</h1><p><?= count($courses) ?> courses</p></div>
        <?php if(isAdmin()): ?><button class="btn btn-primary" onclick="document.getElementById('courseModal').style.display='flex'"><i class="fas fa-plus"></i> Add Course</button><?php endif; ?>
    </div>
    <?php if(isset($_GET['msg'])): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> Course <?= htmlspecialchars($_GET['msg']) ?> successfully!</div><?php endif; ?>

    <div class="courses-grid">
        <?php foreach ($courses as $c): ?>
        <div class="card course-card fade-in">
            <div class="course-icon"><i class="fas fa-book fa-lg"></i></div>
            <h3><?= htmlspecialchars($c['course_name']) ?></h3>
            <p class="text-muted"><?= $c['enrollment_count'] ?> student<?= $c['enrollment_count']!=1?'s':'' ?> enrolled</p>
            <?php if(isAdmin()): ?>
            <div class="course-actions">
                <a href="?edit=<?= $c['id'] ?>" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                <a href="?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this course?')"><i class="fas fa-trash"></i> Delete</a>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="modal-overlay" id="courseModal" style="display:<?= $editCourse ? 'flex' : 'none' ?>">
    <div class="modal-content fade-in">
        <div class="modal-header"><h3><?= $editCourse ? 'Edit' : 'Add' ?> Course</h3><button class="btn-icon btn-secondary" onclick="document.getElementById('courseModal').style.display='none';<?= $editCourse ? "location.href='courses.php'" : '' ?>"><i class="fas fa-times"></i></button></div>
        <div class="modal-body">
            <form method="POST">
                <input type="hidden" name="action" value="<?= $editCourse ? 'edit' : 'add' ?>">
                <?php if($editCourse): ?><input type="hidden" name="edit_id" value="<?= $editCourse['id'] ?>"><?php endif; ?>
                <div class="form-group"><label>Course Name *</label><input class="form-control" name="course_name" required value="<?= htmlspecialchars($editCourse['course_name'] ?? '') ?>" placeholder="e.g. Data Structures"></div>
                <div class="modal-actions"><button type="button" class="btn btn-secondary" onclick="document.getElementById('courseModal').style.display='none';<?= $editCourse ? "location.href='courses.php'" : '' ?>">Cancel</button><button type="submit" class="btn btn-primary"><?= $editCourse ? 'Update' : 'Add Course' ?></button></div>
            </form>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
