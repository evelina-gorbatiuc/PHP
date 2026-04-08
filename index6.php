<?php
session_start();

$errors   = $_SESSION['errors']  ?? [];
$old      = $_SESSION['old']     ?? [];
$success  = $_SESSION['success'] ?? '';

unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['success']);

$categories = [
    'appetizer'=>'Закуска', 'main'=>'Основное блюдо', 'dessert'=>'Десерт',
    'drink'=>'Напиток', 'salad'=>'Салат', 'soup'=>'Суп'
];

$difficulties = ['easy'=>'Легко','medium'=>'Средне','hard'=>'Сложно'];
$tags = ['vegetarian'=>'Вегетарианское','vegan'=>'Веганское','gluten_free'=>'Без глютена',
         'spicy'=>'Острое','quick'=>'Быстрое','healthy'=>'Здоровое'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>🍳 Добавить рецепт</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>🍳 Управление рецептами</h1>
    <nav><a href="index.php" class="active">Добавить рецепт</a> | <a href="view.php">Все рецепты</a></nav>
</header>

<main>
<?php if($success) echo "<div class='alert alert-success'>".htmlspecialchars($success)."</div>"; ?>

<?php if($errors): ?>
<div class='alert alert-error'>
<strong>Ошибки:</strong>
<ul>
<?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?>
</ul>
</div>
<?php endif; ?>

<form action="process.php" method="POST" novalidate>
<label>Название <span>*</span></label>
<input type="text" name="title" required minlength="3" maxlength="100" value="<?= htmlspecialchars($old['title'] ?? '') ?>">

<label>Автор <span>*</span></label>
<input type="text" name="author" required minlength="2" maxlength="50" value="<?= htmlspecialchars($old['author'] ?? '') ?>">

<label>Категория <span>*</span></label>
<select name="category" required>
<option value="">— Выберите —</option>
<?php foreach($categories as $v=>$l): ?>
<option value="<?= $v ?>" <?= ($old['category']??'')===$v?'selected':'' ?>><?= htmlspecialchars($l) ?></option>
<?php endforeach; ?>
</select>

<label>Сложность <span>*</span></label>
<select name="difficulty" required>
<option value="">— Выберите —</option>
<?php foreach($difficulties as $v=>$l): ?>
<option value="<?= $v ?>" <?= ($old['difficulty']??'')===$v?'selected':'' ?>><?= htmlspecialchars($l) ?></option>
<?php endforeach; ?>
</select>

<label>Время приготовления (мин.) <span>*</span></label>
<input type="number" name="prep_time" min="1" max="1440" required value="<?= htmlspecialchars($old['prep_time']??'') ?>">

<label>Дата создания <span>*</span></label>
<input type="date" name="created_at" required value="<?= htmlspecialchars($old['created_at']??date('Y-m-d')) ?>">

<label>Ингредиенты <span>*</span></label>
<textarea name="ingredients" rows="4" required minlength="10"><?= htmlspecialchars($old['ingredients']??'') ?></textarea>

<label>Инструкция <span>*</span></label>
<textarea name="instructions" rows="6" required minlength="20"><?= htmlspecialchars($old['instructions']??'') ?></textarea>

<label>Теги:</label>
<?php
$oldTags = $old['tags']??[];
foreach($tags as $v=>$l) {
    $checked = in_array($v,$oldTags)?'checked':'';
    echo "<label><input type='checkbox' name='tags[]' value='$v' $checked> ".htmlspecialchars($l)."</label> ";
}
?>

<button type="submit">💾 Сохранить</button>
</form>
</main>

<footer>
<p>&copy; <?= date('Y') ?> Управление рецептами — Лабораторная работа №6</p>
</footer>
</body>
</html>