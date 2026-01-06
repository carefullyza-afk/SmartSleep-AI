<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartSleep AI - Personalized Sleep Recommendations</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>

<body>
    <div class="container">
        <div class="glass-card">
            <h1 class="title-gradient">SmartSleep AI 🌙</h1>
            <p class="subtitle">Discover your optimal sleep schedule with precision AI</p>

            <form action="process.php" method="POST" class="form-grid">
                <!-- Row 1 -->
                <div class="form-group">
                    <label for="age">How old are you?</label>
                    <input type="number" id="age" name="age" required min="10" max="100" placeholder="e.g. 25">
                </div>

                <div class="form-group">
                    <label for="activity">Primary daily activity</label>
                    <select id="activity" name="activity" required>
                        <option value="" disabled selected>Select activity...</option>
                        <option value="Student">Student (Focus & Learning)</option>
                        <option value="Worker">Worker (Corporate/Office)</option>
                        <option value="Night Shift">Night Shift Professional</option>
                        <option value="Freelancer">Freelancer/Creative</option>
                        <option value="Athlete">Athlete/Highly Active</option>
                        <option value="Parent">Parent/Home Caretaker</option>
                    </select>
                </div>

                <!-- Row 2 -->
                <div class="form-group">
                    <label for="wake_time">Ideal Wake Up Time</label>
                    <input type="time" id="wake_time" name="wake_time" required>
                </div>

                <div class="form-group">
                    <label for="sleep_duration">Average Sleep Lately (Hours)</label>
                    <input type="number" id="sleep_duration" name="sleep_duration" required min="1" max="15" step="0.5"
                        placeholder="e.g. 6.5">
                </div>

                <!-- Row 3 -->
                <div class="form-group">
                    <label for="caffeine">Caffeine Frequency</label>
                    <select id="caffeine" name="caffeine" required>
                        <option value="Low">Low (Minimal to none)</option>
                        <option value="Medium">Medium (Balanced daily)</option>
                        <option value="High">High (High dependence)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="gadget">Gadget Use Before Rest</label>
                    <select id="gadget" name="gadget" required>
                        <option value="Yes">Regularly (Social/Work)</option>
                        <option value="Sometimes">Occasionally</option>
                        <option value="No">Rarely or never</option>
                    </select>
                </div>

                <!-- Range Slider (Full Width) -->
                <div class="form-group full-width">
                    <label for="fatigue">Current Fatigue Level</label>
                    <div class="range-container">
                        <div class="fatigue-header">
                            <span style="font-size: 0.85rem; color: var(--text-tertiary);">Fresh</span>
                            <span id="fatigue_val" class="fatigue-value">3</span>
                            <span style="font-size: 0.85rem; color: var(--text-tertiary);">Exhausted</span>
                        </div>
                        <input type="range" id="fatigue" name="fatigue" min="1" max="5" value="3">
                    </div>
                </div>

                <div class="full-width" style="margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary">Generate My Plan ✨</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const range = document.getElementById('fatigue');
        const display = document.getElementById('fatigue_val');
        const form = document.querySelector('form');
        const submitBtn = document.querySelector('.btn-primary');
        
        const fatigueLabels = {
            1: "Very Fresh ⚡",
            2: "Good 🙂",
            3: "Moderate 😐",
            4: "Tired 🥱",
            5: "Exhausted 😫"
        };
        
        // Initial set
        display.textContent = fatigueLabels[range.value];

        range.addEventListener('input', (e) => {
            display.textContent = fatigueLabels[e.target.value];
        });

        // Loading State Handler
        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = "Analyzing... 🛌";
            submitBtn.style.opacity = "0.8";
            submitBtn.style.cursor = "wait";
        });
    </script>
</body>

</html>