<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Таблица умножения</title>
</head>
<body>
    <h2>Генератор таблицы умножения</h2>

    <form method="get">
        <label for="n">Выберите число:</label>
        <select name="n" id="n">
            <?php for ($i = 2; $i <= 9; $i++): ?>
                <option value="<?= $i ?>" <?= (isset($_GET['n']) && $_GET['n'] == $i) ? 'selected' : '' ?>>
                    <?= $i ?>
                </option>
            <?php endfor; ?>
        </select>
        <button type="submit">Показать</button>
    </form>

    <?php if (isset($_GET['n'])): ?>
        <?php
        $n = (int)$_GET['n'];
        echo "<h3>Таблица умножения на $n</h3>";
        echo '<table border="1" cellpadding="5" cellspacing="0">';
        for ($i = 1; $i <= 10; $i++) {
            $res = $n * $i;
            $bg = ($res % 2 == 0) ? ' style="background:#ffe9d2"' : '';
            echo "<tr$bg><td>$n x $i</td><td>$res</td></tr>";
        }
        echo '</table>';
        ?>
    <?php else: ?>
        <p><i>Выберите число и нажмите "Показать".</i></p>
    <?php endif; ?>
</body>
</html>