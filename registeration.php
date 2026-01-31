<?php
// --- Database connection ---
$host = "localhost";
$user = "root";
$password = "";
$dbname = "bbsdb";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

$message = "";

// --- Handle form submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $pass = $_POST['password'] ?? '';

    // --- Basic validation ---
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "❌ Invalid email format.";
    } elseif (strlen($pass) != 8) {
        $message = "❌ Password must be exactly 8 characters.";
    } else {
        // --- Check if email already exists ---
        $check = $conn->prepare("SELECT * FROM registeration WHERE mail = ?");
        $check->bind_param("s", $email);
 $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "⚠ Email already registered.";
        } else {
            // --- Insert into DB ---
            $stmt = $conn->prepare("INSERT INTO registeration (mail, pnumber, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $email, $phone, $pass);

            if ($stmt->execute()) {
                $message = "✅ Registration successful. <a href='login.php'>Go to Login</a>";
            } else {
                $message = "❌ Error: " . $stmt->error;
            }

            $stmt->close();
        }
$check->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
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
input[type="number"],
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
input[type="number"]::placeholder,
input[type="password"]::placeholder {
    color: #aaa;
}

input[type="email"]:focus,
input[type="number"]:focus,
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
    color:rgb(79, 42, 42);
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
    background-color:rgb(177, 69, 91);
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
    <h2>Register</h2>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Phone Number</label>
    <input type="number" name="phone" style="background:white;color:black;"required>

    <label>Password (8 characters)</label>
    <input type="password" name="password" required>

    <input type="submit" value="Register" class="btn">

    <?php if (!empty($message)): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>
</form>

</body>
</html>
