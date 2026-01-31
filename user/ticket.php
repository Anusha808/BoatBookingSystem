<?php
$conn = mysqli_connect("localhost", "root", "", "bbsdb");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$visitor = $seats = $from = $to = $boatname = $price = $timing = $date = $totalprice = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $visitor = $_POST['visitor'];
    $seats = $_POST['seats'];
    $from = $_POST['from'];
    $to = $_POST['to'];
    $date = $_POST['date'];

    $boat_query = mysqli_query($conn, "SELECT boatname, price, timing FROM tblboat WHERE source='$from' AND destination='$to' LIMIT 1");
    
    if ($boat_query && mysqli_num_rows($boat_query) > 0) {
        $boat = mysqli_fetch_assoc($boat_query);
        $boatname = $boat['boatname'];
        $price = $boat['price'];
        $timing = $boat['timing'];
        $totalprice = $seats * $price;
    } else {
        echo "<script>alert('No boat found for the selected route');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Only Boat Booking</title>
    <style>
     @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 50px 20px;
    background: linear-gradient(135deg, #0f0f0f, #1c1c1c, #121212);
    background-size: 400% 400%;
    animation: colorFlow 12s ease infinite;
    color: #f1f1f1;
}

/* Headings */
h2, h4.header-title {
    text-align: center;
    font-size: 2.2rem;
    margin-bottom: 25px;
    color: #ffffff;
    text-shadow: 2px 2px 10px rgba(0, 255, 255, 0.3);
    animation: fadeInTop 1s ease-out;
}

/* Form Container */
form {
    max-width: 600px;
    margin: 30px auto;
    padding: 40px;
    border-radius: 20px;
    background: rgba(20, 20, 20, 0.6);
    backdrop-filter: blur(14px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.6);
    animation: fadeInCard 1s ease-in-out;
    transition: all 0.3s ease;
}

form:hover {
    transform: scale(1.01);
}

/* Inputs & Selects */
input, select {
    width: 100%;
    padding: 14px 18px;
    margin-bottom: 20px;
    border-radius: 12px;
    border: 1px solid rgba(0, 255, 255, 0.2);
    font-size: 15px;
    background: rgba(255, 255, 255, 0.07);
    color: #fff;
    box-shadow: inset 0 0 4px rgba(0, 255, 255, 0.05);
    transition: all 0.3s ease;
}

input:focus, select:focus {
    outline: none;
    box-shadow: 0 0 12px rgba(0, 255, 255, 0.4);
    background: rgb(255, 255, 255);
    border-color: rgba(0, 255, 255, 0.5);
    background-color:black;
}

input[readonly] {
    background-color: rgba(255, 255, 255, 0.1);
    color: #ccc;
}

/* Buttons */
button,
input[type="submit"] {
    display: block;
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 14px;
    font-size: 16px;
    font-weight: 600;
    background: linear-gradient(135deg, #00f2ff, #0072ff);
    color: #fff;
    cursor: pointer;
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.4);
    transition: all 0.3s ease;
}

button:hover,
input[type="submit"]:hover {
    background: linear-gradient(135deg, #0072ff, #00f2ff);
    transform: translateY(-2px);
    box-shadow: 0 0 25px rgba(0, 255, 255, 0.7);
}

/* Animations */
@keyframes colorFlow {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes fadeInTop {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInCard {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}

/* Responsive */
@media (max-width: 600px) {
    body {
        padding: 30px 15px;
    }

    h2, h4.header-title {
        font-size: 1.6rem;
    }

    form {
        padding: 30px 20px;
    }
}




    </style>
</head>
<body>
    <button type="submit"style="height:20px;width:15px;" onclick="button()">back</button>


    <form method="get" action="ref.php" class="mb-4">
    <div class="form-group">
        <h4 class="header-title">Search your tickets:</h4>
        <input type="text" class="form-control" id="search" name="ticket" placeholder="Enter the ticket id..." required>
    </div>
    <button type="submit" class="btn btn-info">Search</button>
</form> 

<h2>Book a Boat Ticket</h2>

<form method="POST" action="ticket.php">
    <input type="text" name="visitor" placeholder="Visitor Name" value="<?= $visitor ?>" required>
    <input type="number" name="seats" placeholder="Total Seats" min="1" value="<?= $seats ?>" required>

    <select name="from" required>
        <option value="">Select Source</option>
        <?php
        $res = mysqli_query($conn, "SELECT DISTINCT source FROM tblboat");
        while ($row = mysqli_fetch_assoc($res)) {
            $selected = ($from == $row['source']) ? "selected" : "";
            echo "<option value='{$row['source']}' $selected>{$row['source']}</option>";
        }
        ?>
    </select>

    <select name="to" required>
        <option value="">Select Destination</option>
        <?php
        $res = mysqli_query($conn, "SELECT DISTINCT destination FROM tblboat");
        while ($row = mysqli_fetch_assoc($res)) {
            $selected = ($to == $row['destination']) ? "selected" : "";
            echo "<option value='{$row['destination']}' $selected>{$row['destination']}</option>";
        }
        ?>
    </select>

    <input type="date" name="date" value="<?= $date ?>" required>
    <input type="submit" name="submit" value="Search Boat">
</form>

<?php if (!empty($boatname)) { ?>
<form method="GET" action="confirm.php">
    <input type="hidden" name="visitorname" value="<?= htmlspecialchars($visitor) ?>">
    <input type="hidden" name="seats" value="<?= htmlspecialchars($seats) ?>">
    <input type="hidden" name="from" value="<?= htmlspecialchars($from) ?>">
    <input type="hidden" name="to" value="<?= htmlspecialchars($to) ?>">
    <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
    <input type="hidden" name="boatname" value="<?= htmlspecialchars($boatname) ?>">
    <input type="hidden" name="price" value="<?= htmlspecialchars($price) ?>">
    <input type="hidden" name="time" value="<?= htmlspecialchars($timing) ?>">
    <input type="submit" value="Proceed to Confirm">
</form>
<?php } ?>

</body>

<script>
    function button(){
        window.location.href="SignIn.php";
    }
    </script>
</html>
