<p>Most Zoom accounts pay for more Licensed seats than anyone uses. Nobody is being careless. People leave, projects end, invitations go unanswered, and the seat count set at the last renewal quietly becomes the seat count for the next one.</p>
<p>This guide shows where the waste hides, how to reclaim seats without cutting off someone who needs them, and the one number to take into your renewal. Everything here can be done in the Zoom web portal. We point out where a tool saves time, but you don't need one.</p>

<h2>Where Zoom seats go to waste</h2>
<p>Unused seats almost always fall into one of four groups:</p>
<table>
    <thead>
        <tr><th>Group</th><th>What it looks like</th><th>How to spot it</th></tr>
    </thead>
    <tbody>
        <tr><td>Unassigned seats</td><td>You bought more seats than are assigned to anyone.</td><td>Compare purchased and assigned licenses on the billing page.</td></tr>
        <tr><td>Pending invites</td><td>A user was invited as Licensed and never accepted.</td><td>Filter User Management → Users by the Pending status.</td></tr>
        <tr><td>Idle hosts</td><td>Active, Licensed users who haven't hosted a meeting in months.</td><td>The Inactive Hosts usage report.</td></tr>
        <tr><td>Deactivated users</td><td>Former staff who were deactivated. Zoom removes their license, and the seat joins the unassigned pool.</td><td>Deactivated filter in User Management → Users.</td></tr>
    </tbody>
</table>
<p><strong>Unassigned seats</strong> are the easiest to miss because they don't belong to anyone. The license count on your plan is what you pay for. The number of Licensed users is what you use. The gap between them is pure cost.</p>
<p><strong>Pending invites</strong> build up when someone is invited with a Licensed seat and the email is ignored, lost in a spam filter, or sent to the wrong address. Zoom counts pending users separately in its plan usage figures, so a pile of old invitations can make your account look fuller than it is.</p>
<p><strong>Idle hosts</strong> are usually the biggest group. A Licensed seat mainly buys the ability to <em>host</em> meetings without the 40-minute limit and with the plan's features. Someone who only joins other people's meetings doesn't need one: anyone can join a meeting with a Basic account. <a href="{{ route('blog.show', 'zoom-inactive-users-report-explained') }}">The inactive users report</a> is how you find them.</p>
<p><strong>Deactivated users</strong> are where a lot of confusion starts. Zoom's documentation says deactivating a user removes their licenses. So the seat isn't lost, but it doesn't disappear from your bill either. It just moves into the unassigned pool. We explain this in <a href="{{ route('blog.show', 'zoom-deactivated-user-still-using-a-license') }}">why a deactivated user can still cost you a license</a>.</p>

<h3>Add-ons and Zoom Rooms licenses</h3>
<p>Add-ons aren't in the table because they're counted on their own. Webinar and Large Meeting licenses are assigned per user, and each has its own purchased and assigned counts. One bought for a single event is easy to forget once the event is over. For every add-on you pay for, compare the two numbers and ask whether the people holding them still run webinars or large meetings.</p>
<p>Zoom Rooms licenses work the same way, with one difference. Zoom Rooms is a separate plan with its own count, and Zoom doesn't allow a Zoom Room to be changed to a free user type, so there's nothing to downgrade. You remove a Rooms license by lowering that plan's quantity once the room is out of use. <a href="{{ route('blog.show', 'reduce-zoom-license-quantity') }}">Our guide to reducing your license quantity</a> covers where to do it.</p>

<h2>Checking seat usage in the Zoom portal</h2>
<p>Four checks in the web portal give you the size of each group in the table above. Run them in this order, because each one shortens the list the next one has to look at.</p>
<ol>
    <li><strong>Compare purchased and assigned.</strong> The billing page shows how many licenses your plan has. The number of Licensed users in <strong>User Management → Users</strong> is how many are assigned. The difference is your unassigned seats.</li>
    <li><strong>Filter for Pending.</strong> In the same list, filter by the Pending status and note every invitation older than a few weeks.</li>
    <li><strong>Filter for Deactivated.</strong> Check that none of the deactivated users still hold a license.</li>
    <li><strong>Run the Inactive Hosts report.</strong> Run it for everyone who is left, one month at a time, under <strong>Account Management → Reports → Usage Reports</strong>.</li>
