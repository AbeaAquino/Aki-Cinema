<?php include 'header.php'; ?>

<h1>Cinema Rooms</h1>
<h2>SHOWING MOVIES</h2>

<?php
$show = ["Cinema 1 - Meet, Greet & Bye", "Cinema 2 - Wicked: For Good", "Cinema 3 - Zootopia 2", "Cinema 4 - Now You See Me: Now You Don't"];
?>

<ul>
<?php
for ($i = 0; $i < count($show ); $i++): ?>
    <li><?= $show [$i] ?></li>
<?php endfor; ?>
</ul>

<?php include 'footer.php'; ?>