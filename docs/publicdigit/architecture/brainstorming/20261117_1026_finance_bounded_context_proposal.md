My recommendation is to establish a separate **Finance Bounded Context (Finance BC)** in PublicDigit, rather than calling it Financial Context.

**Why Finance BC?**

Finance is responsible for authoritative financial facts and operations, not merely displaying financial information.

### **1. Finance BC — responsibilities**

| Capability           | Responsibility                                |
| -------------------- | --------------------------------------------- |
| Membership fees      | Define and assess membership fees             |
| Payment management   | Record and reconcile payments                 |
| Outstanding balances | Calculate amounts due                         |
| Receipts             | Issue and maintain payment receipts           |
| Waivers & exemptions | Record authorised financial relief            |
| Financial reporting  | Collection, outstanding amounts and summaries |
| Financial periods    | Manage financial years and fee periods        |
| Adjustments          | Record authorised corrections and adjustments |

Potential future capabilities include donations, contributions, expenses, budgets and financial statements, subject to product scope.

### **2. Relationship with other bounded contexts**

**Finance BC**

Owns authoritative financial facts

**Membership BC**

Membership status and fee visibility

**Organisation BC**

Organisational units and hierarchy

**Governance BC**

Authority to approve and access

**Identity BC**

Person and authentication

### **3. Important architectural principle**

Finance owns the financial truth.

- Membership cannot independently calculate or maintain authoritative payment records.
- Organisation provides the organisational scope for financial reporting.
- Governance determines who is authorised to perform financial operations.
- Members can view their own financial records.
- Authorised committee and finance personnel can view financial information within their permitted scope.

This also preserves our existing DDD rule that `FeePaid` is a Finance fact, not a Membership fact.

### **4. My architectural recommendation**

Create Finance as a separate bounded context in the PublicDigit modular monolith, with its own domain model, application services, persistence ownership and explicit contracts.

Do not introduce a separate microservice at this stage.

**One important business question before designing Finance BC:**

Should PublicDigit support only membership fees initially, or should Finance eventually manage the complete financial operations of the organisation—including donations, contributions, expenses, budgets and financial reporting?

My recommendation: design Finance for the broader organisational financial domain, but implement membership fees first.