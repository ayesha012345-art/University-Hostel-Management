<?php
// $base = '' for files in the main folder, '../' for files inside /admin.
function page_top(string $title, string $heading, string $sub = '', string $base = ''): void {
    $links = [
        'index.html' => 'Home', 'about.html' => 'About', 'rooms.html' => 'Rooms', 'apply.html' => 'Apply',
        'facilities.html' => 'Facilities', 'gallery.html' => 'Gallery', 'events.html' => 'Events', 'contact.html' => 'Contact',
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> | University Hostel Management</title>
  <link rel="stylesheet" href="<?= $base ?>css/style.css">
  <style>
    .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 18px; }
    .alert-success { background: #e6f6ec; border: 1px solid #2e9e5b; color: #1b6b3c; }
    .alert-error { background: #fdeaea; border: 1px solid #d64545; color: #9b2323; }
    .alert ul { margin: 6px 0 0 20px; }
    .admin-wrap { max-width: 1100px; margin: 30px auto; padding: 0 16px; }
    .admin-wrap h2 { margin: 28px 0 12px; }
    .admin-wrap table { width: 100%; border-collapse: collapse; background: #fff; font-size: .9rem; }
    .admin-wrap th, .admin-wrap td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; vertical-align: top; }
    .admin-wrap th { background: #f1f3f6; }
    .admin-wrap form.inline { display: inline; }
    .btn-small { padding: 4px 10px; font-size: .8rem; border: 0; border-radius: 4px; cursor: pointer; color: #fff; }
    .btn-ok { background: #2e9e5b; } .btn-no { background: #d64545; } .btn-grey { background: #6b7280; }
    .tag { padding: 2px 8px; border-radius: 10px; font-size: .75rem; color: #fff; }
    .tag-pending { background: #d9962b; } .tag-approved { background: #2e9e5b; } .tag-rejected { background: #d64545; }
    .admin-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
    .table-scroll { overflow-x: auto; }
  </style>
</head>
<body>
  <header>
    <div class="navbar">
      <a href="<?= $base ?>index.html" class="logo"><img src="<?= $base ?>images/logo.png" alt="Hostel Management logo"><span>UniHostel</span></a>
      <nav>
        <ul>
<?php foreach ($links as $file => $label): ?>
          <li><a href="<?= $base . $file ?>"><?= $label ?></a></li>
<?php endforeach; ?>
        </ul>
      </nav>
    </div>
  </header>
  <main>
    <section class="page-banner"><h1><?= e($heading) ?></h1><?php if ($sub !== ''): ?><p><?= e($sub) ?></p><?php endif; ?></section>
<?php
}

function page_bottom(): void {
    ?>
  </main>
  <footer><p>&copy; <?= date('Y') ?> University Hostel Management | All Rights Reserved</p></footer>
</body>
</html>
<?php
}