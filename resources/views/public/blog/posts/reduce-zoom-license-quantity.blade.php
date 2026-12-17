<p>Renewal is a few weeks away. You know roughly how many people use their Zoom license, and it's fewer than the number on the invoice. What you can't find is one place that says how to make the two match. Zoom's help center spreads the answer over several articles, and the forums are full of admins whose license counts don't add up.</p>
<p>This guide puts the steps in order: work out the number, free the licenses, reduce the quantity in Billing, and know when the change reaches your bill. Everything here is done in the Zoom web portal. If you haven't found your unused seats yet, start with <a href="{{ route('blog.show', 'how-to-free-up-zoom-licenses') }}">our guide to freeing up Zoom licenses</a> and come back with a list.</p>

<h2>How to reduce licenses in Zoom: the short answer</h2>
<ol>
    <li><strong>Unassign the licenses you don't need.</strong> Do it in <strong>User Management → Users</strong>. If you buy from Zoom online, only unassigned licenses can come off the plan.</li>
    <li><strong>Lower the quantity on the plan.</strong> Click your profile picture, then <strong>Plans and Billing</strong>, and edit the plan.</li>
    <li><strong>Wait for the billing cycle to end.</strong> The smaller number applies from the next cycle, so make the change before the renewal date.</li>
</ol>
<p>On a contract or custom pricing, step 2 goes through Zoom or your reseller. Either way, it's the part of Zoom license management that reaches the invoice. Downgrades and deactivations only free seats you already pay for.</p>

<h2>Reduce or cancel: which one you need</h2>
<p>Both are billing changes, and both wait for the term to run out. What's left afterwards is different.</p>
<table>
    <thead>
        <tr><th></th><th>Reduce the quantity</th><th>Cancel the plan</th></tr>
    </thead>
    <tbody>
        <tr><td>Right when</td><td>The plan stays, with fewer hosts</td><td>Nobody needs the plan next term</td></tr>
        <tr><td>What changes</td><td>The number of licenses you renew</td><td>The plan doesn't renew at all</td></tr>
        <tr><td>When it applies</td><td>End of the current billing cycle</td><td>Your next renewal date</td></tr>
        <tr><td>Until then</td><td>You keep every license you paid for</td><td>The plan stays active</td></tr>
    </tbody>
</table>
<p><img src="{{ asset('images/blog/reduce-zoom-license-quantity/compare.webp') }}" alt="Reducing the quantity compared with canceling the plan: when each is right, what changes, when it applies and what you have until then." width="1600" height="900" loading="lazy" decoding="async" class="w-full rounded-2xl"></p>
<p>If people will still host on this plan next term, reduce. If the whole plan is going, you don't need a seat count: Zoom's help center covers that case in "Canceling your Zoom subscription".</p>

<h2>The order matters: free the seats, then reduce the quantity</h2>
<p>Zoom keeps two numbers for your plan. The license quantity is what you bought, and it's what you pay for. The number of Licensed users is what you've handed out. Changing a user from Licensed to Basic moves the second number and leaves the first one alone.</p>
<p><strong>A downgrade frees a seat. Only a smaller quantity changes the bill.</strong> And you can't lower the quantity while the licenses are still assigned: Zoom has you unassign them from users first. So the job always runs in the same order:</p>
<ol>
    <li><strong>Work out the number to keep.</strong> Count who needs a license next term, not who has one today.</li>
    <li><strong>Unassign licenses until the count fits.</strong> Downgrade, deactivate or delete users until the number of Licensed users is at or below your target.</li>
    <li><strong>Reduce the quantity in Billing.</strong> Lower the number on the plan to your target.</li>
    <li><strong>Check the change before renewal.</strong> Make sure the lower quantity is in place before the renewal date, not after it.</li>
</ol>
<p><img src="{{ asset('images/blog/reduce-zoom-license-quantity/steps.webp') }}" alt="Four steps in order: work out the number to keep, unassign licenses until the count fits, reduce the quantity in Billing, check the change before renewal." width="1600" height="900" loading="lazy" decoding="async" class="w-full rounded-2xl"></p>
<p>Skipping ahead is how license counts end up not adding up. If you go to Billing first, there's nothing unassigned to remove.</p>

