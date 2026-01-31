<?php
$bookingNumber = $_GET['ticket'] ?? null;

if (!$bookingNumber) {
    echo "<h3>Booking number not provided.</h3>";
    exit();
}

$conn = new mysqli("localhost", "root", "", "bbsdb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if ticket is in refund table
$refundCheck = $conn->prepare("SELECT * FROM refund WHERE ticketId = ?");
$refundCheck->bind_param("i", $bookingNumber);
$refundCheck->execute();
$refundResult = $refundCheck->get_result();

if ($refundResult->num_rows > 0) {
    echo "<div style='padding:20px; margin:50px auto; max-width:600px; background:#ffe5e5; border:1px solid red; color:#b30000; font-family:sans-serif; font-size:18px; text-align:center; border-radius:8px;'>
            <strong>Alert:</strong> This ticket is already cancelled.
          </div>";
    exit();
}

// Ticket exists in customers table?
$stmt = $conn->prepare("SELECT * FROM customers WHERE ticketId = ?");
$stmt->bind_param("i", $bookingNumber);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo "<h3>No ticket found for Booking Number: $bookingNumber</h3>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Boat Ticket</title>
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
            border: 2px solid #4c89af;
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
            background-color: #4c89af;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
        }
        .print-btn button:hover {
            background-color: #3b6d90;
        }
        #myForm {
            display: none;
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            width: 300px;
            background-color: #f9f9f9;
        }

        label {
            display: block;
            margin: 10px 0 5px;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
        }

        button {
            margin-top: 10px;
            padding: 8px 12px;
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
        <tr><th>Price per Seat</th><td>₹<?php echo number_format($row['price_per_seat']); ?></td></tr>
        <tr><th>Total Price</th><td>₹<?php echo number_format($row['total_price']); ?></td></tr>
    </table>

    <button onclick="showForm()" id="can" class="text-danger" style="margin-left:650px; margin-top:25px;">Cancel</button>

    <div id="myForm">
        <h3>Enter the details</h3>
        <form action="detail.php" method="get">
            <label for="id">TicketID</label>
            <input type="text" value="<?php echo $row['ticketId']; ?>" name="ticketid" readonly>

            <label for="name">Email:</label>
            <input type="email" id="eid" name="eid"
                   title="Enter a valid email (e.g. example@gmail.com)"
                   required>

            <label for="account">Bank account no.</label>
            <input type="number" id="account" name="account" required>

            <label for="amount">Total amount</label>
            <input type="number" value="<?php echo $row['total_price']; ?>" id="amount" name="amount" readonly>

            <button type="submit">Submit</button>
        </form>
    </div>
</div>

<script>
    function showForm() {
        document.getElementById("myForm").style.display = "block";
    }
</script>
</body>
</html>
