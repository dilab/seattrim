<p>Open the user list in a Zoom account and the word "license" is doing three jobs at once. The account is on a plan. Each person is Basic or Licensed. Some of them carry a Webinar or Zoom Phone license on top. Most explanations cover the first of those and stop.</p>
<p>This guide goes through the Zoom license types the way you meet them as an admin: the plan, the user type and the add-ons, then how the billing cycle fits in and who needs to be Licensed at all. It leaves prices out, because they change and Zoom's own plans page is the place for them. If your real question is which seats you can take back, <a href="{{ route('blog.show', 'how-to-free-up-zoom-licenses') }}">our guide to freeing up Zoom licenses</a> starts there.</p>

<h2>Three layers: the plan, the user type and the add-ons</h2>
<p>Zoom's help center describes a license this way: "Licenses grant users access to specific Zoom functionality and products based on their assigned permissions." So a Zoom license is something an owner or admin assigns to a user, and it decides what that user can do. What you can assign depends on what the account has bought.</p>
<p>That gives you three things to keep apart.</p>
<table>
    <thead>
        <tr><th>Layer</th><th>What it is</th><th>Where you see it</th></tr>
    </thead>
    <tbody>
        <tr><td>The plan</td><td>What the account bought, with a license quantity.</td><td>The billing page and your Account profile.</td></tr>
        <tr><td>The user type</td><td>Whether one person is Basic or Licensed.</td><td>The user list in <strong>User Management → Users</strong>.</td></tr>
        <tr><td>Add-on licenses</td><td>Extras assigned to one user on top.</td><td><strong>Licenses and add-ons</strong>, when you edit a user.</td></tr>
    </tbody>
</table>
<p><img src="{{ asset('images/blog/zoom-license-types/layers.webp') }}" alt="Three layers of Zoom licensing: the plan is what the account bought, the user type is whether one person is Basic or Licensed, and add-on licenses are extras assigned to one user on top." width="1600" height="900" loading="lazy" decoding="async" class="w-full rounded-2xl"></p>
<p>The plan is bought once, for the account. The user type and the add-ons are set per person. <strong>You pay for the quantities on the plan, not for what you've assigned</strong>, which is how an account ends up paying for seats nobody holds.</p>

<h2>Basic: the free user type</h2>
<p>Basic means two things in Zoom, and it helps to separate them. A free account is on the Zoom Workplace Basic plan. Inside a paid account, Basic is also the type of every user who hasn't been given a paid license. Zoom's upgrade guide says you can have basic users on the account who aren't assigned any licenses, next to the Licensed ones.</p>
<p>A Basic user in your account doesn't hold one of your paid licenses. What they can do depends on one check box. When you edit a user and set their Zoom Workplace license to <strong>Unassigned</strong>, Zoom offers <strong>Zoom Meetings Basic</strong> underneath, and its help center spells out both outcomes:</p>
<ul>
    <li><strong>Box ticked.</strong> "the user can host and schedule meetings up to 40 minutes."</li>
    <li><strong>Box cleared.</strong> The user "can sign in and join meetings, but they will not be able to schedule or host their own meetings."</li>
</ul>
<p>Leave the box ticked unless you have a reason not to.</p>

<h3>Is Zoom only free for 40 minutes?</h3>
<p>For hosting, yes. Zoom's help center says the Zoom Meetings Basic permission "allows users to host meetings up to 40 minutes in duration". The limit is on the meetings a Basic user hosts. Signing in and joining is something a Basic user can do even without that permission, as the check box shows.</p>
<p>We don't cover ways around the limit. If someone keeps running into it, they need a license.</p>

<h2>Licensed: what a paid seat adds</h2>
<p>A Licensed user is one who has been assigned one of the licenses on your plan. In the portal that's the <strong>Zoom Workplace</strong> drop-down in the <strong>Edit User</strong> window, set to an available license. Zoom says that once you save, the license is applied and "they can use it immediately".</p>
<p>The headline difference is meeting length. Zoom's upgrade guide puts it in a few words: "licensed users are able to host meetings up to 30 hours in duration". The other features a license brings, and how many people can join a meeting, depend on the plan the license comes from.</p>
<p>Notice that both numbers are about <em>hosting</em>. A license doesn't change what someone can join, and that decides most of the last part of this guide.</p>

