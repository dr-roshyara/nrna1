import sys, pathlib
src = pathlib.Path(sys.argv[1]).read_text()
# harness: a scratch copy must still resolve the worktree as its repository root (not a mutation)
src = src.replace("return dirname(__DIR__, 3);", "return " + repr(sys.argv[3]) + ";")
out = pathlib.Path(sys.argv[2])
def mut(name, old, new, count=1):
    assert src.count(old) >= 1, (name, old)
    m = src.replace(old, new) if count == 0 else src.replace(old, new, count)
    assert m != src, name
    (out / name).mkdir(exist_ok=True)
    (out / name / 'CommunicationDependencyScan.php').write_text(m)
mut('M1-no-lower-casing', "return strtolower(ltrim($name, '\\\\'));", "return ltrim($name, '\\\\');")
mut('M2-no-F7', "$this->found[] = 'F7:", "$dropped[] = 'F7:", 0)
m2 = (out / 'M2-no-F7' / 'CommunicationDependencyScan.php').read_text().replace('$this->found[] = "F7:', '$dropped[] = "F7:')
(out / 'M2-no-F7' / 'CommunicationDependencyScan.php').write_text(m2)
mut('M3-admit-percent-g', "public const SPRINTF_CONVERSIONS = ['b', 'c', 'd', 'o', 's', 'u', 'x', 'X', 'F', 'h', 'H'];", "public const SPRINTF_CONVERSIONS = ['b', 'c', 'd', 'o', 's', 'u', 'x', 'X', 'F', 'g', 'h', 'H'];")
mut('M4-rule3-after-allowlist', "        if (self::prohibited($l)) {\n            return \"rule 3:", "        if ($this->layer === self::INFRASTRUCTURE && isset($this->allowlist[$l], $this->published[$l])) {\n            return null;\n        }\n        if (self::prohibited($l)) {\n            return \"rule 3:")
mut('M5-pcre-error-as-no-match', "            return -1;\n", "            array_pop($this->found);\n\n            return 0;\n")
mut('M6-prefix-without-separator', "return $real === false ? null : $real . DIRECTORY_SEPARATOR;", "return $real === false ? null : $real;")
