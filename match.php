<?php include 'header.php'; ?>

<h1>Cinema Hall Rating</h1>
<h2>User Review Summary</h2>

<?php
$rating = 4;

$options = [
    5 => "High Satisfaction",
    4 => "Excellent",
    3 => "Standard Experience",
    2 => "Needs Improvements",
    1 => "Poor Quality",
];

$message = $options[$rating] ?? "Rating not available.";
?>

<p><strong>Rating:</strong> <?= $message ?></p>

<h3>All Rating Options:</h3>
<ul>
    <?php foreach ($options as $score => $desc): ?>
        <li><strong><?= $score ?> Stars:</strong> <?= $desc ?></li>
    <?php endforeach; ?>
</ul>

<?php include 'footer.php'; ?>