# **PublicDigit — Member Experience Design**

## **What should an ordinary member see and be able to do?**

My recommendation is to design PublicDigit from the member's perspective around one simple idea:

**A member should open PublicDigit and immediately understand their membership, their organisation, their representatives, their discussions and what requires their attention.**

The member should not need to understand the backend contexts or navigate through complicated organisational structures to participate.

I recommend **8 main pages**, with additional detail pages opening from them. We should avoid creating a separate page for every small activity.

# **1. The member's main dashboard**

This is the most important page.

When a member logs in, show a personalised dashboard based on their active membership and organisational home.

**Namaste, Member**

Your organisation · Ward 5, District A

**Membership**

Active

# **ORG-2026-000123**

Your digital membership card

Member since: 2026

**Your organisation**

**Your home unit: Ward 5**

Municipality A → District A → Province → Central Organisation

Explore organisation structure →

**Your forums**

**Ward 5 Forum**

4 new messages

**Municipality Forum**

2 new messages

**District Forum**

1 new message

**Central Forum**

No new messages

**Your attention**

**New announcement**

District Committee published an update

**Upcoming meeting**

Municipality meeting — example

Illustrative dashboard and sample information, not live PublicDigit data.

The dashboard should answer five questions:

1. Am I an active member?
2. Where do I belong in the organisation?
3. Which committees represent me?
4. What is happening in my forums?
5. What requires my attention?

# **2. How many pages does a member need?**

I recommend eight main navigation pages.

## **Member portal — main navigation**

01

**Dashboard**

/portal

02

**My Membership**

/portal/membership

03

**My Organisation**

/portal/organisation

04

**Committees & Representatives**

/portal/committees

05

**My Forums**

/portal/forums

06

**News & Events**

/portal/news-events

07

**Notifications**

/portal/notifications

08

**My Profile & Settings**

/portal/profile

These are proposed routes for the frontend, not existing repository routes.

## **3. What belongs inside each page?**

| Page                  | Content and actions                                                                       |
| --------------------- | ----------------------------------------------------------------------------------------- |
| Dashboard             | Membership summary, home unit, unread messages, announcements, upcoming events            |
| My Membership         | Digital card, membership status, application history, placement history, transfer request |
| My Organisation       | Hierarchy, my home unit, upper units, organisational information and member directory     |
| Committees            | Relevant committees, committee members, office holders and terms                          |
| My Forums             | All forums available through the member's organisational hierarchy                        |
| News & Events         | Official announcements, newsletters, publications, meetings and events                    |
| Notifications         | All personal notifications, unread messages and decisions                                 |
| My Profile & Settings | Personal details, privacy, contact preferences and notification preferences               |

The member should not need separate pages for every organisational level. For example, selecting District A inside My Organisation should open the district's details.

## **4. How should all hierarchical forums be visible?**

This is one of the most important UX decisions.

I recommend a dedicated **My Forums** page with a hierarchical forum directory.

For a member whose home is Ward 5, the page should display:

**My Forums**

5 available

Forums available through your organisational hierarchy

**Central Organisation Forum**

3 unread

Organisation-wide discussion

**Province Forum**

2 unread

**District A Forum**

1 unread

**Municipality A Forum**

4 unread

**Ward 5 Forum**

6 unread

Illustrative hierarchy and unread counts.

### **Forum navigation**

Each forum should have its own discussion area:

- Discussions / topics
- Latest messages
- Pinned announcements
- Search
- Members participating
- Start a discussion
- Follow or unfollow a discussion

A member can open any of the five forums directly from the directory.

**Important:** The forum list is based on the member's effective organisational home and its ancestors. It does not automatically expose unrelated or sibling units' forums.

## **5. How should forum notifications work?**

I recommend three levels of notification.

**A. New discussion**

Recommended default

Notify members when someone starts a new discussion in a forum they can access, according to their notification preference.

**B. New message or reply**

Recommended default for followed discussions

Notify members when someone replies to a discussion they have followed or participated in.

**C. Personal mention**

Always notify

Notify a member when someone mentions them directly using @name.

I would also provide a per-forum setting:

- All new messages.
- Only new discussions and followed discussions.
- Only mentions and important announcements.
- Mute this forum.

This prevents a very active central forum from generating hundreds of unwanted notifications.

### **Notification delivery**

I recommend three delivery channels:

