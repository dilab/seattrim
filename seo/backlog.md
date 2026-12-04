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
- status: in-review:#4
- branch: seo/B-002-blog/zoom-inactive-users-report-explained
- claimed: 2026-12-04
- review: round 1 needs-work 2026-12-04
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
- status: open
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
