Agreed. **Financial transparency should be a standard part of the PublicDigit Member Experience and the authorised committee/administrator experience.**

I recommend adding a dedicated **Membership Fees & Financial Overview** capability to the member and administration interfaces.

## **1. Member view — My Membership Fees**

Each member should see their own financial position.

**My Membership Fees**

Total assessed

# **&#x20;NPR 2,000**

Paid

# **NPR 1,000**

Outstanding

# **NPR 1,000**

Status

## **Partially paid**

**Payment history**

| Date   | Description           | Amount    |
| ------ | --------------------- | --------- |
| 15 Jan | Annual membership fee | NPR 1,000 |
| 15 Jan | Payment received      | NPR 1,000 |

Illustrative data only — not actual member financial records.

The member should be able to see:

- Membership fees assessed and the period they cover.
- Amount paid and outstanding balance.
- Payment dates and transaction references.
- Payment instructions or available payment methods.
- Receipts and payment history.
- Any officially recorded adjustment or waiver.

## **2. Administrator/committee view — Membership Financial Overview**

An authorised person should see financial information only within their permitted organisational scope.

**Membership Financial Overview**

Total fees raised

# **NPR 500,000**

Collected

# **NPR 350,000**

Outstanding

# **NPR 150,000**

Members assessed

# **250**

**Member payment status**

| Status         | Members |
| -------------- | ------- |
| Fully paid     | 150     |
| Partially paid | 50      |
| Unpaid         | 40      |
| Exempt/waived  | 10      |

Illustrative figures only.

The authorised view should include:

- Total membership fees assessed/raised.
- Total collected.
- Total outstanding.
- Fully paid, partially paid and unpaid members.
- Member-level payment status and history.
- Reports by organisational unit and financial period.
- Exportable reports, where authorised.

## **3. Important DDD ownership**

We must preserve the existing bounded-context ownership:

| Context      | Responsibility                                                                |
| ------------ | ----------------------------------------------------------------------------- |
| Finance      | Owns fee assessments, payment facts, receipts, waivers and financial balances |
| Membership   | Owns membership status and displays relevant fee information                  |
| Organisation | Supplies organisational hierarchy and placement scope                         |
| Governance   | Determines who has authority to view or administer financial information      |
| Identity     | Identifies the authenticated person                                           |

**Important:** Membership must not create its own copy of payment records. It should retrieve authoritative financial information through an explicit Finance read contract. Committee authority must also be checked; being a committee member does not automatically grant financial access.

## **4. Proposed navigation changes**

Add these areas to the existing eight-page member experience:

- **Member:** `My Membership → Fees & Payments`
- **Authorised administrator:** `Membership Management → Fees & Financial Overview`
- **Authorised finance person:** `Finance → Membership Fees, Payments & Reports`

The exact routes and permissions should be designed after the Finance contracts are established.

## **One business question**

Should membership fees be assessed centrally for the whole organisation, or can each organisational level (Province, District, Municipality, Ward) independently define its own membership fees?

My recommendation is to support centrally defined fees with formally authorised, scope-specific variations where the organisation permits them.