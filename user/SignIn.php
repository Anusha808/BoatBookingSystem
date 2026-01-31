<?php
session_start(); // Start session to store email if needed
$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['email'] = $email; // Save email in session
        header("Location: ticket.php"); // Redirect to ticket.php
        exit;
    } else {
        $message = "Please enter a valid email address.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Animated Sign In</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
     * {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(120deg, #0a0a23, #1a1a40, #2b2b50, #3a3a60, #0a0a23);
    background-size: 1500% 1500%;
    animation: darkFlow 20s ease infinite, fadeInBody 1s ease-in-out;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    overflow: hidden;
}

@keyframes darkFlow {
    0% { background-position: 0% 50%; }
    25% { background-position: 50% 100%; }
    50% { background-position: 100% 50%; }
    75% { background-position: 50% 0%; }
    100% { background-position: 0% 50%; }
}

@keyframes fadeInBody {
    from { opacity: 0; transform: scale(1.05); }
    to { opacity: 1; transform: scale(1); }
}

.container {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.2);
    border-radius: 16px;
    padding: 40px 30px;
    width: 360px;
    animation: slideIn 0.8s ease-out;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #fff;
    font-weight: 600;
}

label {
    color: #eee;
    font-size: 14px;
    margin-bottom: 6px;
    display: block;
}

input[type="email"] {
    width: 100%;
    padding: 12px;
    margin-bottom: 20px;
    border: none;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    font-size: 16px;
    transition: 0.3s ease;
}

input[type="email"]::placeholder {
    color: #ddd;
}

input[type="email"]:focus {
    background-color: rgba(255, 255, 255, 0.3);
    outline: none;
    box-shadow: 0 0 8px #ffffff33;
}

.btn {
    width: 100%;
    padding: 12px;
    background: #ffffff;
    color: #5a00ff;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
}

.btn:hover {
    transform: scale(1.05);
    background-color: #f7f7f7;
}

.message {
    color: red;
    text-align: center;
    margin-top: 10px;
}

@media (max-width: 480px) {
    .container {
        width: 90%;
        padding: 30px 20px;
    }
}

    </style>
</head>
<body>

<form method="post" class="container">
    <h2>Sign In</h2>

    <?php if (!empty($message)): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <label for="email">Email Address</label>
    <input type="email" name="email" placeholder="example@mail.com" required>

    <input type="submit" value="Sign In" class="btn">
    <br>
    
</form>

</body>

</html>
