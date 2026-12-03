<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$fields = [
    'name' => 'Full Name', 'email' => 'Email', 'phone' => 'Mobile Number',
    'dob' => 'Date of Birth', 'gender' => 'Gender', 'course' => 'Course',
    'address' => 'Address'
];

$data = [];
$errors = [];
foreach ($fields as $key => $label) {
    $value = $_POST[$key] ?? '';
    $data[$key] = is_string($value) ? trim($value) : '';
    if ($data[$key] === '') $errors[] = "$label is required.";
}
if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email is not valid.';
}
if ($data['phone'] !== '' && !preg_match('/^\d{10}$/', $data['phone'])) {
    $errors[] = 'Mobile number must be 10 digits.';
}

function clean($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registration Result</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="card">
  <?php if ($errors): ?>
    <h1>Please correct these errors</h1>
    <ul class="errors">
      <?php foreach ($errors as $error): ?><li><?= clean($error) ?></li><?php endforeach; ?>
    </ul>
  <?php else: ?>
    <h1>Registration Successful</h1>
    <table>
      <?php foreach ($fields as $key => $label): ?>
        <tr><th><?= $label ?></th><td><?= nl2br(clean($data[$key])) ?></td></tr>
      <?php endforeach; ?>
    </table>
    <button onclick="window.print()">Print</button>
  <?php endif; ?>
    <a class="btn" href="index.html">Back to Form</a>
  </main>
</body>
</html>