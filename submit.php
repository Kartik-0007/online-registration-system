<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

function respond(int $status, array $body): never {
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_SLASHES);
    exit;
}
function clean(string $key, int $max = 500): string {
    $value = trim((string)($_POST[$key] ?? ''));
    if (mb_strlen($value) > $max) throw new InvalidArgumentException("The field '$key' is too long.");
    return $value;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(405, ['success'=>false,'message'=>'Method not allowed.']);
$token = (string)($_POST['csrf_token'] ?? '');
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) respond(419, ['success'=>false,'message'=>'Your session expired. Refresh the form and try again.']);

try {
    $required = ['full_name','date_of_birth','gender','email','phone','address','city','state','pin_code','qualification','institution','category','purpose'];
    $data = [];
    foreach ($required as $key) {
        $data[$key] = clean($key, $key === 'address' ? 500 : 190);
        if ($data[$key] === '') throw new InvalidArgumentException('Please complete all required fields.');
    }
    foreach (['father_name','mother_name','nationality','alternate_phone','university','course','passing_year','score','skills','comments'] as $key) $data[$key] = clean($key, in_array($key, ['skills','comments']) ? 2000 : 190);

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Enter a valid email address.');
    if (!preg_match('/^[6-9][0-9]{9}$/', $data['phone'])) throw new InvalidArgumentException('Enter a valid 10-digit Indian mobile number.');
    if ($data['alternate_phone'] !== '' && !preg_match('/^[6-9][0-9]{9}$/', $data['alternate_phone'])) throw new InvalidArgumentException('Enter a valid alternate mobile number.');
    if (!preg_match('/^[0-9]{6}$/', $data['pin_code'])) throw new InvalidArgumentException('Enter a valid 6-digit PIN code.');
    $dob = DateTime::createFromFormat('Y-m-d', $data['date_of_birth']);
    if (!$dob || $dob->format('Y-m-d') !== $data['date_of_birth'] || $dob > new DateTime('today')) throw new InvalidArgumentException('Enter a valid date of birth.');
    if (!in_array($data['gender'], ['Female','Male','Non-binary','Prefer not to say'], true)) throw new InvalidArgumentException('Select a valid gender.');
    if (!in_array($data['qualification'], ['SSLC / 10th','PUC / 12th','Diploma','Undergraduate','Postgraduate','Other'], true)) throw new InvalidArgumentException('Select a valid qualification.');
    if (!in_array($data['category'], ['General','Student','Professional','Other'], true)) throw new InvalidArgumentException('Select a valid application category.');
    if (!isset($_POST['declaration']) || $_POST['declaration'] !== '1') throw new InvalidArgumentException('Please accept the declaration.');
    if ($data['passing_year'] !== '' && (!ctype_digit($data['passing_year']) || (int)$data['passing_year'] < 1950 || (int)$data['passing_year'] > (int)date('Y') + 8)) throw new InvalidArgumentException('Enter a valid passing year.');
    if ($data['score'] !== '' && (!is_numeric($data['score']) || (float)$data['score'] < 0 || (float)$data['score'] > 100)) throw new InvalidArgumentException('Percentage must be between 0 and 100.');

    $photoPath = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['photo'];
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) throw new InvalidArgumentException('Photo upload failed or exceeds 2 MB.');
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
        if (!isset($allowed[$mime])) throw new InvalidArgumentException('Photo must be JPG, PNG or WEBP.');
        $uploadDir = dirname(__DIR__) . '/uploads/profiles';
        if (!is_dir($uploadDir) || !is_writable($uploadDir)) throw new RuntimeException('Photo upload directory is not writable.');
        $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) throw new RuntimeException('Could not save the uploaded photo.');
        $photoPath = 'uploads/profiles/' . $filename;
    }

    $applicationId = 'APP-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));
    $sql = "INSERT INTO applications
    (application_id, full_name, date_of_birth, gender, father_name, mother_name, nationality, email, phone, alternate_phone, address, city, state, pin_code, qualification, institution, university, course, passing_year, score, category, purpose, skills, comments, photo_path, declaration_accepted)
    VALUES
    (:application_id, :full_name, :date_of_birth, :gender, :father_name, :mother_name, :nationality, :email, :phone, :alternate_phone, :address, :city, :state, :pin_code, :qualification, :institution, :university, :course, :passing_year, :score, :category, :purpose, :skills, :comments, :photo_path, 1)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':application_id'=>$applicationId, ':full_name'=>$data['full_name'], ':date_of_birth'=>$data['date_of_birth'],
        ':gender'=>$data['gender'], ':father_name'=>$data['father_name'] ?: null, ':mother_name'=>$data['mother_name'] ?: null,
        ':nationality'=>$data['nationality'] ?: null, ':email'=>$data['email'], ':phone'=>$data['phone'],
        ':alternate_phone'=>$data['alternate_phone'] ?: null, ':address'=>$data['address'], ':city'=>$data['city'],
        ':state'=>$data['state'], ':pin_code'=>$data['pin_code'], ':qualification'=>$data['qualification'],
        ':institution'=>$data['institution'], ':university'=>$data['university'] ?: null, ':course'=>$data['course'] ?: null,
        ':passing_year'=>$data['passing_year'] !== '' ? (int)$data['passing_year'] : null,
        ':score'=>$data['score'] !== '' ? (float)$data['score'] : null, ':category'=>$data['category'],
        ':purpose'=>$data['purpose'], ':skills'=>$data['skills'] ?: null, ':comments'=>$data['comments'] ?: null,
        ':photo_path'=>$photoPath
    ]);
    unset($_SESSION['csrf_token']);
    respond(200, ['success'=>true,'message'=>'Application submitted successfully.','redirect'=>'../result.php?id=' . rawurlencode($applicationId)]);
} catch (InvalidArgumentException $e) {
    respond(422, ['success'=>false,'message'=>$e->getMessage()]);
} catch (Throwable $e) {
    error_log($e->__toString());
    respond(500, ['success'=>false,'message'=>'We could not process your application. Please check the server configuration and try again.']);
}
