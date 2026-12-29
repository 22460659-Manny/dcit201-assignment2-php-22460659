declare(strict_types=1);
<?php
// Emmanuel Kantanko | 22460659 | Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->csvLine(array_values($row));
    }

    private function csvLine(array $values): string
    {
        $stream = fopen('php://temp', 'r+');

        if ($stream === false) {
            throw new RuntimeException("Unable to create CSV line.");
        }

        fputcsv($stream, $values, ',', '"', '');        rewind($stream);
        
        $line = stream_get_contents($stream);

        fclose($stream);

        return rtrim($line === false ? '' : $line, "\r\n");
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
