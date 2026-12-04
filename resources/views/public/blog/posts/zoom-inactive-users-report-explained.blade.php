<p>Admins who want to know who isn't using their Zoom license usually start with the Inactive Hosts report. It's the right report, but what it measures and what it leaves out matter before you act on it. This explainer covers both, then shows how to turn the report into a list of seats you can safely reclaim.</p>

<h2>Hosting versus logging in: the metric that matters</h2>
<p>A Licensed seat mainly buys one thing: the ability to <em>host</em> meetings without the 40-minute limit that applies to Basic users, along with your plan's hosting features. Joining someone else's meeting works just as well with a Basic account.</p>
<p>That's why hosting, not logging in, is the right measure of whether someone needs a license. Someone might open Zoom every day to join calls, use chat, or join the all-hands, and still never start a meeting of their own. They're active users, but they're not using what the license pays for.</p>
<p>Zoom's reports use the same distinction. In Zoom's words, an active host is a user who "has hosted at least one meeting" in the period, and an inactive host is one who "has not hosted any meetings" in it.</p>

<h2>Where to find the report in the Zoom admin portal</h2>
<ol>
    <li>Sign in to the Zoom web portal as an owner or admin, or with a role that has access to usage reports.</li>
    <li>Go to <strong>Account Management → Reports</strong>.</li>
    <li>On the <strong>Usage Reports</strong> tab, open <strong>Inactive Hosts</strong>.</li>
    <li>Choose a date range and generate the report.</li>
</ol>
<p>Zoom describes the report as a list of users "who did not host a meeting or webinar during a specific period of time." Its counterpart, <strong>Active Hosts</strong>, lists who did host, with the number of meetings, participants and minutes. Reports only include meetings that ended at least 15 minutes ago, so a meeting running right now won't show up yet.</p>
<p>Usage reports need a Pro plan or higher. On a free account you won't see them.</p>

<h2>Who can open the reports: the account view and your own</h2>
<p>Zoom has two sets of reports, and which one you see depends on your role. Zoom's reporting guide splits them into reports "for the entire account" and reports "for your personal account".</p>
<ul>
    <li><strong>The account view.</strong> For owners, admins, and custom roles with access to Usage reports. Click your profile picture, then <strong>Admin Center → Reports</strong>. You'll see three tabs: <strong>Usage reports</strong>, <strong>User activity reports</strong> and <strong>Settings reports</strong>. The Inactive Hosts report is here.</li>
    <li><strong>Your own view.</strong> For any member of the account. Click your profile picture, then <strong>Profile → Reports</strong>. It shows your own meetings and webinars, so it can't tell you who else is idle.</li>
</ul>
<p>Zoom's help pages give the account path two ways: <strong>Account Management → Reports</strong> in one article and <strong>Admin Center → Reports</strong> in another. Use whichever your portal shows. If you're an admin and can't see usage reports, your role doesn't include the Usage Reports permission. Ask the account owner.</p>

<h2>Generating the Active Hosts report, step by step</h2>
<p>The Inactive Hosts report tells you who didn't host. The Active Hosts report is the other half: who did, and how much. It's the one to export when someone asks for evidence that a license is being used. Zoom's instructions come down to four steps:</p>
<ol>
    <li><strong>Open Reports as an owner or admin.</strong> In the Zoom web portal, go to <strong>Account Management → Reports</strong> and click the <strong>Usage Reports</strong> tab.</li>
    <li><strong>Pick Meeting and webinar history.</strong> The host report sits inside it.</li>
    <li><strong>Choose By hosts and a date range.</strong> Set <strong>From</strong> and <strong>To</strong> within one month and click <strong>Search</strong>. You can narrow the list to meetings or webinars, and to paid or Basic users.</li>
    <li><strong>Export the list as CSV.</strong> <strong>Export</strong> downloads every host in the range.</li>
</ol>
<p><img src="{{ asset('images/blog/zoom-inactive-users-report-explained/steps.webp') }}" alt="Four steps to the Active Hosts report: open Reports as an owner or admin, pick Meeting and webinar history, choose By hosts and a date range, export the list as CSV." width="1600" height="900" loading="lazy" decoding="async" class="w-full rounded-2xl"></p>
<p>The <strong>By hosts</strong> view has one row per host: the user's type, the number of meetings and webinars, participants and meeting minutes, plus department and group. Zoom's own page calls this tab "By Users" in places, so the label may differ. To check one person, use <strong>Search by host</strong> with their name or email.</p>
<p>The <strong>By meetings/webinars</strong> view lists the same period one meeting at a time, most recent first, with the host, start and end time and duration. Use it when the question is about a particular meeting, not about a license.</p>

<h3>Exporting, and the report queue</h3>
<p>The <strong>Export</strong> button on the By hosts view gives you the list for the selected range as a CSV file. Keep it next to the Inactive Hosts exports: the next section compares those month by month, and this file shows what the people who drop out actually hosted.</p>
<p>For more detail on one host, click their email to see their meetings in the range. From there, <strong>Export as CSV File</strong> downloads them, and <strong>Generate details report</strong> queues a report instead: Zoom sends you to the <strong>Report Queue</strong> tab, where you can <strong>Download</strong> the CSV or <strong>Delete</strong> it. Zoom doesn't say how long a queued report is kept, so download it when it's ready.</p>

