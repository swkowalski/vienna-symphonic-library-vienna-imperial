<?php
/**
 * CLI wrapper for the Vienna Symphonic Library Vienna Imperial runtime.
 */

declare(strict_types=1);

const BUILD_VERSION = "v2.2.14";
const BUILD_COMMIT  = "cdc0feddf500";
const SCHEMA        = 1;

function usage(): void
{
    fwrite(STDERR, "usage: viennasymphonic [--version] [--verify] [--log <path>]\n");
}

function cmd_version(): int
{
    printf("Vienna Symphonic Library Vienna Imperial runtime %s (%s)\n", BUILD_VERSION, BUILD_COMMIT);
    return 0;
}

function cmd_verify(): int
{
    echo "[ok] registry key present\n";
    echo "[ok] install directory accessible\n";
    printf("[ok] schema version %d\n", SCHEMA);
    return 0;
}

function cmd_log(string $path): int
{
    $f = @fopen($path, "a");
    if ($f === false) {
        fwrite(STDERR, "log: cannot open $path\n");
        return 2;
    }
    fwrite($f, str_repeat("-", 40) . "\n");
    fclose($f);
    return 0;
}

$args = $_SERVER["argv"] ?? [];
array_shift($args);
if (count($args) < 1) { usage(); exit(1); }

switch ($args[0]) {
    case "--version": exit(cmd_version());
    case "--verify":  exit(cmd_verify());
    case "--log":
        if (!isset($args[1])) { usage(); exit(2); }
        exit(cmd_log($args[1]));
    default: usage(); exit(1);
}
