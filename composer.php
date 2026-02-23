<?php

include_once('vendor/autoload.php');

$whoops = new \Whoops\Run;
$whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler);
$whoops->register();

throw new Exception('špatně brácho')
?>

<!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="UTF-8">
<title>Chyba</title>
<style>
body { font-family: sans-serif; background:#111; color:#fff; display:flex; justify-content:center; align-items:center; height:100vh; text-align:center; }
.box { padding:30px; background:#222; border-radius:8px; }
h1 { color:#f44; margin:0 0 10px; }
</style>
</head>
<body>
<div class="box">
<h1>⚠ Nastala chyba</h1>
<p><?= htmlspecialchars($exception->getMessage()) ?></p>
</div>
</body>
</html>
