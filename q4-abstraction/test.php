<?php
declare(strict_types=1);

//Estelle Naa Manko Nuekie Annang
//22433368
//q4


$labScores = [
    ['Student' => 'Ama Mensah', 'Student ID' => '12345678', 'Score' => 82],
    ['Student' => 'Kojo Asante', 'Student ID' => '23456789', 'Score' => 76],
    ['Student' => 'Esi Owusu', 'Student ID' => '34567890', 'Score' => 68],
];

$csvExporter = new CsvExporter('Lab Scores', date('Y-m-d'));
$markdownExporter = new MarkdownExporter('Lab Scores', date('Y-m-d'));

echo "--- CSV EXPORT ---\n";
echo $csvExporter->export($labScores) . "\n";
echo "--- MARKDOWN EXPORT ---\n";
echo $markdownExporter->export($labScores) . "\n";

echo 'Saved CSV: ' . saveReport($csvExporter, $labScores, 'lab_scores') . "\n";
echo 'Saved Markdown: ' . saveReport($markdownExporter, $labScores, 'lab_scores') . "\n";

// An abstract class cannot be instantiated. This is deliberately caught for the test.
try {
    // @phpstan-ignore-next-line Deliberate abstract-class instantiation test.
    new ReportExporter('Invalid report', date('Y-m-d'));
} catch (Error $error) {
    echo 'Abstract ReportExporter instantiation rejected: ' . $error->getMessage() . "\n";
}
