<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$fields = [
    "name" => "Full name", "usn" => "USN", "email" => "Email", "phone" => "Phone",
    "dob" => "Date of birth", "gender" => "Gender", "branch" => "Branch", "address" => "Address",
];
$data = [];
$errors = [];

foreach ($fields as $key => $label) {
    $value = isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : "";
    if ($value === "") {
        $errors[] = "$label is required.";
    }
    $data[$key] = $value;
}
if ($data["email"] !== "" && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email is not valid.";
}
if ($data["phone"] !== "" && !preg_match('/^\d{10}$/', $data["phone"])) {
    $errors[] = "Phone number must be 10 digits.";
}

function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration Details</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<?php if ($errors): ?>
  <h1>Please fix the following</h1>
  <ul>
  <?php foreach ($errors as $error): ?>
    <li><?= e($error) ?></li>
  <?php endforeach; ?>
  </ul>
<?php else: ?>
  <h1>Registration Successful</h1>
  <table>
  <?php foreach ($fields as $key => $label): ?>
    <tr><th><?= e($label) ?></th><td><?= nl2br(e($data[$key])) ?></td></tr>
  <?php endforeach; ?>
  </table>
<?php endif; ?>
<p><a href="index.html">Back to form</a></p>
</main>
</body>
</html>
