<?php

declare(strict_types=1);

use Gunreip\TranslationWorkbench\Support\TwGraph\BoundsRegistry;
use Gunreip\TranslationWorkbench\Support\TwGraph\CompressedStemLayout;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

uses(TestCase::class);

it('renders start segment labels with width alignment justify and badge color', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph graph-id="diagnostic-fixture" :dev="true">
            <x-translation-workbench::ui.tw-graph.segments.start
                :segment="[
                    'id' => 'segment.start.test',
                    'color' => 'green',
                    'startLabel' => [
                        'text' => ['Start label', 'with details'],
                        'side' => 'top',
                        'width' => 'halfLong',
                        'align' => 'left',
                        'justify' => true,
                        'badgeColor' => 'amber',
                    ],
                ]"
            />
        </x-translation-workbench::ui.tw-graph>
    BLADE);

    expect($html)
        ->toContain('segment.start.test.label.top.1')
        ->toContain('Start label')
        ->toContain('with details')
        ->toContain('tw-graph-protocol-primitive-text-label-top')
        ->toContain('w-72')
        ->toContain('items-start text-left')
        ->toContain('text-justify')
        ->toContain('text-amber-700');
});

it('renders end segment cap counter and default top end label', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph graph-id="diagnostic-fixture" :dev="true">
            <x-translation-workbench::ui.tw-graph.segments.end
                :segment="[
                    'id' => 'segment.end.test',
                    'color' => 'rose',
                    'devCounterEnd' => 7,
                    'endLabel' => [
                        'text' => ['End label', 'chain end'],
                        'width' => 'long',
                    ],
                ]"
            />
        </x-translation-workbench::ui.tw-graph>
    BLADE);

    expect($html)
        ->toContain('segment.end.test.cap.end')
        ->toContain('7')
        ->toContain('segment.end.test.label.top.1')
        ->toContain('End label')
        ->toContain('chain end')
        ->toContain('tw-graph-protocol-primitive-text-label-top')
        ->toContain('w-96')
        ->toContain('text-rose-700');
});

it('passes graph label gap to start end and step labels', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph graph-id="segment-label-gap-test" label-gap="2rem" :dev="true" :coordinates="false">
            <x-translation-workbench::ui.tw-graph.segments.start
                :segment="[
                    'id' => 'segment.start.label-gap',
                    'startLabel' => ['text' => ['Start']],
                ]"
            />
            <x-translation-workbench::ui.tw-graph.segments.end
                :segment="[
                    'id' => 'segment.end.label-gap',
                    'endLabel' => ['text' => ['End']],
                ]"
            />
            <x-translation-workbench::ui.tw-graph.segments.step
                :segment="[
                    'id' => 'segment.step.label-gap',
                    'stepLabel' => ['text' => ['One', 'Two']],
                ]"
            />
        </x-translation-workbench::ui.tw-graph>
    BLADE);

    expect($html)
        ->toContain('segment.start.label-gap.label.bottom.1')
        ->toContain('segment.end.label-gap.label.top.1')
        ->toContain('segment.step.label-gap.label')
        ->toContain('--tw-graph-protocol-text-label-offset: 2rem')
        ->toContain('calc(2.75rem + (2rem * 2))');
});

it('passes end label formatting options through to primitive text', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph.segments.end
            :segment="[
                'id' => 'segment.end.formatted',
                'color' => 'green',
                'endLabel' => [
                    'text' => ['Formatted end', 'secondary line', 'third line'],
                    'width' => 'halfLong',
                    'align' => 'right',
                    'justify' => true,
                    'maxLines' => 2,
                    'color' => 'amber',
                ],
            ]"
        />
    BLADE);

    expect($html)
        ->toContain('segment.end.formatted.label.top.1')
        ->toContain('Formatted end')
        ->toContain('secondary line')
        ->not->toContain('third line')
        ->toContain('w-72')
        ->toContain('items-end text-right')
        ->toContain('text-justify')
        ->toContain('text-amber-700');
});

it('renders step segments with automatic label gap and centered label props', function (): void {
    config()->set('tw-graph-defaults.label_offset', '1rem');

    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph graph-id="diagnostic-fixture" :dev="true">
            <x-translation-workbench::ui.tw-graph.segments.step
                :segment="[
                    'id' => 'segment.step.test',
                    'color' => 'amber',
                    'beforeLength' => '1rem',
                    'afterLength' => '3rem',
                    'stepLabel' => [
                        'text' => ['Source inactive', 'shared obsolete', '9 rows'],
                        'width' => 'halfLong',
                        'align' => 'right',
                    ],
                ]"
            />
        </x-translation-workbench::ui.tw-graph>
    BLADE);

    expect($html)
        ->toContain('segment.step.test.stem.before')
        ->toContain('segment.step.test.stem.after')
        ->toContain('calc(3.75rem + (1rem * 2))')
        ->toContain('segment.step.test.label')
        ->toContain('Source inactive')
        ->toContain('shared obsolete')
        ->toContain('9 rows')
        ->toContain('tw-graph-protocol-primitive-text-label-center')
        ->toContain('w-72')
        ->toContain('items-end text-right');
});

