<?php include "header.php"; ?>

<section class="section">
    <h1<span class="highlight">Contact Us:</span></h1>

    <form action="save_contact.php" method="POST" style="max-width:400px;margin:auto;">
        <input type="text" name="name" placeholder="Your Name" required><br>
        <input type="email" name="email" placeholder="Your Email" required><br>
        <textarea name="message" placeholder="Your Message" required></textarea><br>

        <button type="submit">Send Message</button>
    </form>
</section>

<?php include "footer.php"; ?>