| Channel | Purpose                                               |
| ------- | ----------------------------------------------------- |
| In-app  | Notification centre and unread count                  |
| Email   | Important updates and configurable summaries          |
| Push    | Immediate mobile/browser notifications, where enabled |

The member should receive a notification with:

- Organisation and forum name.
- Discussion title.
- Sender.
- Short message preview.
- Time.
- Direct link to the discussion.

Example:

**New forum message**

09:42

**District A Forum**

A new reply was posted in *Upcoming District Meeting*.

Posted by: Committee Member

Open discussion →

## **6. Notification settings for members**

I recommend one central notification settings page, with additional controls inside each forum.

**Notification preferences**

**New messages**

All new messages in my accessible forums

Only discussions I follow

No notifications for new messages

Notify me about replies to my discussions

Notify me when someone mentions me

**Delivery channels**

Email notifications

Browser/mobile push notifications

Illustrative settings preview. These are proposed preferences, not implemented controls.

My recommendation is to make the choices configurable per forum, with a global default.

A member should be able to choose all messages if they want complete participation, without forcing that notification volume on everybody.

## **7. Who can access what?**

Here is the proposed access model.

| Feature                         | Public visitor                   | Active member                | Former member                            |
| ------------------------------- | -------------------------------- | ---------------------------- | ---------------------------------------- |
| Public organisation information | Yes                              | Yes                          | Yes                                      |
| Personal membership record      | No                               | Own record                   | Read-only                                |
| Digital membership card         | No                               | Own card                     | Historical card                          |
| Member directory                | No                               | Own unit and descendants     | No active directory                      |
| Organisational hierarchy        | Public information               | Relevant hierarchy           | Public information                       |
| Committee directory             | Public information as configured | Relevant committees          | Public information as configured         |
| Forums                          | Public forums only               | Eligible hierarchical forums | No member-only access                    |
| Forum participation             | No                               | Yes, where eligible          | No                                       |
| Personal notifications          | No                               | Yes                          | Historical/personal records as permitted |

All access must be checked against current membership status, organisation, effective placement, authority and privacy rules.

## **8. How many actual pages will be necessary?**

My final UX estimate:

# **8**

**Main member navigation pages**

# **Approximately 12–16**

**Including important detail pages and workflows**

Planning estimate, not a fixed technical requirement.

Some examples of additional detail pages:

- Membership card detail.
- Membership history.
- Placement-change application.
- Organisation unit detail.
- Committee detail.
- Forum discussion detail.
- Notification detail.

We should use tabs and expandable sections rather than create unnecessary pages.

## **9. Important backend architecture for notifications**

I recommend a dedicated notification capability, but not necessarily a new bounded context at this stage.

When a member posts a message:

1. Forum records the message.
2. Forum determines the eligible audience for that forum.
3. The notification capability checks individual preferences.
4. Notifications are created for eligible recipients.
5. Email or push delivery is scheduled according to preferences.
6. The notification links to the original discussion.

There are important technical safeguards:

- Do not notify the author about their own message.
- Do not send duplicate notifications on retries.
- Recheck access when the recipient opens the discussion.
- Respect muted forums and ended memberships.
- Preserve unread/read status.
- Support high-volume forums without slowing down message submission.

**An important existing architecture constraint:** PublicDigit's established rule makes Audit the sole domain-event consumer. Therefore, do not implement notifications as another unrestricted event subscriber. Use an explicit Forum-to-notification application contract or port, with reliable delivery handling, and review any proposed change to the event-consumption architecture separately.

# **10. My final UX recommendation**

The member should have a simple experience:

## **My PublicDigit**

**My Membership**

Who I am in the organisation

**My Organisation**

Where I belong

**My Committees**

Who represents me

**My Forums**

Where I participate

**My Notifications**

New activity

What is happening and what needs my attention

## **11. Two decisions I want to confirm with you**

Before we make this the official Member Experience specification, I want to settle two points.

**Question 1 — Forum directory**

Should the member see:

Only forums of their own unit and all upper hierarchical units.

All forums of the organisation, including unrelated units, but participate only in eligible forums.

**Question 2 — New message notifications**

What should be the default?

Notify about every new message in all accessible forums.

Notify about new discussions and replies in followed discussions; mentions always notify.

Let members configure notification behaviour separately for each forum.

Confirm member experience decisions

My preference is to combine the second notification approach with per-forum customisation. This gives members control without overwhelming them with messages.