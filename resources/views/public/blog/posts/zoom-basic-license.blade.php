<p>You're about to move someone from Licensed to Basic, and the one thing you can't tell them is what they'll notice. Or the change is already made, and they've written to ask why their meeting stopped. Most descriptions of Basic are about the free plan a person signs up for on their own. They say little about a Basic user inside an account that pays.</p>
<p>This guide covers the Zoom Basic license the way an admin meets it: what a Basic user can still do, what changes on the day you make the move, how to see who is Basic, and how to put someone back. The checks to run before a downgrade are in <a href="{{ route('blog.show', 'how-to-free-up-zoom-licenses') }}">our guide to freeing up Zoom licenses</a>. This page is about what happens after.</p>

<h2>Basic is a user type as well as a free plan</h2>
<p>Zoom uses the word Basic for two things. An account that pays nothing is a Basic account. Inside a Pro, Business or Enterprise account, Basic is also the type of every user who hasn't been assigned one of the licenses the account bought. Zoom's upgrade guide describes them as basic users on the account "who are not assigned any licenses or permissions".</p>
<p>The second meaning is the one that matters to you. Your plan has a license quantity, and a Basic user doesn't hold one of those licenses. That's why moving someone to Basic frees a seat, and why you can keep people on the account who never needed a seat in the first place.</p>

<h3>Is the basic Zoom account free?</h3>
<p>Yes. Zoom's help center lists the account types as "Basic (free with a credit card), Pro, Business, Education, or Enterprise", and its article on meeting time limits calls the people on that type "Basic (free) users". The same holds inside a paid account. A Basic user there has what Zoom calls a free license, so there's nothing to buy for them and nothing to renew.</p>

<h2>What a Basic user can and can't do</h2>
<p>Everything a Basic user loses is about hosting. Zoom's help center gives the limits in several articles, and this table puts them side by side.</p>
<table>
    <thead>
        <tr><th>What</th><th>Basic</th><th>Licensed</th></tr>
    </thead>
    <tbody>
        <tr><td>Seat on your plan</td><td>Doesn't hold one</td><td>Holds one</td></tr>
        <tr><td>Joining meetings</td><td>Yes</td><td>Yes</td></tr>
        <tr><td>Hosting meetings</td><td>Up to 40 minutes</td><td>Up to 30 hours</td></tr>
        <tr><td>Cloud recording</td><td>Can't start one</td><td>Can start one</td></tr>
        <tr><td>Large Meeting, Webinar and Zoom Events add-ons</td><td>Can't hold them</td><td>Can hold them</td></tr>
    </tbody>
</table>
<p><img src="{{ asset('images/blog/zoom-basic-license/compare.webp') }}" alt="Basic compared with Licensed: a Basic user doesn't hold a seat on your plan, can join meetings, can host meetings up to 40 minutes, can't start a cloud recording and can't hold Large Meeting, Webinar and Zoom Events add-ons. A Licensed user holds a seat, hosts up to 30 hours, can start a cloud recording and can hold the add-ons." width="1600" height="900" loading="lazy" decoding="async" class="w-full rounded-2xl"></p>
<p>The hosting row depends on one check box. When you edit a user and set their Zoom Workplace license to <strong>Unassigned</strong>, Zoom offers <strong>Zoom Meetings Basic</strong> underneath. Its help center says: "If selected, the user can host and schedule meetings up to 40 minutes." With the box cleared, the user can sign in and join meetings but can't schedule or host any of their own.</p>
<p>The cloud recording row comes from Zoom's troubleshooting pages: "In order to start a cloud recording, you must be a Licensed user on a paid account." The add-on row is a rule about what sits on top of what. Zoom says a user must have a Zoom Workplace license before they can have a Large Meeting, Webinar or Zoom Events add-on.</p>
<p><strong>Basic limits what someone hosts. It doesn't limit what they join.</strong> A Basic user can sit in a Licensed colleague's three-hour workshop from start to finish. <a href="{{ route('blog.show', 'zoom-license-types') }}">Our guide to Zoom license types</a> covers the plans and add-ons that this table leaves out.</p>
<p><img src="{{ asset('images/blog/zoom-basic-license/takeaway.webp') }}" alt="Basic limits what someone hosts. It doesn't limit what they join." width="1600" height="900" loading="lazy" decoding="async" class="w-full rounded-2xl"></p>

<h3>What happens if you go over 40 minutes on Zoom?</h3>
<p>The meeting ends. Zoom's help center says a meeting "will automatically end" according to idle time, the type of account and the number of participants, and that "Almost all meetings scheduled and hosted by Basic (free) users, on Free and Paid accounts, are limited to 40 minutes."</p>
<p>Two details catch admins out. Being on a paid account doesn't lift the limit: "Users with Basic (free) licenses on Pro, Business, or Enterprise accounts are limited to the free license meeting durations." And the limit follows the host, not the people in the room. A meeting started without the host present, in Zoom's words, "is still limited by the actual host's time limit".</p>
<p>We don't cover ways around the limit. Someone who keeps running into it is hosting long meetings, and that's what a license is for.</p>

