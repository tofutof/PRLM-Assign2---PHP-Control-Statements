<?php 

// VARIABLES & arrays
$medicines = ["Biogesic 500mg", "Neozep Forte", "Fern-C", "Alaxan FR"];
$prices = [10, 25, 15, 30]; // Prices in PHP pesos
$tax = 1.12; // 12% VAT
$stock = [50, 0, 30, 10];

//Customer 
$choice1 = "Neozep Forte";
$money1 = 30;

//Customer2
$choice2 = "Fern-C";
$money2 = 50;

// Calculate total price of all medicines including vat
$totalprices = (($prices[0] + $prices[1] + $prices[2] + $prices[3]) * $tax);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mercury Drugs Inventory</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
 
<?php
include 'Extra/header.php';
?>

<section id="inventory">
    <h2>Medicine Inventory</h2>
    <ul class="medicines">
    <?php
    $images = [
        "img/Biogesic.jpeg",
        "img/Neozep.png",
        "img/FernC.png",
        "Alaxan.jpeg"
    ];

    for ($i = 0; $i < count($medicines); $i++) {
        echo "<li>";
        echo "<img src='" . $images[$i] . "' alt='" . $medicines[$i] . "' style='width:100px;height:auto;'>";
        echo "<br>" . $medicines[$i] . " - ₱" . number_format($prices[$i], 2);
        echo "<br>Stock: " . $stock[$i];
        echo "</li>";
    }
    ?>
    </ul>

    <h2>Total Price of All Medicines (including vat): ₱<?php echo number_format($totalprices, 2); ?></h2>
</section>

<!-- Transactions -->
<section id="transactions">
    <h2>Transactions</h2>
    <?php
    // Customer1 transaction
    for ($i = 0; $i < count($medicines); $i++) {
        if ($medicines[$i] == $choice1) {
            $priceWithTax = $prices[$i] * $tax;
            if ($stock[$i] > 0 && $money1 >= $priceWithTax) {
                echo "<p>Customer 1 bought " . $medicines[$i] . " successfully! Total: ₱" . number_format($priceWithTax, 2) . "</p>";
                $stock[$i]--;
            } elseif ($stock[$i] <= 0) {
                echo "<p>Customer 1 cannot buy " . $medicines[$i] . ": Out of stock.</p>";
            } else {
                echo "<p>Customer 1 cannot buy " . $medicines[$i] . ": Not enough money.</p>";
            }
        }
    }

    // Customer2 transaction
    for ($i = 0; $i < count($medicines); $i++) {
        if ($medicines[$i] == $choice2) {
            $priceWithTax = $prices[$i] * $tax;
            if ($stock[$i] > 0 && $money2 >= $priceWithTax) {
                echo "<p>Customer 2 bought " . $medicines[$i] . " successfully! Total: ₱" . number_format($priceWithTax, 2) . "</p>";
                $stock[$i]--;
            } elseif ($stock[$i] <= 0) {
                echo "<p>Customer 2 cannot buy " . $medicines[$i] . ": Out of stock.</p>";
            } else {
                echo "<p>Customer 2 cannot buy " . $medicines[$i] . ": Not enough money.</p>";
            }
        }
    }
    ?>
</section>

<?php
include 'Extra/footer.php';
?>

</body>
</html>
