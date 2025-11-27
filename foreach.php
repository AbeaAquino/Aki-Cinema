<?php include 'header.php'; ?>

<h1>Snack Bar Menu</h1>
<h2>Available Snacks</h2>

<?php
$snacks = [
    "Popcorn" => 80,
    "Hotdog" => 99,
    "Tacos" => 120,
    "Iced Tea" => 45
];
?>

<ul>
<?php foreach ($snacks as $item => $price): ?>
    <li><?= $item ?> — ₱<?= $price ?></li>
<?php endforeach; ?>
</ul>

<?php include 'footer.php'; ?>