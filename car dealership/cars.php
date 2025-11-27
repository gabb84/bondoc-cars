
<?php
echo "<!DOCTYPE html>";
echo "<html>";

echo "<head>";
echo '<meta charset="UTF-8">';
echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '<title>Car Dealership</title>';
echo '<link rel="stylesheet" href="style.css">'; 
echo "</head>";

echo "<body>";
echo "<h1>Welcome to Bondoc Car Dealership</h1>";
echo "<nav>
        <a href='index.php'>Home</a> |
        <a href='cars.php'>Cars</a> |
        <a href='contactus.php'>Contact Us</a>
      </nav>";
?>

    <h3>Our Latest Deals</h3>
    <ul>

    <img src = "img/vios.png">
    <li><strong>Option 1: Toyota Vios</strong> - Special offer: ₱850,000</li>

    <img src = "img/ranger.png">
    <li><strong>Option 2: Ford Ranger</strong> - Special offer: ₱1,700,000</li>

    <img src = "img/montero.png">
    <li><strong>Option 3: Mitsubishi Montero Sport</strong> - Special offer: ₱1,600,000</li>
</ul>

<?php
 echo ""
?>


<h3>Select Your Desired Car</h3>

<div class = "userinput">
<form method="POST">
    <label for="car">Enter the option number (1, 2, or 3):</label><br><br>
    <input type="text" name="car" id="car" required>
    <button type="submit">Submit</button>
</form>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $car = $_POST['car'];

    if ($car == "1") {
        echo "<p>You chose: <strong>Toyota Vios</strong> – ₱850,000</p>";
    } elseif ($car == "2") {
        echo "<p>You chose: <strong>Ford Ranger</strong> – ₱1,700,000</p>";
    } elseif ($car == "3") {
        echo "<p>You chose: <strong>Mitsubishi Montero Sport</strong> – ₱1,600,000</p>";
    } else {
        echo "<p>Invalid option. Please enter 1, 2, or 3.</p>";
    }
}

?>

<br><br><br><br>
<?php include 'footer.php' ?>