<h2>Limits: one month per report, six months of history</h2>
<p>Two limits shape how you use the report. They're stated plainly in Zoom's API documentation, and the portal works the same way:</p>
<ul>
    <li><strong>Each report covers at most about a month.</strong> You can't ask "who hasn't hosted in 90 days?" in one go.</li>
    <li><strong>History only goes back six months.</strong> Anything older is gone, so 180 days is the longest inactivity threshold you can check.</li>
</ul>
<p>To check a 90-day threshold, run three reports (this month, last month, the month before) and keep only the users who appear as inactive in <em>all three</em>. Anyone who hosted even once in any of them drops out. Export each to CSV and match on email address in a spreadsheet.</p>
<p>One more detail: the report lists users, not seats. It includes Basic users too, who don't cost anything. Before you act, filter the combined list down to users whose type is <strong>Licensed</strong>.</p>

<h2>Other usage and activity reports, and what each is for</h2>
<p>The Reports page holds far more than the host reports, and most of it has nothing to do with licenses. These are the ones a license clean-up touches:</p>
<ul>
    <li><strong>Daily.</strong> Account-wide numbers for each day of a month: new users, meetings, participants and meeting minutes. Good for a trend, no use for naming individuals.</li>
    <li><strong>Meeting and webinar history.</strong> The Active Hosts report described above.</li>
    <li><strong>Inactive Hosts.</strong> The users who didn't host in the period.</li>
    <li><strong>Upcoming meetings and webinars.</strong> What's scheduled. Check it before you downgrade anyone, because a user with a meeting next week isn't idle.</li>
    <li><strong>Sign in/Sign out.</strong> Under User activity reports. Who signed in or out, with IP address, platform and version. Open it when the question is whether someone has used Zoom at all.</li>
    <li><strong>Admin activity logs.</strong> Also under User activity reports. A record of what admins changed, including role and license assignments. Look here when you need to know who changed a license.</li>
</ul>
<p>So when you're asked for "the Zoom usage report", ask which question it should answer. Totals come from Daily, hosting from the two host reports, and sign-ins from Sign in/Sign out.</p>

<h2>What the report doesn't do</h2>
<p>The word "inactive" causes some confusion. The Inactive Hosts report doesn't detect someone sitting idle in a meeting, and it doesn't sign anyone out or remove them from a call. It's a list, produced when you ask for it. Nothing happens to a user because their name is on it.</p>
<p>It also isn't the place to look for leavers. Zoom's help center says deactivating a user removes their licenses, so a deactivated account isn't an idle host holding a seat. <a href="{{ route('blog.show', 'zoom-deactivated-user-still-using-a-license') }}">Where that seat goes after you deactivate someone</a> is a separate check.</p>

<h2>Why last login time misleads</h2>
<p>User Management shows a last login time for each user, and it's tempting to sort by it. Don't rely on it for license decisions:</p>
<ul>
    <li><strong>It measures the wrong thing.</strong> A user who logs in every day to join meetings has a recent login and still doesn't need a license.</li>
    <li><strong>It's not exact.</strong> Zoom's API documentation says the value has a three-day buffer: logins within three days of the recorded one don't update it.</li>
    <li><strong>It's often empty for deactivated users</strong>, so it tells you nothing about them.</li>
</ul>
<p>Last login time is still useful as a second signal. A Licensed user who hasn't hosted in 90 days <em>and</em> hasn't logged in for 90 days is a very safe candidate. A user who hasn't hosted but logs in daily deserves a quick message before you change anything.</p>

<h2>From report to action: thresholds, guardrails and exclusions</h2>
<p>A list of inactive Licensed hosts is a list of candidates, not a list of people to downgrade. Three more steps turn it into something you can act on.</p>

<h3>1. Pick a threshold that fits how your company meets</h3>
<p>30 days catches the most seats and the most false alarms. 90 days is a sensible default for most companies. Use 180 days for teams whose meetings are seasonal, such as education, boards, or finance around quarter end.</p>

<h3>2. Apply the guardrails</h3>
<p>Remove anyone who shouldn't be downgraded regardless of activity: owners and admins; anyone with Webinar, Large Meeting, Zoom Phone or other add-ons, including bundled users whose bundle includes Zoom Phone; users with upcoming scheduled meetings; and accounts created in the last month. <a href="{{ route('blog.show', 'how-to-free-up-zoom-licenses') }}">The full checklist is in our guide to freeing up Zoom licenses</a>.</p>

<h3>3. Keep an exclusion list</h3>
<p>Some people should never be on the list: executives, their assistants, the person who runs the training program. Keep a short list of emails (or whole departments) and remove them every time. It's the fastest way to avoid a very awkward email.</p>

<p>Then warn the remaining users, give them a week to reply, and downgrade the rest to Basic in <strong>User Management → Users</strong>. Remember that downgrading frees seats but doesn't lower the bill until you reduce your license count, which Zoom applies at the end of your billing cycle.</p>

<h2>Running this every month</h2>
<p>By hand, this is three or six exports, a spreadsheet match, and a per-user check of bundles, add-ons and meetings. It's fine to do once, but tedious to repeat. <a href="{{ route('home') }}">SeatTrim</a> reads the same host reports through Zoom's API every night, combines the windows up to your threshold, applies the guardrails and your exclusions, and shows who is idle and why. If you'd like to see the result once first, the <a href="{{ route('free-audit') }}">free Zoom license audit</a> runs one scan and gives you a report of idle, pending and unassigned Licensed seats.</p>
