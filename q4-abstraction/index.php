<?php
declare(strict_types=1);

// Name: Eliza Maame Yaa Dansoa Appiah
// Student ID: 22456519
// Question 4: Abstraction

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filePath = $outputDirectory . '/' . $basename . '.' . $e->getFileExtension();

    file_put_contents($filePath, $e->export($rows));

    return 'output/' . $basename . '.' . $e->getFileExtension();
}

$rows = [
    ['Student' => 'Ama', 'Student ID' => '22456519', 'Score' => 85],
    ['Student' => 'Kojo', 'Student ID' => '22456520', 'Score' => 76],
    ['Student' => 'Abena', 'Student ID' => '22456521', 'Score' => 92]
];

$date = date('Y-m-d');

$csvExporter = new CsvExporter('Lab Scores', $date);
$markdownExporter = new MarkdownExporter('Lab Scores', $date);

echo "===== CSV REPORT =====\n\n";
echo $csvExporter->export($rows) . "\n\n";

echo "===== MARKDOWN REPORT =====\n\n";
echo $markdownExporter->export($rows) . "\n\n";

echo "===== SAVING REPORTS =====\n";

$csvPath = saveReport($csvExporter, $rows, 'lab-scores');
$markdownPath = saveReport($markdownExporter, $rows, 'lab-scores-markdown');

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    $test = new ReportExporter('Test Report', $date);
} catch (Error $error) {
    echo "Error: " . $error->getMessage() . "\n";
}
