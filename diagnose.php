<?php
require 'db.php';

// Simple symptom to disease mapping (decision tree logic)
$symptomRules = [
    ['symptoms' => ['fever', 'cough', 'sore_throat'], 'disease' => 'Common Cold', 'probability' => 85, 'specialist' => 'General Physician'],
    ['symptoms' => ['fever', 'cough', 'fatigue'], 'disease' => 'Flu', 'probability' => 90, 'specialist' => 'General Physician'],
    ['symptoms' => ['headache', 'fatigue'], 'disease' => 'Migraine', 'probability' => 75, 'specialist' => 'Neurologist'],
    ['symptoms' => ['fever', 'headache'], 'disease' => 'Dengue', 'probability' => 80, 'specialist' => 'Infectious Disease Specialist'],
    ['symptoms' => [], 'disease' => 'No specific match', 'probability' => 0, 'specialist' => 'General Physician']
];

function diagnose($symptoms) {
    global $symptomRules;
    $bestMatch = end($symptomRules);
    $bestScore = 0;

    foreach ($symptomRules as $rule) {
        $matches = array_intersect($symptoms, $rule['symptoms']);
        $score = count($matches);
        if ($score > $bestScore) {
            $bestScore = $score;
            $bestMatch = $rule;
        }
    }

    return $bestMatch;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $symptoms = $_POST['symptoms'] ?? [];
    if (!is_array($symptoms)) {
        $symptoms = [];
    }

    $diagnosis = diagnose($symptoms);
    $_SESSION['diagnosis'] = $diagnosis;

    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare('INSERT INTO diagnoses (user_id, symptoms, disease, probability) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            $_SESSION['user_id'],
            implode(', ', $symptoms),
            $diagnosis['disease'],
            $diagnosis['probability']
        ]);
    }

    header('Location: result.php');
    exit;
}
?>

