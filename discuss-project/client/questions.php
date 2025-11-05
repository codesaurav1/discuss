<?php
// Fetch questions from the database
include('./server/config.php');

$query = "SELECT * FROM questions ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    echo "<h2>Questions</h2>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='question'>";
        echo "<h3><a href='index.php?q-id=" . $row['id'] . "'>" . htmlspecialchars($row['title']) . "</a></h3>";
        echo "<p>Asked by: " . htmlspecialchars($row['username']) . " on " . date('Y-m-d', strtotime($row['created_at'])) . "</p>";
        echo "</div>";
    }
} else {
    echo "<p>No questions found.</p>";
}

mysqli_close($conn);
?>