<?php

require __DIR__.'/../vendor/autoload.php';

use App\Models\DashboardMedia;

$cases = [
    'https://www.youtube.com/watch?v=abcdefghijk&feature=share' => 'abcdefghijk',
    'https://youtu.be/abcdefghijk?t=10' => 'abcdefghijk',
    'https://youtube.com/shorts/abcdefghijk' => 'abcdefghijk',
    'https://youtube.com/live/abcdefghijk' => 'abcdefghijk',
    'https://youtube.com.evil.test/watch?v=abcdefghijk' => null,
    'https://evil.test/watch?v=abcdefghijk' => null,
    'javascript:alert(1)' => null,
    'https://youtube.com/watch?v[]=abcdefghijk' => null,
    'https://youtube.com/watch?v=short' => null,
];
foreach ($cases as $url => $expected) {
    if (DashboardMedia::youtubeId($url) !== $expected) {
        throw new RuntimeException('Unexpected URL validation result: '.$url);
    }
}
echo count($cases)." YouTube validation checks passed.\n";
