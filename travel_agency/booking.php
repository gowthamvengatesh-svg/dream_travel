<?php
$selectedPlace = $_GET['place'] ?? '';
include "header.php";
?>


<section class="section">
    <h1 <span class="highlight">Book Your Trip:</span></h1>

    <form action="save_booking.php" method="POST" style="max-width:400px;margin:auto;">
        <input type="text" name="name" placeholder="Your Name" required><br>
        <input type="email" name="email" placeholder="Your Email" required><br>
        

      <select name="destination" required >
    <option value="">Select Destination.....</option>
    <option value="Paris" <?php if($selectedPlace=="Paris") echo "selected"; ?>>Paris</option>
    <option value="Bali" <?php if($selectedPlace=="Bali") echo "selected"; ?>>Bali</option>
    <option value="Dubai" <?php if($selectedPlace=="Dubai") echo "selected"; ?>>Dubai</option>
    <option value="USA" <?php if($selectedPlace=="USA") echo "selected"; ?>>USA</option>
     <option value="Tokyo" <?php if($selectedPlace=="Tokyo") echo "selected"; ?>>Tokyo</option>
      <option value="London" <?php if($selectedPlace=="London") echo "selected"; ?>>London</option>
    
</select><br>



    <input type="date" name="travel_date" required><br>  
        <button type="submit">Book Now</button>
    </form>
</section>

<?php include "footer.php"; ?>
