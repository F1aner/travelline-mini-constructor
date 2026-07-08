<?php
require __DIR__ . '/../api/data.php';

$pass = 0;
$fail = 0;
$log  = [];

function ok(string $name): void {
    global $pass, $log;
    $pass++;
    $log[] = "  [OK]   $name";
}
function bad(string $name, string $info = ''): void {
    global $fail, $log;
    $fail++;
    $log[] = "  [FAIL] $name" . ($info ? "  ($info)" : '');
}
function check(bool $cond, string $name): void {
    $cond ? ok($name) : bad($name);
}
function equals($expected, $actual, string $name): void {
    if ($expected == $actual) {
        ok($name);
    } else {
        bad($name, 'ждали ' . json_encode($expected, JSON_UNESCAPED_UNICODE)
                 . ', получили ' . json_encode($actual, JSON_UNESCAPED_UNICODE));
    }
}
function throws(callable $fn, string $name): void {
    try {
        $fn();
        bad($name, 'исключение не выброшено');
    } catch (Throwable $e) {
        ok($name);
    }
}
function section(string $title): void {
    global $log;
    $log[] = "\n— $title —";
}

section('next_id');
equals(1, next_id([]), 'для пустого списка возвращает 1');
equals(3, next_id([['id' => 1], ['id' => 2]]), 'для [1,2] возвращает 3');
equals(11, next_id([['id' => 10], ['id' => 4]]), 'берёт максимальный id + 1, а не количество');

section('add_item');
$base   = [['id' => 1, 'name' => 'A']];
$result = add_item($base, ['name' => 'B']);
equals(2, count($result), 'элемент добавлен в список');
equals(2, $result[1]['id'], 'новому элементу присвоен следующий id');
equals('B', $result[1]['name'], 'поля нового элемента сохранены');
equals(1, count($base), 'исходный массив не изменился (работаем с копией)');

section('update_item');
$items   = [['id' => 1, 'name' => 'A'], ['id' => 2, 'name' => 'B']];
$updated = update_item($items, 2, ['name' => 'BB']);
equals('BB', $updated[1]['name'], 'поле обновлено по id');
equals(2, $updated[1]['id'], 'id элемента не изменился');
equals('A', $items[0]['name'], 'исходный массив не изменился');
throws(function () use ($items) {
    update_item($items, 999, ['name' => 'X']);
}, 'для несуществующего id выбрасывает ошибку');

section('delete_item');
$items  = [['id' => 1], ['id' => 2], ['id' => 3]];
$afterDel = delete_item($items, 2);
equals(2, count($afterDel), 'элемент удалён');
equals([1, 3], array_column($afterDel, 'id'), 'удалён нужный id, индексы переиндексированы');
equals(3, count(delete_item($items, 999)), 'удаление несуществующего id ничего не ломает');

section('require_text');
equals('привет', require_text('  привет  '), 'обрезает пробелы по краям');
throws(function () { require_text(''); }, 'пустая строка → ошибка');
throws(function () { require_text('    '); }, 'строка из пробелов → ошибка');

section('read_data / write_data (база MySQL)');

$snapshot = read_data();
check(isset($snapshot['hero'], $snapshot['team'], $snapshot['vacancies']),
      'read_data возвращает все основные блоки');
check(is_array($snapshot['directions']['items'][0]['technologies'] ?? null),
      'технологии направления приходят массивом, а не строкой');

$db = db();
$db->beginTransaction();
$changed = $snapshot;
$changed['hero']['title'] = '___ТЕСТ___';
write_data($changed);
equals('___ТЕСТ___', read_data()['hero']['title'],
       'write_data сохранил изменение (видно внутри транзакции)');

$db->rollBack();
equals($snapshot['hero']['title'], read_data()['hero']['title'],
       'после отката данные вернулись к исходным');

$isCli   = (php_sapi_name() === 'cli');
$summary = "\n=============================================\n"
         . "Пройдено: $pass   Провалено: $fail\n"
         . ($fail === 0 ? "Все тесты прошли успешно ✓" : "ЕСТЬ ПРОВАЛЕННЫЕ ТЕСТЫ ✗")
         . "\n=============================================\n";
$body = implode("\n", $log) . "\n" . $summary;
if ($isCli) {
    echo $body;
} else {
    header('Content-Type: text/html; charset=UTF-8');
    echo "<!DOCTYPE html><html lang=\"ru\"><head><meta charset=\"UTF-8\">"
       . "<title>Тесты — TL:TECH</title></head><body>"
       . "<pre style=\"font:14px/1.5 Consolas,monospace;padding:20px\">"
       . htmlspecialchars($body, ENT_QUOTES, 'UTF-8')
       . "</pre></body></html>";
}
exit($fail > 0 ? 1 : 0);