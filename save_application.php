<?php
// Receives the form of apply.html, checks it and saves it in the database.
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: apply.html');
    exit;
}

$depts     = ['Computer Science', 'Business Administration', 'Engineering', 'Education'];
$roomTypes = ['Single', 'Double', 'Triple'];
$errors    = [];

$name     = post('name');
$roll     = post('roll');
$email    = post('email');
$phone    = post('phone');
$age      = (int)post('age');
$dept     = post('dept');
$semester = (int)post('semester');
$roomtype = post('roomtype');
$checkin  = post('checkin');
$guardian = post('guardian');
$gphone   = post('gphone');
$address  = post('address');

if ($name === '' || strlen($name) > 100)             $errors[] = 'Please enter your full name.';
if ($roll === '' || strlen($roll) > 30)              $errors[] = 'Please enter your university roll number.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))      $errors[] = 'Please enter a valid email address.';
if (!preg_match('/^[0-9+\-\s]{10,20}$/', $phone))    $errors[] = 'Please enter a valid phone number.';
if ($age < 16 || $age > 40)                          $errors[] = 'Age must be between 16 and 40.';
if (!in_array($dept, $depts, true))                  $errors[] = 'Please select a department.';
if ($semester < 1 || $semester > 8)                  $errors[] = 'Please select a semester (1 to 8).';
if (!in_array($roomtype, $roomTypes, true))          $errors[] = 'Please select a room type.';
$d = DateTime::createFromFormat('Y-m-d', $checkin);
if (!$d || $d->format('Y-m-d') !== $checkin)         $errors[] = 'Please choose a valid check-in date.';
elseif ($checkin < date('Y-m-d'))                    $errors[] = 'Check-in date cannot be in the past.';
if ($guardian === '')                                $errors[] = 'Please enter the guardian name.';
if (!preg_match('/^[0-9+\-\s]{10,20}$/', $gphone))   $errors[] = 'Please enter a valid guardian phone number.';
if ($address === '')                                 $errors[] = 'Please enter your home address.';
if (empty($_POST['agree']))                          $errors[] = 'You must agree to follow the hostel rules.';

if (!$errors) {
    try {
        $st = db()->prepare(
            'INSERT INTO applications
             (name, roll_no, email, phone, age, dept, semester, room_type, checkin, guardian, guardian_phone, address)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?)'
        );
        $st->execute([$name, $roll, $email, $phone, $age, $dept, $semester, $roomtype, $checkin, $guardian, $gphone, $address]);
    } catch (PDOException $ex) {
        $errors[] = 'Sorry, your application could not be saved. Please try again later.';
    }
}

if ($errors) {
    page_top('Application Error', 'Application Not Submitted', 'Please correct the following');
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

page_top('Application Submitted', 'Application Submitted', 'Thank you, ' . $name);
?>
    <section class="container" style="max-width:700px;">
      <div class="alert alert-success">Application submitted! The warden will contact you soon.</div>
      <a href="index.html" class="btn">Back to Home</a>
    </section>
<?php page_bottom(); ?>