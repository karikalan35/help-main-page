
<?php
session_start();


$message = "";
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']); 
}
?>

<html>
    <head>
        <title>Help Page</title>
        <link rel="stylesheet" href="help_styles.css">
    </head>
    <body>
        <!-- nav bar -->
            <header>
                <h1>--Nav bar will be here--</h1>
            </header>

            <section>
    <h2>College Event Management Guide</h2>
    <ol>
        <li>
            <h4>Register & Login:</h4>
            <p>Students must register using their college email. After registration, login to access event forms, permission requests, and venue booking.</p>
        </li>
        <li>
            <h4>Request Permission:</h4>
            <p>Submit a permission request form for organizing an event. Admin will review and approve or reject your request.</p>
        </li>
        <li>
            <h4>Book a Venue:</h4>
            <p>After permission approval, you can book a venue by selecting date, time, and location. Admin confirms the booking.</p>
        </li>
        <li>
            <h4>Admin Process & Approvals:</h4>
            <p>Admins review all permission requests and venue bookings. They can approve or reject requests, mark events as active, and manage schedules.</p>
        </li>
    </ol>
</section>


            <section>
            <h2>Submit a Help Request</h2>
                 <form method="post" action="help_request.php" class="help-form">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="text" name="faculty" placeholder="Faculty" required>
                    <textarea name="questions" placeholder="Your Question / Issue" rows="5" required></textarea>
                    <button type="submit">Submit Request</button>
                </form>

                <?php if($message != ""): ?>
                <p class="form-message"><?php echo $message; ?></p>
                <?php endif; ?>

            </section>

    </body>
</html>    