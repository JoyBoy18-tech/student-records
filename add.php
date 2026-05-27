<?php
// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ── Sanitize inputs ──────────────────────────────────────────────
// htmlspecialchars prevents XSS (malicious script injection)
$name   = trim(htmlspecialchars($_POST['name']   ?? ''));
$age    = trim(htmlspecialchars($_POST['age']    ?? ''));
$course = trim(htmlspecialchars($_POST['course'] ?? ''));
$email  = trim(htmlspecialchars($_POST['email']  ?? ''));

// Basic validation — make sure no field is empty
if (!$name || !$age || !$course || !$email) {
    header('Location: index.php?msg=error');
    exit;
}

// ── Load existing XML ────────────────────────────────────────────
$file = 'students.xml';
if (!file_exists($file)) {
    $empty = '<?xml version="1.0" encoding="UTF-8"?><students></students>';
    file_put_contents($file, $empty);
}

$xml = simplexml_load_file($file);

// ── Check for duplicate email ────────────────────────────────────
foreach ($xml->student as $student) {
    if (strtolower($student->email) === strtolower($email)) {
        header('Location: index.php?msg=exists');
        exit;
    }
}

// ── Generate a new unique ID ─────────────────────────────────────
// Find the highest existing ID, then add 1
$maxId = 0;
foreach ($xml->student as $student) {
    $id = (int) $student['id'];
    if ($id > $maxId) $maxId = $id;
}
$newId = $maxId + 1;

// ── Add the new student to the XML ──────────────────────────────
$newStudent = $xml->addChild('student');
$newStudent->addAttribute('id', $newId);  // Set the id attribute
$newStudent->addChild('name',   $name);
$newStudent->addChild('age',    $age);
$newStudent->addChild('course', $course);
$newStudent->addChild('email',  $email);

// ── Save the XML file back to disk ───────────────────────────────
// Format it nicely with indentation using DOMDocument
$dom = new DOMDocument('1.0', 'UTF-8');
$dom->preserveWhiteSpace = false;
$dom->formatOutput = true;                // Makes the XML human-readable
$dom->loadXML($xml->asXML());
$dom->save($file);

// ── Redirect back to main page with success message ─────────────
header('Location: index.php?msg=added');
exit;