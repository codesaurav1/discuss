<!DOCTYPE html>
<html lang="en">

<head>
    <title>Ask a Question</title>
    <?php include('./commonFiles.php'); ?>
</head>

<body>
    <?php include('./header.php'); ?>

    <h1>Ask a Question</h1>
    <form action="submit_question.php" method="POST">
        <div>
            <label for="title">Question Title:</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div>
            <label for="body">Question Body:</label>
            <textarea id="body" name="body" required></textarea>
        </div>
        <div>
            <button type="submit">Submit Question</button>
        </div>
    </form>
</body>

</html>