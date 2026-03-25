<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$event_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

$event = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE event_id = $event_id"));

if (!$event) {
    header("Location: index.php");
    exit();
}

if ($event['available_seats'] <= 0) {
    echo "<script>alert('This event is sold out!'); window.location='index.php';</script>";
    exit();
}

$message = "";
if (isset($_POST['book'])) {
    $tickets = (int)$_POST['tickets'];

    if ($tickets <= 0) {
        $message = "Please enter a valid number of tickets.";
    } elseif ($tickets > $event['available_seats']) {
        $message = "Not enough seats available. Only {$event['available_seats']} seats remaining.";
    } else {
        // Check if user already booked for this event
        $existing_booking = mysqli_query($conn, "SELECT * FROM bookings WHERE user_id = $user_id AND event_id = $event_id");
        if (mysqli_num_rows($existing_booking) > 0) {
            $message = "You have already booked tickets for this event.";
        } else {
            // Start transaction
            mysqli_begin_transaction($conn);

            try {
                // Insert booking
                $insert_booking = mysqli_query($conn, "INSERT INTO bookings(user_id, event_id, tickets) VALUES($user_id, $event_id, $tickets)");

                // Update available seats
                $update_seats = mysqli_query($conn, "UPDATE events SET available_seats = available_seats - $tickets WHERE event_id = $event_id");

                if ($insert_booking && $update_seats) {
                    mysqli_commit($conn);
                    echo "<script>alert('Booking successful!'); window.location='my_bookings.php';</script>";
                    exit();
                } else {
                    throw new Exception("Booking failed");
                }
            } catch (Exception $e) {
                mysqli_rollback($conn);
                $message = "Booking failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Event - <?php echo htmlspecialchars($event['title']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="center-body">
        <div class="form-card">
            <h2>Book Event</h2>

            <div style="margin-bottom: 2rem; padding: 1rem; background: #f8fafc; border-radius: 8px;">
                <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                <p><strong>Date:</strong> <?php echo date('M d, Y H:i', strtotime($event['event_date'])); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
                <p><strong>Price per ticket:</strong> $<?php echo number_format($event['price'], 2); ?></p>
                <p><strong>Available seats:</strong> <?php echo $event['available_seats']; ?></p>
            </div>

            <?php if ($message): ?>
                <div style="color: #dc2626; margin-bottom: 1rem; padding: 0.5rem; background: #fef2f2; border-radius: 4px;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <label for="tickets" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Number of Tickets</label>
                <input type="number" id="tickets" name="tickets" min="1" max="<?php echo $event['available_seats']; ?>" value="1" required>

                <div style="margin: 1rem 0; padding: 1rem; background: #ecfdf5; border-radius: 8px;">
                    <strong>Total Cost: $<span id="total-cost"><?php echo number_format($event['price'], 2); ?></span></strong>
                </div>

                <button type="submit" name="book" class="btn" style="width: 100%;">Confirm Booking</button>
            </form>

            <div style="text-align: center; margin-top: 1rem;">
                <a href="event_details.php?id=<?php echo $event_id; ?>" class="btn btn-secondary">Back to Event Details</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('tickets').addEventListener('input', function() {
            const tickets = parseInt(this.value) || 0;
            const price = <?php echo $event['price']; ?>;
            const total = tickets * price;
            document.getElementById('total-cost').textContent = total.toFixed(2);
        });
    </script>
</body>
</html>