CREATE DATABASE IF NOT EXISTS hangman CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hangman;

CREATE TABLE IF NOT EXISTS cois3430_assn1_words (
    id INT AUTO_INCREMENT PRIMARY KEY,
    word VARCHAR(50) NOT NULL,
    difficulty ENUM('Easy', 'Medium', 'Hard') NOT NULL
);

CREATE TABLE IF NOT EXISTS cois3430_assn1_scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    difficulty VARCHAR(10) NOT NULL,
    result VARCHAR(10) NOT NULL,
    word VARCHAR(50) NOT NULL,
    score INT NOT NULL,
    play_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO cois3430_assn1_words (word, difficulty)
SELECT * FROM (
    SELECT 'apple', 'Easy' UNION ALL
    SELECT 'bread', 'Easy' UNION ALL
    SELECT 'chair', 'Easy' UNION ALL
    SELECT 'cloud', 'Easy' UNION ALL
    SELECT 'dance', 'Easy' UNION ALL
    SELECT 'flame', 'Easy' UNION ALL
    SELECT 'grape', 'Easy' UNION ALL
    SELECT 'house', 'Easy' UNION ALL
    SELECT 'light', 'Easy' UNION ALL
    SELECT 'river', 'Easy' UNION ALL
    SELECT 'adventure', 'Medium' UNION ALL
    SELECT 'backpack', 'Medium' UNION ALL
    SELECT 'computer', 'Medium' UNION ALL
    SELECT 'dinosaur', 'Medium' UNION ALL
    SELECT 'elephant', 'Medium' UNION ALL
    SELECT 'festival', 'Medium' UNION ALL
    SELECT 'mountain', 'Medium' UNION ALL
    SELECT 'notebook', 'Medium' UNION ALL
    SELECT 'sandwich', 'Medium' UNION ALL
    SELECT 'vacation', 'Medium' UNION ALL
    SELECT 'basketball', 'Hard' UNION ALL
    SELECT 'blueprints', 'Hard' UNION ALL
    SELECT 'collection', 'Hard' UNION ALL
    SELECT 'friendship', 'Hard' UNION ALL
    SELECT 'hamburger', 'Hard' UNION ALL
    SELECT 'javascript', 'Hard' UNION ALL
    SELECT 'microscope', 'Hard' UNION ALL
    SELECT 'programmer', 'Hard' UNION ALL
    SELECT 'strawberry', 'Hard' UNION ALL
    SELECT 'watermelon', 'Hard'
) AS seed_words(word, difficulty)
WHERE NOT EXISTS (
    SELECT 1
    FROM cois3430_assn1_words existing
    WHERE existing.word = seed_words.word
      AND existing.difficulty = seed_words.difficulty
);
