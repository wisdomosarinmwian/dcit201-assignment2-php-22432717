<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 4: Abstraction

declare(strict_types=1);

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable {
    use Timestampable;
    
    public function __construct(
        protected string $title,
        protected string $date
    ) {}
    
    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    
    protected function formatFooter(int $count): string {
        return "\n" . $count . " record(s)\n" . $this->stamp($this->date);
    }
    
    final public function export(array $rows): string {
        if (empty($rows)) {
            return $this->formatFooter(0);
        }
        
        // Get columns from first row
        $columns = array_keys($rows[0]);
        
        // Build header
        $output = $this->formatHeader($columns);
        
        // Build rows
        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }
        
        // Build footer
        $output .= $this->formatFooter(count($rows));
        
        return $output;
    }
}
