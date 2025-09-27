<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

$codeStorageFile = __DIR__ . '/codes.json';
$emailListFile = __DIR__ . '/registered_emails.txt';

/**
 * Generate a 6-digit numeric verification code.
 */
function generateVerificationCode(): string {
    return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
}

/**
 * Store the verification code temporarily in a file.
 */
function storeVerificationCode(string $email, string $code): void {
    global $codeStorageFile;
    $codes = file_exists($codeStorageFile) ? json_decode(file_get_contents($codeStorageFile), true) : [];
    $codes[$email] = $code;
    file_put_contents($codeStorageFile, json_encode($codes));
}

/**
 * Verify if code matches for given email.
 */
function verifyCode(string $email, string $code): bool {
    global $codeStorageFile;
    if (!file_exists($codeStorageFile)) return false;
    $codes = json_decode(file_get_contents($codeStorageFile), true);
    return isset($codes[$email]) && $codes[$email] === $code;
}

/**
 * Register an email by storing it in a file (if not already).
 */
function registerEmail(string $email): bool {
    global $emailListFile;
    $emails = file_exists($emailListFile) ? file($emailListFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
    if (!in_array($email, $emails)) {
        file_put_contents($emailListFile, $email . PHP_EOL, FILE_APPEND);
    }
    return true;
}

/**
 * Unsubscribe an email by removing it from the list.
 */
function unsubscribeEmail(string $email): bool {
    global $emailListFile;
    if (!file_exists($emailListFile)) return false;
    $emails = file($emailListFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $emails = array_filter($emails, fn($e) => trim($e) !== trim($email));
    file_put_contents($emailListFile, implode(PHP_EOL, $emails) . PHP_EOL);
    return true;
}

/**
 * Send verification email for subscription.
 */
function sendVerificationEmail(string $email, string $code): bool {
    return sendMailTemplate($email, 'Your Verification Code', "<p>Your verification code is: <strong>$code</strong></p>");
}

/**
 * Send verification email for unsubscription.
 */
function sendUnsubscribeCode(string $email, string $code): bool {
    return sendMailTemplate($email, 'Confirm Un-subscription', "<p>To confirm un-subscription, use this code: <strong>$code</strong></p>");
}

/**
 * Generic reusable function to send emails via PHPMailer.
 */
function sendMailTemplate(string $email, string $subject, string $body): bool {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'vikrambk9481@gmail.com';       // ✅ Replace with your Gmail
        $mail->Password = 'fcsqklurmydpvhpg';          // ✅ Replace with your App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('no-reply@example.com', 'XKCD Bot');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Fetch a random XKCD comic and return HTML content.
 */
function fetchAndFormatXKCDData(): string {
    $randomId = random_int(1, 2800);
    $url = "https://xkcd.com/$randomId/info.0.json";
    $data = json_decode(file_get_contents($url), true);
    if (!$data) return "<p>Could not fetch XKCD comic.</p>";

    $img = htmlspecialchars($data['img']);
    $alt = htmlspecialchars($data['alt']);
    $title = htmlspecialchars($data['title']);

    return "
        <h2>XKCD Comic: $title</h2>
        <img src=\"$img\" alt=\"$alt\" style=\"max-width:100%; height:auto;\">
        <p><a href='http://localhost/xkcd/src/unsubscribe.php'>Unsubscribe</a></p>
    ";
}

/**
 * Send XKCD comic to all registered users.
 */
function sendXKCDUpdatesToSubscribers(): void {
    global $emailListFile;
    if (!file_exists($emailListFile)) return;

    $emails = file($emailListFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $comicHTML = fetchAndFormatXKCDData();

    foreach ($emails as $email) {
        sendMailTemplate($email, 'Your XKCD Comic', $comicHTML);
    }
}
