"""Creates scratch copies of the C-1a-r scan with one planted fault each (the worktree file is never edited)."""
import pathlib, subprocess, sys

W = '<c1a-worktree>'
E = pathlib.Path('<scratch>/faults')
src = (pathlib.Path(W) / 'tests/Architecture/Support/CommunicationDependencyScan.php').read_text()

HARNESS = ("        return dirname(__DIR__, 3);",
           f"        return '{W}';   // HARNESS: the scratch copy lives outside the repository")

FAULTS = {
    'F0-control': [],
    'F1-no-ancestry-walk': [("        if (self::classLikeLoaded($l)) {\n            foreach ([...(class_parents",
                             "        if (false && self::classLikeLoaded($l)) {\n            foreach ([...(class_parents")],
    'F2-drop-f10j-bindto': [("'bind' => 'F10 (j)', 'bindto' => 'F10 (j)', ", "'bind' => 'F10 (j)', ")],
    'F3-restore-var-m-allowance': [("        $this->found[] = 'C1aR-3: the class part of the callable array [' . self::shape($first)",
                                    "        if ($first instanceof Expr\\Variable) {\n            return;   // FAULT: [$var, 'm'] allowed again\n        }\n"
                                    "        $this->found[] = 'C1aR-3: the class part of the callable array [' . self::shape($first)")],
    'F4-drop-key-normalisation': [("        if ($key instanceof Scalar\\Float_) {", "        if (false && $key instanceof Scalar\\Float_) {"),
                                  ("        if ($key instanceof Expr\\ConstFetch) {\n            return match",
                                   "        if (false && $key instanceof Expr\\ConstFetch) {\n            return match")],
    'F5-drop-l9-coverage-fiber': [("        'fiber',\n", "")],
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
    diff = subprocess.run(['diff', '-u', f'{W}/tests/Architecture/Support/CommunicationDependencyScan.php', str(d / 'CommunicationDependencyScan.php')],
                          capture_output=True, text=True).stdout
    (d / 'mutation.diff').write_text(diff)
    print(name, 'ok')
