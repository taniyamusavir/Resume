<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
</head>
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background-image: url('./original-dce7feab35fc5c9e22d669d328ea17f6.gif');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        height: 100vh;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        padding-left: 100px;
        overflow: hidden;
    }
    .candidate-card {
        width: 450px;
        padding: 35px 30px;
        align-items: center;
        display: flex;
        flex-direction: column;
        background: rgba(0, 0, 0, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-radius: 20px;
        margin-left: 300px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
    }
    .candidate-card h2 {
        color: #fff;
        font-size: 22px;
        margin-bottom: 15px;
    }
    .candidate-card p {
        font-size: 18px;
        color: #fff;
        margin: 8px 0;
    }
    .candidate-card strong {
        color: #00FFD1;
    }
    .candidate-name {
        word-break: break-all;
    }
        .candidate-email {
        word-break: break-all;
    }
    a {
        font-size: 50px;
        color: #00FFD1;
        margin-top: 20px;
        cursor: pointer;
        align-items: center;
        transition: transform 0.3s;
        transform: translateY(0);
        text-align: center;
        text-decoration: none;
    }
    a:hover {
        transform: translateY(-5px);
    }

</style>

<body>
    <?php
require 'vendor/autoload.php'; // PDF parser load

use Smalot\PdfParser\Parser;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $skillsInput = $_POST['skills'] ?? '';
    $file = $_FILES['resume'] ?? null;

    // Check file uploaded
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        die("❌ Resume upload failed.");
    }

    // Check file type
    if ($file['type'] !== 'application/pdf') {
        die("❌ Only PDF files are allowed.");
    }

    // ✅ Resume Save Command:
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);  // Create uploads folder if it doesn't exist
    }

    $filePath = $uploadDir . basename($file['name']);

    if (!move_uploaded_file($file['tmp_name'], $filePath)) {
        die("❌ Failed to move uploaded file.");
    }

    // ✅ Parse the PDF
    $parser = new Parser();
    $pdf = $parser->parseFile($filePath);
    $text = $pdf->getText();

    // Try to extract name from the first line of the PDF
    $lines = explode("\n", $text);
    $pdfName = trim($lines[0]);

    // If user did not enter name, use PDF name
    if (empty($name) && !empty($pdfName)) {
        $name = $pdfName;
    }

    // Extract email from PDF text using regex
    preg_match('/[a-z0-9_\.\-]+@[a-z0-9\-]+\.[a-z]{2,}/i', $text, $matches);
    $email = $matches[0] ?? '';

    $text = strtolower($text);

    // ✅ Skill Matching
    $requiredSkills = array_map('trim', explode(',', strtolower($skillsInput)));
    $matchedSkills = [];

    foreach ($requiredSkills as $skill) {
        if (strpos($text, $skill) !== false) {
            $matchedSkills[] = $skill;
        }
    }

    $matchPercent = (count($requiredSkills) > 0)
        ? round((count($matchedSkills) / count($requiredSkills)) * 100)
        : 0;

    echo '<div class="candidate-card">';
    echo "<h2 class='candidate-name'>" . htmlspecialchars($name) . "</h2>";
    echo "<h2 class='candidate-email'>" . htmlspecialchars($email) . "</h2>";
    echo "<p><strong>Matched Skills:</strong> " . implode(', ', $matchedSkills) . "</p>";
    echo "<p><strong>Match Percentage:</strong> $matchPercent%</p>";
    echo "<p><strong>Resume Saved To:</strong> uploads/" . htmlspecialchars($file['name']) . "</p>";
    echo '<a href="index.html"><i class="ri-arrow-go-back-fill"></i></a>';
    echo '</div>';
} else {
    echo "❌ Invalid request.";
}
?>

</body>

</html>