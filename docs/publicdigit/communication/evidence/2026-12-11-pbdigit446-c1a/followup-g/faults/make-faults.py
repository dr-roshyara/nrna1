"""Creates scratch copies of the C-1a-g scan with one planted fault each (the worktree file is never edited).
usage: python3 -I make-faults.py <worktree> <scratch-faults-dir>"""
import pathlib, subprocess, sys

W = sys.argv[1]
E = pathlib.Path(sys.argv[2])
real = pathlib.Path(W) / 'tests/Architecture/Support/CommunicationDependencyScan.php'
src = real.read_text()

HARNESS = ("        return dirname(__DIR__, 3);",
           f"        return '{W}';   // HARNESS: the scratch copy lives outside the repository")

F2_CONDITION = ("        if (($node instanceof Expr\\MethodCall || $node instanceof Expr\\NullsafeMethodCall)\n"
                "            && $node->name instanceof Node\\Identifier && $node->name->toLowerString() === '__construct') {")
PUSH = ("        if (self::isFunctionLike($node)) {\n"
        "            $this->functionLikes[] = $this->runtimeBoundPosition($node);\n"
        "        }\n")

# plan §35.14.6, §35.15.4, §35.16.4; expected catches are recorded in check-faults.php
FAULTS = {
    'F0-control': [],
    # FK-4: the trait branch removed (trait methods and trait property hooks are no longer runtime-bound)
    'FK-4-drop-trait-branch': [
        ("        if ($owner[2] && $node instanceof Stmt\\ClassMethod) {", "        if (false && $owner[2] && $node instanceof Stmt\\ClassMethod) {"),
        ("        if ($owner[2] && $node instanceof Node\\PropertyHook) {", "        if (false && $owner[2] && $node instanceof Node\\PropertyHook) {")],
    # FK-5: the closure/arrow branch removed
    'FK-5-drop-closure-arrow-branch': [
        ("            return 'inside a closure';", "            return null;"),
        ("            return 'inside an arrow function';", "            return null;")],
    # FK-6a: any enclosing closure instead of the nearest function-like
    'FK-6a-any-enclosing-closure': [
        ("        $bound = end($this->functionLikes) ?: null;",
         "        $closures = array_filter($this->functionLikes, static fn (?string $p): bool => $p === 'inside a closure' || $p === 'inside an arrow function');\n"
         "        $bound = $closures !== [] ? end($closures) : (end($this->functionLikes) ?: null);")],
    # FK-6b: the owner taken from the outermost class-like instead of the nearest
    'FK-6b-outermost-owner': [
        ("        $owner = end($this->classes) ?: [null, null, false];", "        $owner = $this->classes[0] ?? [null, null, false];")],
    # FK-7: PropertyHook not pushed (nor popped)
    'FK-7-hook-not-pushed': [
        ("            || $node instanceof Node\\PropertyHook || $node instanceof Stmt\\Function_;", "            || $node instanceof Stmt\\Function_;")],
    # FK-8: F3 removed
    'FK-8-drop-f3': [
        ("        if ($bound !== null && $node instanceof Expr\\New_ ", "        if (false && $bound !== null && $node instanceof Expr\\New_ ")],
    # FK-9: F2 removed
    'FK-9-drop-f2': [
        (F2_CONDITION, F2_CONDITION.replace("        if (($node instanceof", "        if (false && ($node instanceof"))],
    # FK-10: F4 removed
    'FK-10-drop-f4': [("            if ($construct) {", "            if (false && $construct) {")],
    # FK-11: F2 and F4 limited to runtime-bound positions again
    'FK-11-f2-f4-runtime-bound-only': [
        (F2_CONDITION, F2_CONDITION.replace("        if (($node instanceof", "        if ($bound !== null && ($node instanceof")),
        ("            if ($construct) {", "            if ($bound !== null && $construct) {")],
    # FK-12: the function-like pushed in leaveNode of its (last) parameter, so nodes under `params` meet the outer stack
    'FK-12-push-after-params': [
        (PUSH,
         "        if (self::isFunctionLike($node)) {\n"
         "            $params = $node->getParams();\n"
         "            if ($params === []) {\n"
         "                $this->functionLikes[] = $this->runtimeBoundPosition($node);\n"
         "            } else {\n"
         "                $this->deferredPush[spl_object_id(end($params))] = $this->runtimeBoundPosition($node);\n"
         "            }\n"
         "        }\n"),
        ("    private function leave(Node $node): void\n    {\n",
         "    private array $deferredPush = [];\n\n"
         "    private function leave(Node $node): void\n    {\n"
         "        if ($node instanceof Node\\Param && array_key_exists(spl_object_id($node), $this->deferredPush)) {\n"
         "            $this->functionLikes[] = $this->deferredPush[spl_object_id($node)];\n"
         "            unset($this->deferredPush[spl_object_id($node)]);\n"
         "        }\n")],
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
