<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\People\Application;

use App\Contexts\Organisation\Application\Published\ContactStatus;
use App\Contexts\Organisation\Application\Published\PersonContactQuery;

/**
 * S-3 (D-354; D-446 Q-S3-4): the ONE published read — "the contact for R" for the newsletter (S-7). It returns the
 * contact address only: never the name, the member number, the entry or the origin (data minimisation, D-101).
 */
final class PersonContactQueryTest extends PeopleTestCase
{
    private function ask(string $ref, string $org = self::ORG): \App\Contexts\Organisation\Application\Published\ContactAnswer
    {
        return (new PersonContactQuery($this->repository))->contactFor(self::t($org), $ref);
    }

    public function test_the_contact_for_a_known_reference(): void
    {
        $r = $this->recordPerson();

        $a = $this->ask($r->personRef);

        self::assertSame([ContactStatus::Contact, 'ada@example.test'], [$a->status, $a->address]);
    }

    public function test_a_record_without_a_contact_and_an_unknown_reference(): void
    {
        $r = $this->recordPerson(contact: null);

        self::assertSame([ContactStatus::NoContact, null], [$this->ask($r->personRef)->status, $this->ask($r->personRef)->address]);
        self::assertSame(ContactStatus::UnknownPerson, $this->ask(str_repeat('0', 32))->status);
        self::assertSame(ContactStatus::UnknownPerson, $this->ask($r->personRef, self::OTHER)->status, 'another organisation never answers');
    }

    public function test_an_unavailable_store_is_unavailable_never_no_contact(): void
    {
        $r = $this->recordPerson();
        $this->repository->unavailable = true;

        self::assertSame(ContactStatus::Unavailable, $this->ask($r->personRef)->status);
    }

    public function test_a_malformed_reference_is_refused_before_any_read(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->ask('not-a-reference');
    }
}
