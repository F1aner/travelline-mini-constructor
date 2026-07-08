<?php
const DB_HOST = '127.0.0.1';
const DB_NAME = 'tltech';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

function read_list(PDO $db, string $table, array $columns): array
{
    $cols = implode(', ', array_map(fn($c) => "`$c`", array_merge(['id'], $columns)));
    $rows = $db->query("SELECT $cols FROM `$table` ORDER BY id")->fetchAll();
    foreach ($rows as &$r) {
        $r['id'] = (int)$r['id'];
    }
    return $rows;
}

function read_data(): array
{
    $db = db();
    $hero    = $db->query("SELECT title, subtitle, `since` FROM hero WHERE id = 1")->fetch();
    $contact = $db->query("SELECT title, subtitle, button_text, image FROM contact WHERE id = 1")->fetch();
    $settings = [];

    foreach ($db->query("SELECT skey, svalue FROM settings") as $row) {
        $settings[$row['skey']] = $row['svalue'];
    }

    $directions = read_list($db, 'directions', ['title', 'technologies', 'description']);

    foreach ($directions as &$d) {
        $parts = array_map('trim', explode(',', $d['technologies']));
        $d['technologies'] = array_values(array_filter($parts, fn($x) => $x !== ''));
    }
    unset($d);

    return [
        'hero' => [
            'title'    => $hero['title'],
            'subtitle' => $hero['subtitle'],
            'since'    => $hero['since'],
            'stats'    => read_list($db, 'stats', ['value', 'label']),
        ],
        'team' => [
            'sectionTitle'    => $settings['team_title'] ?? '',
            'sectionSubtitle' => $settings['team_subtitle'] ?? '',
            'members'         => read_list($db, 'team', ['name', 'position', 'photo', 'telegram', 'vk']),
        ],
        'timeline' => [
            'sectionTitle' => $settings['timeline_title'] ?? '',
            'items'        => read_list($db, 'timeline', ['year', 'name', 'badge', 'description']),
        ],
        'directions' => [
            'sectionTitle' => $settings['directions_title'] ?? '',
            'items'        => $directions,
        ],
        'vacancies' => [
            'sectionTitle' => $settings['vacancies_title'] ?? '',
            'items'        => read_list($db, 'vacancies', ['title', 'format', 'url']),
        ],
        'perks' => [
            'sectionTitle' => $settings['perks_title'] ?? '',
            'items'        => read_list($db, 'perks', ['title', 'description']),
        ],
        'offices' => [
            'sectionTitle' => $settings['offices_title'] ?? '',
            'subtitle'     => $settings['offices_subtitle'] ?? '',
            'items'        => read_list($db, 'offices', ['city', 'description', 'photo']),
        ],
        'clients' => [
            'sectionTitle' => $settings['clients_title'] ?? '',
            'logos'        => read_list($db, 'clients', ['name', 'logo']),
        ],
        'contact' => [
            'title'      => $contact['title'],
            'subtitle'   => $contact['subtitle'],
            'buttonText' => $contact['button_text'],
            'image'      => $contact['image'],
        ],
    ];
}

function replace_table(PDO $db, string $table, array $columns, array $rows): void
{
    $db->exec("DELETE FROM `$table`");
    if (!$rows) {
        return;
    }
    $all  = array_merge(['id'], $columns);
    $cols = implode(', ', array_map(fn($c) => "`$c`", $all));
    $ph   = implode(', ', array_fill(0, count($all), '?'));
    $stmt = $db->prepare("INSERT INTO `$table` ($cols) VALUES ($ph)");
    foreach ($rows as $r) {
        $values = [(int)$r['id']];
        foreach ($columns as $c) {
            $values[] = $r[$c] ?? '';
        }
        $stmt->execute($values);
    }
}

function write_data(array $data): bool
{
    $db = db();
    $ownTx = !$db->inTransaction();
    if ($ownTx) {
        $db->beginTransaction();
    }

    try {
        $db->prepare("UPDATE hero SET title = ?, subtitle = ?, `since` = ? WHERE id = 1")
           ->execute([$data['hero']['title'], $data['hero']['subtitle'], $data['hero']['since']]);

        $db->prepare("UPDATE contact SET title = ?, subtitle = ?, button_text = ?, image = ? WHERE id = 1")
           ->execute([$data['contact']['title'], $data['contact']['subtitle'], $data['contact']['buttonText'], $data['contact']['image'] ?? '']);

        $settings = [
            'team_title'       => $data['team']['sectionTitle'],
            'team_subtitle'    => $data['team']['sectionSubtitle'],
            'timeline_title'   => $data['timeline']['sectionTitle'],
            'directions_title' => $data['directions']['sectionTitle'],
            'vacancies_title'  => $data['vacancies']['sectionTitle'],
            'perks_title'      => $data['perks']['sectionTitle'],
            'offices_title'    => $data['offices']['sectionTitle'],
            'offices_subtitle' => $data['offices']['subtitle'],
            'clients_title'    => $data['clients']['sectionTitle'],
        ];
        $st = $db->prepare("INSERT INTO settings (skey, svalue) VALUES (?, ?)
                            ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)");
        foreach ($settings as $k => $v) {
            $st->execute([$k, $v]);
        }

        $dirs = $data['directions']['items'];
        foreach ($dirs as &$d) {
            if (is_array($d['technologies'])) {
                $d['technologies'] = implode(', ', $d['technologies']);
            }
        }
        unset($d);
        replace_table($db, 'stats',      ['value', 'label'], $data['hero']['stats']);
        replace_table($db, 'team',       ['name', 'position', 'photo', 'telegram', 'vk'], $data['team']['members']);
        replace_table($db, 'timeline',   ['year', 'name', 'badge', 'description'], $data['timeline']['items']);
        replace_table($db, 'directions', ['title', 'technologies', 'description'], $dirs);
        replace_table($db, 'vacancies',  ['title', 'format', 'url'], $data['vacancies']['items']);
        replace_table($db, 'offices',    ['city', 'description', 'photo'], $data['offices']['items']);
        replace_table($db, 'perks',      ['title', 'description'], $data['perks']['items']);
        replace_table($db, 'clients',    ['name', 'logo'], $data['clients']['logos']);

        if ($ownTx) {
            $db->commit();
        }
        return true;
    } catch (Throwable $e) {
        if ($ownTx && $db->inTransaction()) {
            $db->rollBack();
        }
        throw $e;
    }
}

function next_id(array $items): int
{
    $maxId = 0;
    foreach ($items as $item) {
        if (isset($item['id']) && (int)$item['id'] > $maxId) {
            $maxId = (int)$item['id'];
        }
    }
    return $maxId + 1;
}

function add_item(array $items, array $item): array
{
    $item['id'] = next_id($items);
    $items[] = $item;
    return $items;
}

function update_item(array $items, int $id, array $fields): array
{
    $found = false;
    foreach ($items as &$item) {
        if ((int)$item['id'] === $id) {
            foreach ($fields as $key => $value) {
                $item[$key] = $value;
            }
            $item['id'] = $id;
            $found = true;
            break;
        }
    }
    unset($item);

    if (!$found) {
        throw new RuntimeException("Элемент с id=$id не найден");
    }
    return $items;
}

function delete_item(array $items, int $id): array
{
    $result = array_filter($items, function ($item) use ($id) {
        return (int)$item['id'] !== $id;
    });
    return array_values($result);
}

function require_text($value, string $fieldName = 'поле'): string
{
    $value = is_string($value) ? trim($value) : '';
    if ($value === '') {
        throw new InvalidArgumentException("Поле «{$fieldName}» не может быть пустым");
    }
    return $value;
}