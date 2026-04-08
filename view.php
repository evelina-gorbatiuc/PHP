<?php
define('DATA_FILE', __DIR__ . '/data.json');

function loadRecipes(): array {
    if (!file_exists(DATA_FILE)) return [];
    return json_decode(file_get_contents(DATA_FILE), true) ?? [];
}

function sortRecipes(array $recipes, string $sortBy, string $order='asc'): array {
    $allowed = ['title','author','category','difficulty','prep_time','created_at','updated_at'];
    if (!in_array($sortBy,$allowed,true)) $sortBy='created_at';
    usort($recipes, function($a,$b) use($sortBy,$order){
        $valA = $a[$sortBy] ?? '';
        $valB = $b[$sortBy] ?? '';
        $cmp = is_numeric($valA) && is_numeric($valB) ? $valA <=> $valB : strcmp((string)$valA,(string)$valB);
        return $order==='desc' ? -$cmp : $cmp;
    });
    return $recipes;
}

function labelMap(array $map, string $key): string {
    return $map[$key] ?? $key;
}

$categoryLabels = ['appetizer'=>'Закуска','main'=>'Основное блюдо','dessert'=>'Десерт','drink'=>'Напиток','salad'=>'Салат','soup'=>'Суп'];
$difficultyLabels = ['easy'=>'Легко','medium'=>'Средне','hard'=>'Сложно'];
$tagLabels = ['vegetarian'=>'Вегетарианское','vegan'=>'Веганское','gluten_free'=>'Без глютена','spicy'=>'Острое','quick'=>'Быстрое','healthy'=>'Здоровое'];

$sortBy = $_GET['sort'] ?? 'created_at';
$order = $_GET['order'] ?? 'desc';
$nextOrder = $order==='asc' ? 'desc' : 'asc';

$recipes = sortRecipes(loadRecipes(), $sortBy, $order);

function sortUrl(string $field, string $current, string $next): string {
    return "?sort={$field}&order=" . ($current === $field ? $next : 'asc');
}

function sortIcon(string $field, string $current, string $order): string {
    return $current === $field ? ($order==='asc'?' ▲':' ▼') : '';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🍳 Все рецепты</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>🍳 Управление рецептами</h1>
    <nav>
        <a href="index.php">Добавить рецепт</a>
        <a href="view.php" class="active">Все рецепты</a>
    </nav>
</header>
<main>
<h2>Все рецепты (<?= count($recipes) ?>)</h2>

<?php if(empty($recipes)): ?>
<div class="alert alert-info">
    Пока нет ни одного рецепта. <a href="index.php">Добавьте первый!</a>
</div>
<?php else: ?>
<div class="table-wrapper">
<table>
<thead>
<tr>
<th>#</th>
<th><a href="<?= sortUrl('title',$sortBy,$nextOrder) ?>">Название<?= sortIcon('title',$sortBy,$order) ?></a></th>
<th><a href="<?= sortUrl('author',$sortBy,$nextOrder) ?>">Автор<?= sortIcon('author',$sortBy,$order) ?></a></th>
<th><a href="<?= sortUrl('category',$sortBy,$nextOrder) ?>">Категория<?= sortIcon('category',$sortBy,$order) ?></a></th>
<th><a href="<?= sortUrl('difficulty',$sortBy,$nextOrder) ?>">Сложность<?= sortIcon('difficulty',$sortBy,$order) ?></a></th>
<th><a href="<?= sortUrl('prep_time',$sortBy,$nextOrder) ?>">Время (мин.)<?= sortIcon('prep_time',$sortBy,$order) ?></a></th>
<th><a href="<?= sortUrl('created_at',$sortBy,$nextOrder) ?>">Дата<?= sortIcon('created_at',$sortBy,$order) ?></a></th>
<th>Теги</th>
</tr>
</thead>
<tbody>
<?php foreach($recipes as $i=>$r): ?>
<tr>
<td><?= $i+1 ?></td>
<td><strong><?= htmlspecialchars($r['title'] ?? '') ?></strong></td>
<td><?= htmlspecialchars($r['author'] ?? '') ?></td>
<td><?= labelMap($categoryLabels,$r['category']??'') ?></td>
<td><span class="badge badge-<?= $r['difficulty']??'easy' ?>"><?= labelMap($difficultyLabels,$r['difficulty']??'') ?></span></td>
<td><?= (int)($r['prep_time']??0) ?></td>
<td><?= htmlspecialchars($r['created_at']??'') ?></td>
<td>
<?php foreach($r['tags']??[] as $tag): ?>
<span class="tag"><?= htmlspecialchars(labelMap($tagLabels,$tag)) ?></span>
<?php endforeach; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
</main>
<footer>
<p>&copy; <?= date('Y') ?> Управление рецептами — Лабораторная работа №6</p>
</footer>
</body>
</html>