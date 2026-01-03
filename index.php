<?php
session_start();

const MAX_LIVES = 6;

$words = require __DIR__ . '/words.php';
$stages = require __DIR__ . '/stages.php';

if (!isset($_SESSION['hangman']) || isset($_POST['action']) && $_POST['action'] === 'reset') {
    startNewGame($words);
}

$game = &$_SESSION['hangman'];
$feedback = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'guess') {
    $letter = strtoupper(trim($_POST['letter'] ?? ''));

    if ($game['status'] !== 'playing') {
        $feedback = 'Press "Start New Game" to play again!';
    } elseif ($letter === '' || strlen($letter) !== 1 || !ctype_alpha($letter)) {
        $feedback = 'Enter a single letter to keep the arcade lights on!';
    } elseif (in_array($letter, $game['guessed'], true)) {
        $feedback = sprintf('You already locked in %s. Try another neon key!', $letter);
    } else {
        $game['guessed'][] = $letter;

        if (strpos($game['word'], $letter) === false) {
            $game['lives']--;
            $feedback = sprintf('Wrong switch! %s drains one life.', $letter);

            if ($game['lives'] <= 0) {
                $game['status'] = 'lost';
                $game['lives'] = 0;
                $feedback = 'Game over! The arcade goes dark.';
            }
        } else {
            $feedback = sprintf('Nice shot! %s glows on the board.', $letter);

            if (wordSolved($game['word'], $game['guessed'])) {
                $game['status'] = 'won';
                $feedback = 'You cracked the code! Jackpot!';
            }
        }
    }

    $game['message'] = $feedback;
}

$maskedLetters = buildMaskedWord($game['word'], $game['guessed']);
$guessedLetters = implode(' ', $game['guessed']);
$stageClass = $stages[$game['lives']] ?? 'stage-0';
$feedback = $feedback ?? ($game['message'] ?? null);
$livesBar = str_repeat('&#x2665;', $game['lives']);
$correctLetters = [];
$wrongLetters = [];

foreach ($game['guessed'] as $letter) {
    if (strpos($game['word'], $letter) !== false) {
        $correctLetters[] = $letter;
    } else {
        $wrongLetters[] = $letter;
    }
}

function startNewGame(array $words): void
{
    $_SESSION['hangman'] = [
        'word' => $words[array_rand($words)],
        'guessed' => [],
        'lives' => MAX_LIVES,
        'status' => 'playing',
        'message' => 'Step up challenger! The cabinet is live.'
    ];
}

function wordSolved(string $word, array $guessed): bool
{
    $letters = array_unique(str_split($word));
    return count(array_diff($letters, $guessed)) === 0;
}

function buildMaskedWord(string $word, array $guessed): array
{
    $display = [];
    foreach (str_split($word) as $letter) {
        $display[] = in_array($letter, $guessed, true) ? $letter : '';
    }

    return $display;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hangman Arcade</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        arcade: ['\"Press Start 2P\"', 'cursive']
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="assets/css/main.css">
</head>

<body class="font-arcade">
    <main class="arcade-shell">
        <header class="text-center mb-4">
            <h1 class="arcade-title text-3xl md:text-4xl">Hangman Neon Arcade</h1>
            <p class="mt-3 text-sm text-white/80">Guess the secret word before the neon avatar fades out.</p>
        </header>

        <section class="arcade-panel mb-4">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 text-center hangman-stage">
                    <div class="hangman-display <?= $stageClass; ?>">
                        <div class="cabinet-top"></div>
                        <div class="cabinet-glow"></div>
                        <div class="gallows">
                            <span class="gallows-post"></span>
                            <span class="gallows-beam"></span>
                            <span class="gallows-rope"></span>
                        </div>
                        <div class="avatar">
                            <span class="avatar-head"></span>
                            <span class="avatar-body"></span>
                            <span class="avatar-arm left"></span>
                            <span class="avatar-arm right"></span>
                            <span class="avatar-leg left"></span>
                            <span class="avatar-leg right"></span>
                        </div>
                        <div class="cabinet-base"></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex flex-column align-items-center align-items-md-start">
                        <div class="status-pill mb-3">
                            Lives: <span class="hearts"><?= $livesBar ?: '&#x25A0;'; ?></span>
                        </div>
                        <div class="status-pill mb-3">
                            Status: <?= ucfirst($game['status']); ?>
                        </div>
                        <div class="word-display">
                            <?php foreach ($maskedLetters as $cell): ?>
                                <span class="letter-box <?= $cell !== '' ? 'revealed' : ''; ?>">
                                    <?= $cell !== '' ? htmlspecialchars($cell, ENT_QUOTES, 'UTF-8') : '&nbsp;'; ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <?php if ($feedback): ?>
            <div class="alert <?= $game['status'] === 'lost' ? 'alert-arcade-danger' : 'alert-arcade'; ?> mb-4" role="alert">
                <?= htmlspecialchars($feedback, ENT_QUOTES, 'UTF-8'); ?>
                <?php if ($game['status'] === 'lost'): ?>
                    <span class="d-block mt-2">The word was: <strong><?= htmlspecialchars($game['word'], ENT_QUOTES, 'UTF-8'); ?></strong></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <section class="arcade-panel mb-4">
            <h2 class="text-lg mb-3">Neon Letter Board</h2>
            <form method="post" class="letter-grid">
                <input type="hidden" name="action" value="guess">
                <?php foreach (range('A', 'Z') as $letter): ?>
                    <?php
                    $isGuessed = in_array($letter, $game['guessed'], true);
                    $isCorrect = in_array($letter, $correctLetters, true);
                    $isWrong = in_array($letter, $wrongLetters, true);
                    $buttonClasses = 'btn-letter';

                    if ($isCorrect) {
                        $buttonClasses .= ' btn-letter-correct';
                    } elseif ($isWrong) {
                        $buttonClasses .= ' btn-letter-wrong';
                    }

                    if ($isGuessed) {
                        $buttonClasses .= ' btn-letter-locked';
                    }
                    ?>
                    <button type="submit" name="letter" value="<?= $letter; ?>" class="<?= $buttonClasses; ?>" <?php if ($isGuessed || $game['status'] !== 'playing') echo 'disabled'; ?>>
                        <?= $letter; ?>
                    </button>
                <?php endforeach; ?>
            </form>
        </section>

        <section class="arcade-panel mb-4">
            <h2 class="text-lg mb-3">Neon Letters Used</h2>
            <div class="guessed-letters">
                <?= $guessedLetters ?: '---'; ?>
            </div>
        </section>

        <form method="post" class="text-center">
            <input type="hidden" name="action" value="reset">
            <button type="submit" class="btn btn-arcade btn-lg">Start New Game</button>
        </form>

        <footer class="mt-4">
            <span>Built with PHP, Bootstrap, and Tailwind for an arcade-classic experience.</span>
        </footer>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>