<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Membership\Application\Organisational\Push;

use App\Contexts\Membership\Application\Organisational\Ports\AppendOutcome;
use App\Contexts\Membership\Application\Organisational\Ports\GroupAppendPort;
use App\Contexts\Membership\Application\Organisational\Ports\GroupAppendResult;
use App\Contexts\Membership\Application\Organisational\Ports\GroupMarker;
use App\Contexts\Membership\Application\Organisational\Ports\GroupMemberAppend;
use App\Contexts\Membership\Application\Organisational\Push\PushReceipt;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Tests\Doubles\InMemoryMemberRepository;

/**
 * PBDIGIT-354 S2-6c: an all-or-nothing group append in memory. The marker is checked first (M-8); then every append is
 * made through the repository double and the receipt recorded. `failNext` simulates a concurrency conflict BEFORE
 * anything is written (the PostgreSQL adapter's rollback is proven in its own tests).
 */
final class InMemoryGroupAppend implements GroupAppendPort
{
    /** @var array<string, string> organisation|resolution|group => partId */
    public array $markers = [];
    public int $failNext = 0;
    public int $calls = 0;

    public function __construct(private readonly InMemoryMemberRepository $repo, private readonly InMemoryPushReceiptStore $receipts)
    {
    }

    public function appendAll(TenantId $tenant, ?GroupMarker $marker, array $appends, PushReceipt $receipt): GroupAppendResult
    {
        $this->calls++;
        if ($this->failNext > 0) {
            $this->failNext--;

            return GroupAppendResult::failed(AppendOutcome::ConcurrencyConflict);
        }
        if ($marker !== null) {
            $key = $tenant->value() . '|' . $marker->resolutionId . '|' . $marker->groupId;
            if (isset($this->markers[$key])) {
                return GroupAppendResult::markerTaken($this->markers[$key]);
            }
            $this->markers[$key] = $marker->partId;
        }
        foreach ($appends as $a) {
            $r = $this->repo->append($tenant, $a->memberId, $a->decision, $a->key, $a->fingerprint);
            if ($r->outcome() !== AppendOutcome::Appended) {
                throw new \LogicException('The double does not model a mid-group failure: ' . $r->outcome()->value);
            }
        }
        $this->receipts->record($tenant, $receipt);

        return GroupAppendResult::appended();
    }
}
