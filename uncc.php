<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNCC PHP Page</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e0f7fa; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 80px auto; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #00796b; }
        p { color: #555; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to UNCC PHP Page!</h1>
        <p>This page is to be submitted as Excercise2./ 2. Local Executable : Maria James</p>
        <?php
            echo "<p>Today's date is: " . date('Y-m-d') . "</p>";
            echo "<p>9 * 13 = " . (9*13) . "</p>";
        ?>
    </div>
</body>
</html>