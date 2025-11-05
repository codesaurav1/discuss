<?php
// Check if the question ID is set
if (isset($qid)) {
    // Fetch question details from the database
    // Assuming a database connection is already established in config.php
    include('../server/config.php');

    $stmt = $pdo->prepare("SELECT * FROM questions WHERE id = :qid");
    $stmt->execute(['qid' => $qid]);
    $question = $stmt->fetch();

    if ($question) {
        // Display question details
        echo "<h1>" . htmlspecialchars($question['title']) . "</h1>";
        echo "<p>" . htmlspecialchars($question['content']) . "</p>";
        echo "<p>Asked by: " . htmlspecialchars($question['username']) . " on " . htmlspecialchars($question['created_at']) . "</p>";
        
        // Display answers if any
        $stmt = $pdo->prepare("SELECT * FROM answers WHERE question_id = :qid");
        $stmt->execute(['qid' => $qid]);
        $answers = $stmt->fetchAll();

        if ($answers) {
            echo "<h2>Answers:</h2>";
            foreach ($answers as $answer) {
                echo "<div>";
                echo "<p>" . htmlspecialchars($answer['content']) . "</p>";
                echo "<p>Answered by: " . htmlspecialchars($answer['username']) . " on " . htmlspecialchars($answer['created_at']) . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No answers yet.</p>";
        }
    } else {
        echo "<p>Question not found.</p>";
    }
} else {
    echo "<p>No question ID provided.</p>";
}
?>