</ol>
<p><img src="{{ asset('images/blog/how-to-free-up-zoom-licenses/steps.webp') }}" alt="Four checks in the web portal: compare purchased and assigned, filter for Pending, filter for Deactivated, run the Inactive Hosts report." width="1600" height="900" loading="lazy" decoding="async" class="w-full rounded-2xl"></p>
<p>The exported user list includes a last login time, and it's the column most people sort by first. Treat it as a second signal, not the answer: Zoom adds a buffer of a few days to it, and signing in isn't hosting. On a larger account, export the user list to CSV from the same page, export each month's report, and match them on email address in a spreadsheet.</p>

<h3>How to check which Zoom license you have</h3>
<p>There are two answers, and admins usually need both. For the account, the plan and its license quantity are in the billing part of the portal, under <strong>Plan Management</strong> or <strong>Account Management → Billing</strong> depending on your account. You need to be the owner, an admin, or have a role with billing permissions to see it.</p>
<p>For one person, find them in <strong>User Management → Users</strong> and click <strong>Edit</strong>. The license assigned to them is shown there, and it's the same place you'd change it.</p>

<h2>Why downgrading doesn't lower the bill until renewal</h2>
<p>This is the most important point in this guide, and it surprises many admins: <strong>changing a user from Licensed to Basic doesn't reduce what you pay</strong>. It frees a seat you already paid for. Your bill only changes when you lower the license quantity on your plan.</p>
<p>Zoom's help center is explicit about timing: a reduction in license quantity "will take effect at the end of your current billing cycle, not immediately". You also have to unassign the licenses from users before you can reduce the count. If your account has custom pricing or a signed contract, you usually can't reduce the count in the portal and have to go through Zoom or your reseller.</p>
<p>So reclaiming seats is a two-step job:</p>
<ol>
    <li><strong>During the year:</strong> free seats that aren't being used, so new hires get a seat you already own and you don't buy more.</li>
    <li><strong>Before renewal:</strong> lower the license quantity to what you actually need, so the next term costs less.</li>
</ol>
<p>Step 1 on its own still saves money if your company is growing, because you stop buying seats. Step 2 is where the bill goes down.</p>

<h2>The safe downgrade checklist</h2>
<p>Downgrading the wrong person is worse than wasting a seat. A Basic user can host meetings of up to 40 minutes only, and loses any features that came with the license. Before you change anyone from Licensed to Basic, check these:</p>
<ul>
    <li><strong>Owners and admins.</strong> Leave them alone. They run the account, and a mistake there is the hardest one to undo.</li>
    <li><strong>Bundles.</strong> On Zoom Workplace or Zoom United plans the meeting license comes as a bundle, and downgrading turns the whole bundle off. Check whether it includes Zoom Phone before you change anyone, and expect Zoom to refuse when the account has no Basic licenses left.</li>
    <li><strong>Add-ons.</strong> Webinar, Large Meeting, Zoom Phone and similar licenses are assigned per user. Someone who never hosts meetings may still run your webinars.</li>
    <li><strong>Upcoming meetings.</strong> A user with scheduled meetings may be about to host a long call. Zoom also blocks the change to Basic for users with upcoming Zoom Events sessions.</li>
    <li><strong>New starters.</strong> Someone created last week hasn't had time to host anything. Give new accounts at least a month.</li>
    <li><strong>Seasonal hosts.</strong> Board meetings, quarterly reviews, training cohorts and teaching terms don't happen every month. Check with the team before you trust a 30-day window.</li>
</ul>
<p>Before you downgrade anyone, tell them. A short email with a date and a way to say "I still need this" avoids almost all complaints. Anyone who needs their seat back can have it restored in a minute, as long as you still have an unassigned license.</p>

<h3>How to downgrade in the Zoom portal</h3>
<p>For one user: go to <strong>User Management → Users</strong>, click <strong>Edit</strong> on the user, set the Zoom Workplace license to <strong>Unassigned</strong>, tick <strong>Zoom Meetings Basic</strong> so they can still host short meetings, and save.</p>
<p>For many users: select them in the same list and use <strong>Change Licenses</strong>. For large batches, use <strong>Import → Update Users</strong> with a CSV file. In the Licenses column, set <em>Unassigned with Zoom Meetings Basic</em>, and leave other columns blank so they don't change.</p>

<h2>Reading the inactive hosts report</h2>
<p>Zoom's <strong>Inactive Hosts</strong> report, under <strong>Account Management → Reports → Usage Reports</strong>, lists users who didn't host a meeting or webinar in a period you choose. It's the right starting point because it measures hosting, the one thing a license is for. It has limits, though: each report covers at most about a month, and history goes back only six months. <a href="{{ route('blog.show', 'zoom-inactive-users-report-explained') }}">Our guide to the report</a> covers how to combine several months and what to do with the list.</p>

