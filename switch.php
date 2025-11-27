<?php include 'header.php'; ?>

<h1>Movie Genre</h1>
<h2>Choose a Genre</h2>

<?php
$genre = "Action";

switch ($genre) {
    case "Action":
        $description = "Fast, thrilling, and full of stunts.";
        break;
    case "Horror":
        $description = "Scary, dark, and suspenseful.";
        break;
    case "Romance":
        $description = "Sweet, emotional love stories.";
        break;
    case "Comedy":
        $description = "Funny and lighthearted entertainment.";
        break;
    default:
        $description = "Unknown movie genre.";
}
?>

<p><strong>Description:</strong> <?= $description ?></p>

<?php include 'footer.php'; ?>