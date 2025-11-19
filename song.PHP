<?php

// Song 
$title = "Iris";
$artist = "Goo Goo Dolls";
$mood = "emotional";
$legend = "Legend: <span class='verb'>Bold = verb</span> | <span class='noun'>Italic = noun</span> | <span class='adjective'>ALL CAPS = adjective</span>";

// Formatting Functions
function verb($v) { return "<span class='verb'><strong>$v</strong></span>"; }
function noun($n) { return "<span class='noun'><em>$n</em></span>"; }
function adjective($a) { return "<span class='adjective'>" . strtoupper($a) . "</span>"; }

// Arrays of Words
$nouns = ["moment", "life", "world", "truth", "lies", "movies", "tears"];
$verbs = ["give", "touch", "know", "feel", "breathe", "miss", "fight", "bleed"];
$adjectives = ["closest", "broken", "alive"];

// Song Sections as Arrays
$verse1 = [
    "And I'd " . verb($verbs[0]) . " up forever to " . verb($verbs[1]),
    "'Cause I " . verb($verbs[2]) . " that you " . verb($verbs[3]) . " me somehow",
    "You're the " . adjective($adjectives[0]) . " to heaven that I'll ever be",
    "And I don't wanna go home right now",
    "And all I could taste is this " . noun($nouns[0]),
    "And all I can " . verb($verbs[4]) . " is your " . noun($nouns[1]),
    "And sooner or later, it's over",
    "I just don't wanna " . verb($verbs[5]) . " you tonight"
];

$chorus = [
    "And I don't want the " . noun($nouns[2]) . " to see me",
    "'Cause I don't think that they'd understand",
    "When everything's made to be " . adjective($adjectives[1]),
    "I just want you to " . verb($verbs[2]) . " who I am"
];

$verse2 = [
    "And you can't " . verb($verbs[6]) . " the " . noun($nouns[6]) . " that ain't comin'",
    "Or the " . noun($nouns[0]) . " of " . noun($nouns[3]) . " in your " . noun($nouns[4]),
    "When everything feels like the " . noun($nouns[5]),
    "Yeah, you " . verb($verbs[7]) . " just to " . verb($verbs[2]) . " you're " . adjective($adjectives[2])
];


// Numeric Variables & Type Juggling
$chorusRepeat = "2";       // string
$chorusRepeat += 1;        // type juggling: string -> int
$verseCount = count($verse1); 
$verseCount .= " lines";   // type juggling: int -> string
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Lyric Remix – <?= $title ?></title>
    <style>
        body {
            background: url("https://images.summitmedia-digital.com/spotph/images/2021/08/11/netflix-drunk-1628675972.jpg") no-repeat center center fixed;
            background-size: cover;
            font-family: Helvetica, Arial, sans-serif;
            text-align: center;
            padding: 40px;
            line-height: 1.6;
            color: #222;
        }
        .lyrics-container {
            background: rgba(255, 255, 255, 0.56);
            padding: 40px;
            border-radius: 15px;
            max-width: 800px;
            margin: auto;
            box-shadow: 0 0 25px rgba(0,0,0,0.4);
        }
        .top-image {
            display: block;
            margin: 0 auto 25px;
            width: 300px;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
        }
        .section-title {
            margin-top: 30px;
            margin-bottom: 15px;
            font-weight: bold;
            font-size: 1.3em;
            text-decoration: underline;
        }
        .verb { color: #001a66; font-weight: bold; }
        .noun { color: #004080; font-style: italic; }
        .adjective { color: #990000; font-weight: bold; text-transform: uppercase; }
        .instrumental { font-style: italic; color: #555; }
    </style>
</head>
<body>
<div class="lyrics-container">

    <!-- Album Cover -->
    <img class="top-image" src="https://upload.wikimedia.org/wikipedia/en/thumb/e/e5/Goo_Goo_Dolls_-_Dizzy_Up_the_Girl.png/250px-Goo_Goo_Dolls_-_Dizzy_Up_the_Girl.png" alt="Cover Image">

    <!-- Song Info -->
    <h1><?= $title ?></h1>
    <h2>by <?= $artist ?></h2>
    <h3>Mood: <?= $mood ?></h3>
    <h4><?= $legend ?></h4>

    <!-- Verse 1 -->
    <p><?= $verse1[0] ?></p>
    <p><?= $verse1[1] ?></p>
    <p><?= $verse1[2] ?></p>
    <p><?= $verse1[3] ?></p>
    <p><?= $verse1[4] ?></p>
    <p><?= $verse1[5] ?></p>
    <p><?= $verse1[6] ?></p>
    <p><?= $verse1[7] ?></p>

    <!-- Chorus -->
    <h2 class="section-title">[Chorus]</h2>
    <p><?= $chorus[0] ?></p>
    <p><?= $chorus[1] ?></p>
    <p><?= $chorus[2] ?></p>
    <p><?= $chorus[3] ?></p>

    <!-- Instrumental -->
    <h2 class="section-title">[Instrumental Break]</h2>
    <p class="instrumental">(No lyrics)</p>

    <!-- Verse 2 -->
    <h2 class="section-title">[Verse 2]</h2>
    <p><?= $verse2[0] ?></p>
    <p><?= $verse2[1] ?></p>
    <p><?= $verse2[2] ?></p>
    <p><?= $verse2[3] ?></p>

    <h2 class="section-title">[Chorus – Repeated <?= $chorusRepeat ?> times]</h2>

    <p><strong>Repeat #1</strong></p>
    <p><?= $chorus[0] ?></p>
    <p><?= $chorus[1] ?></p>
    <p><?= $chorus[2] ?></p>
    <p><?= $chorus[3] ?></p>

    <p><strong>Repeat #2</strong></p>
    <p><?= $chorus[0] ?></p>
    <p><?= $chorus[1] ?></p>
    <p><?= $chorus[2] ?></p>
    <p><?= $chorus[3] ?></p>

    <p><strong>Repeat #3</strong></p>
    <p><?= $chorus[0] ?></p>
    <p><?= $chorus[1] ?></p>
    <p><?= $chorus[2] ?></p>
    <p><?= $chorus[3] ?></p>

</div>
</body>
</html>
