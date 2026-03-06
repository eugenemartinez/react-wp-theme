<?php
// index.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Theme Name</title>
    <?php wp_head(); // This is crucial for enqueued CSS/JS and plugins ?>
</head>
<body>
    <div id="root"></div>

    <?php wp_footer(); // This is crucial for enqueued JS that loads in footer ?>
</body>
</html>