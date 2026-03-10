# ✨ Find Your K-Pop Comfort Idol

A soft aesthetic K-Pop personality quiz that matches users with their comfort idol based on their answers.

![Quiz Preview](preview.png)

## 🎨 Features

- **Soft Aesthetic Design** - Pastel colors (cream, mint, lavender, baby blue)
- **10 Personality Questions** - Match with 11 different idols
- **Progress Bar** - Track your quiz progress
- **Beautiful Result Card** - Show your matched idol with photo, vibe, MBTI, and song recommendation
- **Responsive Design** - Works on desktop and mobile
- **Share Results** - Share your result with friends

## 🛠️ Tech Stack

- **Frontend**: HTML, CSS, JavaScript
- **Backend**: PHP
- **Database**: MySQL

## 📁 Project Structure

```
kpop_comfort_idol/
├── css/
│   └── style.css              # Main stylesheet with pastel aesthetic
├── database/
│   └── kpop_comfort_idol.sql  # MySQL database schema
├── images/
│   └── idols/                 # Idol photos
│       ├── keeho.jpg
│       ├── theo.jpg
│       ├── jiung.jpg
│       ├── intak.jpg
│       ├── soul.jpg
│       ├── jongseob.jpg
│       ├── martin.jpg
│       ├── james.jpg
│       ├── juhoon.jpg
│       ├── seonghyeon.jpg
│       └── keonho.jpg
├── includes/
│   └── config.php             # Database configuration
├── index.php                  # Landing page
├── quiz.php                   # Quiz page with 10 questions
├── result.php                 # Result page
└── README.md                  # This file
```

## 🚀 Installation Guide (Laragon)

### Step 1: Setup Database

1. Open **Laragon** and start Apache & MySQL
2. Open **phpMyAdmin** (http://localhost/phpmyadmin)
3. Click **Import** tab
4. Choose file `database/kpop_comfort_idol.sql`
5. Click **Go** to import

### Step 2: Configure Project

1. Copy the `kpop_comfort_idol` folder to your Laragon www directory:
   ```
   C:\laragon\www\kpop_comfort_idol\
   ```

2. (Optional) Update database config in `includes/config.php` if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USERNAME', 'root');
   define('DB_PASSWORD', '');
   define('DB_NAME', 'kpop_comfort_idol');
   ```

### Step 3: Add Idol Photos

Add idol photos to `images/idols/` folder with these filenames:
- `keeho.jpg` (P1Harmony)
- `theo.jpg` (P1Harmony)
- `jiung.jpg` (P1Harmony)
- `intak.jpg` (P1Harmony)
- `soul.jpg` (P1Harmony)
- `jongseob.jpg` (P1Harmony)
- `martin.jpg` (CORTIS)
- `james.jpg` (CORTIS)
- `juhoon.jpg` (CORTIS)
- `seonghyeon.jpg` (CORTIS)
- `keonho.jpg` (CORTIS)

> 💡 **Tip**: If you don't have photos, the result page will show a placeholder.

### Step 4: Run the Project

1. Open browser and go to:
   ```
   http://localhost/kpop_comfort_idol/
   ```

2. Click **"Start Quiz"** and enjoy! ✨

## 🎯 Quiz Logic

Each answer gives points to specific idols:
- **A answers** → Chaotic/Energetic idols (Keeho, Intak, James)
- **B answers** → Calm/Thoughtful idols (Theo, Jiung, Juhoon, Seonghyeon)
- **C answers** → Warm/Supportive idols (Theo, Soul, Keonho)
- **D answers** → Unique/Creative idols (Intak, Soul, Jongseob, Martin)

The idol with the highest total score is your **Comfort Idol**!

## 📊 Database Schema

### Table: `idols`
| Column | Type | Description |
|--------|------|-------------|
| id | INT | Primary key |
| nama | VARCHAR | Idol name |
| grup | VARCHAR | Group name |
| mbti | VARCHAR | MBTI type |
| vibe | VARCHAR | Personality vibe |
| deskripsi | TEXT | Description |
| lagu_rekomendasi | VARCHAR | Recommended song |
| foto | VARCHAR | Photo path |

### Table: `quiz_results`
Stores quiz results for analytics.

## 🎨 Color Palette

| Color | Hex Code | Usage |
|-------|----------|-------|
| Cream | `#FFF8F0` | Background |
| Mint | `#E8F5E9` | Accents |
| Lavender | `#F3E5F5` | Buttons, badges |
| Baby Blue | `#E3F2FD` | Cards, highlights |
| Soft Pink | `#FCE4EC` | Vibe badges |

## 🔧 Customization

### Add More Questions
Edit `quiz.php` and add to the `$questions` array:
```php
11 => [
    'text' => 'Your new question here:',
    'options' => [
        'A' => 'Option 1',
        'B' => 'Option 2',
        'C' => 'Option 3',
        'D' => 'Option 4'
    ]
]
```

### Add More Idols
1. Add idol data to database
2. Add idol details in `result.php` `$idolDetails` array
3. Update scoring matrix

## 📱 Screenshots

### Landing Page
![Landing](screenshots/landing.png)

### Quiz Page
![Quiz](screenshots/quiz.png)

### Result Page
![Result](screenshots/result.png)

## 📝 License

This project is created for educational purposes.

## 🙏 Credits

- Fonts: [Google Fonts - Poppins](https://fonts.google.com/specimen/Poppins)
- Inspired by K-Pop soft aesthetic trends

---

✨ **Made with love for K-Pop fans!** ✨
