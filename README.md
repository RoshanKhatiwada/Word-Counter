# Wordline – Word Counter

A dark, distraction-free writing workspace with live word counts, text statistics and server-side PHP verification.

## Features

- Live word, character, sentence and paragraph counts
- Character count excluding whitespace
- Adjustable word goals and progress indicator
- Estimated reading time (200 words per minute)
- Sample text, clear and copy controls
- PHP analysis with escaped output and input limits
- Responsive layout with no external dependencies

## Technologies

HTML5, CSS3, JavaScript and PHP.

## Local setup

Open the project folder in a terminal with PHP 8 or later installed:

```bash
php -S localhost:8000
```

Visit http://localhost:8000. Select **Analyse with PHP** to verify the current text on the server. JavaScript live counts work without a page reload.

## Project files

- `index.php` – interface, input validation and server-side statistics
- `style.css` – responsive dark theme
- `script.js` – live analysis and writing controls

## Notes

Words are sequences of letters or numbers, including internal apostrophes and hyphens. Characters are Unicode code points, not visual grapheme clusters. Paragraphs are separated by blank lines; sentence counts are approximate. Reading time is an estimate. These rules may differ from Microsoft Word or language-specific word segmentation. Browser live counts do not send text to the server; PHP verification does. The application does not intentionally persist text. Server request limits and logging policies depend on the host.

## Author

[Roshan Khatiwada](https://github.com/RoshanKhatiwada)