<h2>Plans: Pro, Business, Business Plus and Enterprise</h2>
<p>The plan is the account-level choice, and it sets what a Licensed user gets. Zoom's help center names the account types as Basic, Pro, Business, Education and Enterprise. The paid ones carry the Zoom Workplace name, so the billing page says "Zoom Workplace Pro" where you might expect "Pro".</p>
<p>From an admin's chair, the plans differ in three ways that matter before you read any feature list:</p>
<ul>
    <li><strong>How many licenses you can buy.</strong> Zoom says "Different plans have different license amounts", and the license count options at checkout depend on the plan type. A growing account can outgrow a plan on seat count alone.</li>
    <li><strong>How you buy it.</strong> Pro and Business can be bought and upgraded in the web portal. For Enterprise, Zoom tells you to contact Sales.</li>
    <li><strong>What comes bundled.</strong> Zoom's API documentation lists Business Plus, Enterprise and Enterprise Plus among its Zoom Workplace bundle options, and a Zoom United plan is a bundle with Zoom Phone. On a bundle, check what else comes with the meeting license before you change anyone's type.</li>
</ul>
<p>We've left out per-plan participant limits and feature lists on purpose. They change, and Zoom's plans page is the only current source. The structure doesn't change: one plan, a quantity of licenses, and the people you assign them to.</p>

<h2>Add-on licenses: assigned per user, counted on their own</h2>
<p>Add-ons are licenses for one product or one capacity, bought separately from the plan and assigned to individual users. Zoom's list includes Large Meeting, Zoom Webinars, Zoom Phone, Zoom Events, Zoom Sessions, Zoom Revenue Accelerator, Zoom Whiteboard Plus and Zoom Translated Captions, and it ends with "and more".</p>
<p>Four rules explain most add-on surprises. The first three are Zoom's own.</p>
<ul>
    <li><strong>Many need a base license.</strong> "Before a user can have a Large Meeting, Webinar, and/or Zoom Events add-on license, they must have a Zoom Workplace license." Remove the Zoom Workplace license and the user can't hold those add-ons either.</li>
    <li><strong>They come in sizes.</strong> For Large Meeting, Webinar and Zoom Events licenses, you choose the size of the license when you assign it. An account can buy different sizes of the same add-on, such as Webinar 500 and Webinar 1000.</li>
    <li><strong>They don't stack.</strong> "Licenses of the same type, such as Webinar and Large Meeting, do not compound or stack when multiple of the same type are assigned to a user." Two Webinar licenses on one person don't add up to a bigger webinar.</li>
    <li><strong>Each has its own count.</strong> Webinar and Large Meeting plans have their own purchased and assigned numbers, separate from your meeting licenses. A spare Large Meeting license can't be handed to someone as a meeting license.</li>
</ul>
<p>Zoom Phone is assigned per user like the others, and it can also arrive inside a bundle. Zoom Rooms is the odd one out. A Zoom Rooms license belongs to a room, on a separate plan with its own count, and Zoom doesn't allow a Zoom Room to be changed to a free user type.</p>

<h2>Billing cycle: monthly or annual, and when a change lands</h2>
<p>The billing cycle belongs to the plan, not to a user, but it decides how quickly a license decision reaches the invoice. Zoom's help center says "Most Zoom plans can be billed monthly or annually", and you pick the cycle at checkout.</p>
<p>What an admin needs to know about the two cycles:</p>
<ul>
    <li><strong>Switching waits for the term to end.</strong> You can change from monthly to annual or back in the billing portal, but "The change takes effect at the end of the current term."</li>
    <li><strong>Add-ons follow the base plan.</strong> On a monthly base plan, add-on licenses are billed monthly. On an annual base plan, they can be billed monthly or annually. You can't buy the same add-on on both cycles.</li>
    <li><strong>Adding is quick, reducing is not.</strong> Zoom prorates extra licenses for the rest of the payment period. A reduction happens at the end of the subscription term, in Zoom's words "with no refund or credit", and you keep the licenses until then.</li>
</ul>
<p>The last point is why the cycle matters here. On a monthly plan, a seat you stop needing comes off at the end of the month's term. On an annual plan it stays until renewal, so the quantity you set at renewal is the one you live with. <a href="{{ route('blog.show', 'reduce-zoom-license-quantity') }}">How to reduce your Zoom license quantity</a> covers the timing and the steps.</p>

<h3>Can you buy Zoom for one month only?</h3>
<p>You can buy on a monthly cycle, where the plan offers one, and then cancel. Zoom's help center says a cancellation "becomes effective on your next renewal date", and the plan stays active until the end of the current billing term. So a monthly plan canceled in its first month runs to the end of that month and stops.</p>