<h2>What changes when you move someone from Licensed to Basic</h2>
<p>The person stays on your account. They sign in the same way and join the same meetings. What changes is in the table above, and each row shows up at a different moment.</p>
<ul>
    <li><strong>Hosting.</strong> The meetings they host are now held to the Basic limit. Zoom's help center doesn't say what happens to meetings they scheduled while Licensed, but the limit belongs to the host, so treat a long recurring meeting as affected and check for one before you make the change.</li>
    <li><strong>Add-ons.</strong> Zoom says that when you remove a Zoom Workplace license from a user, "they will also be prevented from having those additional licenses or add-ons assigned, such as the Large Meeting add-on or a Zoom Webinars license". Someone who runs your webinars shouldn't be moved, however rarely they host anything else.</li>
    <li><strong>Cloud recording.</strong> Zoom's wording is that when a license is removed, "cloud recording is unavailable until the license is restored". Zoom does say an account that drops to Basic has its cloud recordings deleted after 30 days. It doesn't say the same about one user moved to Basic inside an account that stays paid, so don't assume either way. If the person has recordings that matter, download them first.</li>
    <li><strong>Zoom Events.</strong> Zoom blocks the change to Basic for a user who has an upcoming Zoom Events session scheduled. You'll get an error, and nothing changes.</li>
</ul>
<p>Tick <strong>Zoom Meetings Basic</strong> when you make the change, unless you mean to stop the person hosting altogether. With it, someone who runs a short weekly check-in can carry on as before.</p>
<p>One thing doesn't change at all, and it's the one finance will ask about. <strong>Moving a user to Basic frees a seat. It doesn't change the bill.</strong> The bill changes when you reduce the license quantity on the plan, and Zoom applies a reduction "at the end of your current billing cycle, not immediately".</p>

<h2>Seeing who is Basic in User Management</h2>
<p>You can list the Basic users on your account in a couple of minutes, and you need to be the account owner or an admin to do it.</p>
<ol>
    <li><strong>Open the user list.</strong> Go to <strong>User Management → Users</strong>. The <strong>Users</strong> tab holds the current users in the account.</li>
    <li><strong>Show the licenses column.</strong> If it's hidden, click the gear icon on the <strong>Users</strong> tab, select licenses, and click <strong>Confirm</strong>.</li>
    <li><strong>Read the totals.</strong> The <strong>Advanced</strong> tab has a <strong>User Summary</strong>, which Zoom describes as the "Total number of users and the number of users assigned to each license and permission type".</li>
    <li><strong>Export for a larger account.</strong> The <strong>Users</strong> tab can export users to a CSV file, which is easier to sort and count than a long list on screen.</li>
</ol>
<p>A user can check for themselves. On their <strong>Profile</strong> page in the Zoom web portal, the <strong>Account</strong> section lists the licenses and permissions they have. Zoom's own troubleshooting steps tell a user to look to the right of <strong>License</strong> and see whether Zoom Meetings says Basic. That's the quickest answer when someone asks whether they've been changed.</p>
<p>Being Basic and being unused are different questions. The user list tells you who is Basic today. It doesn't tell you which Licensed users could be, and that takes hosting data. <a href="{{ route('blog.show', 'zoom-inactive-users-report-explained') }}">Our explainer on the inactive users report</a> shows how to get it.</p>

<h2>Moving a user back to Licensed</h2>
<p>The move is reversible, and you should say so when you warn people. Zoom has one requirement: "To assign licenses, you must have available licenses that are not currently assigned to other users". If you've given the seat to someone else, or reduced your quantity at renewal, there's nothing to hand back until you buy another.</p>
<ol>
    <li>In <strong>User Management → Users</strong>, find the user and click <strong>Edit</strong> at the end of their row.</li>
    <li>In the <strong>Zoom Workplace</strong> drop-down, select an available license.</li>
    <li>In <strong>Licenses and add-ons</strong>, select any add-on they held before. For Large Meeting, Webinar or Zoom Events licenses, choose the size.</li>
    <li>Click <strong>Save</strong>.</li>
</ol>
<p>Zoom says the license is applied and "they can use it immediately". For several people at once, select the check box next to each user, pick the license in the <strong>Change Licenses</strong> drop-down, confirm the users in the pop-up and save.</p>
<p>If their meetings still end at 40 minutes afterwards, the app is probably showing the old status. Zoom's fix is to sign out of the desktop app, the mobile app and the web portal, then sign back in with the same email address.</p>

<h2>Checking who is Licensed and who is Basic every quarter</h2>
<p>The split between Licensed and Basic goes stale in both directions. Someone made Licensed for a project keeps the seat long after it ends. Someone moved to Basic changes roles and starts running client calls that get cut off, and it's a while before anyone tells you.</p>
<p>Once a quarter, read the <strong>User Summary</strong> next to the license quantity on your billing page, run the Inactive Hosts report for the months since the last check, and go through the Licensed users who haven't hosted. Keep a note of who you moved and when. It makes "can I have my license back" a one-minute job.</p>
<p><a href="{{ route('home') }}">SeatTrim</a> does this check every night. It lists the Licensed users who haven't hosted within the threshold you pick (30, 60, 90 or 180 days), keeps admins, Zoom Rooms, add-on holders and people with upcoming meetings out of the list, and moves a user to Basic when you click. Restore puts the Licensed type back as long as Zoom has a free seat. If you'd like the numbers first, the <a href="{{ route('free-audit') }}">free Zoom license audit</a> runs one scan and gives you a report of idle, pending and unassigned Licensed seats.</p>
