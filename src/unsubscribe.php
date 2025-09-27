<?php
require_once 'functions.php';
session_start();

$message = '';
$step = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['unsubscribe_email'])) {
        $email = $_POST['unsubscribe_email'];
        $code = generateVerificationCode();
        storeVerificationCode($email, $code);
        sendUnsubscribeCode($email, $code);
        $_SESSION['unsubscribe_email'] = $email;
        $step = 2;
    } elseif (isset($_POST['verification_code']) && isset($_SESSION['unsubscribe_email'])) {
        $email = $_SESSION['unsubscribe_email'];
        $code = $_POST['verification_code'];
        if (verifyCode($email, $code)) {
            unsubscribeEmail($email);
            $message = "✅ Successfully unsubscribed.";
            unset($_SESSION['unsubscribe_email']);
            $step = 1;
        } else {
            $message = "❌ Invalid verification code.";
            $step = 2;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Unsubscribe from XKCD</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background: #f5f7fa;
      margin: 0;
      padding: 2rem;
      display: flex;
      justify-content: center;
    }
    .container {
      background: white;
      padding: 2rem 2.5rem;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      max-width: 400px;
      width: 100%;
    }
    h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #333;
    }
    input[type="email"], input[type="text"] {
      width: 100%;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      width: 100%;
      background-color: #e53935;
      color: white;
      padding: 0.75rem;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1rem;
    }
    button:hover {
      background-color: #d32f2f;
    }
    .message {
      text-align: center;
      margin-bottom: 1rem;
      color: #444;
    }
    a {
      display: block;
      text-align: center;
      margin-top: 1.2rem;
      color: #007BFF;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Unsubscribe from XKCD</h2>

    <?php if (!empty($message)): ?>
      <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <?php if ($step === 1): ?>
      <form method="POST">
        <input type="email" name="unsubscribe_email" placeholder="Enter your email to unsubscribe" required />
        <button id="submit-unsubscribe">Unsubscribe</button>
      </form>
    <?php elseif ($step === 2): ?>
      <form method="POST">
        <input type="text" name="verification_code" maxlength="6" placeholder="Enter verification code" required />
        <button id="submit-verification">Verify</button>
      </form>
    <?php endif; ?>

    <a href="index.php">Back to Subscription</a>
  </div>
</body>
</html>
