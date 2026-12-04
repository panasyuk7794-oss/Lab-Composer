<?php
require __DIR__ . '/vendor/autoload.php';
 
use LabComposer\Hello;
use LabComposer\TimeApp;
use LabComposer\MathApp;
 
$hello = new Hello();
$time  = new TimeApp();
$math  = new MathApp();
 
// число для факторіала (за замовчуванням 5, максимум 20)
$n = isset($_GET['n']) ? max(0, min(20, (int)$_GET['n'])) : 5;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Lab Composer</title>
</head>
<body>
    <h2>Hello App</h2>
    <p><?= $hello->say("Студент") ?></p>
    <p><?= $hello->say("Викладач") ?></p>
 
    <h2>Time App</h2>
    <p>Зараз: <?= $time->now() ?></p>
 
    <h2>Math App</h2>
    <p>Сума 5 + 7 = <?= $math->sum(5, 7) ?></p>
 
    <form method="get">
        Введіть число: <input type="number" name="n" value="<?= $n ?>" min="0" max="20">
        <button type="submit">Обчислити факторіал</button>
    </form>
    <p>Факторіал <?= $n ?> = <?= $math->factorial($n) ?></p>
</body>
</html>
