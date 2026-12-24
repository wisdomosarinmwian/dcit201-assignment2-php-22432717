<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 4: Abstraction

declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter {
    protected function formatHeader(array $columns): string {
        return implode(',', $columns) . "\n";
    }
    
    protected function formatRow(array $row): string {
        return implode(',', $row) . "\n";
    }
    
    public function getFileExtension(): string {
        return "csv";
    }
}
