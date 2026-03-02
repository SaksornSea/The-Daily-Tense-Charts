<?php
date_default_timezone_set('Asia/Bangkok'); // Using the user's local timezone (+07:00)

$verbs = [
    'accept', 'act', 'add', 'admire', 'admit', 'adopt', 'advise', 'agree', 'allow', 'announce', 'answer', 'apologize', 'appear', 'approve', 'argue', 'arrange', 'arrive', 'ask', 'avoid', 'awake',
    'bake', 'balance', 'ban', 'bark', 'bathe', 'battle', 'be', 'bear', 'beat', 'become', 'begin', 'behave', 'believe', 'belong', 'bend', 'bet', 'bid', 'bite', 'bleed', 'bless', 'blow', 'boast', 'boil', 'borrow', 'bounce', 'bow', 'break', 'breathe', 'bring', 'broadcast', 'brush', 'build', 'burn', 'buy',
    'calculate', 'call', 'camp', 'care', 'carry', 'catch', 'cause', 'challenge', 'change', 'charge', 'chase', 'cheat', 'check', 'cheer', 'chew', 'choose', 'chop', 'claim', 'clap', 'clean', 'clear', 'climb', 'close', 'collect', 'color', 'come', 'comfort', 'command', 'communicate', 'compare', 'compete', 'complain', 'complete', 'concentrate', 'concern', 'conclude', 'confess', 'confirm', 'connect', 'consider', 'consist', 'contain', 'continue', 'cook', 'copy', 'correct', 'cost', 'cough', 'count', 'cover', 'crack', 'crash', 'crawl', 'criticize', 'cross', 'cry', 'cure', 'curl', 'cut',
    'damage', 'dance', 'dare', 'deal', 'debate', 'decide', 'declare', 'decorate', 'delay', 'deliver', 'demand', 'deny', 'depend', 'describe', 'deserve', 'desire', 'destroy', 'develop', 'die', 'dig', 'direct', 'discover', 'dislike', 'divide', 'divorce', 'do', 'doubt', 'drag', 'drain', 'draw', 'dream', 'dress', 'drink', 'drive', 'drop', 'dry', 'dump',
    'earn', 'eat', 'echo', 'edit', 'educate', 'employ', 'empty', 'encourage', 'end', 'enjoy', 'enter', 'entertain', 'escape', 'examine', 'excite', 'exclaim', 'excuse', 'exercise', 'exist', 'expand', 'expect', 'explain', 'explode', 'explore', 'extend',
    'face', 'fade', 'fail', 'fall', 'fasten', 'fear', 'feed', 'feel', 'fight', 'file', 'fill', 'find', 'finish', 'fire', 'fish', 'fit', 'fix', 'float', 'flow', 'fly', 'fold', 'follow', 'force', 'forget', 'forgive', 'form', 'freeze', 'fry',
    'gather', 'gaze', 'get', 'give', 'glide', 'glue', 'go', 'grab', 'greet', 'grow', 'guard', 'guess', 'guide',
    'hang', 'happen', 'harm', 'hate', 'have', 'heal', 'hear', 'heat', 'help', 'hide', 'hit', 'hold', 'hope', 'hug', 'hum', 'hunt', 'hurry', 'hurt',
    'identify', 'ignore', 'imagine', 'impress', 'improve', 'include', 'increase', 'inform', 'inject', 'injure', 'inquire', 'insist', 'inspect', 'inspire', 'instruct', 'intend', 'interest', 'interrupt', 'introduce', 'invent', 'invest', 'invite', 'iron',
    'jog', 'join', 'joke', 'judge', 'jump',
    'keep', 'kick', 'kill', 'kiss', 'kneel', 'knit', 'knock', 'know',
    'label', 'land', 'last', 'laugh', 'lay', 'lead', 'lean', 'learn', 'leave', 'lend', 'let', 'lick', 'lie', 'lift', 'light', 'like', 'listen', 'live', 'load', 'loan', 'lock', 'long', 'look', 'lose', 'love',
    'mail', 'maintain', 'make', 'manage', 'march', 'mark', 'marry', 'matter', 'mean', 'measure', 'meet', 'melt', 'memorize', 'mend', 'mention', 'merge', 'miss', 'mix', 'move', 'murder',
    'nail', 'name', 'nap', 'need', 'nod', 'note', 'notice', 'number',
    'obey', 'object', 'observe', 'obtain', 'occur', 'offer', 'open', 'operate', 'order', 'owe', 'own',
    'pack', 'paint', 'park', 'part', 'pass', 'paste', 'pat', 'pause', 'pay', 'peel', 'perform', 'permit', 'phone', 'pick', 'pinch', 'place', 'plan', 'plant', 'play', 'plead', 'please', 'point', 'polish', 'ponder', 'post', 'pour', 'practice', 'pray', 'preach', 'predict', 'prefer', 'prepare', 'present', 'preserve', 'press', 'pretend', 'prevent', 'print', 'proceed', 'produce', 'promise', 'propose', 'protect', 'protest', 'provide', 'pull', 'pump', 'punch', 'punish', 'push', 'put',
    'question', 'quit', 'quote',
    'race', 'rain', 'raise', 'rate', 'reach', 'read', 'realize', 'recall', 'receive', 'recognize', 'recommend', 'record', 'reduce', 'reflect', 'refuse', 'regret', 'reject', 'rejoice', 'relate', 'relax', 'release', 'rely', 'remain', 'remember', 'remind', 'remove', 'repair', 'repeat', 'replace', 'reply', 'report', 'request', 'rescue', 'retire', 'turn', 'reveal', 'reverse', 'ride', 'ring', 'rise', 'risk', 'roar', 'rob', 'rock', 'roll', 'row', 'rub', 'ruin', 'rule', 'run', 'rush',
    'save', 'say', 'scare', 'scold', 'scoop', 'scratch', 'scream', 'search', 'see', 'sell', 'send', 'separate', 'serve', 'set', 'settle', 'sew', 'shake', 'share', 'shave', 'shine', 'shock', 'shoot', 'shop', 'shout', 'show', 'shut', 'sigh', 'sign', 'sing', 'sip', 'sit', 'skate', 'ski', 'skip', 'slap', 'sleep', 'slice', 'slide', 'slip', 'slow', 'smash', 'smell', 'smile', 'smoke', 'snap', 'sneer', 'sneeze', 'snow', 'soak', 'solve', 'soothe', 'sound', 'speak', 'spell', 'spend', 'spill', 'spin', 'spoil', 'spot', 'spray', 'spread', 'spring', 'stand', 'stare', 'start', 'state', 'stay', 'steal', 'steer', 'step', 'stir', 'stop', 'store', 'storm', 'stretch', 'strike', 'strip', 'study', 'succeed', 'suffer', 'suggest', 'suit', 'supply', 'support', 'suppose', 'surprise', 'surround', 'suspect', 'swear', 'sweep', 'swim', 'swing', 'switch',
    'take', 'talk', 'tame', 'tap', 'taste', 'teach', 'tear', 'tease', 'tell', 'tempt', 'terrify', 'test', 'thank', 'thaw', 'think', 'threaten', 'throw', 'thunder', 'tie', 'time', 'tip', 'tire', 'touch', 'tour', 'trade', 'train', 'translate', 'transport', 'trap', 'travel', 'treat', 'tremble', 'trick', 'trip', 'trust', 'try', 'tug', 'tumble', 'turn', 'twist', 'type',
    'understand', 'undress', 'unite', 'unlock', 'unpack', 'untie', 'use', 'utter',
    'visit', 'vote',
    'wait', 'wake', 'walk', 'wander', 'want', 'warm', 'warn', 'wash', 'waste', 'watch', 'water', 'wave', 'wear', 'weave', 'wed', 'weigh', 'welcome', 'whisper', 'whistle', 'win', 'wink', 'wipe', 'wish', 'wonder', 'work', 'worry', 'wrap', 'wreck', 'wrestle', 'write',
    'yawn', 'yell', 'yield',
    'zip', 'zoom'
];
$subjects = ['I', 'We', 'They', 'He', 'She', 'You', 'The student', 'The teacher', 'T.David', 'The AI'];