<h2>Work out the number to renew at</h2>
<p>The number you want is this one:</p>
<p><strong>Seats to keep = Licensed users who host + the hires you expect before the next renewal + a small buffer.</strong></p>
<p>"Who host" is the part that takes work. A Licensed seat mainly buys the ability to host meetings without the 40-minute limit, so someone who only joins other people's meetings can be on Basic. Zoom's <strong>Inactive Hosts</strong> report lists the users who didn't host a meeting or webinar in a period you choose, one month at a time. <a href="{{ route('blog.show', 'zoom-inactive-users-report-explained') }}">Our explainer on the inactive users report</a> shows how to combine several months, so one quiet month doesn't cost someone their seat.</p>
<p>Be strict about the other two parts. Ask whoever owns the hiring plan for a number instead of guessing one. Keep the buffer to a handful of seats, and write down why you chose it, because finance will ask.</p>
<p>Then write the target down next to today's quantity. The difference is how many licenses you're about to give back, and it's the figure everyone else in this process will want from you.</p>

<h2>Unassign licenses until the count fits</h2>
<p>Go to <strong>User Management → Users</strong> and compare the number of Licensed users with your target. Every user above the target has to give up their license before the quantity can go that low. There are three ways to do it, and they aren't interchangeable.</p>
<ul>
    <li><strong>Downgrade to Basic.</strong> For people who are staying but don't host. Click <strong>Edit</strong> on the user, set the license to <strong>Unassigned</strong> and tick <strong>Zoom Meetings Basic</strong>, so they can still host meetings of up to 40 minutes. For several users at once, select them in the list and use <strong>Change Licenses</strong>.</li>
    <li><strong>Deactivate.</strong> For leavers whose meetings and recordings you want to keep. Zoom's help center says "Deactivating a user will remove all licenses associated with a user", and their data stays on your account.</li>
    <li><strong>Delete.</strong> For leavers whose data nobody needs, or whose data you've already transferred to another user. Deleting is permanent.</li>
</ul>
<p>Tell people before you downgrade them. A short email with a date and a way to say "I still need this" is enough. Owners and admins, bundles, add-ons and upcoming meetings all deserve a look first, and the downgrade checklist in the guide linked above goes through each one.</p>
<p>Two things inflate the count without belonging to anyone active. Invitations sent with a Licensed seat and never accepted sit as pending users, and Zoom counts those separately in its plan usage figures, so clear the ones that are weeks old. A deactivated user should hold no license, but check anyway. <a href="{{ route('blog.show', 'zoom-deactivated-user-still-using-a-license') }}">Our explainer on deactivated users and licenses</a> covers what to do when one still shows as Licensed.</p>

<h2>Where to reduce the quantity, and who can do it</h2>
<p>The quantity lives in the billing part of the web portal, not in User Management. Click your profile picture or initials in the top-right corner, then <strong>Plans and Billing</strong>. Your plans are listed on a tab called <strong>Plan Management</strong> or <strong>Current Plans</strong>. On the plan you're reducing, click <strong>Manage</strong> or <strong>Edit Current Plan</strong>, and enter your target next to <strong>Number of users</strong>: the total you want to keep, not the number to remove. Review the change and click <strong>Place Order</strong>.</p>
<p>Not everyone who manages users can open that page. You need to be the account owner, an admin, or have a role with billing permissions. If you can't see the billing menu when you sign in, ask the owner to make the change, or to give your role billing access.</p>
<p>You can only remove licenses that aren't assigned. If the number you want isn't accepted, go back to the user list. Someone is still Licensed who you thought you'd freed.</p>
<p>If the licenses are free and the number still isn't accepted, the plan may be the limit. Zoom's help center mentions minimum license requirements and sends you to its plans and pricing page for them, so check there before you promise finance a lower number.</p>

