<?php

// Cleaning the log lines, the question and reading the answer.
declare(strict_types=1);

use Simplify\Explain\Services\LogCheck;

require __DIR__.'/bootstrap.php';

$clean = LogCheck::sanitize([
    "\e[33m[12:00:01] [Server thread/WARN]: Can't keep up!\e[0m",
    'Player joined from 203.0.113.7:51234',
    'IPv6 2001:db8:85a3::8a2e:370:7334 and fe80:0:0:0:200:f8ff:fe21:67cf',
    'mail me at someone@example.com',
    'password=hunter2 token: abc API_KEY=xyz',
    'session ab12cd34ef56ab12cd34ef56ab12cd34ef56',
    '   ',
    str_repeat('x', 800),
]);
check('colour codes removed', $clean[0] === "[12:00:01] [Server thread/WARN]: Can't keep up!");
check('IPv4 hidden', $clean[1] === 'Player joined from [hidden ip]:51234');
check('IPv6 hidden', ! str_contains($clean[2], 'fe21') && str_contains($clean[2], '[hidden ip]'));
check('e-mail hidden', $clean[3] === 'mail me at [hidden email]');
check('secrets hidden', $clean[4] === 'password=[hidden] token: [hidden] API_KEY=[hidden]');
check('long tokens hidden', $clean[5] === 'session [hidden]');
check('empty lines dropped, long lines cut', count($clean) === 7 && mb_strlen($clean[6]) === 600);
// A password inside an address (EX-B1): the part before the @ never leaves the panel, whatever the host looks like.
$addresses = LogCheck::sanitize([
    'Failed to connect: mysql://luck:s3cretPass@localhost:3306/luckperms',
    'jdbc:mariadb://panel:p%40ss-w0rd@database:3306/panel?useSSL=false',
    'redis://:hunter2@127.0.0.1:6379/0 refused the connection',
    'Cloning https://ghp_abc123@github.com/example/plugin.git',
    'mongodb+srv://admin:pa@ss@cluster0.example.net/test',
    'See https://example.com/docs?page=2 for help',
]);
check('password in an address hidden', $addresses[0] === 'Failed to connect: mysql://[hidden]@localhost:3306/luckperms');
check('password in a JDBC address hidden', $addresses[1] === 'jdbc:mariadb://[hidden]@database:3306/panel?useSSL=false');
check('password without a user hidden', $addresses[2] === 'redis://[hidden]@[hidden ip]:6379/0 refused the connection');
check('token in an address hidden', $addresses[3] === 'Cloning https://[hidden]@github.com/example/plugin.git');
check('password with an @ in it hidden', $addresses[4] === 'mongodb+srv://[hidden]@cluster0.example.net/test');
check('an address without a password stays', $addresses[5] === 'See https://example.com/docs?page=2 for help');
// The other ways a password or token stands in a log (EX-B3). None of these may reach the AI service.
foreach ([
    'DB_PASSWORD=Zz9secret' => 'DB_PASSWORD=[hidden]',
    'RCON_PASSWORD: Zz9secret' => 'RCON_PASSWORD: [hidden]',
    'rconPassword=Zz9secret' => 'rconPassword=[hidden]',
    'MYSQL_PASS=Zz9secret' => 'MYSQL_PASS=[hidden]',
    'APP_KEY=base64:Zz9secret/+=' => 'APP_KEY=[hidden]',
    'CF_API_KEY=Zz9secret' => 'CF_API_KEY=[hidden]',
    'password = "two Zz9secret words" next' => 'password = [hidden] next',
    '{"user":"a","password":"Zz9 \"secret","port":1}' => '{"user":"a","password":[hidden],"port":1}',
    '{"access_token": "Zz9secret", "ok": true}' => '{"access_token": [hidden], "ok": true}',
    'body: "{\"password\":\"Zz9 secret\",\"port\":1}"' => 'body: "{\"password\":[hidden],\"port\":1}"',
    "['password' => 'Zz9secret', 'port' => 1]" => "['password' => [hidden], 'port' => 1]",
    'start --password Zz9secret --port 1' => 'start --password [hidden] --port 1',
    './srcds +rcon_password Zz9secret +map de_dust2' => './srcds +rcon_password [hidden] +map de_dust2',
    'sv_password "Zz9 secret"' => 'sv_password [hidden]',
    'java -Dtoken=Zz9secret -jar x.jar' => 'java -Dtoken=[hidden] -jar x.jar',
    'Authorization: Bearer Zz9secret' => 'Authorization: [hidden]',
    'sent Bearer Zz9secret to the site' => 'sent Bearer [hidden] to the site',
    'POST https://discord.com/api/webhooks/123456789/Zz9secret failed' => 'POST https://discord.com/api/webhooks/123456789/[hidden] failed',
    'jwt eyJhbGciOi.Zz9secret.Zz9secret end' => 'jwt [hidden] end',
    'from fe80::1 and 2001:db8::8a2e:370:7334, [::1]:25565' => 'from [hidden ip] and [hidden ip], [[hidden ip]]:25565',
    'from ::ffff:203.0.113.7' => 'from ::ffff:[hidden ip]',
] as $line => $expected) {
    $got = LogCheck::sanitize([$line])[0];
    check("hidden (EX-B3): $line", $got === $expected && ! str_contains($got, 'secret"') && ! str_contains($got, 'Zz9'));
}
// What the explanation needs stays readable.
foreach ([
    'Illuminate\Session\TokenMismatchException: CSRF token mismatch.',
    'Call to undefined method App\Models\Token::create()',
    'at DB::table and Facade::add (Cache.php:12)',
    'Listening on :::25565 and [::]:25565',
    'Start with --token --port 1',
    'The password is wrong for this database user',
    '[12:00:01] [main/INFO]: Loading 120 mods, first pass: 3 of 7',
] as $line) {
    check("stays (EX-B3): $line", LogCheck::sanitize([$line])[0] === $line);
}
check('only the last lines are kept', count(LogCheck::sanitize(range(1, 250))) === LogCheck::LINES && LogCheck::sanitize(range(1, 250))[0] === '151');

