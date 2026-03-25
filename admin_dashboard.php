<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get statistics
$total_events = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM events"));
$total_bookings = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM bookings"));
$total_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role != 'admin'"));

$attendees_result = mysqli_query($conn, "SELECT SUM(tickets) as total FROM bookings");
$attendees = mysqli_fetch_assoc($attendees_result)['total'] ?? 0;

$revenue_result = mysqli_query($conn, "
    SELECT SUM(b.tickets * e.price) as total_revenue
    FROM bookings b
    JOIN events e ON b.event_id = e.event_id
");
$revenue = mysqli_fetch_assoc($revenue_result)['total_revenue'] ?? 0;

// Get recent bookings
$recent_bookings = mysqli_query($conn, "
    SELECT b.*, u.name as user_name, e.title as event_title, e.price
    FROM bookings b
    JOIN users u ON b.user_id = u.user_id
    JOIN events e ON b.event_id = e.event_id
    ORDER BY b.booking_date DESC
    LIMIT 10
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EventFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div style="max-width: 1200px; margin: 2rem auto; padding: 0 2rem;">
        <h1 style="margin-bottom: 2rem;">Admin Dashboard</h1>

        <!-- Statistics Cards -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3><?php echo $total_events; ?></h3>
                <p>Total Events</p>
            </div>

            <div class="stat-card">
                <h3><?php echo $total_bookings; ?></h3>
                <p>Total Bookings</p>
            </div>

            <div class="stat-card">
                <h3><?php echo $attendees; ?></h3>
                <p>Total Attendees</p>
            </div>

            <div class="stat-card">
                <h3>$<?php echo number_format($revenue, 2); ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div style="margin-top: 3rem;">
            <h2 style="margin-bottom: 1rem;">Recent Bookings</h2>

            <?php if (mysqli_num_rows($recent_bookings) > 0): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Event</th>
                                <th>Tickets</th>
                                <th>Total Cost</th>
                                <th>Booking Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($booking = mysqli_fetch_assoc($recent_bookings)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($booking['event_title']); ?></td>
                                    <td><?php echo $booking['tickets']; ?></td>
                                    <td>$<?php echo number_format($booking['tickets'] * $booking['price'], 2); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($booking['booking_date'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 2rem; background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);">
                    <p style="color: #64748b;">No bookings yet.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div style="margin-top: 3rem;">
            <h2 style="margin-bottom: 1rem;">Quick Actions</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <a href="index.php" class="btn" style="text-align: center; padding: 1rem;">View All Events</a>
                <a href="register.php" class="btn btn-secondary" style="text-align: center; padding: 1rem;">Add New User</a>
            </div>
        </div>
    </div>
</body>
</html>