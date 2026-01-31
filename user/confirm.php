<?php
session_start();

$conn = new mysqli("localhost", "root", "", "bbsdb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$visitor = $_GET['visitorname'] ?? '';
$seats = $_GET['seats'] ?? '';
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$date = $_GET['date'] ?? '';
$boatname = $_GET['boatname'] ?? '';
$price = $_GET['price'] ?? '';
$timing = $_GET['time'] ?? '';
$total = $seats * $price;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $ticketId = mt_rand(100000000, 999999999);
    $_SESSION['ticketid'] = $ticketId;

    $visitor = $_POST['visitorname'];
    $from = $_POST['from'];
    $to = $_POST['to'];
    $boatname = $_POST['boatname'];
    $timing = $_POST['timing'];
    $date = $_POST['date'];
    $seats = $_POST['seats'];
    $price = $_POST['price'];
    $total = $_POST['total'];

    $stmt = $conn->prepare("INSERT INTO customers (ticketId, name, source, destination, boat_name, timing, date, seat_count, price_per_seat, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssiid", $ticketId, $visitor, $from, $to, $boatname, $timing, $date, $seats, $price, $total);

    if ($stmt->execute()) {
        header("Location: view-boat-ticket.php");
        exit();
    } else {
        echo "<script>alert('Something went wrong while booking the ticket.');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirm Your Boat Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background-color:black;
            color:white;
           
        }
        table {
            width: 60%;
            margin: 0 auto 20px;
            border-collapse: collapse;
            border: 2px solidrgb(76, 175, 163);
        }
        td {
            padding: 12px 20px;
            border: 1px solid #ddd;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        form {
            display: flex;
            justify-content: center;
            gap: 50px;
            align-items: flex-start;
            flex-wrap: wrap;
        }
        .form-left {
            flex: 1;
            max-width: 350px;
        }
        .form-left input {
            margin: 10px 0;
            padding: 10px;
            width: 100%;
        }
        button {
            margin-top: 10px;
            padding: 10px 20px;
            cursor: pointer;
            background-color:rgb(76, 140, 175);
            color: white;
            border: none;
            border-radius: 6px;
        }
        button:hover {
            background-color:rgb(69, 117, 160);
        }
        .qr-image {
            flex-shrink: 0;
            text-align: center;
        }
        .qr-image img {
            width: 180px;
            height: 200px;
            border: 2px solid #ccc;
            padding: 5px;
            background: #fff;
        }
    </style>
</head>
<body>
    <h2>Confirm Your Boat Ticket</h2>
    <table>
        <tr><td>Name</td><td><?= htmlspecialchars($visitor) ?></td></tr>
        <tr><td>From</td><td><?= htmlspecialchars($from) ?></td></tr>
        <tr><td>To</td><td><?= htmlspecialchars($to) ?></td></tr>
        <tr><td>Boat Name</td><td><?= htmlspecialchars($boatname) ?></td></tr>
        <tr><td>Timing</td><td><?= htmlspecialchars($timing) ?></td></tr>
        <tr><td>Date</td><td><?= htmlspecialchars($date) ?></td></tr>
        <tr><td>Seat Count</td><td><?= htmlspecialchars($seats) ?></td></tr>
        <tr><td>Price per Seat</td><td><?= htmlspecialchars($price) ?></td></tr>
        <tr><td>Total Price</td><td><?= $total ?></td></tr>
    </table>

    <form method="POST">
        <div class="form-left">
            <input type="hidden" name="visitorname" value="<?= htmlspecialchars($visitor) ?>">
            <input type="hidden" name="from" value="<?= htmlspecialchars($from) ?>">
            <input type="hidden" name="to" value="<?= htmlspecialchars($to) ?>">
            <input type="hidden" name="boatname" value="<?= htmlspecialchars($boatname) ?>">
            <input type="hidden" name="timing" value="<?= htmlspecialchars($timing) ?>">
            <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
            <input type="hidden" name="seats" value="<?= htmlspecialchars($seats) ?>">
            <input type="hidden" name="price" value="<?= htmlspecialchars($price) ?>">
            <input type="hidden" name="total" value="<?= htmlspecialchars($total) ?>">

            <input type="text" name="transaction_id" placeholder="Transaction ID" pattern="^[A-Za-z0-9]{6,12}$" required>
            <input type="text" name="paid_amount" value="₹<?= $total ?>" readonly>

            <button type="submit" name="submit">Paid</button>
            <a href="ticket.php"><button type="button">Edit</button></a>
        </div>

        <div class="qr-image">
            <img src="QR.jpg" alt="QR Code">
        </div>
    </form>
</body>
</html>