it('renders step stems as cap label cap stem dot', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph graph-id="diagnostic-fixture" :dev="true">
            <x-translation-workbench::ui.tw-graph.segments.step
                :segment="[
                    'id' => 'segment.step.cap-sequence',
                    'beforeLength' => '1.5rem',
                    'labelGap' => '4.25rem',
                    'afterLength' => '2.5rem',
                    'nodeEndDot' => true,
                    'stepLabel' => [
                        'text' => ['Review loop'],
                        'width' => 'halfLong',
                    ],
                ]"
            />
        </x-translation-workbench::ui.tw-graph>
    BLADE);

    expect($html)
        ->toMatch('/class="(?=[^"]*tw-graph-protocol-primitive-line-end)(?![^"]*tw-graph-protocol-primitive-line-node-end)[^"]*"[^>]*title="segment\.step\.cap-sequence\.stem\.before"/')
        ->toMatch('/class="(?=[^"]*tw-graph-protocol-primitive-line-cap-start)(?![^"]*tw-graph-protocol-primitive-line-node-end)[^"]*"[^>]*title="segment\.step\.cap-sequence\.stem\.after"/')
        ->toContain('segment.step.cap-sequence.stem.after.node.end')
        ->toContain('segment.step.cap-sequence.label')
        ->toContain('Review loop');
});

it('renders vertical path node labels on right and left by default', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph graph-id="diagnostic-fixture" :dev="true">
            <x-translation-workbench::ui.tw-graph.segments.path
                :segment="[
                    'id' => 'segment.path.vertical',
                    'direction' => 'bottom-top',
                    'nodeEnd' => [
                        ['text' => ['Right label'], 'width' => 'halfLong'],
                        ['text' => ['Left label'], 'width' => 'half'],
                    ],
                ]"
            />
        </x-translation-workbench::ui.tw-graph>
    BLADE);

    expect($html)
        ->toContain('segment.path.vertical.label.right.1')
        ->toContain('segment.path.vertical.label.left.2')
        ->toContain('Right label')
        ->toContain('Left label')
        ->toContain('tw-graph-protocol-primitive-text-label-right')
        ->toContain('tw-graph-protocol-primitive-text-label-left')
        ->toContain('w-72')
        ->toContain('w-24');
});

it('renders horizontal path node labels on top and bottom by default', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph graph-id="diagnostic-fixture" :dev="true">
            <x-translation-workbench::ui.tw-graph.segments.path
                :segment="[
                    'id' => 'segment.path.horizontal',
                    'direction' => 'left-right',
                    'anchorEnd' => ['x' => '8rem', 'y' => '0rem'],
                    'length' => '8rem',
                    'nodeEnd' => [
                        ['text' => ['Top label']],
                        ['text' => ['Bottom label']],
                    ],
                ]"
            />
        </x-translation-workbench::ui.tw-graph>
    BLADE);

    expect($html)
        ->toContain('segment.path.horizontal.label.top.1')
        ->toContain('segment.path.horizontal.label.bottom.2')
        ->toContain('Top label')
        ->toContain('Bottom label')
        ->toContain('tw-graph-protocol-primitive-text-label-top')
        ->toContain('tw-graph-protocol-primitive-text-label-bottom');
});

it('keeps dev counters when only the visible node dot is hidden', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph graph-id="diagnostic-fixture" :dev="true">
            <x-translation-workbench::ui.tw-graph.segments.path
                :segment="[
                    'id' => 'segment.path.hidden-dot',
                    'nodeEnd' => true,
                    'nodeEndDot' => false,
                    'devCounterEnd' => 3,
                ]"
            />
        </x-translation-workbench::ui.tw-graph>
    BLADE);

    expect($html)
        ->toContain('segment.path.hidden-dot.node.end')
        ->toContain('3')
        ->not->toContain('tw-graph-protocol-primitive-node"');
});

