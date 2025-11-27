<?php include 'header.php'; ?>

<h1>Ticket Prices</h1>

<?php
$age = 13; 


$childTicket = "Child Ticket: ₱300 (13 below)";
$regularTicket = "Regular Ticket: ₱350";
$seniorTicket = "Senior Ticket: ₱280 (Senior Citizen)";


if ($age <= 12) {
    $message = $childTicket;
} elseif ($age >= 60) {
    $message = $seniorTicket;
} else {
    $message = $regularTicket;
}
?>

<p><strong>Ticket Price for Age <?= $age ?>:</strong> <?= $message ?></p>

<h3>All Ticket Pricing Options:</h3>
<ul>
    <li><?= $childTicket ?></li>
    <li><?= $regularTicket ?></li>
    <li><?= $seniorTicket ?></li>
</ul>

<?php include 'footer.php'; ?>

