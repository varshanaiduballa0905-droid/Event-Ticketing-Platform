<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'organizer') {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['create_event'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];
    $location = trim($_POST['location']);
    $total_seats = (int)$_POST['total_seats'];
    $price = (float)$_POST['price'];

    // Handle file upload
    $image = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            $upload_path = 'uploads/' . $new_filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $new_filename;
            } else {
                $message = "Failed to upload image.";
            }
        } else {
            $message = "Invalid image format. Only JPG, PNG, and GIF allowed.";
        }
    }

    if (empty($message)) {
        if (empty($title) || empty($description) || empty($event_date) || empty($location) || $total_seats <= 0) {
            $message = "Please fill in all required fields.";
        } elseif (strtotime($event_date) <= time()) {
            $message = "Event date must be in the future.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO events (title, description, event_date, location, total_seats, available_seats, image, price, organizer_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssssssss", $title, $description, $event_date, $location, $total_seats, $total_seats, $image, $price, $_SESSION['user_id']);

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Event created successfully!'); window.location='my_events.php';</script>";
                exit();
            } else {
                $message = "Failed to create event. Please try again.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Event - EventFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="center-body">
        <div class="form-card" style="max-width: 600px;">
            <h2>Create New Event</h2>
            <p style="text-align: center; color: #64748b; margin-bottom: 2rem;">Fill in the details to create your event</p>

            <?php if ($message): ?>
                <div style="color: #dc2626; margin-bottom: 1rem; padding: 0.5rem; background: #fef2f2; border-radius: 4px; text-align: center;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="title" placeholder="Event Title" value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>" required>

                <textarea name="description" placeholder="Event Description" rows="4" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>

                <input type="datetime-local" name="event_date" value="<?php echo isset($_POST['event_date']) ? $_POST['event_date'] : ''; ?>" required>

                <input type="text" name="location" placeholder="Event Location" value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''; ?>" required>

                <input type="number" name="total_seats" placeholder="Total Seats" min="1" value="<?php echo isset($_POST['total_seats']) ? $_POST['total_seats'] : ''; ?>" required>

                <input type="number" name="price" placeholder="Price per Ticket ($)" min="0" step="0.01" value="<?php echo isset($_POST['price']) ? $_POST['price'] : '0.00'; ?>" required>

                <label for="image" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Event Image</label>
                <input type="file" id="image" name="image" accept="image/*" style="margin-bottom: 1rem;">

                <button type="submit" name="create_event" class="btn" style="width: 100%;">Create Event</button>
            </form>

            <div style="text-align: center; margin-top: 1.5rem;">
                <a href="my_events.php" class="btn btn-secondary">Back to My Events</a>
            </div>
        </div>
    </div>
</body>
</html>