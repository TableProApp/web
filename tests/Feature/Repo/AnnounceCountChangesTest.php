<?php

use Symfony\Component\Process\Process;

const COUNT_CHANGES_CHANGELOG = <<<'MD'
## [9.9.0] - 2026-10-16

Tabs follow the database you are on.

### Added

- Each database keeps its own tabs.
- On iPhone and iPad, a query tab remembers its database.

### Fixed

- Undo did nothing in the filter field.

### Security

- A prompt showed a password typed into a URL.

## [9.8.0] - 2026-10-01

### Fixed

- An older fix.
MD;

function countChanges(string ...$arguments): array
{
    $changelog = sys_get_temp_dir() . '/count-changes-' . bin2hex(random_bytes(4)) . '.md';
    file_put_contents($changelog, COUNT_CHANGES_CHANGELOG);

    $process = new Process(['python3', base_path('.claude/skills/announce/scripts/count-changes.py'), $changelog, ...$arguments]);
    $process->run();
    unlink($changelog);

    return [$process->getExitCode(), json_decode($process->getOutput(), true)];
}

it('counts every bullet of the version as a change and only Fixed bullets as fixes', function (): void {
    [$exit, $counts] = countChanges('9.9.0');

    expect($exit)->toBe(0)
        ->and($counts['changes'])->toBe(4)
        ->and($counts['fixes'])->toBe(1)
        ->and($counts['lead'])->toBe(['Tabs follow the database you are on.']);
});

it('counts only the iPhone and iPad entries for an iOS post', function (): void {
    [$exit, $counts] = countChanges('9.9.0', '--ios');

    expect($exit)->toBe(0)
        ->and($counts['changes'])->toBe(1)
        ->and($counts['fixes'])->toBe(0);
});

it('fails for a version the changelog does not have', function (): void {
    [$exit] = countChanges('9.7.0');

    expect($exit)->toBe(1);
});
