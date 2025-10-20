<!doctype html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport'
          content='width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0'>
    <meta http-equiv='X-UA-Compatible' content='ie=edge'>
    <link rel='stylesheet' href='http://www.pokedex.moritz.web.bbq/assets/css/mystyle.css'>
    <link rel="shortcut icon" href="http://www.pokedex.moritz.web.bbq/assets/images/favicon.ico" type="image/x-icon">
    <title>Document</title>
</head>
<body>
<header class="site-header">
    <div class="logo-container">
        <div class="pokeball"></div>
        <a href="http://www.pokedex.moritz.web.bbq/" rel="noopener"> <h1>Pokédex</h1> <a/>
    </div>
</header>
<?= createTable($array) ?>
<br>
<a href="http://www.pokedex.moritz.web.bbq/">Zurück zur Übersicht</a>
</body>
</html>