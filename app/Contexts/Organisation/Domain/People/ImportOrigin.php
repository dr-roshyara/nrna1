<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\People;

/** S-3 (TC-8): where a person record came from — an import package and a row, both opaque (1–128 printable ASCII). */
final readonly class ImportOrigin
{
    private function __construct(public string $package, public string $row)
    {
        foreach ([$package, $row] as $part) {
            if (preg_match('/^[\x21-\x7E]{1,128}$/D', $part) !== 1) {
                throw new InvalidPersonValue('An import origin is a package and a row, each 1 to 128 printable ASCII characters.');
            }
        }
    }

    public static function of(string $package, string $row): self
    {
        return new self($package, $row);
    }

    public function equals(self $other): bool
    {
        return $this->package === $other->package && $this->row === $other->row;
    }
}
