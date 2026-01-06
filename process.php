<?php
session_start();
require_once 'services/AiService.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $data = [
        'age' => filter_input(INPUT_POST, 'age', FILTER_SANITIZE_NUMBER_INT),
        'activity' => htmlspecialchars($_POST['activity']),
        'wake_time' => htmlspecialchars($_POST['wake_time']),
        'sleep_duration' => filter_input(INPUT_POST, 'sleep_duration', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION),
        'caffeine' => htmlspecialchars($_POST['caffeine']),
        'gadget' => htmlspecialchars($_POST['gadget']),
        'fatigue' => filter_input(INPUT_POST, 'fatigue', FILTER_SANITIZE_NUMBER_INT)
    ];

    $classification = "Ideal Sleeper";
    $sleepDuration = (float) $data['sleep_duration'];
    $fatigue = (int) $data['fatigue'];

    if ($sleepDuration < 6) {
        $classification = "Sleep Deprived";
    } elseif ($sleepDuration > 9) {
        $classification = "Over Sleeper";
    } elseif ($fatigue >= 4) {
        $classification = "High Fatigue Sleeper";
    } elseif ($data['activity'] == 'Night Shift') {
        $classification = "Shift Worker Classification";
    } elseif ($data['gadget'] == 'Yes' && $fatigue >= 3) {
        $classification = "Digital Jetlag Potential";
    }

    $aiService = new AiService();
    $aiResult = $aiService->getSleepRecommendation($data, $classification);


    $_SESSION['results'] = [
        'user_data' => $data,
        'classification' => $classification,
        'ai_analysis' => $aiResult
    ];

    header("Location: result.php");
    exit();
} else {

    header("Location: index.php");
    exit();
}
?>