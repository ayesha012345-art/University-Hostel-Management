<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/layout.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = 'Invalid form session.';
    if (csrf_ok()) {
        $action = post('action');
        $id     = (int)post('id');
        try {
            if ($action === 'app_status' && in_array(post('status'), ['pending', 'approved', 'rejected'], true)) {
                db()->prepare('UPDATE applications SET status = ? WHERE id = ?')->execute([post('status'), $id]);
                $msg = 'Application updated.';
            } elseif ($action === 'app_delete') {
                db()->prepare('DELETE FROM applications WHERE id = ?')->execute([$id]);
                $msg = 'Application deleted.';
            } elseif ($action === 'review_delete') {
                db()->prepare('DELETE FROM reviews WHERE id = ?')->execute([$id]);
                $msg = 'Review deleted.';
            }
        } catch (PDOException $ex) {
            $msg = 'Database error.';
        }
    }
    $_SESSION['flash'] = $msg;
    header('Location: dashboard.php');
    exit;
}
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$apps    = db()->query('SELECT * FROM applications ORDER BY created_at DESC')->fetchAll();
$reviews = db()->query('SELECT * FROM reviews ORDER BY created_at DESC')->fetchAll();

// A small button that posts an action. $confirm shows a browser confirm box first.
function act_form(string $action, int $id, string $label, string $cls, string $extra = '', string $confirm = ''): string {
    $js = $confirm !== '' ? ' onsubmit="return confirm(\'' . e($confirm) . '\');"' : '';
    return '<form method="post" class="inline"' . $js . '>' . csrf_field()
         . '<input type="hidden" name="action" value="' . e($action) . '">'
         . '<input type="hidden" name="id" value="' . $id . '">' . $extra
         . '<button class="btn-small ' . $cls . '" type="submit">' . e($label) . '</button></form> ';
}

page_top('Admin Dashboard', 'Admin Dashboard', 'Manage applications and reviews', '../');
?>
    <div class="admin-wrap">
      <div class="admin-bar">
        <span>Applications: <strong><?= count($apps) ?></strong> | Reviews: <strong><?= count($reviews) ?></strong></span>
        <a href="logout.php" class="btn">Logout</a>
      </div>
<?php if ($flash): ?>
      <div class="alert alert-success" style="margin-top:14px;"><?= e($flash) ?></div>
<?php endif; ?>

      <h2>Room Applications</h2>
      <div class="table-scroll"><table>
        <thead><tr><th>#</th><th>Student</th><th>Roll No</th><th>Contact</th><th>Dept / Sem</th><th>Room</th><th>Check-in</th><th>Guardian</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
<?php if (!$apps): ?>
          <tr><td colspan="10">No applications yet.</td></tr>
<?php endif; ?>
<?php foreach ($apps as $a): ?>
          <tr>
            <td><?= (int)$a['id'] ?></td>
            <td><?= e($a['name']) ?><br><small>Age <?= (int)$a['age'] ?></small></td>
            <td><?= e($a['roll_no']) ?></td>
            <td><?= e($a['email']) ?><br><?= e($a['phone']) ?></td>
            <td><?= e($a['dept']) ?> / <?= (int)$a['semester'] ?></td>
            <td><?= e($a['room_type']) ?></td>
            <td><?= e($a['checkin']) ?></td>
            <td><?= e($a['guardian']) ?><br><?= e($a['guardian_phone']) ?></td>
            <td><span class="tag tag-<?= e($a['status']) ?>"><?= e(ucfirst($a['status'])) ?></span></td>
            <td>
              <?= act_form('app_status', (int)$a['id'], 'Approve', 'btn-ok', '<input type="hidden" name="status" value="approved">') ?>
              <?= act_form('app_status', (int)$a['id'], 'Reject', 'btn-no', '<input type="hidden" name="status" value="rejected">') ?>
              <?= act_form('app_delete', (int)$a['id'], 'Delete', 'btn-grey', '', 'Delete this application?') ?>
            </td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table></div>

      <h2>Visitor Reviews</h2>
      <div class="table-scroll"><table>
        <thead><tr><th>#</th><th>Name</th><th>Email / Phone</th><th>Education / Profession</th><th>Heard from</th><th>Visit again</th><th>Comment</th><th>Action</th></tr></thead>
        <tbody>
<?php if (!$reviews): ?>
          <tr><td colspan="8">No reviews yet.</td></tr>
<?php endif; ?>
<?php foreach ($reviews as $v): ?>
          <tr>
            <td><?= (int)$v['id'] ?></td>
            <td><?= e($v['name']) ?><br><small>Age <?= (int)$v['age'] ?></small></td>
            <td><?= e($v['email']) ?><br><?= e($v['phone']) ?></td>
            <td><?= e($v['education']) ?> / <?= e($v['profession']) ?></td>
            <td><?= e($v['heard_from']) ?></td>
            <td><?= e(ucfirst($v['visit_again'])) ?></td>
            <td><?= nl2br(e($v['comment'])) ?></td>
            <td><?= act_form('review_delete', (int)$v['id'], 'Delete', 'btn-no', '', 'Delete this review?') ?></td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
<?php page_bottom(); ?>