it('keeps start dev counters when only the start dot is hidden', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph graph-id="diagnostic-fixture" :dev="true">
            <x-translation-workbench::ui.tw-graph.segments.path
                :segment="[
                    'id' => 'segment.path.hidden-start-dot',
                    'nodeStart' => true,
                    'nodeStartDot' => false,
                    'devCounterStart' => 1,
                    'nodeEnd' => true,
                    'devCounterEnd' => 2,
                ]"
            />
        </x-translation-workbench::ui.tw-graph>
    BLADE);

    expect($html)
        ->toContain('segment.path.hidden-start-dot.node.start')
        ->toContain('segment.path.hidden-start-dot.node.end')
        ->toContain('1')
        ->toContain('2')
        ->not->toContain('tw-graph-protocol-primitive-line-node-start')
        ->toContain('tw-graph-protocol-primitive-node');
});

it('renders path start and end caps from explicit cap flags', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph.segments.path
            :segment="[
                'id' => 'segment.path.capped',
                'capStart' => true,
                'capEnd' => true,
                'capLength' => '2rem',
            ]"
        />
    BLADE);

    expect($html)
        ->toContain('segment.path.capped')
        ->toContain('tw-graph-protocol-primitive-line-cap-start')
        ->toContain('tw-graph-protocol-primitive-line-end')
        ->toContain('--tw-graph-protocol-line-end-cap-length: 2rem');
});

it('normalizes impossible label sides for path direction', function (): void {
    $horizontalHtml = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph.segments.path
            :segment="[
                'id' => 'segment.path.side-horizontal',
                'direction' => 'left-right',
                'nodeEnd' => [
                    ['text' => ['Invalid side'], 'side' => 'left'],
                ],
            ]"
        />
    BLADE);
    $verticalHtml = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph.segments.path
            :segment="[
                'id' => 'segment.path.side-vertical',
                'direction' => 'bottom-top',
                'nodeEnd' => [
                    ['text' => ['Invalid side'], 'side' => 'top'],
                ],
            ]"
        />
    BLADE);

    expect($horizontalHtml)
        ->toContain('segment.path.side-horizontal.label.top.1')
        ->not->toContain('segment.path.side-horizontal.label.left.1')
        ->and($verticalHtml)
        ->toContain('segment.path.side-vertical.label.right.1')
        ->not->toContain('segment.path.side-vertical.label.top.1');
});

it('renders step segments with explicit label gap instead of the automatic gap', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph.segments.step
            :segment="[
                'id' => 'segment.step.explicit-gap',
                'beforeLength' => '1rem',
                'labelGap' => '9rem',
                'afterLength' => '2rem',
                'stepLabel' => ['text' => ['Explicit gap']],
            ]"
        />
    BLADE);

    expect($html)
        ->toContain('segment.step.explicit-gap.label')
        ->toContain('Explicit gap')
        ->toContain('calc(9rem / 2)')
        ->toContain('calc(calc(0rem + 1rem) + 9rem)');
});

it('calculates automatic step gaps from the visible step label line count', function (): void {
    config()->set('tw-graph-defaults.label_offset', '0.5rem');

    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph.segments.step
            :segment="[
                'id' => 'segment.step.one-line',
                'stepLabel' => ['text' => ['One line']],
            ]"
        />
        <x-translation-workbench::ui.tw-graph.segments.step
            :segment="[
                'id' => 'segment.step.two-lines',
                'stepLabel' => ['text' => ['One', 'Two']],
            ]"
        />
        <x-translation-workbench::ui.tw-graph.segments.step
            :segment="[
                'id' => 'segment.step.four-lines',
                'stepLabel' => ['text' => ['One', 'Two', 'Three', 'Four']],
            ]"
        />
    BLADE);

    expect($html)
        ->toContain('segment.step.one-line.label')
        ->toContain('calc(1.75rem + (0.5rem * 2))')
        ->toContain('segment.step.two-lines.label')
        ->toContain('calc(2.75rem + (0.5rem * 2))')
        ->toContain('segment.step.four-lines.label')
        ->toContain('calc(4.75rem + (0.5rem * 2))')
        ->toContain('Three')
        ->toContain('Four');
});

it('adds optional Flux help to labels without replacing their connector or diagnostic identity', function (?string $tooltip): void {
    $html = view('translation-workbench::components.ui.tw-graph.segments.label', [
        'id' => 'label.tooltip.contract',
        'label' => ['text' => ['Example'], 'width' => 'halfLong', 'align' => 'left', 'tooltip' => $tooltip],
    ])->render();

    expect($html)->toContain('label.tooltip.contract.connector', 'title="label.tooltip.contract', 'navigator.clipboard', 'w-72', 'items-start text-left');
    if ($tooltip === null) {
        expect($html)->not->toContain('data-flux-tooltip', '<button');
    } else {
        expect($html)->toContain('data-flux-tooltip', 'data-flux-tooltip-content', 'Example explanation', 'x-on:click.stop');
    }
})->with([null, 'Example explanation']);

