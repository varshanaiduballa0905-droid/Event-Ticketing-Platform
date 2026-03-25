<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$bookings = mysqli_query($conn, "
    SELECT b.*, e.title, e.event_date, e.location, e.price
    FROM bookings b
    JOIN events e ON b.event_id = e.event_id
    WHERE b.user_id = $user_id
    ORDER BY b.booking_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - EventFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div style="max-width: 1200px; margin: 2rem auto; padding: 0 2rem;">
        <h1 style="margin-bottom: 2rem;">My Bookings</h1>

        <?php if (mysqli_num_rows($bookings) > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date</th>
                            <th>Location</th>
                            <th>Tickets</th>
                            <th>Total Cost</th>
                            <th>Booking Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($booking = mysqli_fetch_assoc($bookings)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($booking['title']); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($booking['event_date'])); ?></td>
                                <td><?php echo htmlspecialchars($booking['location']); ?></td>
                                <td><?php echo $booking['tickets']; ?></td>
                                <td>$<?php echo number_format($booking['tickets'] * $booking['price'], 2); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($booking['booking_date'])); ?></td>
                                <td>
                                    <a href="event_details.php?id=<?php echo $booking['event_id']; ?>" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">View Event</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 4rem 2rem; background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);">
                <h3>No Bookings Yet</h3>
                <p style="color: #64748b; margin-bottom: 2rem;">You haven't booked any events yet. Browse available events to get started!</p>
                <a href="index.php" class="btn">Browse Events</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>