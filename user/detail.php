<?php
$con = new mysqli("localhost", "root", "", "bbsdb");

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $ticketid = $_GET['ticketid'] ?? '';
    $email = $_GET['eid'] ?? '';
    $account = $_GET['account'] ?? '';
    $amount = $_GET['amount'] ?? '';

    if (empty($ticketid) || empty($email) || empty($account) || empty($amount)) {
        echo "<script>alert('Missing data.'); window.history.back();</script>";
        exit();
    }

    $query = "INSERT INTO refund (ticketid, mail, account, amount, status) VALUES (?, ?, ?, ?, 'pending')";
    $stmt = $con->prepare($query);
    $stmt->bind_param("sssd", $ticketid, $email, $account, $amount);

    if ($stmt->execute()) {
        echo "<script>alert('Refund request submitted successfully. Amount will be refunded within 7 days.'); window.location.href='ticket.php';</script>";
    } else {
        echo "<script>alert('Error processing refund.');</script>";
    }
}
?>