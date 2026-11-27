# **97 Things Every Software Architect Should Know — what does this book teach, and which 97 things matter to you?**

**This is a very good book for your role as a software architect, DDD practitioner, technical leader, and hands-on developer.**

The book *97 Things Every Software Architect Should Know: Collective Wisdom from the Experts*, edited by Richard Monson-Haefel, is not a conventional textbook. It is a collection of short lessons written by experienced architects. Each chapter presents a principle, a warning, or a practical lesson learned from real software projects.

The book's central message is that **software architecture is not primarily about technology, diagrams, frameworks, or patterns.** It is about making decisions that help people and organisations build, evolve, operate and maintain successful software systems.

The book is from 2009, so some technology examples are dated. However, many of its architectural principles remain highly relevant today, particularly for DDD, modern AI-assisted engineering, modular architecture, team leadership and systems such as PublicDigit.

The book's contents are organised into 97 individual lessons. Rather than reproducing all 97 chapters verbatim, I can translate their architectural ideas into a practical learning guide, using the original titles and principles as the foundation.

## **My interpretation: the 97 lessons you should take from it**

I would apply this book to your work in four areas:

**1. Architecture & technical judgment**

How to make good architectural decisions without overengineering.

**2. DDD & business understanding**

How to understand the actual problem before designing a system.

**3. Leadership & people**

How to lead developers and influence stakeholders without becoming a dictator.

**4. Engineering & delivery**

How to build, test, deploy, maintain and evolve real systems.

Below is my practical interpretation of all 97 chapter themes from the book's contents. These are **my explanations of the lessons**, not reproductions of the authors' original chapters.

# **Part I — Architecture is about judgment, not technology**

**Lessons 1–20**

| #  | Original lesson                                               | What you should learn                                                                                                 |
| -- | ------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------- |
| 1  | Don't Put Your Resume Ahead of the Requirements               | Choose technology to solve the business problem, not to showcase your technical knowledge.                            |
| 2  | Simplify Essential Complexity; Diminish Accidental Complexity | Accept unavoidable domain complexity, but eliminate unnecessary technical complexity.                                 |
| 3  | Chances Are, Your Biggest Problem Isn't Technical             | People, communication, misunderstandings and organisational issues often matter more than technology.                 |
| 4  | Communication Is King                                         | Architecture must be communicated clearly. A correct design that nobody understands or adopts is ineffective.         |
| 5  | Application Architecture Determines Application Performance   | Performance problems often originate in architecture, not simply in infrastructure configuration.                     |
| 6  | Seek the Value in Requested Capabilities                      | Ask why a stakeholder needs a feature before deciding how to implement it.                                            |
| 7  | Stand Up!                                                     | Communicate with confidence, presence and leadership. The deeper lesson is to make your ideas visible and persuasive. |
| 8  | Everything Will Ultimately Fail                               | Design for failure, recovery, observability and resilience instead of assuming perfect operation.                     |
| 9  | You're Negotiating More Often Than You Think                  | Architecture is constantly about trade-offs, compromises, priorities and influence.                                   |
| 10 | Quantify                                                      | Use measurable evidence wherever possible: costs, performance, risks, capacity and benefits.                          |
| 11 | One Line of Working Code Is Worth 500 of Specification        | Validate assumptions early with working software rather than relying only on documents.                               |
| 12 | There Is No One-Size-Fits-All Solution                        | Architectural patterns are tools, not universal laws.                                                                 |
| 13 | It's Never Too Early to Think About Performance               | Consider performance during architectural design, not after the system becomes slow.                                  |
| 14 | Architecting Is About Balancing                               | Balance competing concerns: security, cost, maintainability, performance, delivery speed and complexity.              |
| 15 | Commit-and-Run Is a Crime                                     | Don't treat code delivery as the end of engineering responsibility.                                                   |
| 16 | There Can Be More Than One                                    | Keep alternative solutions open until sufficient evidence supports a decision.                                        |
| 17 | Business Drives                                               | Business goals should influence architectural priorities and direction.                                               |
| 18 | Simplicity Before Generality, Use Before Reuse                | Build what is needed now; generalize only when real usage justifies it.                                               |
| 19 | Architects Must Be Hands On                                   | Architecture should remain connected to actual implementation.                                                        |
| 20 | Continuously Integrate                                        | Integrate work frequently to discover problems early.                                                                 |

# **Part II — Make architecture practical and adaptable**

**Lessons 21–40**

