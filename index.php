<?php
require __DIR__ . '/api/data.php';

try {
    $data = read_data();
} catch (Throwable $err) {
    http_response_code(500);
    echo 'Ошибка загрузки данных: ' . htmlspecialchars($err->getMessage());
    exit;
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$base = '/practice';

$hero       = $data['hero'];
$team       = $data['team'];
$timeline   = $data['timeline'];
$directions = $data['directions'];
$vacancies  = $data['vacancies'];
$perks      = $data['perks'];
$offices    = $data['offices'];
$clients    = $data['clients'];
$contact    = $data['contact'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Работа в TravelLine — вакансии и команда</title>
    <link rel="stylesheet" href="<?= $base ?>/style/main.css">
</head>
<body>

<header class="topbar">
    <div class="container topbar__inner">
        <a href="#hero" class="brand">
            <span class="brand__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22">
                    <rect x="2" y="2" width="9" height="9" rx="2"></rect>
                    <rect x="13" y="2" width="9" height="9" rx="2"></rect>
                    <rect x="2" y="13" width="9" height="9" rx="2"></rect>
                    <rect x="13" y="13" width="9" height="9" rx="2"></rect>
                </svg>
            </span>
            <span class="brand__name">TRAVELLINE</span>
        </a>
        <nav class="topbar__nav">
            <a href="#hero">О TravelLine</a>
            <a href="#timeline">Наши инструменты</a>
            <a href="#team">Команда</a>
            <a href="#directions">Направления</a>
        </nav>
        <a href="#vacancies" class="nav-cta">Вакансии</a>
    </div>
</header>

<section id="hero" class="hero">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container hero__inner">
        <h1 class="hero__title"><?= e($hero['subtitle']) ?></h1>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <p class="stats-eyebrow"><?= e($hero['since']) ?></p>
        <div class="stats">
            <?php foreach ($hero['stats'] as $stat): ?>
                <div class="stats__item">
                    <div class="stats__value"><?= e($stat['value']) ?></div>
                    <div class="stats__label"><?= e($stat['label']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="team" class="section">
    <div class="container">
        <h2 class="section__title"><?= e($team['sectionTitle']) ?></h2>
        <p class="section__subtitle"><?= e($team['sectionSubtitle']) ?></p>
    </div>
    <div class="team-marquee">
        <div class="team-marquee__track">
            <?php $members = array_merge($team['members'], $team['members']); ?>
            <?php foreach ($members as $member): ?>
                <article class="card-person">
                    <div class="card-person__photo">
                        <img src="<?= $base . e($member['photo']) ?>" alt="<?= e($member['name']) ?>" loading="lazy">
                    </div>
                    <div class="card-person__body">
                        <h3 class="card-person__name"><?= e($member['name']) ?></h3>
                        <p class="card-person__position"><?= e($member['position']) ?></p>
                        <div class="card-person__socials">
                            <?php if (!empty($member['telegram'])): ?>
                                <a href="<?= e($member['telegram']) ?>" target="_blank" rel="noopener">Telegram</a>
                            <?php endif; ?>
                            <?php if (!empty($member['vk'])): ?>
                                <a href="<?= e($member['vk']) ?>" target="_blank" rel="noopener">VK</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="timeline" class="section section--alt">
    <div class="container">
        <h2 class="section__title"><?= e($timeline['sectionTitle']) ?></h2>
    </div>
    <div class="htimeline">
        <div class="htimeline__track">
            <?php foreach ($timeline['items'] as $item): ?>
                <div class="htimeline__item">
                    <div class="htimeline__card">
                        <div class="htimeline__head">
                            <h3 class="htimeline__name"><?= e($item['name']) ?></h3>
                            <span class="badge"><?= e($item['badge']) ?></span>
                        </div>
                        <p class="htimeline__desc"><?= e($item['description']) ?></p>
                    </div>
                    <div class="htimeline__marker"><span class="htimeline__dot"></span></div>
                    <div class="htimeline__year"><?= e($item['year']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="directions" class="section">
    <div class="container">
        <h2 class="section__title"><?= e($directions['sectionTitle']) ?></h2>

        <div class="directions-grid">
            <?php foreach ($directions['items'] as $dir): ?>
                <article class="card-direction">
                    <h3 class="card-direction__title"><?= e($dir['title']) ?></h3>
                    <ul class="tech-list">
                        <?php foreach ($dir['technologies'] as $tech): ?>
                            <li class="tech-list__item"><?= e($tech) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="card-direction__desc"><?= e($dir['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="vacancies" class="section section--alt">
    <div class="container">
        <h2 class="section__title"><?= e($vacancies['sectionTitle']) ?></h2>

        <div class="vacancy-list">
            <?php foreach ($vacancies['items'] as $vac): ?>
                <a class="vacancy" href="<?= e($vac['url']) ?>" target="_blank" rel="noopener">
                    <span class="vacancy__title"><?= e($vac['title']) ?></span>
                    <span class="vacancy__format"><?= e($vac['format']) ?></span>
                    <span class="vacancy__arrow" aria-hidden="true">→</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="offices" class="section">
    <div class="container">
        <h2 class="section__title"><?= e($offices['sectionTitle']) ?></h2>
        <p class="section__subtitle"><?= e($offices['subtitle']) ?></p>

        <div class="office-grid">
            <?php foreach ($offices['items'] as $office): ?>
                <article class="card-office">
                    <div class="card-office__photo">
                        <img src="<?= $base . e($office['photo']) ?>" alt="<?= e($office['city']) ?>" loading="lazy">
                    </div>
                    <h3 class="card-office__city"><?= e($office['city']) ?></h3>
                    <p class="card-office__desc"><?= e($office['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="perks" class="section section--alt">
    <div class="container">
        <h2 class="section__title"><?= e($perks['sectionTitle']) ?></h2>

        <div class="perks-grid">
            <?php foreach ($perks['items'] as $perk): ?>
                <article class="card-perk">
                    <h3 class="card-perk__title"><?= e($perk['title']) ?></h3>
                    <p class="card-perk__desc"><?= e($perk['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="clients" class="section">
    <div class="container">
        <h2 class="section__title"><?= e($clients['sectionTitle']) ?></h2>
    </div>
    <div class="marquee">
        <div class="marquee__track">
            <?php $logos = array_merge($clients['logos'], $clients['logos']); ?>
            <?php foreach ($logos as $logo): ?>
                <div class="marquee__item">
                    <img src="<?= $base . e($logo['logo']) ?>" alt="<?= e($logo['name']) ?>" loading="lazy">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="contact" class="section section--alt">
    <div class="container">
        <h2 class="section__title"><?= e($contact['title']) ?></h2>
        <p class="section__subtitle"><?= e($contact['subtitle']) ?></p>

        <div class="contact-layout">
            <form class="contact-form" onsubmit="return false">
                <label class="field">
                    <span class="field__label">Имя</span>
                    <input class="field__input" type="text" name="name" placeholder="Как тебя зовут?">
                </label>
                <label class="field">
                    <span class="field__label">Контакт</span>
                    <input class="field__input" type="text" name="contact" placeholder="Telegram или e-mail">
                </label>
                <label class="field">
                    <span class="field__label">Направление</span>
                    <select class="field__input" name="direction">
                        <option>Backend</option>
                        <option>Frontend</option>
                        <option>Тестирование</option>
                        <option>Аналитика</option>
                        <option>Другое</option>
                    </select>
                </label>
                <button class="btn" type="submit"><?= e($contact['buttonText']) ?></button>
            </form>

            <div class="contact-media">
                <?php $ext = strtolower(pathinfo($contact['image'], PATHINFO_EXTENSION)); ?>
                <?php if (in_array($ext, ['mp4', 'webm', 'ogg'])): ?>
                    <video src="<?= $base . e($contact['image']) ?>" autoplay muted loop playsinline></video>
                <?php else: ?>
                    <img src="<?= $base . e($contact['image']) ?>" alt="" loading="lazy">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container footer__inner">
        <span class="footer__brand">TRAVELLINE</span>
        <p class="footer__copy">© ООО «ТРЭВЕЛ ЛАЙН СИСТЕМС». 2008—2026</p>
        <a href="<?= $base ?>/admin/admin.php" class="footer__admin">Админ-панель</a>
    </div>
</footer>
</body>
</html>