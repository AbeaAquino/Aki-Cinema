<?php include 'header.php'; ?>

<h1>Ticket Booth Queue</h1>
<h2>People Waiting in Line</h2>

<?php
$counter = 1;
?>

<ul>
<?php while ($counter <= 5): ?>
    <li>Customer <?= $counter ?> buying a ticket.</li>
    <?php $counter++; ?>
<?php endwhile; ?>
</ul>

<?php include 'footer.php'; ?>