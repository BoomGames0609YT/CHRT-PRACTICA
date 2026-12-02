<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета абитуриента</title>
</head>
<body>
    <h2>Анкета абитуриента</h2>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php
        $name   = trim($_POST['name'] ?? '');
        $age    = trim($_POST['age'] ?? '');
        $lang   = $_POST['lang'] ?? '';
        $agree  = isset($_POST['agree']);

        $errors = [];

        if ($name === '') {
            $errors[] = 'Не указано ФИО.';
        }
        if ($age === '' || (int)$age < 14) {
            $errors[] = 'Возраст не указан или меньше 14.';
        }
        if (!$agree) {
            $errors[] = 'Без согласия анкета не принимается.';
        }

        if (!empty($errors)) {
            echo '<p style="color:red"><b>Ошибки:</b></p><ul style="color:red">';
            foreach ($errors as $err) {
                echo "<li>$err</li>";
            }
            echo '</ul>';
        } else {
            echo '<div style="border:1px solid #ccc; padding:15px; max-width:400px">';
            echo '<h3>Анкета принята!</h3>';
            echo '<p><b>Имя:</b> ' . htmlspecialchars($name) . '</p>';
            echo '<p><b>Возраст:</b> ' . htmlspecialchars($age) . '</p>';
            echo '<p><b>Любимый язык:</b> ' . htmlspecialchars($lang) . '</p>';
            if ($lang === 'PHP') {
                echo '<p><b>Отличный выбор!</b></p>';
            }
            echo '</div>';
        }
        ?>
    <?php endif; ?>

    <form method="post">
        <p><label>ФИО: <input type="text" name="name" required></label></p>
        <p><label>Возраст: <input type="number" name="age" min="14" required></label></p>
        <p>
            <label>Любимый язык программирования:
                <select name="lang">
                    <option value="PHP">PHP</option>
                    <option value="Python">Python</option>
                    <option value="JavaScript">JavaScript</option>
                    <option value="C++">C++</option>
                </select>
            </label>
        </p>
        <p>
            <label><input type="checkbox" name="agree"> Согласен на обработку данных</label>
        </p>
        <button type="submit">Отправить</button>
    </form>
</body>
</html>