| #  | Original lesson                                            | What you should learn                                                                                            |
| -- | ---------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| 21 | Avoid Scheduling Failures                                  | Understand dependencies, risks, realistic effort and uncertainty before committing to delivery dates.            |
| 22 | Architectural Tradeoffs                                    | Every design decision has costs. Understand and document what you gain and what you sacrifice.                   |
| 23 | Database As a Fortress                                     | Protect critical data with strong controls, security, integrity and deliberate access boundaries.                |
| 24 | Use Uncertainty As a Driver                                | Use uncertainty to guide experiments, architecture choices and prioritisation.                                   |
| 25 | Warning: Problems in Mirror May Be Larger Than They Appear | Small visible problems can hide larger systemic causes. Investigate root causes.                                 |
| 26 | Reuse Is About People and Education, Not Just Architecture | Reuse requires knowledge, documentation, adoption and shared understanding.                                      |
| 27 | There Is No 'I' in Architecture                            | Architecture is a collaborative activity, not the personal property of one architect.                            |
| 28 | Get the 1,000-Foot View                                    | Understand the whole system, business ecosystem and organisational context before diving into details.           |
| 29 | Try Before Choosing                                        | Validate architecture choices with prototypes, experiments and proof of concept.                                 |
| 30 | Understand the Business Domain                             | Learn the domain deeply before modelling or designing it.                                                        |
| 31 | Programming Is an Act of Design                            | Code is not merely implementation; it is where design decisions become concrete.                                 |
| 32 | Give Developers Autonomy                                   | Give developers freedom within meaningful architectural boundaries.                                              |
| 33 | Time Changes Everything                                    | Architecture must accommodate evolution, changing business requirements and technology.                          |
| 34 | "Software Architect" Has Only Lowercase a's; Deal with It  | Don't let the title become an ego or authority mechanism.                                                        |
| 35 | Scope Is the Enemy of Success                              | Control scope and focus on delivering achievable value.                                                          |
| 36 | Value Stewardship Over Showmanship                         | Protect the long-term health of the system rather than displaying architectural sophistication.                  |
| 37 | Software Architecture Has Ethical Consequences             | Consider privacy, fairness, safety, accountability and the impact of your decisions.                             |
| 38 | Skyscrapers Aren't Scalable                                | Don't assume that centralised, rigid or monolithic structures scale merely because they look organised.          |
| 39 | Heterogeneity Wins                                         | Different technologies and approaches can be appropriate for different needs; avoid uniformity for its own sake. |
| 40 | It's All About Performance                                 | Performance is a fundamental system concern, but it must be evaluated in context.                                |

# **Part III — Think in systems, boundaries and people**

**Lessons 41–60**

| #  | Original lesson                                               | What you should learn                                                                                                               |
| -- | ------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------- |
| 41 | Engineer in the White Spaces                                  | Pay attention to integration points, gaps between teams, systems and responsibilities.                                              |
| 42 | Talk the Talk                                                 | Communicate using language your audience understands; technical language alone is insufficient.                                     |
| 43 | Context Is King                                               | A decision only makes sense in its context. Avoid applying patterns without understanding the environment.                          |
| 44 | Dwarves, Elves, Wizards, and Kings                            | Recognise organisational roles, influence, politics and different kinds of power.                                                   |
| 45 | Learn from Architects of Buildings                            | Learn from physical architecture: constraints, structure, durability, adaptation and design trade-offs.                             |
| 46 | Fight Repetition                                              | Avoid unnecessary duplication, but don't create abstractions prematurely.                                                           |
| 47 | Welcome to the Real World                                     | Real projects involve legacy, constraints, imperfect people, budgets and practical compromises.                                     |
| 48 | Don't Control, but Observe                                    | Use feedback, metrics and observation to guide systems and teams instead of excessive control.                                      |
| 49 | Janus the Architect                                           | Architecture requires looking in two directions: toward business and requirements, and toward technology and implementation.        |
| 50 | Architects' Focus Is on the Boundaries and Interfaces         | Define boundaries, interfaces, responsibilities and interactions clearly.                                                           |
| 51 | Empower Developers                                            | Give teams the information, authority and tools needed to make decisions.                                                           |
| 52 | Record Your Rationale                                         | Record why decisions were made, not merely what was decided.                                                                        |
| 53 | Challenge Assumptions—Especially Your Own                     | Continuously question assumptions, including assumptions embedded in your architecture.                                             |
| 54 | Share Your Knowledge and Experiences                          | Make architectural knowledge accessible to the entire team.                                                                         |
| 55 | Pattern Pathology                                             | Don't misuse patterns or turn pattern names into excuses for unnecessary complexity.                                                |
| 56 | Don't Stretch the Architecture Metaphors                      | Metaphors help explain concepts but should not become rigid design rules.                                                           |
| 57 | Focus on Application Support and Maintenance                  | Design for operational support, debugging, deployment, maintenance and long-term evolution.                                         |
| 58 | Prepare to Pick Two                                           | Some architectural goals conflict. Be explicit about constraints and trade-offs rather than pretending everything can be maximised. |
| 59 | Prefer Principles, Axioms, and Analogies to Opinion and Taste | Ground decisions in reasoning, principles and evidence instead of personal preference.                                              |
| 60 | Start with a Walking Skeleton                                 | Build a minimal end-to-end working system early to validate architecture and delivery paths.                                        |

