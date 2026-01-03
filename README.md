# Hangman Neon Arcade

A neon-styled take on the classic Hangman game built with PHP, Bootstrap, Tailwind, and custom CSS. Players guess letters to reveal a randomly chosen word before running out of lives and dimming the arcade cabinet.

## Features

- Session-backed gameplay that keeps state across requests.
- Neon arcade visuals with progressive hangman stages.
- Letter grid with live feedback for correct, wrong, and repeated guesses.
- Curated word list of tricky English words for an extra challenge.

## Requirements

- PHP 8.1 or newer with the standard extensions enabled.
- Web browser with modern CSS support.

## Getting Started

1. Download or clone the project to your machine.
2. Open a terminal in the project folder.
3. Start PHP's built-in server:
   ```bash
   php -S 127.0.0.1:8080 -t .
   ```
4. Visit http://127.0.0.1:8080/ in your browser to play.

> Tip: Keep the terminal window running while you play. Press `Ctrl + C` in the terminal to stop the server when you are done.

## Gameplay

- Click a letter to submit a guess.
- Correct guesses reveal their positions in the secret word.
- Incorrect guesses remove a life and light another part of the hangman avatar.
- Lose all lives and you lose the game; guess every letter to win.
- Use **Start New Game** to reset the cabinet with a fresh word at any time.

## Project Structure

```
├── assets/
│   └── css/
│       └── main.css      # Neon arcade theme styles
├── index.php             # Front controller and UI markup
├── stages.php            # Mapping of remaining lives to stage classes
└── words.php             # Word list for random selection
```

## Customization

- Adjust colors, animations, or layout in `assets/css/main.css`.
- Add or remove candidate words in `words.php`.
- Change the number of lives by updating the `MAX_LIVES` constant in `index.php` and expanding `stages.php` if needed.

## Troubleshooting

- If the browser cannot connect, confirm the PHP server is running and that you are visiting the correct host and port (default 127.0.0.1:8080).
- On Windows, ensure `php.exe` is allowed through the firewall for private networks if you still see connection refusals.
