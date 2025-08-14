<?php
$stand_alone = ["login", "signup", "error"];
$request_uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$request_uri = rtrim($request_uri, "/");
$routes = require "./routes/router.php";

if(array_key_exists($request_uri, $routes)){
    $page = $routes[$request_uri];
}else{
    http_response_code(404);
    $page = "error";
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <?php require "./views/components/head.php" ?>
    </head>
    <body>
        <?php 
            if(in_array($page, $stand_alone)):
        ?>
        <?php require "./views/pages/{$page}.php" ?>
        <?php else: ?>
        <header class="container">
            <?php require "./views/components/header.php"?>
        </header>
        <main>
            <?php require "./views/pages/{$page}.php"?>
        </main>
        <footer>
            <?php require "./views/components/footer.php"?>
        </footer>
        <?php endif ?>

        <script src="/public/assets/js/script.js"></script>
    </body>
</html>