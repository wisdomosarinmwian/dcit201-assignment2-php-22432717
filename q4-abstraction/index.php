<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 4: Abstraction - Test Program

declare(strict_types=1);

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string {
    // Create output folder if it doesn't exist
    $outputDir = __DIR__ . '/../output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0755, true);
    }
    
    // Generate file path
    $extension = $e->getFileExtension();
    $filePath = "$outputDir/$basename.$extension";
    
    // Export and save
    $content = $e->export($rows);
    file_put_contents($filePath, $content);
    
    return $filePath;
}

echo "=== REPORT EXPORTERS TEST ===\n\n";

// Create sample student scores
$studentScores = [
    ['Student ID' => '22432717', 'Name' => 'Wisdom Osarinmwian', 'Score' => '85'],
    ['Student ID' => '22111111', 'Name' => 'Kofi Mensah', 'Score' => '92'],
    ['Student ID' => '22222222', 'Name' => 'Ama Asante', 'Score' => '78'],
    ['Student ID' => '22333333', 'Name' => 'Kwame Boateng', 'Score' => '88']
];

$today = date('Y-m-d H:i:s');

// Create exporters
$csvExporter = new CsvExporter("Lab Scores Report", $today);
$markdownExporter = new MarkdownExporter("Lab Scores Report", $today);

echo "=== CSV EXPORT ===\n";
$csvOutput = $csvExporter->export($studentScores);
echo $csvOutput;
echo "\n";

echo "=== MARKDOWN EXPORT ===\n";
$markdownOutput = $markdownExporter->export($studentScores);
echo $markdownOutput;
echo "\n";

echo "=== SAVING REPORTS ===\n";
$csvPath = saveReport($csvExporter, $studentScores, "lab_scores");
echo "CSV saved to: $csvPath\n";

$markdownPath = saveReport($markdownExporter, $studentScores, "lab_scores");
echo "Markdown saved to: $markdownPath\n\n";

// Verify files exist
if (file_exists($csvPath) && file_exists($markdownPath)) {
    echo "✓ Both files successfully created!\n\n";
}

// Test that ReportExporter cannot be instantiated
echo "=== ABSTRACTION TEST ===\n";
echo "Attempting to instantiate abstract ReportExporter class:\n";
try {
    // This would fail: $exporter = new ReportExporter("Test", "2024-12-24");
    // PHP won't even compile this, so we demonstrate with eval
    eval('$test = new ReportExporter("Test", "2024-12-24");');
    echo "ERROR: Abstract class was instantiated!\n";
} catch (Error $e) {
    echo "✓ Caught error: Cannot instantiate abstract class\n";
}

echo "\n=== INTERFACE vs ABSTRACT CLASS vs TRAIT ===\n";
echo "Exportable (Interface): Defines contract - what methods must exist\n";
echo "ReportExporter (Abstract): Provides shared implementation + template\n";
echo "Timestampable (Trait): Reusable functionality injected into classes\n";
