<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="navbar">

<div class="logo">EventFlow</div>

<div class="nav-links">

<a href="index.php">Browse Events</a>

<?php if(isset($_SESSION['role'])){ ?>

<?php if($_SESSION['role']=="user"){ ?>
<a href="my_bookings.php">My Bookings</a>
<?php } ?>

<?php if($_SESSION['role']=="organizer"){ ?>
<a href="create_event.php">Create Event</a>
<a href="my_events.php">My Events</a>
<?php } ?>

<?php if($_SESSION['role']=="admin"){ ?>
<a href="admin_dashboard.php">Dashboard</a>
<?php } ?>

<a href="logout.php">Logout</a>

<?php } else { ?>

<a href="login.php">Login</a>
<a href="register.php">Register</a>

<?php } ?>

</div>
</div>