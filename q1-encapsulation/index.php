<?php
// Name: George Nuyekpe | Student ID: 22473231 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('22000001', '  Ama Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})" . PHP_EOL;
echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

show('DCIT 201 = 85', $record->addScore('DCIT 201', 85));
show('MATH 223 = 72', $record->addScore('MATH 223', 72));
show('DCIT 207 = 64.5', $record->addScore('DCIT 207', 64.5));
show('UGRC 210 = 105', $record->addScore('UGRC 210', 105));
show('DCIT 201 again', $record->addScore('DCIT 201', 90));
show('dcit201 (bad format)', $record->addScore('dcit201', 50));

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'MATH 223', 'DCIT 207', 'STAT 111'] as $code) {
    echo "$code grade: {$record->getGrade($code)}" . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    echo count($record->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
