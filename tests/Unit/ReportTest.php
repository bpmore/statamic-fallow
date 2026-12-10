<?php

declare(strict_types=1);

use Bpmore\Fallow\Analysis\BlueprintTally;
use Bpmore\Fallow\Analysis\FieldNode;
use Bpmore\Fallow\Analysis\Report;
use Bpmore\Fallow\Analysis\Scope;

test('field status uses the exact fill rate before rounding for display', function (int $filled, float $displayRate, string $status) {
    $tally = new BlueprintTally('page', [new FieldNode('summary', 'summary', 'text', 0)]);
    $field = $tally->field('summary');
    $field->denominator = 25_000;
    $field->filled = $filled;

    $report = new Report(new Scope(minFill: 0.05), ['pages'], ['default']);
    $report->add('pages', [$tally]);

    $row = fieldRow(blueprintBlock($report->toArray(), 'pages', 'page'), 'summary');

    expect($row)->toMatchArray(['fill_rate' => $displayRate, 'status' => $status])
        ->and($report->has('dead'))->toBe($filled === 0);
})->with([
    'unused' => [0, 0.0, 'dead'],
    'one use' => [1, 0.0, 'sparse'],
    'just below the threshold' => [1_249, 0.05, 'sparse'],
    'on the threshold' => [1_250, 0.05, 'healthy'],
]);
