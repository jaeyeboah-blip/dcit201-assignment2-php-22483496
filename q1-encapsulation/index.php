<?php
declare(strict_types=1);

// Name: Jochobel Amma Essi Yeboah
// Student ID: 22483496
// Question 1: Encapsulation

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^[0-9]{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits.");
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode)) {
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
        if (count($this->scores) === 0) {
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
            default => "F"
        };
    }
}

// TESTING

echo "QUESTION 1: ENCAPSULATION\n";
echo "=========================\n";

$student = new StudentRecord("22483496", "Jochobel Amma Essi Yeboah");

echo "Student Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n";

echo "\nADDING SCORES\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("MATH 223", 72.0));

echo "\nINVALID SCORE TESTS\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 202", 110.0));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90.0));

echo "Invalid course code: ";
var_dump($student->addScore("dcit201", 80.0));

echo "\nSTUDENT RESULTS\n";

echo "Course Count: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";
echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 223 Grade: " . $student->getGrade("MATH 223") . "\n";
echo "Unknown Course Grade: " . $student->getGrade("DCIT 299") . "\n";

echo "\nEXCEPTION TESTS\n";

try {
    $student->setName(" ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    echo $student->scores;
} catch (Throwable $e) {
    echo "Private scores cannot be accessed.\n";
}

try {
    $student->studentId = "12345678";
} catch (Throwable $e) {
    echo "Readonly student ID cannot be changed.\n";
}