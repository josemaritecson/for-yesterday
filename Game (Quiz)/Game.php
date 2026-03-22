<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gamified Country Quiz</title>
</head>
<style>
    * {
        box-sizing: border-box;
        padding: 0;
        margin: 0;
    }

    body {
        background-color: #d4e6f1;
        height: 100vh;
        overflow: hidden;
    }

    /* Navbar */
    .top-bar {
        width: 100%;
        background: rgb(7, 7, 63);
        padding: 20px;
        box-sizing: border-box;
    }

    /* Footer */
    footer {
        width: 100%;
        background: rgb(7, 7, 63);
        padding: 20px;
        box-sizing: border-box;
        position: fixed;
        bottom: 0;
        left: 0;
    }

    main {
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: calc(100vh - 120px);
        padding: 60px 0;
    }

    .card-container {
        display: flex;
        gap: 15px;
    }

    .card {
        padding: 40px;
        border: 2px solid black;
        max-width: 600px;
        background-color: #e8f0f7;
        border-radius: 10px;
    }

    .image-container {
        border: 2px solid black;
    }

    .image-container img {
        display: block;
        max-width: 350px;
        height: 250px;
    }

    .options {
        display: grid;
        color: black;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 20px;
    }

    .options button {
        padding: 12px;
        background-color: #ffffff;
        color: black;
        border: none;
        border-radius: 15px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    .options button:hover {
        background-color: #45a049;
    }

    .options button:disabled {
        cursor: not-allowed;
    }

    .next-btn {
        display: none;
        margin-top: 20px;
        margin-left: auto;
        margin-right: auto;
        padding: 12px 30px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    .next-btn:hover {
        background-color: #0056b3;
    }

    .show {
        display: block;
    }

    .feedback {
        min-height: 40px;
    }

    .success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        margin-top: 20px;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 14px;
    }

    .error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
        margin-top: 20px;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 14px;
    }

    /* Results Card */
    .results-card {
        display: none;
        background-color: #e8f0f7;
        border: 2px solid black;
        padding: 40px;
        border-radius: 10px;
        max-width: 600px;
        text-align: center;
    }

    .results-card h2 {
        color: rgb(7, 7, 63);
        margin-bottom: 30px;
        font-size: 32px;
    }

    .score-display {
        margin: 20px 0;
        font-size: 20px;
        color: rgb(7, 7, 63);
    }

    .score-display .correct {
        color: #155724;
        font-weight: bold;
    }

    .score-display .incorrect {
        color: #721c24;
        font-weight: bold;
    }

    .results-card .retry-btn {
        margin-top: 30px;
        padding: 12px 30px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    .results-card .retry-btn:hover {
        background-color: #0056b3;
    }
</style>

<body>
    <!-- Navbar -->
    <div class="top-bar"></div>

    <!-- Main Content -->
    <main>
        <div class="container">
            <div class="card-container">
                <?php
                $conn = new mysqli("localhost", "root", "", "countries_db");

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Get already answered question IDs
                $answeredIds = isset($_GET['answered']) ? explode(',', $_GET['answered']) : array();
                $answeredIds = array_filter($answeredIds); // Remove empty values

                // Build SQL to exclude answered questions
                $sql = "SELECT * FROM game";
                if (!empty($answeredIds)) {
                    $idList = implode(',', array_map('intval', $answeredIds));
                    $sql .= " WHERE id NOT IN ($idList)";
                }
                $sql .= " ORDER BY RAND() LIMIT 1";
                
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    $country = $result->fetch_assoc();
                    $questionId = $country['id'];

                    $answers = array(
                        $country['ans1'],
                        $country['ans2'],
                        $country['ans3'],
                        $country['ans4']
                    );

                    shuffle($answers);

                    echo "<script>
                            const correctAnswer = '" . addslashes($country['correct']) . "';
                            const questionId = " . intval($questionId) . ";
                            const shuffledAnswers = " . json_encode($answers) . ";
                            </script>";

                ?>

                    <div class="card" id="quizCard">
                        <h3>Guess the Country</h3>
                        <div class="image-container">
                            <img src="<?php echo $country['question']; ?>" alt="Country Flag">
                        </div>
                        <div class="options" id="optionsContainer">
                            <?php
                            foreach ($answers as $answer) {
                                echo '<button data-answer="' . $answer . '">' . $answer . '</button>';
                            }
                            ?>
                        </div>
                        <div class="feedback" id="feedback"></div>
                        <button class="next-btn" id="nextBtn">Next Question</button>
                    </div>

                    <div class="results-card" id="resultsCard">
                        <h2>Quiz Complete!</h2>
                        <div class="score-display">
                            <p>Total Questions: <strong id="totalQuestions">0</strong></p>
                            <p>Correct: <span class="correct" id="correctCount">0</span></p>
                            <p>Incorrect: <span class="incorrect" id="incorrectCount">0</span></p>
                            <p style="margin-top: 20px; font-size: 24px;">Score: <strong id="scorePercentage">0%</strong></p>
                        </div>
                        <button class="retry-btn" id="retryBtn">Take Test Again</button>
                    </div>

                <?php
                } else {
                    echo "No countries found.";
                }

                $conn->close();
                ?>
            </div>
        </div>
    </main>
    <script>
        const QUESTIONS_LIMIT = 3;
        let answered = false;
        let questionCount = parseInt(localStorage.getItem('questionCount')) || 0;
        let correctCount = parseInt(localStorage.getItem('correctCount')) || 0;
        let incorrectCount = parseInt(localStorage.getItem('incorrectCount')) || 0;
        let answeredIds = JSON.parse(localStorage.getItem('answeredIds')) || [];

        function showResults() {
            document.getElementById('quizCard').style.display = 'none';
            document.getElementById('resultsCard').style.display = 'block';
            
            const total = correctCount + incorrectCount;
            const percentage = total > 0 ? Math.round((correctCount / total) * 100) : 0;
            
            document.getElementById('totalQuestions').textContent = total;
            document.getElementById('correctCount').textContent = correctCount;
            document.getElementById('incorrectCount').textContent = incorrectCount;
            document.getElementById('scorePercentage').textContent = percentage + '%';
        }

        if (questionCount >= QUESTIONS_LIMIT) {
            showResults();
        }

        document.querySelectorAll('.options button').forEach(button => {
            button.addEventListener('click', function() {
                if (answered) return;

                answered = true;
                const selectedAnswer = this.getAttribute('data-answer');
                const feedbackElement = document.getElementById('feedback');
                const nextBtn = document.getElementById('nextBtn');

                if (selectedAnswer === correctAnswer) {
                    this.classList.add('correct');
                    feedbackElement.textContent = 'Correct! Well done!';
                    feedbackElement.classList.add('show', 'success');
                    correctCount++;
                    localStorage.setItem('correctCount', correctCount);
                } else {
                    this.classList.add('incorrect');
                    feedbackElement.textContent = 'Incorrect! The correct answer is: ' + correctAnswer;
                    feedbackElement.classList.add('show', 'error');
                    incorrectCount++;
                    localStorage.setItem('incorrectCount', incorrectCount);

                    document.querySelectorAll('.options button').forEach(btn => {
                        if (btn.getAttribute('data-answer') === correctAnswer) {
                            btn.classList.add('correct');
                        }
                    });
                }

                document.querySelectorAll('.options button').forEach(btn => {
                    btn.disabled = true;
                });

                // Track this question ID as answered
                answeredIds.push(questionId);
                localStorage.setItem('answeredIds', JSON.stringify(answeredIds));

                nextBtn.classList.add('show');
                questionCount++;
                localStorage.setItem('questionCount', questionCount);

                if (questionCount >= QUESTIONS_LIMIT) {
                    nextBtn.textContent = 'See Results';
                }
            });
        });

        document.getElementById('nextBtn').addEventListener('click', function() {
            if (questionCount >= QUESTIONS_LIMIT) {
                showResults();
            } else {
                // Reload with answered IDs
                const answeredParam = answeredIds.length > 0 ? '?answered=' + answeredIds.join(',') : '';
                window.location.href = window.location.pathname + answeredParam;
            }
        });

        document.getElementById('retryBtn').addEventListener('click', function() {
            localStorage.removeItem('questionCount');
            localStorage.removeItem('correctCount');
            localStorage.removeItem('incorrectCount');
            localStorage.removeItem('answeredIds');
            window.location.href = window.location.pathname;
        });
    </script>

    <!-- Footer -->
    <footer></footer>
</body>

</html>