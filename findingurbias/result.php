<?php
/**
 * K-Pop Comfort Idol Quiz - Result Page
 * 
 * Halaman hasil yang menampilkan idol yang cocok dengan user
 * berdasarkan jawaban kuis
 */

session_start();
require_once 'includes/config.php';

// Check if quiz is completed
if (!isset($_SESSION['quiz_answers']) || count($_SESSION['quiz_answers']) < 10) {
    header("Location: quiz.php");
    exit;
}

// Scoring matrix - points for each answer to each idol
// Idol order: Keeho, Theo, Jiung, Intak, Soul, Jongseob, Martin, James, Juhoon, Seonghyeon, Keonho
$scoringMatrix = [
    // Question 1
    'A' => [3, 0, 0, 2, 1, 0, 0, 3, 0, 0, 1],
    'B' => [0, 3, 2, 0, 3, 1, 0, 0, 2, 3, 1],
    'C' => [2, 1, 0, 1, 0, 0, 1, 2, 1, 0, 3],
    'D' => [1, 0, 1, 3, 2, 2, 3, 2, 1, 1, 0],
];

// Calculate scores
$idolScores = [
    'Keeho' => 0,
    'Theo' => 0,
    'Jiung' => 0,
    'Intak' => 0,
    'Soul' => 0,
    'Jongseob' => 0,
    'Martin' => 0,
    'James' => 0,
    'Juhoon' => 0,
    'Seonghyeon' => 0,
    'Keonho' => 0
];

$idolKeys = array_keys($idolScores);

// Add points based on answers
foreach ($_SESSION['quiz_answers'] as $questionNum => $answer) {
    if (isset($scoringMatrix[$answer])) {
        $points = $scoringMatrix[$answer];
        foreach ($idolKeys as $index => $idolName) {
            $idolScores[$idolName] += $points[$index];
        }
    }
}

// Find idol with highest score
$maxScore = max($idolScores);
$matchedIdolName = array_search($maxScore, $idolScores);

