<?php
// Simple fallback layout for legacy code compatibility
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Default Layout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h1>Template Layout Placeholder</h1>
        <p>This is a fallback for <b>template/layout.php</b>. Please update your controller/view to use <b>templates/layout.php</b> if possible.</p>
        <div>
            <?php if (isset($content)) echo $content; ?>
        </div>
    </div>
</body>
</html>
