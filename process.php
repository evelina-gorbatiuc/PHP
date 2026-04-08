<?php
session_start();
require_once __DIR__ . '/validators.php';

define('DATA_FILE', __DIR__ . '/data.json');

function redirectBack(): never {
    header('Location: index6.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirectBack();

// Получаем данные
$data = [
    'title' => $_POST['title'] ?? '',
    'author'=> $_POST['author'] ?? '',
    'category'=> $_POST['category'] ?? '',
    'difficulty'=> $_POST['difficulty'] ?? '',
    'prep_time'=> $_POST['prep_time'] ?? '',
    'created_at'=> $_POST['created_at'] ?? '',
    'ingredients'=> $_POST['ingredients'] ?? '',
    'instructions'=> $_POST['instructions'] ?? '',
    'tags'=> $_POST['tags'] ?? [],
];

// Очищаем строки
function clean(string $s): string { return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8'); }

// Валидация
$validator = new FormValidator();
$validator->addRule('title', new RequiredValidator())->addRule('title', new MinLengthValidator(3))->addRule('title', new MaxLengthValidator(100));
$validator->addRule('author', new RequiredValidator())->addRule('author', new MinLengthValidator(2))->addRule('author', new MaxLengthValidator(50));
$validator->addRule('category', new RequiredValidator())->addRule('category', new EnumValidator(['appetizer','main','dessert','drink','salad','soup']));
$validator->addRule('difficulty', new RequiredValidator())->addRule('difficulty', new EnumValidator(['easy','medium','hard']));
$validator->addRule('prep_time', new RequiredValidator())->addRule('prep_time', new RangeValidator(1,1440));
$validator->addRule('created_at', new RequiredValidator())->addRule('created_at', new DateValidator());
$validator->addRule('ingredients', new RequiredValidator())->addRule('ingredients', new MinLengthValidator(10));
$validator->addRule('instructions', new RequiredValidator())->addRule('instructions', new MinLengthValidator(20));

$labels = [
    'title'=>'Название', 'author'=>'Автор', 'category'=>'Категория', 'difficulty'=>'Сложность',
    'prep_time'=>'Время', 'created_at'=>'Дата', 'ingredients'=>'Ингредиенты', 'instructions'=>'Инструкция'
];

$errors = $validator->validate($data, $labels);
if ($errors) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;
    redirectBack();
}

// Подготавливаем запись
$recipe = [
    'id' => uniqid('recipe_', true),
    'title'=> clean($data['title']),
    'author'=> clean($data['author']),
    'category'=> clean($data['category']),
    'difficulty'=> clean($data['difficulty']),
    'prep_time'=> (int)$data['prep_time'],
    'created_at'=> clean($data['created_at']),
    'updated_at'=> date('Y-m-d H:i:s'),
    'ingredients'=> clean($data['ingredients']),
    'instructions'=> clean($data['instructions']),
    'tags'=> array_map('clean', is_array($data['tags'])?$data['tags']:[]),
];

// Читаем существующие данные
$recipes = file_exists(DATA_FILE) ? json_decode(file_get_contents(DATA_FILE), true) ?? [] : [];
$recipes[] = $recipe;

// Сохраняем
file_put_contents(DATA_FILE, json_encode($recipes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

$_SESSION['success'] = "Рецепт «{$recipe['title']}» сохранён!";
redirectBack();