// Idol details
$idolDetails = [
    'Keeho' => [
        'nama' => 'Keeho',
        'grup' => 'P1Harmony',
        'mbti' => 'ENFP',
        'vibe' => 'Chaotic Comforter',
        'deskripsi' => 'Lucu, ekspresif, suka membuat orang lain tertawa dan memberikan energi positif. Keeho adalah tipe orang yang selalu bisa membuat suasana menjadi lebih ceria dengan humor dan kehangatannya.',
        'lagu' => 'Love Me For Me',
        'reason' => 'Kamu punya energi positif yang menular dan selalu bisa membuat orang lain tertawa. Seperti Keeho, kamu adalah sumber kebahagiaan bagi orang-orang di sekitarmu!',
        'foto' => 'images/idols/keeho.jpg'
    ],
    'Theo' => [
        'nama' => 'Theo',
        'grup' => 'P1Harmony',
        'mbti' => 'ISFP',
        'vibe' => 'Gentle Artist',
        'deskripsi' => 'Tenang, sensitif terhadap perasaan orang lain, dan punya aura hangat. Theo adalah tipe orang yang mendengarkan dengan penuh perhatian dan selalu ada untuk orang yang membutuhkan.',
        'lagu' => 'Butterfly',
        'reason' => 'Kamu memiliki kehangatan dan sensitivitas yang membuat orang nyaman di dekatmu. Seperti Theo, kamu adalah pendengar yang baik dan selalu memberikan dukungan dengan lembut.',
        'foto' => 'images/idols/theo.jpg'
    ],
    'Jiung' => [
        'nama' => 'Jiung',
        'grup' => 'P1Harmony',
        'mbti' => 'INTJ',
        'vibe' => 'Quiet Intellectual',
        'deskripsi' => 'Kalem, observatif, dan sering terlihat seperti sedang memikirkan sesuatu yang dalam. Jiung adalah tipe orang yang analitis dan selalu punya perspektif unik tentang berbagai hal.',
        'lagu' => 'Different Song For Me',
        'reason' => 'Kamu adalah pemikir yang dalam dan analitis. Seperti Jiung, kamu melihat dunia dengan cara yang unik dan selalu punya insight menarik untuk dibagikan.',
        'foto' => 'images/idols/jiung.jpg'
    ],
    'Intak' => [
        'nama' => 'Intak',
        'grup' => 'P1Harmony',
        'mbti' => 'ENTP',
        'vibe' => 'Energetic Chaos',
        'deskripsi' => 'Penuh energi, spontan, suka mencoba hal baru dan membuat suasana jadi hidup. Intak adalah tipe orang yang tidak pernah membuatmu bosan dengan ide-ide kreatifnya.',
        'lagu' => 'Jump',
        'reason' => 'Kamu penuh energi dan spontanitas! Seperti Intak, kamu selalu punya ide baru dan bisa membuat setiap momen menjadi seru dan tak terlupakan.',
        'foto' => 'images/idols/intak.jpg'
    ],
    'Soul' => [
        'nama' => 'Soul',
        'grup' => 'P1Harmony',
        'mbti' => 'INFP',
        'vibe' => 'Whimsical Dreamer',
        'deskripsi' => 'Unik, kreatif, dan sering terlihat berada di dunia imajinasinya sendiri. Soul adalah tipe orang yang melihat dunia dengan cara yang berbeda dan menginspirasi orang lain untuk berimajinasi.',
        'lagu' => 'Do It Like This',
        'reason' => 'Kamu adalah pemimpi yang kreatif dan unik. Seperti Soul, kamu punya cara pandang yang berbeda dan menginspirasi orang lain untuk melihat dunia dengan imajinasi.',
        'foto' => 'images/idols/soul.jpg'
    ],
    'Jongseob' => [
        'nama' => 'Jongseob',
        'grup' => 'P1Harmony',
        'mbti' => 'INTP',
        'vibe' => 'Cool Thinker',
        'deskripsi' => 'Cerdas, observatif, dan punya aura tenang tapi karismatik. Jongseob adalah tipe orang yang selalu punya solusi logis untuk setiap masalah.',
        'lagu' => 'Scared',
        'reason' => 'Kamu adalah pemikir yang logis dan tenang. Seperti Jongseob, kamu punya kemampuan analisis yang tajam dan selalu bisa menemukan solusi terbaik.',
        'foto' => 'images/idols/jongseob.jpg'
    ],
    'Martin' => [
        'nama' => 'Martin',
        'grup' => 'CORTIS',
        'mbti' => 'ENTJ',
        'vibe' => 'Visionary Leader',
        'deskripsi' => 'Percaya diri, kreatif, suka memimpin. Tipe orang yang punya ide besar dan sering jadi otak di balik rencana tim. Cocok untuk mood yang ambisius, fokus, dan visionary.',
        'lagu' => 'Vision',
        'reason' => 'Kamu adalah pemimpin yang visioner dan ambisius. Seperti Martin, kamu punya ide-ide besar dan kemampuan untuk mengarahkan orang lain mencapai tujuan bersama.',
        'foto' => 'images/idols/martin.jpg'
    ],
    'James' => [
        'nama' => 'James',
        'grup' => 'CORTIS',
        'mbti' => 'ENFP',
        'vibe' => 'Energetic Performer',
        'deskripsi' => 'Aktif, playful, ekspresif. Orang yang bikin suasana hidup. Kalau dia ada, ruangan langsung rame. Cocok untuk mood yang fun, chaotic, dan energetic.',
        'lagu' => 'Energy',
        'reason' => 'Kamu punya energi yang bikin orang lain semangat dan membawa suasana positif ke orang di sekitarmu. Seperti James, kamu adalah life of the party!',
        'foto' => 'images/idols/james.jpg'
    ],
    'Juhoon' => [
        'nama' => 'Juhoon',
        'grup' => 'CORTIS',
        'mbti' => 'ISTJ',
        'vibe' => 'Chill Realist',
        'deskripsi' => 'Santai, realistis, stabil. Tipe orang yang ga gampang panik dan selalu berpikir rasional. Cocok untuk mood yang calm dan grounded.',
        'lagu' => 'Steady',
        'reason' => 'Kamu adalah orang yang stabil dan realistis. Seperti Juhoon, kamu tidak gampang panik dan selalu menjadi penyeimbang dalam situasi apapun.',
        'foto' => 'images/idols/juhoon.jpg'
    ],
    'Seonghyeon' => [
        'nama' => 'Seonghyeon',
        'grup' => 'CORTIS',
        'mbti' => 'INFJ',
        'vibe' => 'Quiet Observer',
        'deskripsi' => 'Pendiam, reflektif, observatif. Lebih banyak mikir daripada ngomong. Tapi sekali ngomong biasanya dalem. Cocok untuk mood yang thoughtful dan introverted.',
        'lagu' => 'Reflection',
        'reason' => 'Kamu adalah pengamat yang reflektif dan dalam. Seperti Seonghyeon, kamu lebih suka mengamati dan berpikir, tapi kata-katamu selalu bermakna ketika kamu bicara.',
        'foto' => 'images/idols/seonghyeon.jpg'
    ],
    'Keonho' => [
        'nama' => 'Keonho',
        'grup' => 'CORTIS',
        'mbti' => 'ISFJ',
        'vibe' => 'Soft Supporter',
        'deskripsi' => 'Hangat, empati tinggi, supportive. Orang yang sering jadi tempat curhat. Vibenya comforting. Cocok untuk mood yang warm dan caring.',
        'lagu' => 'Comfort',
        'reason' => 'Kamu adalah pendukung yang hangat dan penuh empati. Seperti Keonho, kamu sering menjadi tempat curhat dan selalu memberikan kenyamanan bagi orang lain.',
        'foto' => 'images/idols/keonho.jpg'
    ]
];

// Get matched idol details
$idol = $idolDetails[$matchedIdolName];

