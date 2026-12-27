<?php
declare(strict_types=1);
// Chạy: php tests/event_check.php   (không cần database)
date_default_timezone_set('Asia/Ho_Chi_Minh');
define('BASE_PATH', dirname(__DIR__));
spl_autoload_register(function (string $c): void {
    foreach (['models', 'services/tickets'] as $dir) {
        if (is_file($f = BASE_PATH . "/app/$dir/$c.php")) { require $f; }
    }
});
require BASE_PATH . '/app/core/helpers.php';

$input = [
    'title' => 'Hackathon', 'description' => 'Cuộc thi lập trình 24 giờ', 'category' => 'academic',
    'location' => 'Hội trường A', 'start_at' => date('Y-m-d\TH:i', strtotime('+30 days')),
    'capacity' => '100', 'price' => '100000',
];
[$event, $errors] = Event::fromInput($input);
echo 'Hợp lệ, số lỗi: ' . count($errors) . PHP_EOL;

foreach (Tickets::availableFor($event) as $t) {
    echo $t->label() . ': ' . $t->price($event) . PHP_EOL;
}

try {
    $event->setPrice(-5);
} catch (InvalidArgumentException $ex) {
    echo 'setPrice(-5) bị chặn: ' . $ex->getMessage() . PHP_EOL;
}

try {
    $event->capacity = 0;
} catch (Error $ex) {
    echo 'Gán thẳng capacity bị chặn: ' . $ex->getMessage() . PHP_EOL;
}

[, $errors] = Event::fromInput(['start_at' => '2000-01-01T10:00', 'capacity' => '0', 'price' => '-5'] + $input);
print_r($errors);