// Seed random with today's date (YYYYMMDD)
$dateSeed = date('Ymd');
srand(intval($dateSeed));

$dailyVerb = $verbs[rand(0, count($verbs) - 1)];
$dailySubject = $subjects[rand(0, count($subjects) - 1)];


$refreshTarget = strtotime('2026-02-18 00:00:00');
$now = time();
$secondsLeft = $refreshTarget - $now;

// Fallback logic for future days
if ($secondsLeft < 0) {
    $secondsLeft = strtotime('tomorrow 00:00:00') - $now;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily tense Chart - The Daily tense Charts</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body onload="renderBanner()">
    <div class="container">
        <header>
            <div class="logo">The Daily tense Charts</div>
            <p class="subtitle">I hate my english teacher.. So I decided to make this website to remember his unique tense charts (and teaching style).</p>
            <p class="subtitle"><a id="github" href="https://github.com/SaksornSea/The-Daily-Tense-Charts/">Now open source!</a></p>
        </header>

        <nav>
            <a href="index.php" class="active">Daily Chart</a>
            <a href="../custom/">Custom Chart</a>
        </nav>

        <div style="text-align: center; margin-bottom: 2rem;">
            <p style="color: var(--text-muted);">Today's selection for <span style="color: var(--primary-color); font-weight: bold;"><?php echo date('F j, Y'); ?></span>:</p>
            <h1 style="font-size: 2.5rem; margin-top: 0.5rem;">
                <span style="color: var(--text-muted);"><?php echo $dailySubject; ?></span> 
                <span><?php echo $dailyVerb; ?></span>
            </h1>
        </div>

        <div class="charts-grid">
            <div class="chart-card">
                <h2>Active Voice</h2>
                <table id="activeTable">
                    <thead>
                        <tr>
                            <th>tense</th>
                            <th>Past</th>
                            <th>Present (Perfect)</th>
                            <th>Future</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Populated by JS -->
                    </tbody>
                </table>
            </div>

            <div class="chart-card">
                <h2>Passive Voice</h2>
                <table id="passiveTable">
                    <thead>
                        <tr>
                            <th>tense</th>
                            <th>Past</th>
                            <th>Present (Perfect)</th>
                            <th>Future</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Populated by JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <div class="countdown-container">
            <p style="margin-bottom: 0.5rem; color: var(--text-muted);">New tense Chart in:</p>
            <div class="countdown-timer" id="timer">--:--:--</div>
        </div>
    </div>

    <script src="../assets/js/tense_logic.js"></script>
    <script src="../assets/js/banner.js" defer></script>
    <script>
        const dailySubject = <?php echo json_encode($dailySubject); ?>;
        const dailyVerb = <?php echo json_encode($dailyVerb); ?>;
        let secondsLeft = <?php echo $secondsLeft; ?>;

        function updateTables() {
            const charts = tenseLogic.generateChart(dailySubject, dailyVerb);
            renderTable('activeTable', charts.active);
            renderTable('passiveTable', charts.passive);
        }

        function renderTable(tableId, data) {
            const tbody = document.querySelector(`#${tableId} tbody`);
            const rows = ['simple', 'perfect', 'continuous', 'perfect_continuous'];
            const rowLabels = {
                'simple': 'Simple',
                'perfect': 'Perfect',
                'continuous': 'Continuous (CP)',
                'perfect_continuous': 'Perfect Continuous (PC)'
            };

            tbody.innerHTML = '';
            rows.forEach(row => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>${rowLabels[row]}</strong></td>
                    <td>${data.past[row]}</td>
                    <td>${data.present[row]}</td>
                    <td>${data.future[row]}</td>
                `;
                tbody.appendChild(tr);
            });
        }

        function startCountdown() {
            const timerDisplay = document.getElementById('timer');
            
            function updateDisplay() {
                if (secondsLeft <= 0) {
                    location.reload();
                    return;
                }
                
                const hours = Math.floor(secondsLeft / 3600);
                const minutes = Math.floor((secondsLeft % 3600) / 60);
                const seconds = secondsLeft % 60;
                
                timerDisplay.textContent = 
                    `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                
                secondsLeft--;
            }
            
            updateDisplay();
            setInterval(updateDisplay, 1000);
        }

        // Initial render
        updateTables();
        startCountdown();

        // for the hahas
        console.log("Yes T.David.. I'm talking about you..");
        console.log("And yes.. you did approve of this");
    </script>
    <div class="sticker">Teacher<br>approved</div>
</body>
</html>