it('forwards terminal merge extension labels on either side while preserving other starts', function (string $side): void {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph graph-id="terminal-merge-test">
            <x-dynamic-component
                :component="'translation-workbench::ui.tw-graph.strang.merge-'.$side"
                id="terminal-merge"
                :extension-count="2"
                extension-start-length="2rem"
                :extension-end-labels="[1 => ['text' => ['Terminal tab'], 'width' => 'half']]"
                :extension-node-labels="[2 => ['start' => ['text' => ['Expandable tab']]]]"
            />
        </x-translation-workbench::ui.tw-graph>
    BLADE, ['side' => $side]);
    expect($html)->toContain('terminal-merge.extension.1.paths.merge-extension.end.label.bottom.1', 'Terminal tab', 'Expandable tab')
        ->not->toContain('terminal-merge.extension.1.paths.merge-extension.start.label');
    $dom = new DOMDocument;
    @$dom->loadHTML($html);
    $xpath = new DOMXPath($dom);
    $paths = [];
    foreach ($xpath->query('//*[@data-tw-graph-bounds]') as $element) {
        $record = json_decode($element->getAttribute('data-tw-graph-bounds'), true);
        $paths[$record['id']] = $element;
    }
    $end = $paths['terminal-merge.extension.1.paths.merge-extension.end'];
    expect($end->getAttribute('class'))->toContain('primitive-line-top-bottom', 'primitive-line-end');
    expect($end->getAttribute('style'))->toContain('--tw-graph-protocol-local-length: 2rem');
    $start = $paths['terminal-merge.extension.2.paths.merge-extension.start'];
    expect($start->getAttribute('class'))->toContain('primitive-line-bottom-top', 'primitive-line-start');
})->with(['left', 'right']);

it('does not inherit outer dots at compressed inner transitions', function () {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.tw-graph graph-id="compressed-test">
            <x-translation-workbench::ui.tw-graph.segments.stem-compressed :segment="[
                'id' => 'compressed', 'anchorStart' => ['x' => '0rem', 'y' => '0rem'],
                'anchorEnd' => ['x' => '0rem', 'y' => '8rem'],
                'nodeEnd' => true, 'nodeEndDot' => true,
            ]" />
        </x-translation-workbench::ui.tw-graph>
    BLADE);
    expect($html)->not->toContain('compressed.stem.before.node.end')
        ->not->toContain('compressed.stem.dotted.node.end')
        ->not->toContain('compressed.stem.dotted.node.start')
        ->not->toContain('compressed.stem.after.node.start')
        ->toContain('compressed.stem.after.node.end');
});

it('renders identical default compressed geometry directly and through a calculated endpoint', function (string $direction) {
    config()->set('tw-graph-defaults.compressed_stem_length', '12rem');
    // A dataset-specific value must not redefine the component contract.
    config()->set('tw-graph-data-driven-defaults.compressed_stem_length', '99rem');
    $length = CompressedStemLayout::defaultLength();
    expect($length)->toBe('12rem');
    $base = ['id' => 'shared', 'direction' => $direction];
    $endpoint = ['x' => '0rem', 'y' => $direction === 'top-bottom' ? '-'.$length : $length];
    $render = function (array $segment): array {
        $html = Blade::render(<<<'BLADE'
            <x-translation-workbench::ui.tw-graph>
                <x-translation-workbench::ui.tw-graph.segments.stem-compressed :segment="$segment" />
            </x-translation-workbench::ui.tw-graph>
        BLADE, ['segment' => $segment]);
        $dom = new DOMDocument;
        @$dom->loadHTML($html);
        $records = [];
        foreach ((new DOMXPath($dom))->query('//*[@data-tw-graph-bounds]') as $node) {
            $record = json_decode($node->getAttribute('data-tw-graph-bounds'), true);
            if (! preg_match('/^shared\.stem\.(before|dotted|after)$/', $record['id'])) {
                continue;
            }
            $records[$record['id']] = array_map(fn ($rect) => array_map(
                fn ($value) => BoundsRegistry::evaluateRemExpression((string) $value), $rect), $record['rects']);
        }

        return $records;
    };
    $direct = $render($base);
    expect($direct)->toHaveCount(3)->toBe($render($base + ['anchorEnd' => $endpoint]))
        ->and(CompressedStemLayout::sections())->toBe([
            'beforeLength' => '3rem', 'gapLength' => '6rem', 'afterLength' => '3rem',
        ]);
})->with(['bottom-top', 'top-bottom']);