<h2>Seeing all three in the portal</h2>
<p>You can read the plan, the user types and the add-ons for your own account in a few minutes.</p>
<ol>
    <li><strong>Check the account type.</strong> Click your profile picture, then <strong>Admin Center</strong>. The <strong>Account profile</strong> page opens, and the account type is under <strong>Basic Information</strong>.</li>
    <li><strong>Check the license quantities.</strong> They're on the billing page, under <strong>Plan Management</strong> or <strong>Account Management → Billing</strong> depending on your account, for the plan and for each add-on.</li>
    <li><strong>Open the user list.</strong> <strong>User Management → Users</strong> shows each person's licenses. <strong>Edit</strong> on a user shows the <strong>Zoom Workplace</strong> drop-down and the <strong>Licenses and add-ons</strong> section.</li>
    <li><strong>Open the Advanced tab.</strong> Its <strong>User Summary</strong> gives the total number of users and how many are assigned to each license and permission type.</li>
</ol>
<p><img src="{{ asset('images/blog/zoom-license-types/steps.webp') }}" alt="Four checks in the Zoom web portal: check the account type, check the license quantities, open the user list, open the Advanced tab." width="1600" height="900" loading="lazy" decoding="async" class="w-full rounded-2xl"></p>
<p>Put the User Summary next to the quantities from the second check. Where the purchased number is higher than the assigned one, you have licenses nobody holds. Where the two are equal, the next person you add as Licensed needs a license you don't have.</p>

<h3>Why Zoom asks a user to pay</h3>
<p>When someone in your account says Zoom is asking them to pay, start with their user type, not the account's plan. A paid account doesn't make every user in it Licensed. A Basic user who tries something that needs a license, such as hosting past 40 minutes, is on the wrong side of that line.</p>
<p>Zoom's help center doesn't list every prompt a user can meet, so check the facts instead. Ask them to open their <strong>Profile</strong> page and read what's listed under <strong>Account</strong>, or look them up in the user list yourself. If they should be Licensed and you have a license free, assign it. If they were invited and never activated their account, they're on the <strong>Pending</strong> tab.</p>

<h2>Who needs to be Licensed at all</h2>
<p>A plan comparison tells you what a license includes. It doesn't tell you who should have one, and that's the question that sets your seat count. Sort people by what they host, not by seniority or by who asked first.</p>
<ul>
    <li><strong>People who host meetings longer than 40 minutes.</strong> They need to be Licensed. That's what the seat is for.</li>
    <li><strong>People who only join.</strong> They can be Basic. Joining doesn't take a license.</li>
    <li><strong>People who host a short meeting now and then.</strong> Basic with Zoom Meetings Basic covers them, up to 40 minutes a meeting.</li>
    <li><strong>People who hold a Large Meeting, Webinar or Zoom Events add-on.</strong> They need a Zoom Workplace license underneath, however rarely they host anything else.</li>
</ul>
<p><img src="{{ asset('images/blog/zoom-license-types/takeaway.webp') }}" alt="Joining doesn't take a license." width="1600" height="900" loading="lazy" decoding="async" class="w-full rounded-2xl"></p>
<p>Don't guess who hosts. Zoom's <strong>Inactive Hosts</strong> report lists the users who didn't host a meeting or webinar in a period you choose. Before you move anyone from Licensed to Basic, go through the downgrade checklist in the guide linked at the top. It covers the cases this page skips, such as upcoming meetings and new starters.</p>
<p>And keep the two numbers apart. <strong>Changing a user from Licensed to Basic frees a seat. It doesn't change the bill.</strong> The bill changes when you lower the license quantity on the plan, and that takes effect at the end of the billing cycle.</p>

<h2>Keeping license types matched to what people do</h2>
<p>License types drift. Someone is made Licensed for a project and keeps the seat for three years. A Webinar add-on outlives the event it was bought for. Nobody decides any of this, which is why nobody undoes it.</p>
<p>A short routine keeps the three layers honest. Once a month, compare purchased and assigned for the plan and for each add-on. Once a quarter, check who has hosted, and move the people who haven't to Basic after warning them. Before renewal, decide the quantity for the next term, and whether the plan and the billing cycle still fit.</p>
<p><a href="{{ route('home') }}">SeatTrim</a> does the comparing for you. It scans your Zoom account every night, groups the Licensed seats nobody uses into idle, pending and unassigned, and protects admins, rooms, add-ons and upcoming meetings from a downgrade. You still decide who moves to Basic, and every change can be restored. If you'd like the numbers first, the <a href="{{ route('free-audit') }}">free Zoom license audit</a> runs one scan and gives you a report of idle, pending and unassigned Licensed seats.</p>
