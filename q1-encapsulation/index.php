<?php
declare(strict_types=1);

/*
 * Name: Jacqueline Opoku Awuah
 * Student ID: 22493347
 * Question: 1 - Encapsulation
 */

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must contain exactly 8 digits.");
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException("Student name cannot be empty.");
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return "N/A";
        }

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F",
        };
    }
}

// -----------------------------
// Test program
// -----------------------------
echo "QUESTION 1: STUDENT ACADEMIC RECORD\n";

$record = new StudentRecord("22493347", "Jacqueline Opoku Awuah");

echo "Student: {$record->getName()} ({$record->studentId})\n\n";

echo "Adding valid scores:\n";
var_dump($record->addScore("DCIT 201", 86.0));
var_dump($record->addScore("DCIT 203", 78.0));
var_dump($record->addScore("DCIT 205", 69.0));

echo "\nChecking rejected scores:\n";
var_dump($record->addScore("DCIT 207", 105.0)); // Above 100
var_dump($record->addScore("DCIT 201", 90.0));  // Duplicate course
var_dump($record->addScore("dcit201", 80.0));   // Bad course-code format

echo "\nCourse count: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";

echo "\nGrades:\n";
foreach (["DCIT 201", "DCIT 203", "DCIT 205", "DCIT 209"] as $course) {
    echo $course . ": " . $record->getGrade($course) . "\n";
}

echo "\nTesting an empty name:\n";
try {
    $record->setName("   ");
} catch (InvalidArgumentException $error) {
    echo "Rejected: " . $error->getMessage() . "\n";
}

echo "\nTesting private scores access:\n";
try {
    echo $record->scores;
} catch (Error $error) {
    echo "Rejected: " . $error->getMessage() . "\n";
}

echo "\nTesting readonly student ID:\n";
try {
    $record->studentId = "12345678";
} catch (Error $error) {
    echo "Rejected: " . $error->getMessage() . "\n";
}
