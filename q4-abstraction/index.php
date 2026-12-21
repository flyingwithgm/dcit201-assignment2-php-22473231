<?php
// Name: George Nuyekpe | Student ID: 22473231 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Name' => 'Ama Mensah', 'ID' => '22000001', 'Score' => 85],
    ['Name' => 'Kofi Boateng', 'ID' => '22000002', 'Score' => 72],
    ['Name' => 'Efua Addo', 'ID' => '22000003', 'Score' => 64],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-21'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-21'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', '2026-12-21');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
