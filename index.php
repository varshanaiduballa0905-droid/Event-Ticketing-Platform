<?php
include "db.php";
$events = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventFlow - Find Amazing Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="hero">
        <h1>Find Amazing Events Near You</h1>
        <p>Discover and book tickets for the best events in your area</p>
    </div>

    <div class="events-container">
        <?php if(mysqli_num_rows($events) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($events)): ?>
                <div class="event-card">
                    <img src="uploads/<?php echo $row['image'] ?: 'default-event.jpg'; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                    <div class="event-content">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
                        <p><strong>Date:</strong> <?php echo date('M d, Y H:i', strtotime($row['event_date'])); ?></p>
                        <p><strong>Price:</strong> $<?php echo number_format($row['price'], 2); ?></p>
                        <p><strong>Available:</strong> <?php echo $row['available_seats']; ?> seats left</p>
                        <a href="event_details.php?id=<?php echo $row['event_id']; ?>" class="btn">Book Now</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="event-card" style="text-align: center; padding: 3rem;">
                <h3>No Events Available</h3>
                <p>Check back later for upcoming events!</p>
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'organizer'): ?>
                    <a href="create_event.php" class="btn">Create Your First Event</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>