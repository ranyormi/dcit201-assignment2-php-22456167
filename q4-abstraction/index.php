<?php
// Name: Richard Anyormi
// Student ID: 22456167
// Question 4

declare(strict_types=1);

require_once __DIR__ . "/Exporters.php";

$rows = [
    ["ID" => "10000001", "Name" => "Ama Mensah", "Score" => 85],
    ["ID" => "10000002", "Name" => "Kofi Boateng", "Score" => 72],
    ["ID" => "10000003", "Name" => "Esi Owusu", "Score" => 64],
];

$exporters = [
    new CsvExporter("DCIT 201 Lab Scores", "2026-12-28"),
    new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-28"),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo "Saved to " . saveReport($exporter, $rows, "lab-scores") . "\n\n";
}

try {
    new ReportExporter("Test", "2026-12-28");
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
