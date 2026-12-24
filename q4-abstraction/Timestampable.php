<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 4: Abstraction

declare(strict_types=1);

trait Timestampable {
    public function stamp(string $date): string {
        return "Generated on $date";
    }
}