# **Part IV — Build systems that can survive reality**

**Lessons 61–80**

| #  | Original lesson                                     | What you should learn                                                                                             |
| -- | --------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------- |
| 61 | It Is All About the Data                            | Data models, integrity, ownership and lifecycle are fundamental architectural concerns.                           |
| 62 | Make Sure the Simple Stuff Is Simple                | Make common operations easy for developers and users.                                                             |
| 63 | Before Anything, an Architect Is a Developer        | Stay grounded in code, implementation realities and engineering practice.                                         |
| 64 | The ROI Variable                                    | Evaluate architectural decisions according to return on investment and business value.                            |
| 65 | Your System Is Legacy; Design for It                | Every system starts accumulating history. Design for future maintenance and change.                               |
| 66 | If There Is Only One Solution, Get a Second Opinion | Avoid architectural tunnel vision.                                                                                |
| 67 | Understand the Impact of Change                     | Assess the consequences, dependencies and risks of architectural change.                                          |
| 68 | You Have to Understand Hardware, Too                | Software runs on physical infrastructure. Understand resource limits, network, storage and computing constraints. |
| 69 | Shortcuts Now Are Paid Back with Interest Later     | Technical shortcuts create future costs. Make them consciously and manage them.                                   |
| 70 | "Perfect" Is the Enemy of "Good Enough"             | Deliver a suitable solution rather than endlessly pursuing perfection.                                            |
| 71 | Avoid "Good Ideas"                                  | Resist attractive ideas that don't address a real problem or have no justified value.                             |
| 72 | Great Content Creates Great Systems                 | Good domain information, data and content are critical to producing useful systems.                               |
| 73 | The Business Versus the Angry Architect             | Avoid becoming the architect who opposes every business request in the name of technical purity.                  |
| 74 | Stretch Key Dimensions to See What Breaks           | Test extreme conditions to discover architectural limits.                                                         |
| 75 | If You Design It, You Should Be Able to Code It     | Architectural proposals should be technically credible and implementable.                                         |
| 76 | A Rose by Any Other Name Will End Up As a Cabbage   | Naming and conceptual clarity matter; poor naming can distort understanding and design.                           |
| 77 | Stable Problems Get High-Quality Solutions          | Stable, well-understood requirements enable better solutions; unstable areas may need flexibility.                |
| 78 | It Takes Diligence                                  | Architecture requires persistence, attention to detail and follow-through.                                        |
| 79 | Take Responsibility for Your Decisions              | Architects must own their decisions and their consequences.                                                       |
| 80 | Don't Be Clever                                     | Prefer clear, understandable solutions over clever designs that are difficult to maintain.                        |

# **Part V — Become the architect who builds sustainable systems**

**Lessons 81–97**

| #  | Original lesson                                            | What you should learn                                                                                                          |
| -- | ---------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------ |
| 81 | Choose Your Weapons Carefully, Relinquish Them Reluctantly | Choose technology deliberately, and don't abandon useful tools without a good reason.                                          |
| 82 | Your Customer Is Not Your Customer                         | Understand the actual end users and beneficiaries, not merely the person who commissions the software.                         |
| 83 | It Will Never Look Like That                               | Actual implementations, user behaviour and production realities will differ from idealised designs.                            |
| 84 | Choose Frameworks That Play Well with Others               | Prefer technologies that integrate well and avoid unnecessary lock-in.                                                         |
| 85 | Make a Strong Business Case                                | Explain architectural decisions in terms of business value, cost, risk and outcomes.                                           |
| 86 | Control the Data, Not Just the Code                        | Data ownership, access, integrity and control matter as much as source-code control.                                           |
| 87 | Pay Down Your Technical Debt                               | Manage technical debt intentionally instead of allowing it to accumulate unchecked.                                            |
| 88 | Don't Be a Problem Solver                                  | Don't rush to solve problems for others. Help people understand, own and solve their problems.                                 |
| 89 | Build Systems to Be Zuhanden                               | Build software that becomes a natural, useful tool in people's work rather than something they constantly have to think about. |
| 90 | Find and Retain Passionate Problem Solvers                 | Strong teams are built around capable, motivated people who care about solving real problems.                                  |
| 91 | Software Doesn't Really Exist                              | Software is meaningful through the people, processes and real-world interactions it supports.                                  |
| 92 | Learn a New Language                                       | Continuously expand your thinking through new programming languages and paradigms.                                             |
| 93 | You Can't Future-Proof Solutions                           | Don't pretend you can predict the future. Build systems that can adapt.                                                        |
| 94 | The User Acceptance Problem                                | Technical success does not guarantee user acceptance.                                                                          |
| 95 | The Importance of Consommé                                 | Understand the importance of the underlying essence and quality of a solution rather than merely its visible surface.          |
| 96 | For the End User, the Interface Is the System              | Users experience the system through its interface. Interface quality is central to system quality.                             |
| 97 | Great Software Is Not Built, It Is Grown                   | Software evolves through continuous feedback, adaptation, learning and improvement.                                            |

