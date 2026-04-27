<?php

define('DATA_ROOT', dirname(__DIR__) . '/data');
define('WORDS_FILE', DATA_ROOT . '/words.json');
define('SCORES_FILE', DATA_ROOT . '/scores.json');

function ensureDataFile($path, $defaultContent)
{
    if (!is_dir(DATA_ROOT)) {
        mkdir(DATA_ROOT, 0775, true);
    }

    if (!file_exists($path)) {
        file_put_contents($path, json_encode($defaultContent, JSON_PRETTY_PRINT));
    }
}

function readJsonFile($path, $defaultContent = [])
{
    ensureDataFile($path, $defaultContent);
    $contents = file_get_contents($path);
    $decoded = json_decode($contents, true);

    return is_array($decoded) ? $decoded : $defaultContent;
}

function writeJsonFile($path, $data)
{
    ensureDataFile($path, []);
    $handle = fopen($path, 'c+');
    if ($handle === false) {
        return false;
    }

    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        return false;
    }

    ftruncate($handle, 0);
    rewind($handle);
    fwrite($handle, json_encode($data, JSON_PRETTY_PRINT));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);

    return true;
}

function getWordsByDifficulty()
{
    $defaultWords = [
        'Easy' => ['APPLE', 'BREAD', 'CHAIR', 'CLOUD', 'DANCE', 'FLAME', 'GRAPE', 'HOUSE', 'LIGHT', 'RIVER'],
        'Medium' => ['ADVENTURE', 'BACKPACK', 'COMPUTER', 'DINOSAUR', 'ELEPHANT', 'FESTIVAL', 'MOUNTAIN', 'NOTEBOOK', 'SANDWICH', 'VACATION'],
        'Hard' => ['BASKETBALL', 'BLUEPRINTS', 'COLLECTION', 'FRIENDSHIP', 'HAMBURGER', 'JAVASCRIPT', 'MICROSCOPE', 'PROGRAMMER', 'STRAWBERRY', 'WATERMELON']
    ];

    return readJsonFile(WORDS_FILE, $defaultWords);
}

function getRandomWordForDifficulty($difficulty)
{
    $wordsByDifficulty = getWordsByDifficulty();
    $words = $wordsByDifficulty[$difficulty] ?? [];

    if (empty($words)) {
        return null;
    }

    $word = $words[array_rand($words)];

    return strtoupper($word);
}

function loadScores()
{
    return readJsonFile(SCORES_FILE, []);
}

function saveScore($username, $difficulty, $result, $word, $score)
{
    $scores = loadScores();
    $scores[] = [
        'username' => $username,
        'difficulty' => $difficulty,
        'result' => $result,
        'word' => $word,
        'score' => $score,
        'play_date' => date('Y-m-d H:i:s')
    ];

    return writeJsonFile(SCORES_FILE, $scores);
}

function getScoresForDifficulty($difficulty, $username = null, $limit = 10)
{
    $scores = loadScores();
    $filtered = array_values(array_filter($scores, function ($row) use ($difficulty, $username) {
        if (($row['difficulty'] ?? '') !== $difficulty) {
            return false;
        }

        if ($username !== null && ($row['username'] ?? '') !== $username) {
            return false;
        }

        return true;
    }));

    usort($filtered, function ($left, $right) {
        return strcmp($right['play_date'] ?? '', $left['play_date'] ?? '');
    });

    return array_slice($filtered, 0, $limit);
}
