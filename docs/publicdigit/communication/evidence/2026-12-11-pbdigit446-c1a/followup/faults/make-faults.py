"""Creates scratch copies of the C-1a-f scan with one planted fault each (the worktree file is never edited).
usage: python3 -I make-faults.py <worktree> <scratch-faults-dir>"""
import pathlib, subprocess, sys

W = sys.argv[1]
E = pathlib.Path(sys.argv[2])
real = pathlib.Path(W) / 'tests/Architecture/Support/CommunicationDependencyScan.php'
src = real.read_text()

HARNESS = ("        return dirname(__DIR__, 3);",
           f"        return '{W}';   // HARNESS: the scratch copy lives outside the repository")

FAULTS = {
    'F0-control': [],
    # F10 (k) checks only the direct IteratorIterator
    'FK-1-direct-iteratoriterator-only': [
        ("$node->extends !== null && $this->inClassNameConstructorFamily(self::lower($node->extends->toString()))",
         "$node->extends !== null && self::lower($node->extends->toString()) === 'iteratoriterator'")],
    # anonymous classes skipped
    'FK-2-skip-anonymous-classes': [
        ("if ($node instanceof Stmt\\Class_ && $node->extends !== null && ",
         "if ($node instanceof Stmt\\Class_ && $node->namespacedName !== null && $node->extends !== null && ")],
    # drop F10 (k′)
    'FK-3-drop-f10k-prime': [
        ("            && $node->name->toLowerString() === '__construct') {",
         "            && false && $node->name->toLowerString() === '__construct') {")],
    # drop the `::` check in plain arguments
    'FI-1-drop-scope-check-in-plain-arguments': [
        ("        if (str_contains($method, '::')) {", "        if (false && str_contains($method, '::')) {")],
    # drop the installed.json alias source
    'FA-1-drop-installed-json-aliases': [("        $names += $installed;\n", "")],
    # drop the findFile() source
    'FA-2-drop-findfile': [("            if ($loader->findFile($name) !== false) {", "            if (false && $loader->findFile($name) !== false) {")],
    # drop the config/app.php source
    'FA-3-drop-config-app-aliases': [("        $names += $config;\n", "")],
    # drop Facade::defaultAliases()
    'FA-4-drop-default-aliases': [
        ("        foreach (array_keys(\\Illuminate\\Support\\Facades\\Facade::defaultAliases()->all()) as $alias) {",
         "        foreach ([] as $alias) {")],
}

for name, edits in FAULTS.items():
    text = src
    for old, new in [HARNESS, *edits]:
        if text.count(old) != 1:
            sys.exit(f'{name}: pattern not found exactly once: {old!r}')
        text = text.replace(old, new)
    d = E / name
    d.mkdir(parents=True, exist_ok=True)
    (d / 'CommunicationDependencyScan.php').write_text(text)
    (d / 'bootstrap.php').write_text(f"<?php\nrequire '{d}/CommunicationDependencyScan.php';\nrequire '{W}/vendor/autoload.php';\n")
    diff = subprocess.run(['diff', '-u', str(real), str(d / 'CommunicationDependencyScan.php')], capture_output=True, text=True).stdout
    (d / 'mutation.diff').write_text(diff)
    print(name, 'ok')