<h2>Deactivated users and the seats they leave behind</h2>
<p>When someone leaves, most admins deactivate them instead of deleting them, so their recordings and meetings are kept. According to Zoom, deactivation removes their licenses, but that doesn't make the bill smaller. The seat sits unassigned until you give it to someone else or reduce your quantity. If you have deactivated users who still show as Licensed, clean them up. <a href="{{ route('blog.show', 'zoom-deactivated-user-still-using-a-license') }}">This explainer</a> covers what to check and your options: downgrade, reassign, or delete with a data transfer.</p>

<h2>When Zoom won't assign a license that looks free</h2>
<p>A common surprise after a clean-up: you try to give someone a license, the plan seems to have room, and Zoom refuses. Zoom turns the change down when the plan has no unassigned licenses left, so the job is to find where your numbers and Zoom's disagree.</p>
<ul>
    <li><strong>Count again.</strong> Compare the license quantity on the billing page with the number of Licensed users in <strong>User Management → Users</strong>. If they're equal, there's nothing to assign.</li>
    <li><strong>Count pending users.</strong> Zoom keeps pending users as a separate figure in its plan usage, so they're easy to leave out when you add up. Clear the invitations nobody is going to accept.</li>
    <li><strong>Check which plan.</strong> Add-ons and Zoom Rooms have their own purchased and assigned counts. A free Webinar license doesn't help someone who needs a meeting license.</li>
</ul>
<p>If the numbers add up and Zoom still says no, send Zoom support the exact error message. Accounts don't always behave the way the documentation reads, and only Zoom can see how your plan is set up on their side.</p>

<h2>Right-sizing at renewal: the one number that matters</h2>
<p>Before your renewal date, work out one number:</p>
<p><strong>Seats to keep = Licensed users who host + the hires you expect before the next renewal + a small buffer.</strong></p>
<p>Everything above that number is a seat you'll pay for all next term without using. To make the number reliable:</p>
<ol>
    <li>Clear pending invites that are more than a few weeks old.</li>
    <li>Downgrade idle hosts who passed the checklist, after warning them.</li>
    <li>Check that deactivated users hold no licenses.</li>
    <li>Count Licensed users again and add your hiring plan.</li>
    <li>Reduce the license quantity in billing <em>before</em> the renewal date, or tell your Zoom account manager the number if you're on a contract.</li>
</ol>
<p>Start at least 30 days before renewal. Warnings, replies and contract changes all take time, and a reduction you make the day after renewal waits a whole term. <a href="{{ route('blog.show', 'reduce-zoom-license-quantity') }}">How to reduce your Zoom license quantity</a> goes through the last step in detail, including contracts and resellers.</p>
<p>To stop Zoom's automatic payment altogether, you cancel the plan rather than lower the seat count. An owner, an admin, or someone with a billing role clicks their profile picture, opens <strong>Plans and billing → Cancel Plan</strong>, and confirms. Zoom's help center says "Your cancellation becomes effective on your next renewal date", and the plan stays active until the end of the current billing term. Plans bought on a sales quote go through your Account Executive or Zoom Support, and plans bought from a reseller or an app store can't be canceled this way.</p>

<h2>Doing this every month instead of once a year</h2>
<p>All of the above works by hand. Where it gets hard is keeping up with it: the reports cover a month at a time, bundle and add-on checks are per user, and the list changes every week.</p>
<p>A schedule that keeps up without taking over your week:</p>
<ul>
    <li><strong>When someone leaves.</strong> Deactivate or delete them the same week, and check that their license is back in the unassigned pool.</li>
    <li><strong>Every month.</strong> Compare purchased and assigned licenses, clear old pending invites, and give unassigned seats to new starters before anyone buys more.</li>
    <li><strong>Every quarter.</strong> Run the Inactive Hosts report for the last three months (<a href="{{ route('blog.show', 'zoom-inactive-users-report-explained') }}">see the report guide</a>) and take anyone idle in all of them through the downgrade checklist.</li>
    <li><strong>60 days before renewal.</strong> Work out the seats-to-keep number and start the renewal steps above.</li>
</ul>
<p><a href="{{ route('home') }}">SeatTrim</a> runs these checks every night: it groups unused seats into the categories above, applies the guardrails, and shows your renewal target. You still decide what gets downgraded, and every change can be restored. If you'd like the numbers before deciding anything, the <a href="{{ route('free-audit') }}">free Zoom license audit</a> runs one scan and gives you a report of idle, pending and unassigned Licensed seats.</p>
