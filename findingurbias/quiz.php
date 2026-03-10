<?php
/**
 * K-Pop Comfort Idol Quiz - Quiz Page
 * 
 * Halaman kuis dengan 10 pertanyaan dan progress bar
 */

session_start();
require_once 'includes/config.php';

// Initialize quiz session
if (!isset($_SESSION['quiz_answers'])) {
    $_SESSION['quiz_answers'] = [];
}
if (!isset($_SESSION['current_question'])) {
    $_SESSION['current_question'] = 1;
}

// Get current question number
$currentQ = isset($_GET['q']) ? intval($_GET['q']) : $_SESSION['current_question'];
if ($currentQ < 1) $currentQ = 1;
if ($currentQ > 10) $currentQ = 10;

$_SESSION['current_question'] = $currentQ;

// Define questions and options
$questions = [
    1 => [
        'text' => 'Saat kamu sedang sangat lelah, kamu biasanya:',
        'options' => [
            'A' => 'Menonton sesuatu yang lucu',
            'B' => 'Mendengarkan musik sendirian',
            'C' => 'Mengobrol dengan teman dekat',
            'D' => 'Mengalihkan diri dengan kegiatan baru'
        ]
    ],
    2 => [
        'text' => 'Teman-temanmu biasanya menggambarkan kamu sebagai:',
        'options' => [
            'A' => 'Lucu dan ekspresif',
            'B' => 'Tenang dan pengamat',
            'C' => 'Hangat dan suportif',
            'D' => 'Unik dan agak random'
        ]
    ],
    3 => [
        'text' => 'Jika ada teman yang sedang sedih, kamu akan:',
        'options' => [
            'A' => 'Menghiburnya dengan bercanda',
            'B' => 'Mendengarkan ceritanya dengan serius',
            'C' => 'Memberikan saran yang logis',
            'D' => 'Mengajaknya melakukan sesuatu yang menyenangkan'
        ]
    ],
    4 => [
        'text' => 'Suasana yang paling kamu suka:',
        'options' => [
            'A' => 'Ramai dan seru',
            'B' => 'Tenang dan damai',
            'C' => 'Kreatif dan penuh ide',
            'D' => 'Dalam dan penuh makna'
        ]
    ],
    5 => [
        'text' => 'Saat menghadapi masalah, kamu cenderung:',
        'options' => [
            'A' => 'Bertindak spontan',
            'B' => 'Menganalisis situasi dulu',
            'C' => 'Mengikuti perasaan',
            'D' => 'Mencari solusi paling efektif'
        ]
    ],
    6 => [
        'text' => 'Hal yang paling penting dalam pertemanan:',
        'options' => [
            'A' => 'Keseruan bersama',
            'B' => 'Kepercayaan',
            'C' => 'Dukungan emosional',
            'D' => 'Kejujuran'
        ]
    ],
    7 => [
        'text' => 'Jika kamu menjadi idol, kamu ingin dikenal sebagai:',
        'options' => [
            'A' => 'Entertainer yang lucu',
            'B' => 'Artist yang emosional',
            'C' => 'Leader yang karismatik',
            'D' => 'Idol yang unik'
        ]
    ],
    8 => [
        'text' => 'Saat punya waktu luang kamu lebih suka:',
        'options' => [
            'A' => 'Nongkrong dengan teman',
            'B' => 'Menulis atau menggambar',
            'C' => 'Mendengarkan musik',
            'D' => 'Belajar sesuatu yang baru'
        ]
    ],
    9 => [
        'text' => 'Orang biasanya datang kepadamu untuk:',
        'options' => [
            'A' => 'Hiburan',
            'B' => 'Nasihat',
            'C' => 'Dukungan emosional',
            'D' => 'Ide atau solusi'
        ]
    ],
    10 => [
        'text' => 'Vibe yang paling menggambarkan kamu:',
        'options' => [
            'A' => 'Chaos tapi fun',
            'B' => 'Calm dan thoughtful',
            'C' => 'Warm dan caring',
            'D' => 'Mysterious dan deep'
        ]
    ]
];

