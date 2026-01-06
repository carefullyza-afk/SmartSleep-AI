<?php
session_start();

if (!isset($_SESSION['results'])) {
    header("Location: index.php");
    exit();
}

$results = $_SESSION['results'];
$userData = $results['user_data'];
$classification = $results['classification'];

$aiAnalysis = $results['ai_analysis'];


$bedtime = $aiAnalysis['recommended_bedtime'] ?? "22:00";
$waketime = $aiAnalysis['recommended_wake_time'] ?? "06:00";
$duration = $aiAnalysis['sleep_duration_ideal'] ?? "8 hours";
$adviceList = $aiAnalysis['advice'] ?? ["Maintain a consistent schedule."];
$analysisText = $aiAnalysis['analysis'] ?? "Based on your data, we have classified you as a $classification.";

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleep Analysis Result - SmartSleep AI</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>

<body>
    <div class="container">
        <div class="glass-card">
            <div class="result-header">
                <h1 class="title-gradient">Analysis Results</h1>
                <p class="subtitle">Your personalized sleep optimization plan</p>
            </div>

            <!-- Hero Section: Bedtime (The most important info) -->
            <div class="result-hero">
                <span class="bedtime-label">You should go to bed at</span>
                <span class="bedtime-value"><?php echo htmlspecialchars($bedtime); ?></span>
                <div class="waketime-caption">
                    To wake up refreshed at <strong><?php echo htmlspecialchars($waketime); ?></strong>
                </div>
            </div>

            <!-- Analysis Section -->
            <div class="analysis-section">
                <div class="badge">
                    <?php echo htmlspecialchars($classification); ?>
                </div>
                <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; line-height: 1.6;">
                    <?php echo htmlspecialchars($analysisText); ?>
                </p>
            </div>

            <!-- Clean Advice Grid -->
            <div style="margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1.5rem; text-align: center;">Recommended Actions</h3>
                <div class="advice-grid">
                    <?php foreach ($adviceList as $tip): ?>
                        <div class="advice-card">
                            <span class="advice-icon">✨</span>
                            <span class="advice-text"><?php echo htmlspecialchars($tip); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <a href="index.php" class="btn btn-secondary" style="width: 100%; justify-content: center;">
                ← Retake Assessment
            </a>
        </div>
    </div>
</body>

</html>