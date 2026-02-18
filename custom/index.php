<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom tense Charts - The Daily tense Charts</title>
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
            <a href="../daily/">Daily Chart</a>
            <a href="index.php" class="active">Custom Chart</a>
        </nav>

        <section class="chart-controls">
            <div class="input-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" placeholder="e.g. I, We, He, She" value="We">
            </div>
            <div class="input-group">
                <label for="verb">Verb</label>
                <input type="text" id="verb" placeholder="e.g. learn, write, go" value="learn">
            </div>
            <button id="generateBtn">Generate Chart</button>
        </section>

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
    </div>

    <script src="../assets/js/tense_logic.js"></script>
    <script src="../assets/js/banner.js" defer></script>
    <script>
        const subjectInput = document.getElementById('subject');
        const verbInput = document.getElementById('verb');
        const generateBtn = document.getElementById('generateBtn');

        function updateTables() {
            const subject = subjectInput.value || 'We';
            const verb = verbInput.value || 'learn';
            const charts = tenseLogic.generateChart(subject, verb);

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

        generateBtn.addEventListener('click', updateTables);
        
        // Initial render
        updateTables();

        // for the hahas
        console.log("Yes T.David.. I'm talking about you..");
        console.log("And yes.. you did approve of this");
    </script>
    <div class="sticker">Teacher<br>approved</div>
</body>
</html>
