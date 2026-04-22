<?php
    require_once "../app/core/Session.php";
?>

<html>
    <head>
        <title>My App</title>
    </head>
    <body>
        <h1>Hello, <?php if (Session::isStarted()) { echo Session::get('username'); } else { echo "Guest"; } ?></h1>
        <p>This is the home page.</p>
    </body>
</html>