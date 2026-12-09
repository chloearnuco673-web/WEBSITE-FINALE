
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heneral Luna | Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a href="index.php" class="logo">HENERAL <span>LUNA</span></a>
    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="characters.php">Characters</a>
        <a href="gallery.php">Gallery</a>
        <a href="contact.php" class="active">Contact</a>
    </nav>
</header>

<section class="page-banner">
    <h1>CONTACT US</h1>
    <p>Have a question or feedback about this project?</p>
</section>

<section class="section">
    <div class="contact-container">
        <h2 class="section-title">SEND A MESSAGE</h2>

        <form id="contactForm">
            <label for="name">Full Name</label>
            <input type="text" id="name" placeholder="Enter your name" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" placeholder="Enter your email" required>

            <label for="message">Message</label>
            <textarea id="message" placeholder="Write your message..." required></textarea>

            <button type="submit" class="btn">Submit Message</button>
        </form>
    </div>
</section>

<footer>
    © 2026 Heneral Luna Movie Website | Educational Project
</footer>

<script src="script.js"></script>
</body>
</html>