// Calculate progress
$progress = ($currentQ / 10) * 100;
$currentQuestion = $questions[$currentQ];

// Check if answer already exists for this question
$selectedAnswer = isset($_SESSION['quiz_answers'][$currentQ]) ? $_SESSION['quiz_answers'][$currentQ] : '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer'])) {
    $answer = $_POST['answer'];
    $_SESSION['quiz_answers'][$currentQ] = $answer;
    
    // Redirect to next question or result
    if ($currentQ < 10) {
        header("Location: quiz.php?q=" . ($currentQ + 1));
        exit;
    } else {
        header("Location: result.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Question <?php echo $currentQ; ?>/10 - K-Pop Comfort Idol Quiz</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>✨</text></svg>">
</head>
<body>
    <div class="container">
        <div class="quiz-container">
            <!-- Quiz Header -->
            <div class="quiz-header">
                <h2>✨ Find Your Comfort Idol ✨</h2>
            </div>
            
            <!-- Progress Bar -->
            <div class="progress-container">
                <div class="progress-bar" style="width: <?php echo $progress; ?>%;"></div>
            </div>
            <div class="progress-text">
                Question <?php echo $currentQ; ?> of 10
            </div>
            
            <!-- Question Card -->
            <div class="question-card">
                <span class="question-number">Question <?php echo $currentQ; ?></span>
                <p class="question-text"><?php echo htmlspecialchars($currentQuestion['text']); ?></p>
            </div>
            
            <!-- Answer Options Form -->
            <form method="POST" action="" id="quizForm">
                <div class="options-container">
                    <?php foreach ($currentQuestion['options'] as $key => $option): ?>
                        <button 
                            type="submit" 
                            name="answer" 
                            value="<?php echo $key; ?>"
                            class="option-btn <?php echo ($selectedAnswer === $key) ? 'selected' : ''; ?>"
                        >
                            <span class="option-label"><?php echo $key; ?></span>
                            <span class="option-text"><?php echo htmlspecialchars($option); ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </form>
            
            <!-- Navigation -->
            <div class="nav-buttons">
                <?php if ($currentQ > 1): ?>
                    <a href="quiz.php?q=<?php echo ($currentQ - 1); ?>" class="btn btn-secondary nav-btn">
                        ← Previous
                    </a>
                <?php else: ?>
                    <a href="index.php" class="btn btn-secondary nav-btn">
                        ← Back
                    </a>
                <?php endif; ?>
                
                <?php if ($selectedAnswer && $currentQ < 10): ?>
                    <a href="quiz.php?q=<?php echo ($currentQ + 1); ?>" class="btn btn-primary nav-btn">
                        Next →
                    </a>
                <?php elseif ($selectedAnswer && $currentQ == 10): ?>
                    <a href="result.php" class="btn btn-primary nav-btn">
                        See Result ✨
                    </a>
                <?php else: ?>
                    <button class="btn btn-primary nav-btn" disabled style="opacity: 0.5;">
                        Select an answer
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Add click animation for options
        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove selected class from all buttons
                document.querySelectorAll('.option-btn').forEach(b => b.classList.remove('selected'));
                // Add selected class to clicked button
                this.classList.add('selected');
            });
        });
        
        // Add floating decoration
        document.addEventListener('DOMContentLoaded', function() {
            const colors = ['#F8BBD9', '#B39DDB', '#90CAF9', '#A5D6A7', '#FFCC80'];
            
            for (let i = 0; i < 10; i++) {
                const star = document.createElement('div');
                star.innerHTML = '✦';
                star.style.position = 'fixed';
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';
                star.style.color = colors[Math.floor(Math.random() * colors.length)];
                star.style.fontSize = (Math.random() * 12 + 8) + 'px';
                star.style.opacity = '0.25';
                star.style.pointerEvents = 'none';
                star.style.zIndex = '-1';
                star.style.animation = `float ${Math.random() * 5 + 5}s ease-in-out infinite`;
                star.style.animationDelay = Math.random() * 5 + 's';
                document.body.appendChild(star);
            }
        });
    </script>
</body>
</html>
