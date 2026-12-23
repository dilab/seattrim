# Backlog

### [B-001] refresh: how to free up zoom licenses
- type: refresh
- cluster: reclaim-licenses
- target: /blog/how-to-free-up-zoom-licenses
- score: 0.5 (potential 1 × ease 6 × fit 9)
- evidence: vol none (topic <20: no Labs or Ads data for the keyword or its PAA), KD treated as 50, intent informational (from SERP; no Labs row), top5 median 5078 words (2 pages), features: ai_overview, people_also_ask, big brands in top10: 6, ours: none, pages parsed 2/5 (1 unparsed; the rest of the top 10 is Zoom's community forum and Reddit)
- status: done:2026-12-03
- branch: seo/B-001-blog/how-to-free-up-zoom-licenses
- claimed: 2026-12-02
- review: round 2 escalate 2026-12-03
- revised: round 1 2026-12-02 (1/1 applied)
- brief:
  intent: informational → how-to; a Zoom admin who has run out of Licensed seats or has a renewal coming, has looked at User Management and cannot tell which seats are safe to take back
  must cover: why seats go unused (slow offboarding, over-provisioning, add-on waste); how to track usage in the portal (last login, usage reports, CSV export); how to identify inactive users; how to reclaim the seats; doing it on a schedule
  must answer: How do I check which Zoom license I have? | How do I remove a Zoom room license? | How do I stop Zoom auto payment?
  angle: The two ranking vendor pages are 5,000-word product pitches that say "reclaim" without showing a single portal click, and the rest of the SERP is forum threads from admins who cannot assign a license. Keep the page the one that walks through the exact portal steps and says plainly that a downgrade frees a seat while only a quantity change at renewal changes the bill. Add the "can't assign a license even though seats look free" case the forum threads keep asking about, only as far as Zoom's help center documents it.
  format: how-to, 1800–2200 words
  images: hero, steps, compare, stat
  internal links: /blog/zoom-inactive-users-report-explained, /blog/zoom-deactivated-user-still-using-a-license, /zoom-license-audit
  avoid: definition intro; repeating the inactive-hosts report detail the inactive-users hub owns; Zoom prices; "How to host a free Zoom?" (off-subject); any claim a downgrade saves money today; competitor names as headings; Zoom Rooms behaviour not verified in Zoom's help center
  sources: https://www.cloudeagle.ai/blogs/how-to-manage-zoom-licenses-for-remote-teams, https://www.cloudeagle.ai/blogs/how-to-manage-zoom-licenses-effectively-with-cloudeagle-ai
  serp_context: seo/data/serp/2026-11-30/how-to-free-up-zoom-licenses.json

### [B-002] refresh: zoom inactive users report
- type: refresh
- cluster: inactive-users
- target: /blog/zoom-inactive-users-report-explained
- score: 0.5 (potential 1 × ease 6 × fit 9)
- evidence: vol none (topic <20: no Labs or Ads data for the keyword or its PAA), KD treated as 50, intent informational (from SERP; no Labs row), top5 median 900 words (3 pages, one off-topic), features: ai_overview, people_also_ask, big brands in top10: 7, ours: 8, pages parsed 3/5 (2 fetched, 1 parsed; the rest is Zoom's forums and YouTube); page is 918 words, under the 1200 floor
- status: done:2026-12-04
- branch: seo/B-002-blog/zoom-inactive-users-report-explained
- claimed: 2026-12-04
- review: round 2 ready 2026-12-04
- revised: round 1 2026-12-04 (1/1 applied)
- brief:
  intent: informational → how-to; a Zoom admin asked for a list of who is not using their license, who has found Reports in the portal and is unsure which report answers the question
  must cover: who can access reports and where they are in the portal (Admin center vs My account); generating the Active Hosts report step by step, by host and by meeting; exporting the report and the report queue; which other usage and user-activity reports exist and what each is for
  must answer: How to get Zoom usage report? | Can you see Zoom activity history? | Does Zoom detect inactivity? | Does Zoom kick you out for inactivity?
  angle: Zoom's own two help pages rank first and fourth and explain how to generate a report, never what to do with it or why "inactive" means "did not host" rather than "did not log in". The page already ranks 8th with that explanation; add the missing procedure (requirements, numbered steps, export, report queue) so it answers the query in full, and a short section separating the admin report from the in-meeting inactivity questions people also ask.
  format: how-to, 1200–1500 words
  images: hero, steps, compare, quote
  internal links: /blog/how-to-free-up-zoom-licenses, /blog/zoom-deactivated-user-still-using-a-license, /zoom-license-audit
  avoid: definition intro; the downgrade checklist the reclaim-licenses hub owns; participant or attendance analytics (never-write: meeting content); API behaviour not in Zoom's documentation; Zoom Phone and contact-centre reports
  sources: https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0060623, https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0059073, https://itsupport.ou.edu/TDClient/30/Unified/KB/Article/3175/Reporting-Inappropriate-Behavior-in-a-Zoom-Meeting
  serp_context: seo/data/serp/2026-11-30/zoom-inactive-users-report.json

### [B-003] refresh: zoom deactivated user still using a license
- type: refresh
- cluster: offboarding
- target: /blog/zoom-deactivated-user-still-using-a-license
- score: 0.4 (potential 1 × ease 6 × fit 7)
- evidence: vol none (topic <20: no Labs or Ads data; SERP has no PAA), KD treated as 50, intent informational (from SERP; no Labs row), top5 median n/a, features: ai_overview, big brands in top10: 9, ours: none in the top 10 (Search Console 2026-11-27: 11 impressions at position 6.2), pages parsed 0/5 (the whole top 10 is Zoom's community forum, so must cover comes from the thread titles, not parsed pages); page is 750 words, under the 1200 floor; sitecheck 2026-11-30: description is 207 chars (max 165), to be fixed in this refresh
- status: done:2026-12-09
- branch: seo/B-003-blog/zoom-deactivated-user-still-using-a-license
- claimed: 2026-12-09
- review: round 2 ready 2026-12-09
- revised: round 1 2026-12-09 (2/2 applied)
- brief:
  intent: informational → how-to; a Zoom admin who deactivated a leaver and still sees the seat counted, or cannot remove the user, and went to the community forum first
  must cover: what deactivation does to the license and the seat; a deactivated user who still shows as Licensed; a user who cannot be deleted from User Management; what the user sees ("your account has been disabled by your admin"); what happens to access when a license is removed or expires
  must answer: (the SERP shows no People Also Ask; answer the forum thread questions) How can I get a Licensed user removed? | Why can't I delete a member from User Management? | What happens to a Zoom account after the license is removed?
  angle: Every result in the top 10 is an unanswered or half-answered Zoom community thread. A page that states the documented behaviour once (deactivating removes the license, the seat stays on the bill until the quantity is reduced) and then handles each forum case with the portal steps has no article to compete against. Bring the page above the 1200-word floor with those cases, not with padding, and shorten the description to 165 characters.
  format: how-to, 1200–1500 words
  images: hero, steps, compare
  internal links: /blog/how-to-free-up-zoom-licenses, /blog/zoom-inactive-users-report-explained, /zoom-license-audit
  avoid: definition intro; PATCH-on-deactivated-users behaviour and anything else still open in docs/MARKETPLACE_SUBMISSION.md; data-retention or legal advice; the full downgrade checklist the reclaim-licenses hub owns; any saving "today"
  sources: https://community.zoom.com/meetings-2/how-can-i-get-a-licensed-user-name-removed-40543, https://community.zoom.com/billing-account-management-32/not-able-to-delete-member-from-user-management-69808, https://community.zoom.com/meetings-2/zoom-account-access-after-license-expires-46258 (forum threads, for the questions only; facts come from Zoom's help center)
  serp_context: seo/data/serp/2026-11-30/zoom-deactivated-user-still-using-a-license.json

### [B-004] write: reduce zoom license quantity
- type: write
- cluster: renewal
- score: 0.3 (potential 1 × ease 4 × fit 7)
- evidence: vol none (topic <20: no Labs or Ads data for the keyword; one PAA has 10/mo and is a never-write topic), KD treated as 50, intent informational (from SERP; no Labs row), top5 median n/a, features: ai_overview, people_also_ask, discussions, big brands in top10: 6, ours: none, pages parsed 0/5 (2 unparsed, both HTTP 403; the rest is forums, Reddit and Facebook)
- status: done:2026-12-01
- branch: seo/B-004-reduce-zoom-license-quantity
- claimed: 2026-12-01
- review: round 2 ready 2026-12-01
- revised: round 1 2026-12-01 (4/4 applied)
- brief:
  intent: informational → how-to; the account owner or billing admin a few weeks before renewal who knows how many seats are in use and wants the bill to match, and has found only forum threads
  must cover: where the license quantity is changed in Billing and who is allowed to change it; when a reduction takes effect (end of the current term, not immediately); what to do with users first so the count fits (downgrade or delete before reducing); working out the number to renew at; what is different on a contract or through a reseller
  must answer: How do I assign a Zoom license to someone? | How do I remove a Zoom room license?
  angle: Nothing in the top 10 is an article on the question: it is forum threads about license counts that do not add up, plus two off-topic cost pieces. Write the page Zoom's help center splits across several articles: the order of operations (free the seats, then reduce the quantity, and when the change lands on the bill), each step tied to the Zoom help page it comes from. This would be the first page in the renewal cluster, which has no hub.
  format: how-to, 1200–1600 words
  images: hero, steps, stat, quote
  internal links: /blog/how-to-free-up-zoom-licenses, /blog/zoom-deactivated-user-still-using-a-license, /zoom-license-audit
  avoid: definition intro; Zoom prices or discounts unless quoted from a dated Zoom page; "How to get rid of 40 minute Zoom limit?" (never-write: ways around licensing); "How to reduce data usage in a Zoom meeting?" (off-subject); plan usage on non-master accounts (unverified); any claim that downgrading lowers the bill by itself
  sources: none parsed; use Zoom's help center billing articles, cited in the article
  serp_context: seo/data/serp/2026-11-30/reduce-zoom-license-quantity.json

### [B-005] write: zoom license types
- type: write
- cluster: reclaim-licenses
- also_targets: zoom license (vol 590, kd 49)
- score: 3.8 (potential 7 × ease 6 × fit 9)
- evidence: vol 90/mo (topic 1110: kw + 1 PAA with data (10) + 8 variants (420) + folded "zoom license" (590)), KD 28, intent informational, top5 median 2056 words (3 pages), features: ai_overview, people_also_ask, big brands in top10: 3, ours: none, pages parsed 3/5 for this keyword plus 2 from the "zoom license" SERP (6 of the top 9 were unresolved Google redirects or forums). "zoom license" was folded in because one page with one h1 answers both; no second item
- status: done:2026-12-09
- branch: seo/B-005-zoom-license-types
- claimed: 2026-12-08
- review: round 2 ready 2026-12-08
- revised: round 1 2026-12-08 (3/3 applied)
- brief:
  intent: informational → guide; a Zoom admin or the person who pays for the account, trying to work out which kinds of license exist and which one a given user needs, usually before buying seats or before deciding who can drop to Basic
  must cover: Basic (free) and what it includes; Pro; Business and Business Plus; Enterprise; add-on licenses (Large Meeting, Webinar, Zoom Rooms, Zoom Phone); monthly versus annual billing
  must answer: What is a Zoom license? | Is Zoom only free for 40 minutes? | Can I buy Zoom for 1 month only? | Why is Zoom asking me to pay?
  angle: Every page in the top 10 is a price sheet organised by plan, written for a buyer. None explains licenses the way an admin sees them in User Management: the account has a plan, each user has a type (Basic or Licensed), and add-on licenses are assigned per user on top. Write that page, with the plan names as context and no prices, and end on which users need Licensed at all. That is the question the price sheets never ask.
  format: guide, 1650–2200 words
  images: hero, compare, steps, quote
  internal links: /blog/how-to-free-up-zoom-licenses, /blog/reduce-zoom-license-quantity, /zoom-license-audit
  avoid: definition intro; every Zoom price, per-seat cost or discount (never-write); plan limits that have no row in docs/zoom-api-notes.md §15; ways around the 40-minute limit (state the limit only if sourced); the downgrade checklist the hub owns; competitor or "alternatives" sections; Zoom AI Companion pricing
  sources: https://projectmanagers.net/zoom-pricing/, https://www.aimadefor.com/blog/zoom-pricing-2026/, https://minuteslink.com/blog/zoom-pricing-in-2025, https://thinkmovesolutions.com/pricing-for-zoom/, https://msudenver.teamdynamix.com/TDClient/2313/Portal/KB/Article/153975/What-is-Zoom (for structure and questions only; facts come from Zoom's help center)
  serp_context: seo/data/serp/2026-12-07/zoom-license-types.json (folded keyword: seo/data/serp/2026-12-07/zoom-license.json)

### [B-006] write: zoom basic license
- type: write
- cluster: reclaim-licenses
- score: 1.8 (potential 5 × ease 4 × fit 9)
- evidence: vol 140/mo (topic 430: kw + 1 PAA with data (10) + 3 variants (280)), KD 41 (the 2026-11-30 pool had 27), intent informational, top5 median n/a, features: ai_overview, people_also_ask, big brands in top10: 5, ours: none, pages parsed 0/5 (the one resolved article is behind a university login; the rest is Reddit, YouTube, Zoom's forum and unresolved redirects, so must cover comes from titles and PAA). Not in the score: zylo.com ranks 9 for "zoom basic plan" (9,900/mo, KD 44), which this page would also answer
- status: done:2026-12-23
- branch: seo/B-006-zoom-basic-license
- claimed: 2026-12-22
- review: round 1 ready 2026-12-22
- brief:
  intent: informational → guide; an admin about to move someone from Licensed to Basic (or a user who just was) who wants to know what a Basic user can still do
  must cover: what a Basic license is and that it is free; what a Basic user can and cannot do compared with Licensed; what changes for a user moved from Licensed to Basic inside a paid account; how to see who is Basic in User Management; how to move a user back to Licensed
  must answer: Is the basic Zoom account free? | What happens if you go over 40 minutes on Zoom?
  angle: The results are pricing pages and forum threads that treat Basic as the free tier a consumer signs up for. Nobody describes Basic as a user type inside a paid account, which is what an admin needs before a downgrade: what the person keeps, what they lose, and that it can be reversed. SeatTrim's whole action is this change, so the page can be exact about it.
  format: guide, 1200–1600 words
  images: hero, compare, quote
  internal links: /blog/how-to-free-up-zoom-licenses, /blog/zoom-inactive-users-report-explained, /zoom-license-audit
  avoid: definition intro; Zoom prices, including the PAA "How much is a Zoom room license?" and "Can I buy Zoom for 1 month only?"; ways around the 40-minute limit; any Basic limit with no row in docs/zoom-api-notes.md §15; implying a downgrade lowers the bill; the downgrade checklist the hub owns
  sources: none parsed; https://community.zoom.com/t5/Billing-Account-Management/Basic-vs-Pro-License/m-p/116509 (forum thread, for the questions only; facts come from Zoom's help center)
  serp_context: seo/data/serp/2026-12-07/zoom-basic-license.json

### [B-007] write: how to deactivate zoom account
- type: write
- cluster: offboarding
- score: 1.7 (potential 3 × ease 8 × fit 7)
- evidence: vol 210/mo (topic 210: kw only; no PAA has data, no variants), KD 13, intent informational, top5 median n/a, features: ai_overview, people_also_ask, big brands in top10: 6, ours: none, pages parsed 0/5 (8 of 9 results were unresolved Google redirects; the titles are YouTube videos and consumer "delete my Zoom account" guides). The SERP reads the query as a person closing their own account, not an admin deactivating a user; the brief serves both and the owner may prefer to drop it
- status: open
- brief:
  intent: informational → how-to; mostly individuals closing their own Zoom account, plus admins who want to switch off a leaver's account without deleting it
  must cover: deactivating a user as an admin (User Management) versus terminating your own account; what deactivation does to the user's license and sign-in; deactivate versus delete versus unlink; how to reactivate; why the seat stays on the plan afterwards
  must answer: How do I get back into my Zoom account? | How do I get my Zoom account unlocked?
  angle: The results all answer "delete my own account" and none separates the two things "deactivate" means in Zoom: an admin switching off a user inside an account, and an owner closing the account. Lead with that split in the first screen, give the admin procedure in full, and give the self-service case one short section that says where Zoom documents it.
  format: how-to, 1200–1500 words
  images: hero, steps, compare
  internal links: /blog/zoom-deactivated-user-still-using-a-license, /blog/how-to-free-up-zoom-licenses, /zoom-license-audit
  avoid: definition intro; the "deactivated user still Licensed" case the offboarding hub owns (link to it); PATCH-on-deactivated-users and other open items in docs/MARKETPLACE_SUBMISSION.md; data-retention or legal advice; phone-app walkthroughs that are not in Zoom's help center; the PAA "How do I deactivate Zoom mode?" (not about accounts)
  sources: none parsed (titles only: glitter.io "How to Delete a Zoom Account for Expert Off-Boarding", partitionwizard.com "How to Delete Zoom Account?"); facts come from Zoom's help center
  serp_context: seo/data/serp/2026-12-07/how-to-deactivate-zoom-account.json

### [B-008] write: how to add users to zoom account
- type: write
- cluster: reclaim-licenses
- score: 1.6 (potential 3 × ease 6 × fit 9)
- evidence: vol 30/mo (topic 260: kw + 7 variants (230); no PAA has data), KD 26, intent informational, top5 median 291 words (1 page), features: ai_overview, people_also_ask, video, discussions, big brands in top10: 6, ours: none, pages parsed 1/5 (a Mitel integration manual; the rest is Zoom's community forum, so must cover leans on the thread titles)
- status: open
- brief:
  intent: informational → how-to; an account owner or new admin who has to give a colleague access and is not sure whether that needs another paid seat
  must cover: adding a user in User Management step by step; choosing Basic or Licensed when you add them; what the invited person sees and the pending state until they accept; adding several users at once (CSV import); what to do when no Licensed seat is free
  must answer: What is the URL for the Zoom admin portal? | How do I manage sub accounts in Zoom?
  angle: The forum threads behind this query are people who added a user and were surprised by a seat they had to buy, or by an invite that never got accepted. Zoom's own steps stop at "click Add". Write the steps plus the two things they leave out: check for a free Licensed seat first, and a pending invite holds that seat until it is accepted or removed.
  format: how-to, 1200–1500 words
  images: hero, steps, quote
  internal links: /blog/how-to-free-up-zoom-licenses, /blog/reduce-zoom-license-quantity, /zoom-license-audit
  avoid: definition intro; the PAA "Can two people join a Zoom from the same account?" (sharing one Licensed account is never-write) and "How do I join someone else's Zoom meeting?" (off-subject); sub-account or master-account behaviour with no row in docs/zoom-api-notes.md §15 (answer that question only as far as Zoom's help center goes); seat prices; the pending-invite clean-up the hub owns (link to it)
  sources: https://www.mitel.com/sites/default/files/s3_imports/Business%20Phone%20Systems/MiVoice%20MX-ONE/8.1/en/online-cpi-html/CPI_DITA/4_GS/57_1531-ANF90143/Topics/Adding_a_new_Zoom_user.html, https://community.zoom.com/meetings-2/how-do-i-give-my-employee-access-to-the-zoom-account-i-have-set-up-for-her-12737 (forum thread, for the questions only; facts come from Zoom's help center)
  serp_context: seo/data/serp/2026-12-07/how-to-add-users-to-zoom-account.json

### [B-009] write: how to cancel zoom subscription
- type: write
- cluster: renewal
- score: 5.6 (potential 8 × ease 10 × fit 7)
- evidence: vol 1600/mo (topic 5760: kw + 2 PAA with data (20) + 23 variants (4140)), KD 7, intent informational, top5 median 850 words (3 pages), features: ai_overview, people_also_ask, video, big brands in top10: 6, ours: none, pages parsed 3/5 (3 fetched, all Zoom's help center, which holds ranks 1–3; the rest is Zoom's forums and unresolved redirects). The searcher is mostly an individual or small-team owner cancelling outright, wider than the ICP; the brief keeps the admin case (reduce instead of cancel) as the part only this site covers. The renewal cluster still has no hub
- status: done:2026-12-17
- review: round 2 ready 2026-12-15
- revised: round 1 2026-12-15 (2/2 applied)
- branch: seo/B-009-how-to-cancel-zoom-subscription
- claimed: 2026-12-15
- brief:
  intent: informational → how-to; an account owner or billing admin who wants the charges to stop, often days before a renewal, who may have looked for a Cancel button and not found it, or who only needs fewer seats and thinks cancelling is the only way
  must cover: who is allowed to cancel (owner, admin, or a role with billing privileges) and the web-portal steps in Plans and billing; add-ons are cancelled before the base plan; what happens afterwards (the plan runs to the end of the paid term, then the account becomes Basic); a subscription bought through Google Play, the Apple App Store or a reseller is cancelled there, not in the portal; when cancelling is blocked (unpaid balance, no self-service option, no access to the owner's email)
  must answer: Can I cancel my Zoom subscription after one month? | How do I completely cancel my subscription? | Why can't I delete my Zoom account? | How do I remove the payment method in Zoom?
  angle: Zoom's help center answers this across three separate articles (direct, Google Play, troubleshooting charges) and nothing else in the top 10 is an article. Put the whole decision on one page: first work out where the subscription is billed, then the steps for that route, then what the account looks like the day after the term ends. Add the fork nobody on the SERP offers: if the account is staying and only has too many seats, reduce the license quantity instead of cancelling, with a link to that guide. Every statement about timing and refunds is quoted from the Zoom page it comes from and linked.
  format: how-to, 1200–1500 words
  images: hero, steps, compare, quote
  internal links: /blog/reduce-zoom-license-quantity, /blog/how-to-free-up-zoom-licenses, /zoom-license-audit
  avoid: definition intro; Zoom prices or what a refund would be worth (never-write: prices); refund or chargeback advice beyond what Zoom's page states (no legal advice); the reduce-quantity procedure the sibling page owns (link to it); any claim that a downgrade or a cancellation saves money today; phone-app walkthroughs not in Zoom's help center; deleting the account as a way to cancel unless Zoom's help center documents it
  sources: https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0066687, https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0083524, https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0066821
  serp_context: seo/data/serp/2026-12-14/how-to-cancel-zoom-subscription.json

### [B-010] write: transfer zoom account ownership
- type: write
- cluster: offboarding
- score: 0.7 (potential 1 × ease 10 × fit 7)
- evidence: vol 20/mo (topic 80: kw + 3 variants (60); no PAA has data), KD 0, intent transactional, top5 median n/a, features: ai_overview, people_also_ask, big brands in top10: 8, ours: none, pages parsed 0/5 (the whole top 9 is Zoom's community and developer forums plus one unresolved redirect, so must cover comes from the thread titles and PAA, not parsed pages)
- status: open
- brief:
  intent: transactional → how-to; an admin or successor at an organization whose Zoom account owner is leaving or has already left, who has found that only the owner can hand the account over
  must cover: what the owner role is and how it differs from admin; changing the account owner step by step, and that the current owner has to do it; what to do when the previous owner has already left or their sign-in is gone; what happens to the former owner's role and license afterwards; ownership of the account versus ownership of a Marketplace app or of one user's meetings
  must answer: Can you transfer Zoom meeting ownership? | How do I change my email on Zoom? | What is the best way to transfer ownership?
  angle: Every result is a forum thread from someone locked out after the owner left, and two of the top four are about transferring a Marketplace app, a different thing. Write the one page that separates the three "ownerships" (account, a user's meetings and recordings, an app), gives the documented steps for the first, and puts the owner hand-over into the leaver checklist before the account is deactivated, which is where it goes wrong.
  format: how-to, 1200–1500 words
  images: hero, steps, compare
  internal links: /blog/zoom-deactivated-user-still-using-a-license, /blog/how-to-free-up-zoom-licenses, /zoom-license-audit
  avoid: definition intro; the PAA "What happens if two people log into the same Zoom account?" (never-write: sharing one account); recovery routes through Zoom Support that are not in Zoom's help center; Marketplace app transfer steps beyond naming that it is separate; data-retention or legal advice; the deactivated-user license case the hub owns (link to it)
  sources: none parsed; https://community.zoom.com/t5/Billing-Account-Management/Transferring-Ownership/m-p/205577, https://community.zoom.com/meetings-2/transferring-account-ownership-after-previous-owner-account-has-been-closed-30133 (forum threads, for the questions only; facts come from Zoom's help center)
  serp_context: seo/data/serp/2026-12-14/transfer-zoom-account-ownership.json

### [B-011] refresh: reduce zoom license quantity
- type: refresh
- cluster: renewal
- target: /blog/reduce-zoom-license-quantity
- also_targets: zoom license management (GSC top query; no volume data)
- score: 0.5 (potential 1 × ease 7 × fit 7)
- evidence: vol none (topic <20: no Labs or Ads data for the keyword or its PAA), KD treated as 50, intent informational (from SERP; no Labs row), top5 median 1981 words (1 page, a pricing piece), features: ai_overview, people_also_ask, big brands in top10: 4, ours: none in the top 10, pages parsed 1/5 (1 unparsed, HTTP 403; 7 of 9 results were unresolved redirects or forums). The page was published 2026-12-01 and is 1627 words; this is an early signal on a 13-day-old page, and the owner may prefer to let it sit
- gsc: 2026-12-11: striking — imps 0→28 (n/a%), pos n/a→8.6, ctr 0%, top query "zoom license management" (1 imps)
- status: done:2026-12-17
- review: round 2 ready 2026-12-16
- revised: round 1 2026-12-16 (4/4 applied)
- branch: seo/B-011-blog/reduce-zoom-license-quantity
- claimed: 2026-12-16
- brief:
  intent: informational → how-to; the account owner or billing admin a few weeks before renewal who wants the seat count on the bill to come down
  must cover: (1 page parsed, so this comes from the SERP titles and PAA) the direct answer to "how to reduce license in Zoom" in the first screen; reducing the quantity versus cancelling the subscription, since the top result and two others answer "cancel" for this query; the plan's seat limits that stop a reduction (only as Zoom's help center states them)
  must answer: How to reduce license in Zoom?
  angle: The page sits at 8.6 with no clicks, and Google fills the rest of the SERP with cancel-subscription and pricing pages because nothing else answers the question. Keep every section; add a short answer block under the intro that states the route in three lines, and one section on "reduce or cancel?" that sends the cancel case to its own page once B-009 is published.
  format: how-to, 1600–1900 words
  images: hero, compare
  internal links: /blog/how-to-free-up-zoom-licenses, /blog/zoom-license-types, /zoom-license-audit
  avoid: definition intro; Zoom prices or discounts; "How do I get around the 40-minute limit on Zoom?" and "Is Zoom free still only 40 minutes?" (never-write: ways around licensing; off-subject); "How do I decrease the Zoom size?" (off-subject); a "license management tools" section (never-write: roundups); the cancel procedure B-009 owns
  sources: https://techpresso.co/blog/zoom-pricing (structure only; no prices)
  serp_context: seo/data/serp/2026-12-14/reduce-zoom-license-quantity.json
