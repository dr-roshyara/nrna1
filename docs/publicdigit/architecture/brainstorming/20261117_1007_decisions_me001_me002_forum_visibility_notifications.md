Both decisions agreed and recorded

These complete two important parts of the PublicDigit Member Experience specification.

## **Decision ME-001 — Forum directory visibility**

A member sees only forums belonging to:

- Their own organisational unit.
- All upper hierarchical units.
- No sibling or unrelated organisational units.

Example: A member belonging to Ward 5 sees:

&#x20;Ward 5 Forum&#x20;

Accessible



&#x20;Municipality Forum&#x20;

Accessible



&#x20;District Forum&#x20;

Accessible



&#x20;Province Forum&#x20;

Accessible



&#x20;Central Forum&#x20;

Accessible



&#x20;Ward 6 Forum&#x20;

Not accessible



## **Decision ME-002 — Forum notifications**

Default: Every new message

Members receive notifications for every new message in all forums they can access.

Notifications should support:

- In-app notifications.
- Email notifications.
- Browser/mobile push notifications, where enabled.

Additional per-forum preferences may be offered, but the agreed default is every new message.

## **Updated Member Experience baseline**

We now have:

- 8 main member navigation pages.
- Hierarchical forum directory.
- Automatic forum access based on organisational placement.
- Notifications for every new message in accessible forums.
- Member-specific notification preferences.
- Access changes when an organisational transfer becomes effective.

**My recommendation for the next step:** Consolidate the Principal DDD architecture and the Member Experience specification into one authoritative PublicDigit document, with separate sections for business decisions, architecture, UX navigation, permissions and notification rules. Then Session A and Session B can work from the same baseline.
