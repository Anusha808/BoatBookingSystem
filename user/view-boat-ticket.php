<?php
session_start();
$ticketId = $_SESSION['ticketid'] ?? null;

if (!$ticketId) {
    echo "<h3>Ticket not found. Please try again.</h3>";
    exit();
}

$conn = new mysqli("localhost", "root", "", "bbsdb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("SELECT * FROM customers WHERE ticketId = ?");
$stmt->bind_param("i", $ticketId);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Boat Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background: #f4f6f9;
        }
        .ticket-container {
            width: 700px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border: 2px solid rgb(76, 137, 175);
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #4CAF50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        td, th {
            padding: 12px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f0f0f0;
        }
        .print-btn {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }
        .print-btn button {
            padding: 10px 20px;
            background-color: rgb(76, 137, 175);
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
        }
        .print-btn button:hover {
            background-color: rgb(76, 137, 175);
        }
    </style>
</head>
<body>
<div class="ticket-container" id="ticket">
    <h2>Boat Ticket</h2>
    <table>
        <tr><th>Ticket ID</th><td><?php echo $row['ticketId']; ?></td></tr>
        <tr><th>Name</th><td><?php echo htmlspecialchars($row['name']); ?></td></tr>
        <tr><th>From</th><td><?php echo htmlspecialchars($row['source']); ?></td></tr>
        <tr><th>To</th><td><?php echo htmlspecialchars($row['destination']); ?></td></tr>
        <tr><th>Boat Name</th><td><?php echo htmlspecialchars($row['boat_name']); ?></td></tr>
        <tr><th>Timing</th><td><?php echo htmlspecialchars($row['timing']); ?></td></tr>
        <tr><th>Date</th><td><?php echo htmlspecialchars($row['date']); ?></td></tr>
        <tr><th>Seats</th><td><?php echo htmlspecialchars($row['seat_count']); ?></td></tr>
        <tr><th>Price per Seat</th><td>₹<?php echo number_format($row['price_per_seat'], 2); ?></td></tr>
        <tr><th>Total Price</th><td>₹<?php echo number_format($row['total_price'], 2); ?></td></tr>
    </table>

    <div class="print-btn">
        <button onclick="printTicket()">Print Ticket</button>
    </div>
</div>

<script>
    function printTicket() {
        var printContent = document.getElementById('ticket').innerHTML;
        var win = window.open('', '', 'width=800,height=900');
        win.document.write('<html><head><title>Print Ticket</title></head><body>' + printContent + '</body></html>');
        win.document.close();
        win.print();
    }
</script>
</body>
</html>