<h2>When the reduction takes effect</h2>
<p>Not today. Zoom's help center says license reductions "take effect at the end of your current billing cycle, not immediately". You keep the seats you've paid for until the cycle ends, and the lower number applies from the next one. Zoom gives "no refund or credit" for the seats you drop.</p>
<p><img src="{{ asset('images/blog/reduce-zoom-license-quantity/takeaway.webp') }}" alt="A downgrade frees a seat. Only a smaller quantity changes the bill." width="1600" height="900" loading="lazy" decoding="async" class="w-full rounded-2xl"></p>
<p>That has two consequences. The first is timing. The reduction has to be in before the renewal date. Make it the day after, and it waits for the end of a cycle that has only begun, which on an annual plan is a year away. Start at least 30 days before renewal, because the warnings, the replies and the approvals all take longer than the change in Billing does.</p>
<p>The second is that the seats you're giving up are still yours until the cycle ends. If someone turns out to need a license back in the meantime, you can give them one.</p>

<h3>How to assign a Zoom license to someone</h3>
<p>Go to <strong>User Management → Users</strong>, click <strong>Edit</strong> on the user, choose the license you want them to have, and save. For several people, select them in the list and use <strong>Change Licenses</strong>. It works as long as you have an unassigned license to give.</p>
<p>Count anyone you restore into your target, not on top of it. When the plan has no unassigned licenses left, Zoom refuses the change, and that's the situation you'll be in after renewal if the target was too tight.</p>

<h2>On a contract or through a reseller</h2>
<p>The portal route is for accounts that buy from Zoom online at standard rates. If your account has custom pricing or a signed contract, you usually can't reduce the count in the portal and have to go through Zoom or your reseller.</p>
<p>The order of operations doesn't change, only who makes the last change. Do the count and the clean-up yourself. Then send your account manager or reseller the number in writing, and ask what date they need it by.</p>
<p>Ask early. A request that has to pass through someone else's inbox is not one to send the week before renewal. What you're allowed to change at renewal is written in your order form, not in the help center, so read it before you promise finance a number.</p>

<h2>Licenses that aren't user seats</h2>
<p>The steps above are for the Meetings or Zoom Workplace licenses assigned to people. Your plan may carry other quantities, and each one is counted on its own.</p>
<p>Add-ons are the common case. Webinar and Large Meeting licenses are assigned per user, and each has its own purchased and assigned counts. Run the same comparison for every add-on you pay for: how many you bought, how many are assigned, and whether the people holding them still use them. <a href="{{ route('blog.show', 'zoom-license-types') }}">Our explainer on Zoom license types</a> covers how add-ons work.</p>

<h3>Removing a Zoom Rooms license</h3>
<p>A Zoom Rooms license belongs to a room, not a person. Zoom Rooms is a separate plan on the account with its own count, and Zoom doesn't allow a Zoom Room to be changed to a free user type. So there's nothing to downgrade the way you would a user. Compare that plan's purchased count with the rooms still in use, the way you would for an add-on. Check that the room is out of use before you lower that count.</p>

<h2>Making the renewal count a routine</h2>
<p>None of this is hard to do once. What goes wrong is the calendar: the count gets done the week of renewal, there's no time to warn anyone, and last year's quantity renews untouched.</p>
<p>Put three dates in your calendar instead. At 60 days, recount. At 30 days, warn people and downgrade. A week before, confirm the quantity in Billing or with your account manager.</p>
<p>Between renewals, compare purchased and assigned licenses once a month. If the gap is growing, give those seats to new starters before anyone buys more.</p>
<p><a href="{{ route('home') }}">SeatTrim</a> keeps that count for you. It scans your Zoom account every night and shows purchased, assigned and unassigned seats. Enter your renewal date and it shows the seat count to reduce to, and on a paid plan it emails owners and admins 60, 30 and 7 days before. The reduction itself stays with you, in Zoom Billing. If you only want the starting numbers, the <a href="{{ route('free-audit') }}">free Zoom license audit</a> runs one scan and gives you a report of idle, pending and unassigned Licensed seats.</p>
