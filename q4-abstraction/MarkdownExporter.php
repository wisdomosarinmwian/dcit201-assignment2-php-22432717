<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 4: Abstraction

declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter {
    protected function formatHeader(array $columns): string {
        $header = "# {$this->title}\n\n";
        $header .= "| " . implode(" | ", $columns) . " |\n";
        $header .= "| " . str_repeat("--- | ", count($columns)) . "\n";
        return $header;
    }
    
    protected function formatRow(array $row): string {
        return "| " . implode(" | ", $row) . " |\n";
    }
    
    public function getFileExtension(): string {
        return "md";
    }
}
