<?php
declare(strict_types=1);

// Name: Eliza Maame Yaa Dansoa Appiah
// Student ID: 22456519
// Question 4: Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";

        $header .= "| " . implode(' | ', $columns) . " |\n";

        $header .= "| " . implode(' | ', array_fill(0, count($columns), '---')) . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(' | ', array_map('strval', array_values($row))) . " |";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
