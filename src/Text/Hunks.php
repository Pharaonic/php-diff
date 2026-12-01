<?php

declare(strict_types=1);

namespace Pharaonic\Diff\Text;

use Pharaonic\Diff\ChangeType;
use Pharaonic\Diff\DiffLine;
use Pharaonic\Diff\Hunk;

/**
 * Groups aligned lines into hunks: each change gets up to $context unchanged lines on both sides,
 * and changes separated by at most twice that many unchanged lines share one hunk.
 *
 * @internal
 */
final class Hunks
{
    /**
     * @param list<DiffLine> $lines
     *
     * @return list<Hunk>
     */
    public static function build(array $lines, int $context): array
    {
        $hunks = [];
        $first = null;
        $last = 0;

        foreach ($lines as $index => $line) {
            if ($line->type() === ChangeType::UNCHANGED) {
                continue;
            }

            if ($first !== null && $index - $last - 1 <= 2 * $context) {
                $last = $index;

                continue;
            }

            if ($first !== null) {
                $hunks[] = self::around($lines, $first, $last, $context);
            }

            $first = $index;
            $last = $index;
        }

        if ($first !== null) {
            $hunks[] = self::around($lines, $first, $last, $context);
        }

        return $hunks;
    }

    /**
     * The hunk for the changed lines $first to $last with their context
     *
     * @param list<DiffLine> $lines
     */
    private static function around(array $lines, int $first, int $last, int $context): Hunk
    {
        return self::hunk($lines, max(0, $first - $context), min(count($lines) - 1, $last + $context));
    }

    /**
     * @param list<DiffLine> $lines
     */
    private static function hunk(array $lines, int $start, int $end): Hunk
    {
        $oldBefore = 0;
        $newBefore = 0;

        for ($i = 0; $i < $start; $i++) {
            $oldBefore += $lines[$i]->oldLineNumber() === null ? 0 : 1;
            $newBefore += $lines[$i]->newLineNumber() === null ? 0 : 1;
        }

        $hunkLines = array_slice($lines, $start, $end - $start + 1);
        $oldLength = 0;
        $newLength = 0;

        foreach ($hunkLines as $line) {
            $oldLength += $line->oldLineNumber() === null ? 0 : 1;
            $newLength += $line->newLineNumber() === null ? 0 : 1;
        }

        return new Hunk(
            $oldLength === 0 ? $oldBefore : $oldBefore + 1,
            $oldLength,
            $newLength === 0 ? $newBefore : $newBefore + 1,
            $newLength,
            $hunkLines,
        );
    }
}
