<?php
require __DIR__ . '/../api/data.php';

function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function split_techs(string $raw): array
{
    $parts = array_map('trim', explode(',', $raw));
    return array_values(array_filter($parts, fn($x) => $x !== ''));
}
function join_techs(array $techs): string
{
    return implode(', ', $techs);
}

$base = '/practice';

$data    = read_data();
$error   = '';
$saved   = isset($_GET['saved']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        switch ($action) {

            case 'hero_text':
                $data['hero']['title']    = require_text($_POST['title'] ?? '', 'Заголовок');
                $data['hero']['subtitle'] = require_text($_POST['subtitle'] ?? '', 'Подзаголовок');
                $data['hero']['since']    = trim($_POST['since'] ?? '');
                break;

            case 'stat_add':
                $data['hero']['stats'] = add_item($data['hero']['stats'], [
                    'value' => require_text($_POST['value'] ?? '', 'Цифра'),
                    'label' => trim($_POST['label'] ?? ''),
                ]);
                break;
            case 'stat_update':
                $data['hero']['stats'] = update_item($data['hero']['stats'], (int)$_POST['id'], [
                    'value' => require_text($_POST['value'] ?? '', 'Цифра'),
                    'label' => trim($_POST['label'] ?? ''),
                ]);
                break;
            case 'stat_delete':
                $data['hero']['stats'] = delete_item($data['hero']['stats'], (int)$_POST['id']);
                break;

            case 'team_add':
                $data['team']['members'] = add_item($data['team']['members'], [
                    'name'     => require_text($_POST['name'] ?? '', 'Имя'),
                    'position' => trim($_POST['position'] ?? ''),
                    'photo'    => trim($_POST['photo'] ?? '/image/team/placeholder.svg'),
                    'telegram' => trim($_POST['telegram'] ?? ''),
                    'vk'       => trim($_POST['vk'] ?? ''),
                ]);
                break;
            case 'team_update':
                $data['team']['members'] = update_item($data['team']['members'], (int)$_POST['id'], [
                    'name'     => require_text($_POST['name'] ?? '', 'Имя'),
                    'position' => trim($_POST['position'] ?? ''),
                    'photo'    => trim($_POST['photo'] ?? ''),
                    'telegram' => trim($_POST['telegram'] ?? ''),
                    'vk'       => trim($_POST['vk'] ?? ''),
                ]);
                break;
            case 'team_delete':
                $data['team']['members'] = delete_item($data['team']['members'], (int)$_POST['id']);
                break;

            case 'timeline_add':
                $data['timeline']['items'] = add_item($data['timeline']['items'], [
                    'year'        => require_text($_POST['year'] ?? '', 'Год'),
                    'name'        => require_text($_POST['name'] ?? '', 'Название'),
                    'badge'       => trim($_POST['badge'] ?? ''),
                    'description' => trim($_POST['description'] ?? ''),
                ]);
                break;
            case 'timeline_update':
                $data['timeline']['items'] = update_item($data['timeline']['items'], (int)$_POST['id'], [
                    'year'        => require_text($_POST['year'] ?? '', 'Год'),
                    'name'        => require_text($_POST['name'] ?? '', 'Название'),
                    'badge'       => trim($_POST['badge'] ?? ''),
                    'description' => trim($_POST['description'] ?? ''),
                ]);
                break;
            case 'timeline_delete':
                $data['timeline']['items'] = delete_item($data['timeline']['items'], (int)$_POST['id']);
                break;

            case 'vacancy_add':
                $data['vacancies']['items'] = add_item($data['vacancies']['items'], [
                    'title'  => require_text($_POST['title'] ?? '', 'Название вакансии'),
                    'format' => trim($_POST['format'] ?? ''),
                    'url'    => trim($_POST['url'] ?? ''),
                ]);
                break;
            case 'vacancy_update':
                $data['vacancies']['items'] = update_item($data['vacancies']['items'], (int)$_POST['id'], [
                    'title'  => require_text($_POST['title'] ?? '', 'Название вакансии'),
                    'format' => trim($_POST['format'] ?? ''),
                    'url'    => trim($_POST['url'] ?? ''),
                ]);
                break;
            case 'vacancy_delete':
                $data['vacancies']['items'] = delete_item($data['vacancies']['items'], (int)$_POST['id']);
                break;

            case 'direction_add':
                $data['directions']['items'] = add_item($data['directions']['items'], [
                    'title'        => require_text($_POST['title'] ?? '', 'Название направления'),
                    'technologies' => split_techs($_POST['technologies'] ?? ''),
                    'description'  => trim($_POST['description'] ?? ''),
                ]);
                break;
            case 'direction_update':
                $data['directions']['items'] = update_item($data['directions']['items'], (int)$_POST['id'], [
                    'title'        => require_text($_POST['title'] ?? '', 'Название направления'),
                    'technologies' => split_techs($_POST['technologies'] ?? ''),
                    'description'  => trim($_POST['description'] ?? ''),
                ]);
                break;
            case 'direction_delete':
                $data['directions']['items'] = delete_item($data['directions']['items'], (int)$_POST['id']);
                break;

            case 'office_add':
                $data['offices']['items'] = add_item($data['offices']['items'], [
                    'city'        => require_text($_POST['city'] ?? '', 'Город'),
                    'description' => trim($_POST['description'] ?? ''),
                    'photo'       => trim($_POST['photo'] ?? '/image/office/placeholder.svg'),
                ]);
                break;
            case 'office_update':
                $data['offices']['items'] = update_item($data['offices']['items'], (int)$_POST['id'], [
                    'city'        => require_text($_POST['city'] ?? '', 'Город'),
                    'description' => trim($_POST['description'] ?? ''),
                    'photo'       => trim($_POST['photo'] ?? ''),
                ]);
                break;
            case 'office_delete':
                $data['offices']['items'] = delete_item($data['offices']['items'], (int)$_POST['id']);
                break;

            case 'perk_add':
                $data['perks']['items'] = add_item($data['perks']['items'], [
                    'title'       => require_text($_POST['title'] ?? '', 'Заголовок'),
                    'description' => trim($_POST['description'] ?? ''),
                ]);
                break;
            case 'perk_update':
                $data['perks']['items'] = update_item($data['perks']['items'], (int)$_POST['id'], [
                    'title'       => require_text($_POST['title'] ?? '', 'Заголовок'),
                    'description' => trim($_POST['description'] ?? ''),
                ]);
                break;
            case 'perk_delete':
                $data['perks']['items'] = delete_item($data['perks']['items'], (int)$_POST['id']);
                break;

            case 'client_add':
                $data['clients']['logos'] = add_item($data['clients']['logos'], [
                    'name' => require_text($_POST['name'] ?? '', 'Название клиента'),
                    'logo' => trim($_POST['logo'] ?? '/image/clients/placeholder.svg'),
                ]);
                break;
            case 'client_update':
                $data['clients']['logos'] = update_item($data['clients']['logos'], (int)$_POST['id'], [
                    'name' => require_text($_POST['name'] ?? '', 'Название клиента'),
                    'logo' => trim($_POST['logo'] ?? ''),
                ]);
                break;
            case 'client_delete':
                $data['clients']['logos'] = delete_item($data['clients']['logos'], (int)$_POST['id']);
                break;

            case 'contact_text':
                $data['contact']['title']      = require_text($_POST['title'] ?? '', 'Заголовок');
                $data['contact']['subtitle']   = trim($_POST['subtitle'] ?? '');
                $data['contact']['buttonText'] = require_text($_POST['buttonText'] ?? '', 'Текст кнопки');
                $data['contact']['image']      = trim($_POST['image'] ?? '');
                break;

            default:
                throw new RuntimeException('Неизвестное действие');
        }

        write_data($data);

        header('Location: ?saved=1');
        exit;

    } catch (Throwable $err) {
        $error = $err->getMessage();
    }
}