// Generate share text
$shareText = "My K-Pop Comfort Idol is {$idol['nama']} from {$idol['grup']}! ✨ Vibe: {$idol['vibe']}";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Result - <?php echo $idol['nama']; ?> ✨</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>✨</text></svg>">
    
    <!-- Open Graph for sharing -->
    <meta property="og:title" content="My K-Pop Comfort Idol is <?php echo $idol['nama']; ?>!">
    <meta property="og:description" content="Vibe: <?php echo $idol['vibe']; ?> | Take the quiz to find yours!">
    <meta property="og:type" content="website">
</head>
<body>
    <div class="container">
        <div class="result-container">
            <!-- Result Header -->
            <div class="result-header">
                <h1 class="result-title">
                    <span>✨</span>
                    <span>Your Comfort Idol is:</span>
                </h1>
            </div>
            
            <!-- Idol Card -->
            <div class="idol-card">
                <!-- Idol Image -->
                <div class="idol-image-container">
                    <img 
                        src="<?php echo $idol['foto']; ?>" 
                        alt="<?php echo $idol['nama']; ?>" 
                        class="idol-image"
                        onerror="this.src='images/idols/placeholder.jpg'; this.onerror=null;"
                    >
                    <div class="idol-image-overlay"></div>
                </div>
                
                <!-- Idol Info -->
                <div class="idol-info">
                    <!-- Name & Group -->
                    <h2 class="idol-name"><?php echo $idol['nama']; ?></h2>
                    <p class="idol-group"><?php echo $idol['grup']; ?></p>
                    
                    <!-- Badges -->
                    <div class="idol-badges">
                        <span class="badge badge-vibe">
                            <span>💫</span>
                            <span><?php echo $idol['vibe']; ?></span>
                        </span>
                        <span class="badge badge-mbti">
                            <span>🎯</span>
                            <span><?php echo $idol['mbti']; ?>-like</span>
                        </span>
                    </div>
                    
                    <!-- Description -->
                    <p class="idol-description">
                        <?php echo $idol['deskripsi']; ?>
                    </p>
                    
                    <!-- Song Recommendation -->
                    <div class="song-recommendation">
                        <p class="song-label">🎵 Recommended Song</p>
                        <p class="song-name">
                            <span class="song-icon">🎧</span>
                            <span><?php echo $idol['lagu']; ?></span>
                        </p>
                    </div>
                    
                    <!-- Reason -->
                    <div class="reason-section">
                        <p class="reason-title">
                            <span>💕</span>
                            <span>Why You're Compatible</span>
                        </p>
                        <p class="reason-text">
                            <?php echo $idol['reason']; ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="result-actions">
                <a href="index.php" class="btn btn-primary">
                    <span>🔄</span>
                    <span>Retake Quiz</span>
                </a>
                <button class="btn btn-secondary" onclick="shareResult()">
                    <span>📤</span>
                    <span>Share Result</span>
                </button>
            </div>
            
            <!-- Footer -->
            <p style="margin-top: 30px; font-size: 0.9rem; color: var(--text-light);">
                ✨ Thanks for playing! ✨
            </p>
        </div>
    </div>
    
    <script>
        // Share function
        function shareResult() {
            const shareText = "<?php echo addslashes($shareText); ?>";
            
            if (navigator.share) {
                navigator.share({
                    title: 'My K-Pop Comfort Idol Result',
                    text: shareText,
                    url: window.location.href
                }).catch(err => console.log('Error sharing:', err));
            } else {
                // Fallback: copy to clipboard
                navigator.clipboard.writeText(shareText + ' ' + window.location.href).then(() => {
                    alert('Result copied to clipboard! 📋');
                }).catch(() => {
                    alert('Share text: ' + shareText);
                });
            }
        }
        
        // Add confetti effect
        document.addEventListener('DOMContentLoaded', function() {
            const colors = ['#F8BBD9', '#B39DDB', '#90CAF9', '#A5D6A7', '#FFCC80', '#FFF8F0'];
            
            // Create confetti
            for (let i = 0; i < 50; i++) {
                setTimeout(() => {
                    const confetti = document.createElement('div');
                    confetti.innerHTML = ['✨', '💫', '⭐', '🌟', '✦'][Math.floor(Math.random() * 5)];
                    confetti.style.position = 'fixed';
                    confetti.style.left = Math.random() * 100 + '%';
                    confetti.style.top = '-50px';
                    confetti.style.color = colors[Math.floor(Math.random() * colors.length)];
                    confetti.style.fontSize = (Math.random() * 20 + 15) + 'px';
                    confetti.style.pointerEvents = 'none';
                    confetti.style.zIndex = '100';
                    confetti.style.animation = `fall ${Math.random() * 3 + 2}s linear forwards`;
                    document.body.appendChild(confetti);
                    
                    // Remove after animation
                    setTimeout(() => confetti.remove(), 5000);
                }, i * 100);
            }
        });
        
        // Add falling animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fall {
                to {
                    transform: translateY(100vh) rotate(360deg);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
        
        // Add floating stars
        document.addEventListener('DOMContentLoaded', function() {
            const colors = ['#F8BBD9', '#B39DDB', '#90CAF9', '#A5D6A7', '#FFCC80'];
            
            for (let i = 0; i < 12; i++) {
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