# **What I think are the 15 most important lessons for your work**

If I were teaching you this book as an architect rather than asking you to read 97 chapters, I would prioritise these 15:

**My priority list**

1. **Simplify essential complexity.** Your job is to solve the real domain complexity without adding unnecessary architectural complexity.
2. **Understand the business domain.** Architecture starts with understanding what the business is actually doing.
3. **Seek the value behind requirements.** Don't implement requests blindly.
4. **Business drives architecture.** Technology should serve strategic goals.
5. **Architecture is about balancing.** There is rarely a perfect solution.
6. **Simplicity before generality.** Avoid speculative abstraction.
7. **Architects must be hands-on.** Keep coding and validating your designs.
8. **Start with a walking skeleton.** Prove the architecture early with a working end-to-end slice.
9. **Focus on boundaries and interfaces.** Architectural quality is strongly influenced by how responsibilities interact.
10. **Record your rationale.** ADRs should explain the reasoning behind decisions.
11. **Challenge assumptions.** Never treat your own decisions as unquestionable.
12. **Design for maintenance.** Production, support, evolution and debugging are architectural concerns.
13. **Design for failure.** Systems, people, networks and automation can all fail.
14. **Take responsibility.** An architect owns the consequences, not just the diagram.
15. **Grow software continuously.** Architecture evolves through implementation, feedback and learning.

# **How I would apply these lessons to PublicDigit**

This is where the book becomes particularly valuable as a practical architectural guide.

| Book principle                 | Practical application to PublicDigit                                                                              |
| ------------------------------ | ----------------------------------------------------------------------------------------------------------------- |
| Understand the business domain | Continue your DDD discovery before adding implementation complexity.                                              |
| Simplify essential complexity  | Keep constitutional governance complexity in the domain, not scattered throughout Laravel controllers and UI.     |
| Boundaries and interfaces      | Protect Membership, Governance, Geography, Organisation, Adjudication and other contexts through clear contracts. |
| Record your rationale          | Maintain ADRs, principal decisions, rulings and implementation authorisations.                                    |
| Start with a walking skeleton  | Deliver narrowly scoped vertical slices rather than huge speculative subsystems.                                  |
| Challenge assumptions          | Review every accepted model and implementation assumption against real governance rules.                          |
| Design for maintenance         | Ensure every feature can be tested, observed, audited and maintained.                                             |
| Business drives                | Constitutional legitimacy and governance rules drive implementation, not framework convenience.                   |
| Quantify                       | Measure reliability, transaction consistency, query performance, operational risk and implementation progress.    |
| Empower developers             | Use clear boundaries and contracts to allow independent implementation without losing governance control.         |
| Avoid cleverness               | Don't turn the platform into an excessively abstract framework.                                                   |
| Technical debt                 | Track deliberate compromises and prioritise their repayment.                                                      |
| Design for failure             | Protect against transaction failures, retries, concurrency issues and inconsistent state.                         |
| Take responsibility            | Principal decisions should include consequences, scope, constraints and explicit implementation authorisation.    |
| Software grows                 | Treat PublicDigit as an evolving governance platform with controlled, incremental change.                         |

**My opinion:** You are already applying many of the ideas in this book in PublicDigit, particularly DDD, architectural governance, decision records, bounded contexts, incremental implementation, deliberate authorisation and controlled change.

The book could therefore serve less as a new methodology for you and more as a **personal architectural discipline and self-review framework**.

## **How I suggest we study this book**

Rather than simply summarising all 97 chapters once, I would turn it into a structured learning programme:

- **Module 1 — Architect's mindset:** Lessons 1–20
- **Module 2 — Architecture and decision-making:** Lessons 21–40
- **Module 3 — Systems, boundaries and leadership:** Lessons 41–60
- **Module 4 — Engineering sustainable systems:** Lessons 61–80
- **Module 5 — Becoming a mature architect:** Lessons 81–97

For each lesson, we could study the actual chapter, discuss its meaning, challenge it, examine a real example from PublicDigit or your other projects, and derive a practical rule you can use in your architectural work.

**I would recommend treating this as your Software Architect Masterclass — using this book as the foundation and your real projects as the laboratory.**

Source: *97 Things Every Software Architect Should Know*, edited by Richard Monson-Haefel (2009). The lesson titles above are based on the book's table of contents; the explanations and applications are my interpretations.

I can start with Lesson 1 and teach it deeply, including its original chapter's reasoning, examples, and how to apply it to your own architectural decisions.