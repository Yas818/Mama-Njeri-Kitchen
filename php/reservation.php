<?php
// Mama Njeri's Kitchen reservation handler
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../html/index.html');
    exit;
}
function clean($v)
{
    return trim((string)$v);
}
$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$date = clean($_POST['date'] ?? '');
$guests = (int)($_POST['guests'] ?? 0);
$meal = clean($_POST['meal'] ?? '');
$requests = clean($_POST['requests'] ?? '');
$errors = [];
if (strlen($name) < 2 || strlen($name) > 100) $errors[] = 'Please enter a valid name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
if (!preg_match('/^[0-9+ ()-]{7,20}$/', $phone)) $errors[] = 'Please enter a valid telephone number.';
$d = DateTime::createFromFormat('Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date || $date < date('Y-m-d')) $errors[] = 'Please choose a valid future date.';
if ($guests < 1 || $guests > 30) $errors[] = 'Guests must be between 1 and 30.';
if (strlen($requests) > 1000) $errors[] = 'Requests are too long.';
if ($errors) {
    http_response_code(400);
    echo '<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="../css/style.css"></head><body><section><div class="container info-panel"><h2>Please check your reservation</h2><ul>';
    foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>';
    echo '</ul><p><a class="button" href="../html/index.html#reservation">Go back</a></p></div></section></body></html>';
    exit;
}
try {
    $pdo = new PDO('mysql:host=localhost;dbname=mama_njeri_kitchen;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $sql = 'INSERT INTO reservations (name,email,phone,reservation_date,guests,preferred_meal,special_requests) VALUES (:name,:email,:phone,:date,:guests,:meal,:requests)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name' => $name, ':email' => $email, ':phone' => $phone, ':date' => $date, ':guests' => $guests, ':meal' => $meal, ':requests' => $requests]);
    echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="../css/style.css"><title>Reservation received</title></head><body><section><div class="container info-panel"><h2>Thank you!</h2><p>Your reservation request has been received. The restaurant will contact you to confirm.</p><a class="button" href="../html/index.html">Return to website</a></div></section></body></html>';
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Sorry, we could not save your reservation. Please ensure MySQL is running and the database is set up.';
}
