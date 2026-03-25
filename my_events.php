<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'organizer') {
    header("Location: login.php");
    exit();
}

$organizer_id = $_SESSION['user_id'];
$events = mysqli_query($conn, "SELECT * FROM events WHERE organizer_id = $organizer_id ORDER BY event_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Events - EventFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div style="max-width: 1200px; margin: 2rem auto; padding: 0 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>My Events</h1>
            <a href="create_event.php" class="btn">Create New Event</a>
        </div>

        <?php if (mysqli_num_rows($events) > 0): ?>
            <div class="events-container">
                <?php while ($event = mysqli_fetch_assoc($events)): ?>
                    <div class="event-card">
                        <img src="uploads/<?php echo $event['image'] ?: 'default-event.jpg'; ?>" alt="<?php echo htmlspecialchars($event['title']); ?>">
                        <div class="event-content">
                            <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                            <p><strong>Date:</strong> <?php echo date('M d, Y H:i', strtotime($event['event_date'])); ?></p>
                            <p><strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?></p>
                            <p><strong>Price:</strong> $<?php echo number_format($event['price'], 2); ?></p>
                            <p><strong>Seats:</strong> <?php echo $event['available_seats']; ?>/<?php echo $event['total_seats']; ?> available</p>

                            <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                                <a href="event_details.php?id=<?php echo $event['event_id']; ?>" class="btn btn-secondary" style="flex: 1; text-align: center;">View Details</a>
                                <a href="edit_event.php?id=<?php echo $event['event_id']; ?>" class="btn" style="flex: 1; background: #059669; text-align: center;">Edit</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 4rem 2rem; background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);">
                <h3>No Events Created Yet</h3>
                <p style="color: #64748b; margin-bottom: 2rem;">Start creating amazing events to attract attendees!</p>
                <a href="create_event.php" class="btn">Create Your First Event</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>