$hero      = $data['hero'];
$team      = $data['team'];
$timeline  = $data['timeline'];
$vacancies = $data['vacancies'];
$directions = $data['directions'];
$offices    = $data['offices'];
$perks      = $data['perks'];
$clients    = $data['clients'];
$contact    = $data['contact'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель — TL:TECH</title>
    <link rel="stylesheet" href="<?= $base ?>/admin/admin.css">
</head>
<body>

<header class="admin-top">
    <div class="admin-container admin-top__inner">
        <span class="admin-top__title">Админ-панель</span>
        <nav class="admin-nav">
            <a href="#hero">Hero</a>
            <a href="#team">Команда</a>
            <a href="#timeline">Платформа</a>
            <a href="#vacancies">Вакансии</a>
            <a href="#directions">Направления</a>
            <a href="#offices">Офисы</a>
            <a href="#perks">Плюшки</a>
            <a href="#clients">Клиенты</a>
            <a href="#contact">Контакты</a>
        </nav>
        <a class="admin-top__link" href="<?= $base ?>/" target="_blank">Открыть сайт ↗</a>
    </div>
</header>

<main class="admin-container">
    <?php if ($saved): ?>
        <div class="banner banner--ok js-banner">Изменения сохранены ✓</div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="banner banner--err">Ошибка: <?= e($error) ?></div>
    <?php endif; ?>

    <section id="hero" class="block">
        <h2 class="block__title">Hero — шапка</h2>

        <form class="card" method="post" action="">
            <input type="hidden" name="action" value="hero_text">
            <label class="field">Заголовок (большой текст)
                <input class="input" name="subtitle" value="<?= e($hero['subtitle']) ?>">
            </label>
            <div class="grid2">
                <label class="field">Надпись над заголовком
                    <input class="input" name="title" value="<?= e($hero['title']) ?>">
                </label>
                <label class="field">Текст «с ... года»
                    <input class="input" name="since" value="<?= e($hero['since']) ?>">
                </label>
            </div>
            <button class="btn btn--save">Сохранить тексты</button>
        </form>

        <h3 class="block__sub">Цифры статистики</h3>
        <?php foreach ($hero['stats'] as $stat): ?>
            <div class="row">
                <form class="card card--row" method="post" action="">
                    <input type="hidden" name="action" value="stat_update">
                    <input type="hidden" name="id" value="<?= e($stat['id']) ?>">
                    <div class="grid2">
                        <label class="field">Цифра
                            <input class="input" name="value" value="<?= e($stat['value']) ?>">
                        </label>
                        <label class="field">Подпись
                            <input class="input" name="label" value="<?= e($stat['label']) ?>">
                        </label>
                    </div>
                    <button class="btn btn--save">Сохранить</button>
                </form>
                <form method="post" action="" class="js-delete">
                    <input type="hidden" name="action" value="stat_delete">
                    <input type="hidden" name="id" value="<?= e($stat['id']) ?>">
                    <button class="btn btn--del">Удалить</button>
                </form>
            </div>
        <?php endforeach; ?>

        <form class="card card--add" method="post" action="">
            <input type="hidden" name="action" value="stat_add">
            <div class="grid2">
                <label class="field">Цифра
                    <input class="input" name="value" placeholder="например, 300+">
                </label>
                <label class="field">Подпись
                    <input class="input" name="label" placeholder="например, сотрудников">
                </label>
            </div>
            <button class="btn btn--add">+ Добавить цифру</button>
        </form>
    </section>

    <section id="team" class="block">
        <h2 class="block__title">Команда</h2>

        <?php foreach ($team['members'] as $m): ?>
            <div class="row">
                <form class="card card--row" method="post" action="">
                    <input type="hidden" name="action" value="team_update">
                    <input type="hidden" name="id" value="<?= e($m['id']) ?>">
                    <div class="grid2">
                        <label class="field">Имя
                            <input class="input" name="name" value="<?= e($m['name']) ?>">
                        </label>
                        <label class="field">Должность
                            <input class="input" name="position" value="<?= e($m['position']) ?>">
                        </label>
                        <label class="field">Фото (путь к файлу)
                            <input class="input" name="photo" value="<?= e($m['photo']) ?>">
                        </label>
                        <label class="field">Telegram (ссылка)
                            <input class="input" name="telegram" value="<?= e($m['telegram']) ?>">
                        </label>
                        <label class="field">VK (ссылка)
                            <input class="input" name="vk" value="<?= e($m['vk']) ?>">
                        </label>
                    </div>
                    <button class="btn btn--save">Сохранить</button>
                </form>
                <form method="post" action="" class="js-delete">
                    <input type="hidden" name="action" value="team_delete">
                    <input type="hidden" name="id" value="<?= e($m['id']) ?>">
                    <button class="btn btn--del">Удалить</button>
                </form>
            </div>
        <?php endforeach; ?>

        <form class="card card--add" method="post" action="">
            <input type="hidden" name="action" value="team_add">
            <div class="grid2">
                <label class="field">Имя
                    <input class="input" name="name" placeholder="Имя Фамилия">
                </label>
                <label class="field">Должность
                    <input class="input" name="position" placeholder="например, инженер-программист">
                </label>
                <label class="field">Фото (путь)
                    <input class="input" name="photo" placeholder="/image/team/ivan.jpg">
                </label>
                <label class="field">Telegram
                    <input class="input" name="telegram" placeholder="https://t.me/...">
                </label>
                <label class="field">VK
                    <input class="input" name="vk" placeholder="https://vk.com/...">
                </label>
            </div>
            <button class="btn btn--add">+ Добавить сотрудника</button>
        </form>
    </section>

    <section id="timeline" class="block">
        <h2 class="block__title">Развиваем платформу (таймлайн)</h2>

        <?php foreach ($timeline['items'] as $t): ?>
            <div class="row">
                <form class="card card--row" method="post" action="">
                    <input type="hidden" name="action" value="timeline_update">
                    <input type="hidden" name="id" value="<?= e($t['id']) ?>">
                    <div class="grid3">
                        <label class="field">Год
                            <input class="input" name="year" value="<?= e($t['year']) ?>">
                        </label>
                        <label class="field">Название
                            <input class="input" name="name" value="<?= e($t['name']) ?>">
                        </label>
                        <label class="field">Метка (B2B/B2C)
                            <input class="input" name="badge" value="<?= e($t['badge']) ?>">
                        </label>
                    </div>
                    <label class="field">Описание
                        <textarea class="input" name="description" rows="2"><?= e($t['description']) ?></textarea>
                    </label>
                    <button class="btn btn--save">Сохранить</button>
                </form>
                <form method="post" action="" class="js-delete">
                    <input type="hidden" name="action" value="timeline_delete">
                    <input type="hidden" name="id" value="<?= e($t['id']) ?>">
                    <button class="btn btn--del">Удалить</button>
                </form>
            </div>
        <?php endforeach; ?>

        <form class="card card--add" method="post" action="">
            <input type="hidden" name="action" value="timeline_add">
            <div class="grid3">
                <label class="field">Год<input class="input" name="year" placeholder="2025"></label>
                <label class="field">Название<input class="input" name="name" placeholder="Новый продукт"></label>
                <label class="field">Метка<input class="input" name="badge" placeholder="B2B"></label>
            </div>
            <label class="field">Описание
                <textarea class="input" name="description" rows="2" placeholder="Краткое описание продукта"></textarea>
            </label>
            <button class="btn btn--add">+ Добавить запись</button>
        </form>
    </section>

    <section id="vacancies" class="block">
        <h2 class="block__title">Вакансии</h2>

        <?php foreach ($vacancies['items'] as $v): ?>
            <div class="row">
                <form class="card card--row" method="post" action="">
                    <input type="hidden" name="action" value="vacancy_update">
                    <input type="hidden" name="id" value="<?= e($v['id']) ?>">
                    <div class="grid3">
                        <label class="field">Название
                            <input class="input" name="title" value="<?= e($v['title']) ?>">
                        </label>
                        <label class="field">Формат
                            <input class="input" name="format" value="<?= e($v['format']) ?>">
                        </label>
                        <label class="field">Ссылка (hh.ru)
                            <input class="input" name="url" value="<?= e($v['url']) ?>">
                        </label>
                    </div>
                    <button class="btn btn--save">Сохранить</button>
                </form>
                <form method="post" action="" class="js-delete">
                    <input type="hidden" name="action" value="vacancy_delete">
                    <input type="hidden" name="id" value="<?= e($v['id']) ?>">
                    <button class="btn btn--del">Удалить</button>
                </form>
            </div>
        <?php endforeach; ?>

        <form class="card card--add" method="post" action="">
            <input type="hidden" name="action" value="vacancy_add">
            <div class="grid3">
                <label class="field">Название<input class="input" name="title" placeholder="Python Developer"></label>
                <label class="field">Формат<input class="input" name="format" placeholder="удалённо"></label>
                <label class="field">Ссылка<input class="input" name="url" placeholder="https://hh.ru/..."></label>
            </div>
            <button class="btn btn--add">+ Добавить вакансию</button>
        </form>
    </section>

    <section id="directions" class="block">
        <h2 class="block__title">Направления</h2>

        <?php foreach ($directions['items'] as $d): ?>
            <div class="row">
                <form class="card card--row" method="post" action="">
                    <input type="hidden" name="action" value="direction_update">
                    <input type="hidden" name="id" value="<?= e($d['id']) ?>">
                    <label class="field">Название направления
                        <input class="input" name="title" value="<?= e($d['title']) ?>">
                    </label>
                    <label class="field">Технологии (через запятую)
                        <input class="input" name="technologies" value="<?= e(join_techs($d['technologies'])) ?>">
                    </label>
                    <label class="field">Описание
                        <textarea class="input" name="description" rows="2"><?= e($d['description']) ?></textarea>
                    </label>
                    <button class="btn btn--save">Сохранить</button>
                </form>
                <form method="post" action="" class="js-delete">
                    <input type="hidden" name="action" value="direction_delete">
                    <input type="hidden" name="id" value="<?= e($d['id']) ?>">
                    <button class="btn btn--del">Удалить</button>
                </form>
            </div>
        <?php endforeach; ?>

        <form class="card card--add" method="post" action="">
            <input type="hidden" name="action" value="direction_add">
            <label class="field">Название направления
                <input class="input" name="title" placeholder="например, DevOps">
            </label>
            <label class="field">Технологии (через запятую)
                <input class="input" name="technologies" placeholder="Docker, Kubernetes, CI/CD">
            </label>
            <label class="field">Описание
                <textarea class="input" name="description" rows="2" placeholder="Чем занимается направление"></textarea>
            </label>
            <button class="btn btn--add">+ Добавить направление</button>
        </form>
    </section>

    <section id="offices" class="block">
        <h2 class="block__title">Офисы</h2>

        <?php foreach ($offices['items'] as $o): ?>
            <div class="row">
                <form class="card card--row" method="post" action="">
                    <input type="hidden" name="action" value="office_update">
                    <input type="hidden" name="id" value="<?= e($o['id']) ?>">
                    <div class="grid2">
                        <label class="field">Город
                            <input class="input" name="city" value="<?= e($o['city']) ?>">
                        </label>
                        <label class="field">Фото (путь к файлу)
                            <input class="input" name="photo" value="<?= e($o['photo']) ?>">
                        </label>
                    </div>
                    <label class="field">Описание
                        <textarea class="input" name="description" rows="2"><?= e($o['description']) ?></textarea>
                    </label>
                    <button class="btn btn--save">Сохранить</button>
                </form>
                <form method="post" action="" class="js-delete">
                    <input type="hidden" name="action" value="office_delete">
                    <input type="hidden" name="id" value="<?= e($o['id']) ?>">
                    <button class="btn btn--del">Удалить</button>
                </form>
            </div>
        <?php endforeach; ?>

        <form class="card card--add" method="post" action="">
            <input type="hidden" name="action" value="office_add">
            <div class="grid2">
                <label class="field">Город<input class="input" name="city" placeholder="например, Москва"></label>
                <label class="field">Фото (путь)<input class="input" name="photo" placeholder="/image/office/msk.jpg"></label>
            </div>
            <label class="field">Описание
                <textarea class="input" name="description" rows="2" placeholder="Короткое описание офиса"></textarea>
            </label>
            <button class="btn btn--add">+ Добавить офис</button>
        </form>
    </section>

    <section id="perks" class="block">
        <h2 class="block__title">Плюшки и всё такое</h2>

        <?php foreach ($perks['items'] as $p): ?>
            <div class="row">
                <form class="card card--row" method="post" action="">
                    <input type="hidden" name="action" value="perk_update">
                    <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                    <label class="field">Заголовок
                        <input class="input" name="title" value="<?= e($p['title']) ?>">
                    </label>
                    <label class="field">Описание
                        <textarea class="input" name="description" rows="2"><?= e($p['description']) ?></textarea>
                    </label>
                    <button class="btn btn--save">Сохранить</button>
                </form>
                <form method="post" action="" class="js-delete">
                    <input type="hidden" name="action" value="perk_delete">
                    <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                    <button class="btn btn--del">Удалить</button>
                </form>
            </div>
        <?php endforeach; ?>

        <form class="card card--add" method="post" action="">
            <input type="hidden" name="action" value="perk_add">
            <label class="field">Заголовок
                <input class="input" name="title" placeholder="например, Гибкий график">
            </label>
            <label class="field">Описание
                <textarea class="input" name="description" rows="2" placeholder="Описание бонуса"></textarea>
            </label>
            <button class="btn btn--add">+ Добавить плюшку</button>
        </form>
    </section>

    <section id="clients" class="block">
        <h2 class="block__title">Логотипы клиентов</h2>

        <?php foreach ($clients['logos'] as $c): ?>
            <div class="row">
                <form class="card card--row" method="post" action="">
                    <input type="hidden" name="action" value="client_update">
                    <input type="hidden" name="id" value="<?= e($c['id']) ?>">
                    <div class="grid2">
                        <label class="field">Название
                            <input class="input" name="name" value="<?= e($c['name']) ?>">
                        </label>
                        <label class="field">Логотип (путь к файлу)
                            <input class="input" name="logo" value="<?= e($c['logo']) ?>">
                        </label>
                    </div>
                    <button class="btn btn--save">Сохранить</button>
                </form>
                <form method="post" action="" class="js-delete">
                    <input type="hidden" name="action" value="client_delete">
                    <input type="hidden" name="id" value="<?= e($c['id']) ?>">
                    <button class="btn btn--del">Удалить</button>
                </form>
            </div>
        <?php endforeach; ?>

        <form class="card card--add" method="post" action="">
            <input type="hidden" name="action" value="client_add">
            <div class="grid2">
                <label class="field">Название<input class="input" name="name" placeholder="например, Островок"></label>
                <label class="field">Логотип (путь)<input class="input" name="logo" placeholder="/image/clients/ostrovok.svg"></label>
            </div>
            <button class="btn btn--add">+ Добавить клиента</button>
        </form>
    </section>

    <section id="contact" class="block">
        <h2 class="block__title">Контактная форма (тексты)</h2>

        <form class="card" method="post" action="">
            <input type="hidden" name="action" value="contact_text">
            <label class="field">Заголовок
                <input class="input" name="title" value="<?= e($contact['title']) ?>">
            </label>
            <label class="field">Подзаголовок
                <input class="input" name="subtitle" value="<?= e($contact['subtitle']) ?>">
            </label>
            <label class="field">Текст кнопки
                <input class="input" name="buttonText" value="<?= e($contact['buttonText']) ?>">
            </label>
            <label class="field">Картинка / гифка / видео (путь к файлу)
                <input class="input" name="image" value="<?= e($contact['image'] ?? '') ?>" placeholder="/image/contact/hello.mp4">
            </label>
            <button class="btn btn--save">Сохранить тексты</button>
        </form>
    </section>

</main>

<script src="<?= $base ?>/admin/admin.js"></script>
</body>
</html>