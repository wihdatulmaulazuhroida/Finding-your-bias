<?php
/**
 * K-Pop Comfort Idol Quiz - Landing Page
 * 
 * Halaman awal yang menyambut pengguna dan memperkenalkan kuis
 */

session_start();

// Reset session quiz jika ada
if (isset($_SESSION['quiz_answers'])) {
    unset($_SESSION['quiz_answers']);
}
if (isset($_SESSION['current_question'])) {
    unset($_SESSION['current_question']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Your K-Pop Comfort Idol ✨</title>
    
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
        <div class="card landing-card">
            <!-- Decorative Elements -->
            <div class="decorative-circle circle-1"></div>
            <div class="decorative-circle circle-2"></div>
            
            <!-- Sparkle Icon -->
            <span class="sparkle">✨</span>
            
            <!-- Main Title -->
            <h1>Find Your K-Pop Comfort Idol</h1>
            
            <!-- Subtitle -->
            <p class="subtitle">
                Temukan idol K-Pop yang paling cocok dengan kepribadian dan vibe kamu melalui kuis seru ini!
            </p>
            
            <!-- Features -->
            <div class="features">
                <div class="feature-item">
                    <span class="feature-icon">🎯</span>
                    <span>10 Pertanyaan</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">💫</span>
                    <span>11 Idol</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">🎵</span>
                    <span>Lagu Rekomendasi</span>
                </div>
            </div>
            
            <!-- Idol Groups Preview -->
            <div class="groups-preview" style="margin: 30px 0; padding: 20px; background: linear-gradient(135deg, var(--lavender) 0%, var(--baby-blue) 100%); border-radius: var(--radius-md);">
                <p style="font-size: 0.95rem; color: var(--text-medium); margin-bottom: 15px;">
                    ✨ Featuring idols from:
                </p>
                <div style="display: flex; justify-content: center; gap: 30px; flex-wrap: wrap;">
                    <div style="text-align: center;">
                        <div style="font-size: 1.5rem; margin-bottom: 5px;">🎤</div>
                        <div style="font-weight: 600; color: var(--text-dark);">P1Harmony</div>
                        <div style="font-size: 0.85rem; color: var(--text-light);">6 Members</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 1.5rem; margin-bottom: 5px;">🌟</div>
                        <div style="font-weight: 600; color: var(--text-dark);">CORTIS</div>
                        <div style="font-size: 0.85rem; color: var(--text-light);">5 Members</div>
                    </div>
                </div>
            </div>
            
            <!-- Start Button -->
            <a href="quiz.php" class="btn btn-primary">
                <span>Start Quiz</span>
                <span class="btn-icon">→</span>
            </a>
            
            <!-- Footer Note -->
            <p style="margin-top: 25px; font-size: 0.9rem; color: var(--text-light);">
                ✨ Soft Aesthetic K-Pop Personality Quiz ✨
            </p>
        </div>
    </div>
    
    <!-- Decorative Background Stars -->
    <script>
        // Add floating stars decoration
        document.addEventListener('DOMContentLoaded', function() {
            const colors = ['#F8BBD9', '#B39DDB', '#90CAF9', '#A5D6A7', '#FFCC80'];
            
            for (let i = 0; i < 15; i++) {
                const star = document.createElement('div');
                star.innerHTML = '✦';
                star.style.position = 'fixed';
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';
                star.style.color = colors[Math.floor(Math.random() * colors.length)];
                star.style.fontSize = (Math.random() * 15 + 10) + 'px';
                star.style.opacity = '0.3';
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
