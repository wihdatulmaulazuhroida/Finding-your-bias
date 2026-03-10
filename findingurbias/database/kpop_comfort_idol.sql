-- =====================================================
-- K-POP COMFORT IDOL QUIZ - DATABASE SCHEMA
-- Database Name: kpop_comfort_idol
-- =====================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS kpop_comfort_idol CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE kpop_comfort_idol;

-- =====================================================
-- TABLE: idols
-- =====================================================
CREATE TABLE IF NOT EXISTS idols (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    grup VARCHAR(100) NOT NULL,
    mbti VARCHAR(10) NOT NULL,
    vibe VARCHAR(100) NOT NULL,
    deskripsi TEXT NOT NULL,
    lagu_rekomendasi VARCHAR(200) NOT NULL,
    foto VARCHAR(200) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INSERT DATA: P1Harmony Members
-- =====================================================
INSERT INTO idols (nama, grup, mbti, vibe, deskripsi, lagu_rekomendasi, foto) VALUES
('Keeho', 'P1Harmony', 'ENFP', 'Chaotic Comforter', 
 'Lucu, ekspresif, suka membuat orang lain tertawa dan memberikan energi positif. Keeho adalah tipe orang yang selalu bisa membuat suasana menjadi lebih ceria dengan humor dan kehangatannya.', 
 'Love Me For Me', 
 'images/idols/keeho.jpg'),

('Theo', 'P1Harmony', 'ISFP', 'Gentle Artist', 
 'Tenang, sensitif terhadap perasaan orang lain, dan punya aura hangat. Theo adalah tipe orang yang mendengarkan dengan penuh perhatian dan selalu ada untuk orang yang membutuhkan.', 
 'Butterfly', 
 'images/idols/theo.jpg'),

('Jiung', 'P1Harmony', 'INTJ', 'Quiet Intellectual', 
 'Kalem, observatif, dan sering terlihat seperti sedang memikirkan sesuatu yang dalam. Jiung adalah tipe orang yang analitis dan selalu punya perspektif unik tentang berbagai hal.', 
 'Different Song For Me', 
 'images/idols/jiung.jpg'),

('Intak', 'P1Harmony', 'ENTP', 'Energetic Chaos', 
 'Penuh energi, spontan, suka mencoba hal baru dan membuat suasana jadi hidup. Intak adalah tipe orang yang tidak pernah membuatmu bosan dengan ide-ide kreatifnya.', 
 'Jump', 
 'images/idols/intak.jpg'),

('Soul', 'P1Harmony', 'INFP', 'Whimsical Dreamer', 
 'Unik, kreatif, dan sering terlihat berada di dunia imajinasinya sendiri. Soul adalah tipe orang yang melihat dunia dengan cara yang berbeda dan menginspirasi orang lain untuk berimajinasi.', 
 'Do It Like This', 
 'images/idols/soul.jpg'),

('Jongseob', 'P1Harmony', 'INTP', 'Cool Thinker', 
 'Cerdas, observatif, dan punya aura tenang tapi karismatik. Jongseob adalah tipe orang yang selalu punya solusi logis untuk setiap masalah.', 
 'Scared', 
 'images/idols/jongseob.jpg');

-- =====================================================
-- INSERT DATA: CORTIS Members
-- =====================================================
INSERT INTO idols (nama, grup, mbti, vibe, deskripsi, lagu_rekomendasi, foto) VALUES
('Martin', 'CORTIS', 'ENTJ', 'Visionary Leader', 
 'Percaya diri, kreatif, suka memimpin. Tipe orang yang punya ide besar dan sering jadi otak di balik rencana tim. Cocok untuk mood yang ambisius, fokus, dan visionary.', 
 'Vision', 
 'images/idols/martin.jpg'),

('James', 'CORTIS', 'ENFP', 'Energetic Performer', 
 'Aktif, playful, ekspresif. Orang yang bikin suasana hidup. Kalau dia ada, ruangan langsung rame. Cocok untuk mood yang fun, chaotic, dan energetic.', 
 'Energy', 
 'images/idols/james.jpg'),

('Juhoon', 'CORTIS', 'ISTJ', 'Chill Realist', 
 'Santai, realistis, stabil. Tipe orang yang ga gampang panik dan selalu berpikir rasional. Cocok untuk mood yang calm dan grounded.', 
 'Steady', 
 'images/idols/juhoon.jpg'),

('Seonghyeon', 'CORTIS', 'INFJ', 'Quiet Observer', 
 'Pendiam, reflektif, observatif. Lebih banyak mikir daripada ngomong. Tapi sekali ngomong biasanya dalem. Cocok untuk mood yang thoughtful dan introverted.', 
 'Reflection', 
 'images/idols/seonghyeon.jpg'),

('Keonho', 'CORTIS', 'ISFJ', 'Soft Supporter', 
 'Hangat, empati tinggi, supportive. Orang yang sering jadi tempat curhat. Vibenya comforting. Cocok untuk mood yang warm dan caring.', 
 'Comfort', 
 'images/idols/keonho.jpg');

-- =====================================================
-- TABLE: quiz_results (untuk menyimpan hasil kuis)
-- =====================================================
CREATE TABLE IF NOT EXISTS quiz_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_session VARCHAR(100) NOT NULL,
    idol_id INT NOT NULL,
    score INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idol_id) REFERENCES idols(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLE: questions (untuk menyimpan pertanyaan kuis)
-- =====================================================
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_text TEXT NOT NULL,
    question_order INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INSERT DATA: Questions
-- =====================================================
INSERT INTO questions (question_text, question_order) VALUES
('Saat kamu sedang sangat lelah, kamu biasanya:', 1),
('Teman-temanmu biasanya menggambarkan kamu sebagai:', 2),
('Jika ada teman yang sedang sedih, kamu akan:', 3),
('Suasana yang paling kamu suka:', 4),
('Saat menghadapi masalah, kamu cenderung:', 5),
('Hal yang paling penting dalam pertemanan:', 6),
('Jika kamu menjadi idol, kamu ingin dikenal sebagai:', 7),
('Saat punya waktu luang kamu lebih suka:', 8),
('Orang biasanya datang kepadamu untuk:', 9),
('Vibe yang paling menggambarkan kamu:', 10);

-- =====================================================
-- TABLE: answer_options (pilihan jawaban dan poinnya)
-- =====================================================
CREATE TABLE IF NOT EXISTS answer_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    option_text VARCHAR(255) NOT NULL,
    option_label CHAR(1) NOT NULL,
    -- Poin untuk setiap idol (idol_id: 1-6 P1Harmony, 7-11 CORTIS)
    poin_keeho INT DEFAULT 0,
    poin_theo INT DEFAULT 0,
    poin_jiung INT DEFAULT 0,
    poin_intak INT DEFAULT 0,
    poin_soul INT DEFAULT 0,
    poin_jongseob INT DEFAULT 0,
    poin_martin INT DEFAULT 0,
    poin_james INT DEFAULT 0,
    poin_juhoon INT DEFAULT 0,
    poin_seonghyeon INT DEFAULT 0,
    poin_keonho INT DEFAULT 0,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- QUESTION 1: Saat kamu sedang sangat lelah, kamu biasanya:
-- =====================================================
INSERT INTO answer_options (question_id, option_text, option_label, poin_keeho, poin_theo, poin_jiung, poin_intak, poin_soul, poin_jongseob, poin_martin, poin_james, poin_juhoon, poin_seonghyeon, poin_keonho) VALUES
(1, 'Menonton sesuatu yang lucu', 'A', 3, 0, 0, 2, 1, 0, 0, 3, 0, 0, 1),
(1, 'Mendengarkan musik sendirian', 'B', 0, 3, 2, 0, 3, 1, 0, 0, 2, 3, 1),
(1, 'Mengobrol dengan teman dekat', 'C', 2, 1, 0, 1, 0, 0, 1, 2, 1, 0, 3),
(1, 'Mengalihkan diri dengan kegiatan baru', 'D', 1, 0, 1, 3, 2, 2, 3, 2, 1, 1, 0);

-- =====================================================
-- QUESTION 2: Teman-temanmu biasanya menggambarkan kamu sebagai:
-- =====================================================
INSERT INTO answer_options (question_id, option_text, option_label, poin_keeho, poin_theo, poin_jiung, poin_intak, poin_soul, poin_jongseob, poin_martin, poin_james, poin_juhoon, poin_seonghyeon, poin_keonho) VALUES
(2, 'Lucu dan ekspresif', 'A', 3, 0, 0, 2, 0, 0, 0, 3, 0, 0, 0),
(2, 'Tenang dan pengamat', 'B', 0, 2, 3, 0, 1, 2, 1, 0, 2, 3, 1),
(2, 'Hangat dan suportif', 'C', 1, 3, 0, 0, 2, 0, 0, 1, 1, 0, 3),
(2, 'Unik dan agak random', 'D', 2, 0, 1, 3, 3, 1, 2, 2, 0, 1, 0);

-- =====================================================
-- QUESTION 3: Jika ada teman yang sedang sedih, kamu akan:
-- =====================================================
INSERT INTO answer_options (question_id, option_text, option_label, poin_keeho, poin_theo, poin_jiung, poin_intak, poin_soul, poin_jongseob, poin_martin, poin_james, poin_juhoon, poin_seonghyeon, poin_keonho) VALUES
(3, 'Menghiburnya dengan bercanda', 'A', 3, 0, 0, 2, 0, 0, 0, 3, 0, 0, 1),
(3, 'Mendengarkan ceritanya dengan serius', 'B', 0, 3, 1, 0, 2, 0, 0, 0, 2, 2, 2),
(3, 'Memberikan saran yang logis', 'C', 0, 0, 3, 0, 0, 3, 3, 0, 3, 1, 0),
(3, 'Mengajaknya melakukan sesuatu yang menyenangkan', 'D', 2, 1, 0, 3, 2, 1, 1, 3, 0, 0, 2);

-- =====================================================
-- QUESTION 4: Suasana yang paling kamu suka:
-- =====================================================
INSERT INTO answer_options (question_id, option_text, option_label, poin_keeho, poin_theo, poin_jiung, poin_intak, poin_soul, poin_jongseob, poin_martin, poin_james, poin_juhoon, poin_seonghyeon, poin_keonho) VALUES
(4, 'Ramai dan seru', 'A', 3, 0, 0, 3, 0, 0, 1, 3, 0, 0, 1),
(4, 'Tenang dan damai', 'B', 0, 3, 2, 0, 2, 1, 0, 0, 3, 3, 2),
(4, 'Kreatif dan penuh ide', 'C', 1, 1, 2, 2, 3, 2, 3, 2, 0, 1, 0),
(4, 'Dalam dan penuh makna', 'D', 0, 2, 3, 0, 2, 3, 1, 0, 1, 3, 1);

-- =====================================================
-- QUESTION 5: Saat menghadapi masalah, kamu cenderung:
-- =====================================================
INSERT INTO answer_options (question_id, option_text, option_label, poin_keeho, poin_theo, poin_jiung, poin_intak, poin_soul, poin_jongseob, poin_martin, poin_james, poin_juhoon, poin_seonghyeon, poin_keonho) VALUES
(5, 'Bertindak spontan', 'A', 2, 0, 0, 3, 1, 0, 1, 3, 0, 0, 0),
(5, 'Menganalisis situasi dulu', 'B', 0, 1, 3, 0, 1, 3, 3, 0, 2, 2, 0),
(5, 'Mengikuti perasaan', 'C', 2, 3, 0, 1, 3, 0, 0, 2, 1, 1, 3),
(5, 'Mencari solusi paling efektif', 'D', 0, 0, 2, 1, 0, 2, 3, 1, 3, 1, 1);

-- =====================================================
-- QUESTION 6: Hal yang paling penting dalam pertemanan:
-- =====================================================
INSERT INTO answer_options (question_id, option_text, option_label, poin_keeho, poin_theo, poin_jiung, poin_intak, poin_soul, poin_jongseob, poin_martin, poin_james, poin_juhoon, poin_seonghyeon, poin_keonho) VALUES
(6, 'Keseruan bersama', 'A', 3, 0, 0, 3, 1, 0, 1, 3, 0, 0, 0),
(6, 'Kepercayaan', 'B', 1, 2, 2, 0, 2, 2, 2, 1, 2, 2, 2),
(6, 'Dukungan emosional', 'C', 2, 3, 0, 0, 2, 0, 0, 2, 1, 1, 3),
(6, 'Kejujuran', 'D', 0, 1, 3, 1, 1, 3, 3, 0, 3, 2, 1);

-- =====================================================
-- QUESTION 7: Jika kamu menjadi idol, kamu ingin dikenal sebagai:
-- =====================================================
INSERT INTO answer_options (question_id, option_text, option_label, poin_keeho, poin_theo, poin_jiung, poin_intak, poin_soul, poin_jongseob, poin_martin, poin_james, poin_juhoon, poin_seonghyeon, poin_keonho) VALUES
(7, 'Entertainer yang lucu', 'A', 3, 0, 0, 2, 0, 0, 0, 3, 0, 0, 0),
(7, 'Artist yang emosional', 'B', 0, 3, 1, 0, 3, 0, 0, 1, 0, 2, 1),
(7, 'Leader yang karismatik', 'C', 1, 0, 2, 1, 0, 1, 3, 1, 2, 0, 0),
(7, 'Idol yang unik', 'D', 1, 1, 1, 3, 3, 2, 1, 2, 0, 1, 0);

-- =====================================================
-- QUESTION 8: Saat punya waktu luang kamu lebih suka:
-- =====================================================
INSERT INTO answer_options (question_id, option_text, option_label, poin_keeho, poin_theo, poin_jiung, poin_intak, poin_soul, poin_jongseob, poin_martin, poin_james, poin_juhoon, poin_seonghyeon, poin_keonho) VALUES
(8, 'Nongkrong dengan teman', 'A', 3, 1, 0, 2, 0, 0, 1, 3, 0, 0, 1),
(8, 'Menulis atau menggambar', 'B', 0, 3, 1, 0, 3, 1, 1, 0, 1, 2, 0),
(8, 'Mendengarkan musik', 'C', 1, 2, 2, 1, 2, 2, 0, 1, 3, 3, 2),
(8, 'Belajar sesuatu yang baru', 'D', 0, 0, 3, 2, 1, 3, 3, 1, 2, 1, 0);

-- =====================================================
-- QUESTION 9: Orang biasanya datang kepadamu untuk:
-- =====================================================
INSERT INTO answer_options (question_id, option_text, option_label, poin_keeho, poin_theo, poin_jiung, poin_intak, poin_soul, poin_jongseob, poin_martin, poin_james, poin_juhoon, poin_seonghyeon, poin_keonho) VALUES
(9, 'Hiburan', 'A', 3, 0, 0, 3, 0, 0, 0, 3, 0, 0, 0),
(9, 'Nasihat', 'B', 0, 1, 3, 0, 1, 3, 3, 0, 2, 2, 1),
(9, 'Dukungan emosional', 'C', 2, 3, 0, 0, 2, 0, 0, 2, 1, 1, 3),
(9, 'Ide atau solusi', 'D', 1, 0, 2, 2, 2, 2, 3, 1, 1, 1, 0);

-- =====================================================
-- QUESTION 10: Vibe yang paling menggambarkan kamu:
-- =====================================================
INSERT INTO answer_options (question_id, option_text, option_label, poin_keeho, poin_theo, poin_jiung, poin_intak, poin_soul, poin_jongseob, poin_martin, poin_james, poin_juhoon, poin_seonghyeon, poin_keonho) VALUES
(10, 'Chaos tapi fun', 'A', 3, 0, 0, 3, 1, 0, 0, 3, 0, 0, 0),
(10, 'Calm dan thoughtful', 'B', 0, 2, 3, 0, 1, 3, 1, 0, 3, 3, 1),
(10, 'Warm dan caring', 'C', 1, 3, 0, 0, 2, 0, 0, 1, 1, 0, 3),
(10, 'Mysterious dan deep', 'D', 0, 1, 2, 1, 3, 2, 2, 1, 0, 2, 0);
