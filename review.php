<?php
// Receives the form of contact.html, checks it and saves it in the database.
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.html');
    exit;
}

$heardOptions = ['University Website', 'Friend / Senior', 'Social Media', 'Other'];
$errors = [];

$name  = post('cname');
$email = post('cmail');
$age   = (int)post('cage');
$phone = post('cno');
$edu   = post('cedu');
$prof  = post('cprof');
$hear  = post('hear');
$visit = post('visit');
$comm  = post('comment');
$news  = isset($_POST['newsletter']) ? 1 : 0;

if ($name === '' || strlen($name) > 100)             $errors[] = 'Please enter your name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))      $errors[] = 'Please enter a valid email address.';
if ($age < 10 || $age > 90)                          $errors[] = 'Age must be between 10 and 90.';
if (!preg_match('/^[0-9+\-\s]{10,20}$/', $phone))    $errors[] = 'Please enter a valid contact number.';
if ($edu === '')                                     $errors[] = 'Please enter your education.';
if ($prof === '')                                    $errors[] = 'Please enter your profession.';
if (!in_array($hear, $heardOptions, true))           $errors[] = 'Please tell us how you heard about us.';
if (!in_array($visit, ['yes', 'maybe', 'no'], true)) $errors[] = 'Please choose if you would visit again.';
if ($comm === '')                                    $errors[] = 'Please write a comment.';

if (!$errors) {
    try {
        $st = db()->prepare(
            'INSERT INTO reviews (name, email, age, phone, education, profession, heard_from, visit_again, comment, newsletter)
             VALUES (?,?,?,?,?,?,?,?,?,?)'
        );
        $st->execute([$name, $email, $age, $phone, $edu, $prof, $hear, $visit, $comm, $news]);
    } catch (PDOException $ex) {
        $errors[] = 'Sorry, your message could not be saved. Please try again later.';
    }
}

if ($errors) {
    page_top('Message Error', 'Message Not Sent', 'Please correct the following');
    ?>
    <section class="container" style="max-width:700px;">
      <div class="alert alert-error"><ul>
<?php foreach ($errors as $err): ?>
        <li><?= e($err) ?></li>
<?php endforeach; ?>
      </ul></div>
      <a href="javascript:history.back()" class="btn">Go Back</a>
    </section>
<?php
    page_bottom();
    exit;
}

page_top('Thank You', 'Thank You', 'We received your feedback');
?>
    <section class="container" style="max-width:700px;">
      <div class="alert alert-success">Thank you! Your message has been received.</div>
      <a href="index.html" class="btn">Back to Home</a>
    </section>
<?php page_bottom(); ?>