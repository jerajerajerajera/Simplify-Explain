<?php

// What a follow-up question sends and how its answer is read, without a panel. The whole path is in tests/panel/smoke.php.
declare(strict_types=1);

use Simplify\Explain\Services\FollowUp;

require __DIR__.'/bootstrap.php';

$clean = FollowUp::clean("  My server is 203.0.113.7\nand password=hunter22 stopped, mail me at someone@example.com  ");
check('question: address, password and e-mail are hidden', ! preg_match('/203\.0\.113\.7|hunter22|someone@example\.com/', $clean) && str_contains($clean, 'My server is'));
check('question: at most LENGTH characters', mb_strlen(FollowUp::clean(str_repeat('é ', 1000))) <= FollowUp::LENGTH);
check('question: only spaces is empty', FollowUp::clean(" \n ") === '');

check('answer: text and steps', FollowUp::answer('{"answer":" Yes. ","steps":["Stop the server"]}') === ['answer' => 'Yes.', 'steps' => ['Stop the server']]);
check('answer: steps may be missing', FollowUp::answer('{"answer":"Yes."}') === ['answer' => 'Yes.', 'steps' => []]);
foreach ([null, '', 'Yes.', '[]', '{"answer":""}', '{"answer":["x"]}'] as $text) {
    check('answer: unusable '.json_encode($text), FollowUp::answer($text) === null);
}
// Services with strict schemas want every property required.
check('schema: every property is required', FollowUp::SCHEMA['required'] === array_keys(FollowUp::SCHEMA['properties']));

finish('follow-up questions');
