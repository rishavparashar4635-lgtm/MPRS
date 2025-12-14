<?php
// includes/match_helper.php

function calculateMatchPercentage($reportA, $reportB) {
    $score = 0;
    $total = 5; // 5 criteria considered

    // 1. Gender match
    if ($reportA['gender'] === $reportB['gender']) $score++;

    // 2. Age match
    if ($reportA['age'] === $reportB['age']) $score++;

    // 3. Height match
    if ($reportA['height'] === $reportB['height']) $score++;

    // 4. Name similarity
    similar_text(strtolower($reportA['name']), strtolower($reportB['name']), $nameSimilarity);
    if ($nameSimilarity >= 70) $score++;

    // 5. Identification Marks (partial word match)
    $marksA = explode(',', strtolower($reportA['marks']));
    $marksB = explode(',', strtolower($reportB['marks']));
    $overlap = array_intersect(array_map('trim', $marksA), array_map('trim', $marksB));
    if (count($overlap) > 0) $score++;

    return ($score / $total) * 100; // percentage
}

function runMatchingAlgorithm($conn, $newReportId, $type = 'missing') {
    $matches = [];

    if ($type === 'missing') {
        // Get the newly added missing report
        $stmt = $conn->prepare("SELECT * FROM reports WHERE report_id = ?");
        $stmt->bind_param("i", $newReportId);
        $stmt->execute();
        $result = $stmt->get_result();
        $missing = $result->fetch_assoc();

        $reportA = [
            'name' => $missing['missing_p_name'],
            'age' => $missing['missing_p_age'],
            'gender' => $missing['missing_p_gender'],
            'height' => $missing['missing_p_height'],
            'marks' => $missing['m_p_identification_marks'],
        ];

        // Find all found persons
        $foundResults = $conn->query("SELECT * FROM reports WHERE found_p_name IS NOT NULL");
        while ($found = $foundResults->fetch_assoc()) {
            $reportB = [
                'name' => $found['found_p_name'],
                'age' => $found['found_p_age'],
                'gender' => $found['found_p_gender'],
                'height' => $found['found_p_height'],
                'marks' => $found['f_p_identification_marks'],
            ];

            $matchPercent = calculateMatchPercentage($reportA, $reportB);
            if ($matchPercent >= 50) {
                // Save to DB
                $stmt = $conn->prepare("INSERT INTO matches (missing_p_id, found_p_id, match_percentage, status, created_at) VALUES (?, ?, ?, 'pending', NOW())");
                $stmt->bind_param("iid", $missing['report_id'], $found['report_id'], $matchPercent);
                $stmt->execute();
                $stmt->close();
            }
        }
    }

    if ($type === 'found') {
        // Get the newly added found report
        $stmt = $conn->prepare("SELECT * FROM reports WHERE report_id = ?");
        $stmt->bind_param("i", $newReportId);
        $stmt->execute();
        $result = $stmt->get_result();
        $found = $result->fetch_assoc();

        $reportA = [
            'name' => $found['found_p_name'],
            'age' => $found['found_p_age'],
            'gender' => $found['found_p_gender'],
            'height' => $found['found_p_height'],
            'marks' => $found['f_p_identification_marks'],
        ];

        // Find all missing persons
        $missingResults = $conn->query("SELECT * FROM reports WHERE missing_p_name IS NOT NULL");
        while ($missing = $missingResults->fetch_assoc()) {
            $reportB = [
                'name' => $missing['missing_p_name'],
                'age' => $missing['missing_p_age'],
                'gender' => $missing['missing_p_gender'],
                'height' => $missing['missing_p_height'],
                'marks' => $missing['m_p_identification_marks'],
            ];

            $matchPercent = calculateMatchPercentage($reportA, $reportB);
            if ($matchPercent >= 50) {
                // Save to DB
                $stmt = $conn->prepare("INSERT INTO matches (missing_p_id, found_p_id, match_percentage, status, created_at) VALUES (?, ?, ?, 'pending', NOW())");
                $stmt->bind_param("iid", $missing['report_id'], $found['report_id'], $matchPercent);
                $stmt->execute();
                $stmt->close();
            }
        }
    }
}
