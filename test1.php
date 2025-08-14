<?php
include 'connection.php';

// Process quiz submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $answers = $_POST['answers'];
    $correctAnswers = ['a', 'b', 'c', 'd', 'a']; // Correct answers for the quiz
    $score = 0;

    // Calculate score
    foreach ($correctAnswers as $index => $correctAnswer) {
        if (isset($answers[$index]) && $answers[$index] === $correctAnswer) {
            $score++;
        }
    }

    // Determine earnings
    $earnings = ($score === 5) ? 10 : 0;

    // Save result in the database
    $sql = "INSERT INTO earnings (username, score, earnings) VALUES ('$username', '$score', '$earnings')";
    if ($conn->query($sql) === TRUE) {
        $message = ($earnings > 0) ? "Congratulations! You earned $earnings shillings." : "You scored $score/5. Try again!";
    } else {
        $message = "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz to Earn 10 Shillings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
        }
        .question {
            margin: 15px 0;
        }
        .options {
            margin: 10px 0;
        }
        .options label {
            display: block;
            margin-bottom: 5px;
        }
        button {
            display: block;
            width: 100%;
            padding: 10px;
            background: #4caf50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #45a049;
        }
        .message {
            text-align: center;
            margin: 20px 0;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Quiz to Earn 10 Shillings</h1>
        <form method="POST">
            <label for="username">Enter your name:</label>
            <input type="text" id="username" name="username" required placeholder="Your name">
            
            <div class="question">
                <p>1. What is the capital of Kenya?</p>
                <div class="options">
                    <label><input type="radio" name="answers[0]" value="a"> Nairobi</label>
                    <label><input type="radio" name="answers[0]" value="b"> Mombasa</label>
                    <label><input type="radio" name="answers[0]" value="c"> Kisumu</label>
                </div>
            </div>
            
            <div class="question">
                <p>2. Which is the largest ocean?</p>
                <div class="options">
                    <label><input type="radio" name="answers[1]" value="a"> Atlantic</label>
                    <label><input type="radio" name="answers[1]" value="b"> Pacific</label>
                    <label><input type="radio" name="answers[1]" value="c"> Indian</label>
                </div>
            </div>
            
            <div class="question">
                <p>3. How many continents are there?</p>
                <div class="options">
                    <label><input type="radio" name="answers[2]" value="a"> 5</label>
                    <label><input type="radio" name="answers[2]" value="b"> 6</label>
                    <label><input type="radio" name="answers[2]" value="c"> 7</label>
                </div>
            </div>
            
            <div class="question">
                <p>4. What is the boiling point of water?</p>
                <div class="options">
                    <label><input type="radio" name="answers[3]" value="a"> 90°C</label>
                    <label><input type="radio" name="answers[3]" value="b"> 100°C</label>
                    <label><input type="radio" name="answers[3]" value="c"> 110°C</label>
                </div>
            </div>
            
            <div class="question">
                <p>5. Who wrote *Romeo and Juliet*?</p>
                <div class="options">
                    <label><input type="radio" name="answers[4]" value="a"> William Shakespeare</label>
                    <label><input type="radio" name="answers[4]" value="b"> Charles Dickens</label>
                    <label><input type="radio" name="answers[4]" value="c"> Mark Twain</label>
                </div>
            </div>
            
            <button type="submit">Submit Quiz</button>
        </form>
        <?php if ($message): ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
