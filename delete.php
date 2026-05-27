<?php
// Only proceed if an ID is provided in the URL
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$deleteId = (int) $_GET['id']; // Cast to integer for safety

// ── Load the XML file ────────────────────────────────────────────
$file = 'students.xml';
if (!file_exists($file)) {
    header('Location: index.php?msg=error');
    exit;
}

$xml = simplexml_load_file($file);

// ── Find and remove the matching student ─────────────────────────
$found = false;

// We use a for loop (not foreach) because we're modifying the list
for ($i = 0; $i < count($xml->student); $i++) {
    if ((int) $xml->student[$i]['id'] === $deleteId) {
        // Convert to DOM to remove the node
        // SimpleXML doesn't support deletion directly
        $domNode = dom_import_simplexml($xml->student[$i]);
        $domNode->parentNode->removeChild($domNode);
        $found = true;
        break;
    }
}

if (!$found) {
    header('Location: index.php?msg=error');
    exit;
}

// ── Save the updated XML ─────────────────────────────────────────
$dom = new DOMDocument('1.0', 'UTF-8');
$dom->preserveWhiteSpace = false;
$dom->formatOutput = true;
$dom->loadXML($xml->asXML());
$dom->save($file);

header('Location: index.php?msg=deleted');
exit;