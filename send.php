<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('Method not allowed');
}
require __DIR__ . '/db.php';
$full_name = trim($_POST['full_name'] ?? '');
$personnummer = preg_replace('/\D+/', '', $_POST['personnummer'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$postadress = trim($_POST['postadress'] ?? '');
$gender = $_POST['gender'] ?? '';
switch ($gender) {case 'Man': case 'Kvinna': break; default: $gender = '';}
$sport = $_POST['sport'] ?? '';
switch ($sport) {case 'boxning': case 'brottning': case 'bjj': case 'fys': break; default: $sport = '';}
$visit_date = $_POST['visit_date'] ?? '';
$errors = [];
if ($full_name === '') $errors[] = 'Name required';
if (!preg_match('/^\d{12}$/', $personnummer)) $errors[] = 'Personnummer must be 12 digits';
if ($mobile === '') $errors[] = 'Mobile required';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
if ($address === '') $errors[] = 'Address required';
if ($postadress === '') $errors[] = 'Postadress required';
if ($gender === '') $errors[] = 'Gender required';
if ($sport === '') $errors[] = 'Sport required';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $visit_date)) $errors[] = 'Visit date required';
if ($errors) { http_response_code(400); exit(implode(', ', $errors)); }
$pdo->exec("CREATE TABLE IF NOT EXISTS members (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  personnummer CHAR(12) NOT NULL,
  mobile VARCHAR(30) NOT NULL,
  email VARCHAR(190) NOT NULL,
  address VARCHAR(190) NOT NULL,
  postadress VARCHAR(100) NOT NULL,
  gender ENUM('Man','Kvinna') NOT NULL,
  sport ENUM('boxning','brottning','bjj','fys') NOT NULL,
  visit_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_personnummer (personnummer),
  UNIQUE KEY uniq_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
$stmt = $pdo->prepare("INSERT INTO members (full_name, personnummer, mobile, email, address, postadress, gender, sport, visit_date) VALUES (:full_name, :personnummer, :mobile, :email, :address, :postadress, :gender, :sport, :visit_date)");
try {
  $stmt->execute([
    ':full_name' => $full_name,
    ':personnummer' => $personnummer,
    ':mobile' => $mobile,
    ':email' => $email,
    ':address' => $address,
    ':postadress' => $postadress,
    ':gender' => $gender,
    ':sport' => $sport,
    ':visit_date' => $visit_date,
  ]);
} catch (PDOException $e) {
  if ($e->getCode() === '23000') {
    http_response_code(409);
    exit('Email eller personnummer finns redan');
  }
  http_response_code(500);
  exit('Server error');
}
header('Location: thankyou.html');
exit;
