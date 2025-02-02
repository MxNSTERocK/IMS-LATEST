<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reload Div Content without reloading the page using jQuery</title>
</head>
<body>

    <div class="container">

        <h3>Time: <?= date('H:i:s') ?></h3>

        <div id="autoDevice">
            Live Time: <h4 id="deviceList"><?= date('H:i:s') ?></h4>
        </div>
    
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {

            setInterval( function() {
                $("#autoDevice").load(location.href + " #deviceList");
             }, 1000 );

        });
    </script>

</body>
</html>