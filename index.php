<?php
function escape($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function count_text($text)
{
    $words = preg_match_all("/[\\p{L}\\p{N}][\\p{L}\\p{N}\\p{M}]*(?:['’\\-][\\p{L}\\p{N}][\\p{L}\\p{N}\\p{M}]*)*/u", $text);
    $chars = preg_match_all('/./us', $text);
    $nonspace = preg_match_all('/[^\s]/u', $text);
    $sentences = count(array_filter(preg_split('/[.!?。！？]+/u', $text), function ($part) {
        return preg_match('/[\p{L}\p{N}]/u', $part);
    }));
    $paragraphs = count(array_filter(preg_split('/\n[\t ]*\n+/u', $text), function ($part) {
        return preg_match('/\S/u', $part);
    }));
    return ['words' => $words, 'characters' => $chars, 'nonspace' => $nonspace, 'sentences' => $sentences, 'paragraphs' => $paragraphs];
}
$text = '';
$error = '';
$checked = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = $_POST['text'] ?? null;
    if (!is_string($raw) || strlen($raw) > 400000 || !preg_match('//u', $raw)) {
        $error = 'Please submit valid UTF-8 text within the 100,000 character limit.';
    } else {
        $text = str_replace(["\r\n", "\r"], "\n", $raw);
        if (preg_match_all('/./us', $text) > 100000) {
            $text = '';
            $error = 'Your text exceeds the 100,000 character limit.';
        } else {
            $checked = true;
        }
    }
}
$stats = count_text($text);
function reading_time($words)
{
    $s = (int)ceil($words * 60 / 200);
    return $s < 60 ? $s . ' sec' : intdiv($s, 60) . 'm ' . ($s % 60) . 's';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="A distraction-free word counter with live text statistics and PHP verification.">
    <title>Wordline — Word Counter</title>
    <link rel="stylesheet" href="style.css?v=1">
    <script src="script.js?v=1" defer></script>
</head>

<body>
    <div class="shell">
        <header class="topbar"><a class="brand" href="index.php"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none">
                        <path d="M7 9h18M7 16h12M7 23h8" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" />
                        <path d="m22 17 3 3-5 5-4 1 1-4z" fill="currentColor" />
                    </svg></span>wordline<span class="brand-dot">.</span></a><span class="top-note"><span class="live-dot"></span> WRITING WORKSPACE</span><a class="top-link" href="#how-it-works">How it works <span aria-hidden="true">↗</span></a></header>
        <main>
            <section class="intro">
                <div>
                    <div class="eyebrow"><span class="eyebrow-line"></span> THE TEXT TOOLKIT / 01</div>
                    <h1>Make every<br class="desktop-break"> word <em>count.</em></h1>
                    <p>Write, paste or refine your text. See the numbers change as you go.</p>
                </div>
                <div class="intro-note"><span>01 — LIVE ANALYSIS</span><strong>Less noise.<br>More clarity.</strong><span>Built for everyday writing.</span></div>
            </section>
            <div class="workspace">
                <section class="editor panel" aria-labelledby="editor-heading">
                    <form method="post" id="editor-form">
                        <div class="panel-header">
                            <div><span class="section-code">01 / INPUT</span>
                                <h2 id="editor-heading">Your text</h2>
                            </div>
                            <div class="tools"><button type="button" class="tool" id="sample">Try sample</button><button type="button" class="tool" id="clear">Clear</button></div>
                        </div>
                        <label class="sr-only" for="subject">Text to analyse</label>
                        <textarea id="subject" name="text" maxlength="100000" placeholder="Start typing, or paste your text here…" spellcheck="true">
<?= escape($text) ?></textarea>
                        <div class="editor-bottom"><span id="length-note"><?= number_format($stats['characters']) ?> / 100,000 characters</span><button class="copy" type="button" id="copy">Copy text <span aria-hidden="true">⧉</span></button></div>
                        <div class="actions">
                            <div><span class="status-dot" aria-hidden="true"></span><span id="status" role="status"><?= $checked ? 'Verified by PHP' : 'Live counts in your browser' ?></span></div><button class="primary" type="submit" name="word-counter" value="1">Analyse with PHP <span aria-hidden="true">→</span></button>
                        </div>
                        <?php if ($error): ?><p class="notice error" role="alert"><?= escape($error) ?></p><?php endif; ?>
                        <?php if ($checked): ?><p class="notice" id="server-note" role="status">Server verified: <?= number_format($stats['words']) ?> words in the submitted text.</p><?php endif; ?>
                        <noscript>
                            <p class="notice">JavaScript is disabled. Select Analyse with PHP to calculate your statistics.</p>
                        </noscript>
                    </form>
                </section>
                <aside class="analysis" aria-label="Text statistics">
                    <div class="panel word-panel">
                        <div class="stat-top"><span class="section-code">02 / OVERVIEW</span><span class="live-pill"><span class="live-dot"></span> LIVE</span></div>
                        <div class="word-total" id="words"><?= number_format($stats['words']) ?></div>
                        <div class="word-label">Words <span>in your text</span></div>
                        <div class="goal-row"><label for="goal">Writing goal</label><select id="goal">
                                <option value="250">250 words</option>
                                <option value="500" selected>500 words</option>
                                <option value="1000">1,000 words</option>
                                <option value="2000">2,000 words</option>
                            </select></div><progress id="progress" value="<?= min(500, $stats['words']) ?>" max="500"></progress>
                        <div class="progress-caption"><span id="goal-note"><?= number_format($stats['words']) ?> of 500 words</span><span id="goal-percent"><?= round($stats['words'] / 5) ?>%</span></div>
                    </div>
                    <div class="panel metrics"><span class="section-code">03 / BREAKDOWN</span>
                        <div class="metric-grid">
                            <div><span>Characters</span><strong id="characters"><?= number_format($stats['characters']) ?></strong></div>
                            <div><span>Without spaces</span><strong id="nonspace"><?= number_format($stats['nonspace']) ?></strong></div>
                            <div><span>Sentences</span><strong id="sentences"><?= number_format($stats['sentences']) ?></strong></div>
                            <div><span>Paragraphs</span><strong id="paragraphs"><?= number_format($stats['paragraphs']) ?></strong></div>
                        </div>
                        <div class="reading">
                            <div><span>Estimated reading time</span><small>Based on 200 words/min</small></div><strong id="reading"><?= escape(reading_time($stats['words'])) ?></strong>
                        </div>
                    </div>
                </aside>
            </div>
            <section class="bottom-strip" id="how-it-works">
                <div><span class="section-code">04 / HOW IT WORKS</span>
                    <h2>Made for the words, not the noise.</h2>
                </div>
                <p>Live counts stay in your browser. Select <strong>Analyse with PHP</strong> to send your text to the server for verification. No application-level text storage. Sentence and reading-time statistics are estimates.</p>
            </section>
        </main>
        <footer><span>WORDLINE / A PHP PORTFOLIO PROJECT</span><span>Designed for focus <span class="brand-dot">✳</span></span></footer>
    </div>
</body>

</html>