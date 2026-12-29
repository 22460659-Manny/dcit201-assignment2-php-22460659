declare(strict_types=1);
<?php
// Emmanuel Kantanko | 22460659 | Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

echo "===== STUDENT SCORE REPORT EXPORTER =====\n\n";

// Student score records
$rows = [
    [
        'Student ID' => '22460659',
        'Student Name' => 'Emmanuel Kantanko',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Student ID' => '22460660',
        'Student Name' => 'John Mensah',
        'Course' => 'DCIT 201',
        'Score' => 78
    ],
    [
        'Student ID' => '22460661',
        'Student Name' => 'Mary Owusu',
        'Course' => 'DCIT 201',
        'Score' => 92
    ]
];

$date = date('Y-m-d');

// Create exporters
$csvExporter = new CsvExporter(
    "Student Lab Scores",
    $date
);

$markdownExporter = new MarkdownExporter(
    "Student Lab Scores",
    $date
);

// Export CSV report
echo "===== CSV REPORT =====\n\n";

$csvReport = $csvExporter->export($rows);

echo $csvReport . "\n\n";

// Export Markdown report
echo "===== MARKDOWN REPORT =====\n\n";

$markdownReport = $markdownExporter->export($rows);

echo $markdownReport . "\n\n";

// Save both reports
echo "===== SAVING REPORTS =====\n";

$csvPath = saveReport(
    $csvExporter,
    $rows,
    "student_scores"
);

echo "CSV file saved at: " . $csvPath . "\n";

$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    "student_scores"
);

echo "Markdown file saved at: " . $markdownPath . "\n\n";

// Test abstract class instantiation
echo "===== ABSTRACT CLASS TEST =====\n";

try {
    $report = new ReportExporter(
        "Student Scores",
        $date
    );
} catch (Error $e) {
    echo "ReportExporter cannot be instantiated.\n";
    echo "Reason: " . $e->getMessage() . "\n";
}

echo "\n===== END OF TESTING =====\n";