$question = LogCheck::question(['a', 'b'], 'Game or software: Paper');
check('question has context and log', str_starts_with($question, "Game or software: Paper\n") && str_contains($question, "<log>\na\nb\n</log>"));

check('answer language follows the panel', str_ends_with(LogCheck::instructions('nl'), 'Answer in Dutch.'));
check('regional locale', str_ends_with(LogCheck::instructions('pt_BR'), 'Answer in Brazilian Portuguese.'));
check('unknown locale falls back to its language or English', str_ends_with(LogCheck::instructions('de_AT'), 'Answer in German.') && str_ends_with(LogCheck::instructions('xx'), 'Answer in English.'));
foreach (glob(__DIR__.'/../lang/*', GLOB_ONLYDIR) as $dir) {
    check('language name for '.basename($dir), isset(LogCheck::LANGUAGES[basename($dir)]));
}

$answer = LogCheck::answer(json_encode([
    'found' => true,
    'summary' => ' The server crashed. ',
    'issues' => [
        ['title' => 'Missing mod', 'cause' => 'Create needs Flywheel.', 'steps' => ['Add Flywheel', ' ', 'Restart', 'a', 'b', 'c', 'd']],
        ['title' => ' ', 'cause' => 'skipped', 'steps' => []],
        ['title' => 'Two', 'cause' => '', 'steps' => []], ['title' => 'Three', 'cause' => '', 'steps' => []],
        ['title' => 'Four', 'cause' => '', 'steps' => []], ['title' => 'Five', 'cause' => '', 'steps' => []],
    ],
]));
check('answer read', $answer['found'] === true && $answer['summary'] === 'The server crashed.');
check('issues without title skipped, at most four looked at', count($answer['issues']) === 3);
check('empty steps dropped, at most five', $answer['issues'][0]['steps'] === ['Add Flywheel', 'Restart', 'a', 'b', 'c']);
check('found false', LogCheck::answer('{"found":false,"summary":"Fine","issues":[]}')['found'] === false);
check('broken answer', LogCheck::answer('not json') === null && LogCheck::answer(null) === null && LogCheck::answer('{"found":true}') === null);
check('schema requires every property', LogCheck::SCHEMA['required'] === array_keys(LogCheck::SCHEMA['properties']));

finish('logcheck');
