<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Docker php Page</title>
    <style>
        *{
            margin : 0;
            padding : 0;
            font-size : 35px;
        }
    </style>
</head>

<body>
    <div style="display: grid; place-items: center; height: 100vh; gap:1px">
        <h1>Hello from Docker!</h1>
        <p>This static page is served by Nginx</p>
        <p>PHP version: <?php echo PHP_VERSION ?></p>
        <p >Time now : <?php echo date('Y-m-d H:i:s') ?></p>
        <img src="/image.png" width="500px" height="500px" />
    </div>
    <script>
        setInterval(function(){
            window.location.reload();
        }, 1000);
    </script>
</body>

</html>