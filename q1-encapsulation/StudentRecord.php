<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 1: Encapsulation

declare(strict_types=1);

class StudentRecord {
    private array $scores = [];
    
    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        // Validate student ID is exactly 8 digits
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits");
        }
        
        $this->setName($name);
    }
    
    public function setName(string $name): void {
        $trimmedName = trim($name);
        if (empty($trimmedName)) {
            throw new InvalidArgumentException("Name cannot be empty");
        }
        $this->name = $trimmedName;
    }
    
    public function getName(): string {
        return $this->name;
    }
    
    public function addScore(string $courseCode, float $score): bool {
        // Validate course code format: 4 capital letters, space, 3 digits
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }
        
        // Validate score is between 0 and 100
        if ($score < 0 || $score > 100) {
            return false;
        }
        
        // Check if course already exists
        if (isset($this->scores[$courseCode])) {
            return false;
        }
        
        $this->scores[$courseCode] = $score;
        return true;
    }
    
    public function getScore(string $courseCode): ?float {
        return $this->scores[$courseCode] ?? null;
    }
    
    public function getCourseCount(): int {
        return count($this->scores);
    }
    
    public function getAverage(): float {
        if (empty($this->scores)) {
            return 0.0;
        }
        
        $sum = array_sum($this->scores);
        $average = $sum / count($this->scores);
        return round($average, 2);
    }
    
    public function getGrade(string $courseCode): string {
        $score = $this->getScore($courseCode);
        
        if ($score === null) {
            return "N/A";
        }
        
        return match(true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F"
        };
    }
}
