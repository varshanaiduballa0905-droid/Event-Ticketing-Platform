<?php
session_start();
include "db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];
$event = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE event_id = $id"));

if (!$event) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['title']); ?> - EventFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="event-details-container">
        <div class="event-details-card">
            <img src="uploads/<?php echo $event['image'] ?: 'default-event.jpg'; ?>" alt="<?php echo htmlspecialchars($event['title']); ?>" class="event-details-image">

            <div class="event-details-content">
                <h1 class="event-details-title"><?php echo htmlspecialchars($event['title']); ?></h1>

                <div class="event-details-description">
                    <?php echo nl2br(htmlspecialchars($event['description'])); ?>
                </div>

                <div class="event-details-meta">
                    <div class="meta-item">
                        <span>📅</span>
                        <div>
                            <strong>Date & Time</strong><br>
                            <span><?php echo date('l, F j, Y \a\t g:i A', strtotime($event['event_date'])); ?></span>
                        </div>
                    </div>

                    <div class="meta-item">
                        <span>📍</span>
                        <div>
                            <strong>Location</strong><br>
                            <span><?php echo htmlspecialchars($event['location']); ?></span>
                        </div>
                    </div>

                    <div class="meta-item">
                        <span>🎫</span>
                        <div>
                            <strong>Available Seats</strong><br>
                            <span><?php echo $event['available_seats']; ?> of <?php echo $event['total_seats']; ?> remaining</span>
                        </div>
                    </div>

                    <div class="meta-item">
                        <span>💰</span>
                        <div>
                            <strong>Price per Ticket</strong><br>
                            <span>$<?php echo number_format($event['price'], 2); ?></span>
                        </div>
                    </div>
                </div>

                <?php if ($event['available_seats'] > 0): ?>
                    <div class="booking-section">
                        <h3>Ready to Book?</h3>
                        <p>Secure your tickets now before they're gone!</p>
                        <a href="book_event.php?id=<?php echo $event['event_id']; ?>" class="btn">Book Event</a>
                    </div>
                <?php else: ?>
                    <div class="booking-section" style="background: #fee2e2;">
                        <h3>Sold Out</h3>
                        <p>This event is currently sold out. Check back later for similar events!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>