<?php

// The public API for other plugins' errors (README, "Explain your plugin's errors"; Simplify's ADDONS.md, "Errors"):
// the hook, the tag, the two source methods, Problems::notificationAction() and the id format stay as documented.
declare(strict_types=1);

require __DIR__.'/../src/Problems/Problems.php';

use Simplify\Explain\Problems\Problems;

$failures = [];
$check = function (bool $ok, string $what) use (&$failures): void {
    if (! $ok) {
        $failures[] = $what;
    }
};
$root = dirname(__DIR__);
$problems = (string) file_get_contents($root.'/src/Problems/Problems.php');
$provider = (string) file_get_contents($root.'/src/Providers/ExplainServiceProvider.php');

$check(Problems::TAG === 'simplify.problems', 'sources are tagged "simplify.problems"');
$check(str_contains($provider, "'simplify::problem.actions'"), 'Explain renders its button in the hook simplify::problem.actions');
$check(str_contains($problems, "'canExplainProblem'") && str_contains($problems, "'explainProblem'"), 'a source is found by canExplainProblem() and explainProblem(), without an interface');
$action = new ReflectionMethod(Problems::class, 'notificationAction');
$check($action->isPublic() && $action->isStatic() && $action->getNumberOfRequiredParameters() === 1 && (string) $action->getParameters()[0]->getType() === 'string'
    && (string) $action->getReturnType() === '?Filament\Actions\Action', 'Problems::notificationAction(string $id): ?Action stays public and static');
foreach (['my-plugin:backup:42', 'simplify:health:queue', 'hello-addon:save:1764496000', 'a:b:c:d:e'] as $id) {
    $check(Problems::validId($id), "the documented id $id is valid");
}
foreach (['my-plugin', 'a:b:c:d:e:f', 'my plugin:x', 'x:'.str_repeat('y', 127)] as $id) {
    $check(! Problems::validId($id), "the id $id is not valid");
}

if ($failures) {
    echo "FAIL problems API:\n  ".implode("\n  ", $failures)."\n";
    exit(1);
}
echo "PASS problems API for other plugins\n";
