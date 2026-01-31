 <?php
// --- DB connection ---
$host = "localhost";
$user = "root";
$password = "";
$dbname = "bbsdb";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

$message = "";

// --- Handle reset submission ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "❌ Invalid email format.";
    } elseif (strlen($newPassword) != 8) {
        $message = "❌ Password must be exactly 8 characters.";
    } elseif ($newPassword !== $confirmPassword) {
        $message = "❌ Passwords do not match.";
    } else {
        $stmt = $conn->prepare("UPDATE registeration SET password = ? WHERE mail = ?");
        $stmt->bind_param("ss", $newPassword, $email);
if ($stmt->execute() && $stmt->affected_rows > 0) {
            $message = "✅ Password updated successfully. <a href='login.php'>Go to login</a>";
        } else {
            $message = "❌ Email not found. Please register first.";
        }

        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <style>
    * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(270deg, #0f0c29, #302b63, #e91e63, #ff6a00, #00f2fe, #7a00ff);
    background-size: 1200% 1200%;
    animation: neonGradient 20s ease infinite;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    overflow: hidden;
}

@keyframes neonGradient {
    0% { background-position: 0% 50%; }
    25% { background-position: 50% 100%; }
    50% { background-position: 100% 50%; }
    75% { background-position: 50% 0%; }
    100% { background-position: 0% 50%; }
}

form {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    padding: 40px 35px;
    border-radius: 20px;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    border: 1px solid rgba(255, 255, 255, 0.1);
    animation: fadeInUp 1s ease forwards;
    opacity: 0;
    transform: translateY(50px);
}

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #fff;
    font-size: 28px;
    letter-spacing: 1px;
}

label {
    margin: 12px 0 6px;
    display: block;
    font-weight: 500;
    color: #f1f1f1;
    font-size: 15px;
}

input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 18px;
    border-radius: 10px;
    border: 1px solid #555;
    font-size: 15px;
    transition: border-color 0.3s, box-shadow 0.3s;
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
}

input[type="email"]::placeholder,
input[type="password"]::placeholder {
    color: #aaa;
}

input[type="email"]:focus,
input[type="password"]:focus {
    border-color: #e91e63;
    outline: none;
    box-shadow: 0 0 6px #e91e63;
    background-color: rgba(255, 255, 255, 0.15);
}

.btn {
    width: 100%;
    padding: 14px;
    background: linear-gradient(to right, #e91e63, #ff6a00);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 15px rgba(233, 30, 99, 0.4);
}

.btn:hover {
    transform: scale(1.03);
    box-shadow: 0 6px 20px rgba(255, 106, 0, 0.5);
}

.link {
    display: block;
    text-align: center;
    margin-top: 14px;
    color: #e91e63;
    text-decoration: none;
    font-size: 14px;
    transition: color 0.2s;
}

.link:hover {
    color: #ff6a00;
    text-decoration: underline;
}

.error,
.success {
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 18px;
    text-align: center;
    font-weight: 500;
    font-size: 14px;
}

.error {
    background-color: #ff3860;
    color: #fff;
    border: 1px solid #ff6a80;
}

.success {
    background-color: #23d160;
    color: #fff;
    border: 1px solid #30e17c;
}

</style>
</head>
<body>

<form method="POST" action="">
    <h2>Reset Password</h2>
  <?php if ($message): ?>
        <div class="message <?= strpos($message, '✅') !== false ? 'success' : '' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <label for="email">Email</label>
    <input type="email" name="email" required>

    <label for="new_password">New Password (8 characters)</label>
    <input type="password" name="new_password" required>

    <label for="confirm_password">Confirm Password</label>
    <input type="password" name="confirm_password" required>

    <input class="btn" type="submit" value="Reset Password">
</form>

</body>
</html>