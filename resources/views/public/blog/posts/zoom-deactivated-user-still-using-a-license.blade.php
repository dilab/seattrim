<p>Someone leaves, you deactivate their Zoom account, and a month later the invoice hasn't changed. It's a common frustration for Zoom admins. It feels like the deactivated user is still holding the license. Usually they aren't. The seat is still on your plan, and that's a different problem with a different fix.</p>

<h2>Deactivating removes the license, not the seat</h2>
<p>Zoom's help center is clear about what deactivation does: "Deactivating a user will remove all licenses associated with a user." The user can't sign in, their settings, meetings and recordings stay on your account, and the license goes back to your pool.</p>
<p>What deactivation doesn't do is change your plan. You bought a number of licenses, and you pay for that number whether the licenses are assigned or not. After you deactivate someone, the license moves from "assigned" to "unassigned" and you keep paying for it.</p>
<p>Lowering the number on your plan is a separate step, and Zoom applies it on its own schedule: a reduction in license quantity "will take effect at the end of your current billing cycle, not immediately." On an annual plan, that can be up to a year after the person left.</p>
<p>So the cost you see isn't the deactivated user. It's an <strong>unassigned seat</strong>, and those build up quietly with every person who leaves.</p>

<h2>What the deactivated user sees, and how to undo it</h2>
<p>Zoom describes deactivation from the user's side too: "Deactivating a user will prevent them from signing in to their Zoom account or utilizing any of the features." If they try anyway, Zoom's help center says they get a message that their account has been disabled. When a user forwards you that message, check whether they were deactivated by mistake.</p>
<p>Colleagues notice as well. A deactivated user can't be found in search, and anyone who starred them as a contact sees a Deactivated label next to the name.</p>
<p>Deactivation is reversible. Find the user under the <strong>Deactivated</strong> status in <strong>User Management → Users</strong> and click <strong>Activate</strong>.</p>
<p>The license doesn't come back with them, though. Zoom's note on reactivating is: "You will need to reassign any licenses they had before deactivation." Their settings are still there. In Zoom's words, "Although the licenses have been removed, the settings will remain intact."</p>

<h2>Removing the license without deactivating: what the user keeps</h2>
<p>Deactivating is for people who have left. For someone who is staying and doesn't need to host, you can take the license away and leave the account alone. They keep their sign-in, and what they can do depends on one check box.</p>
<p>When you set a user's Zoom Workplace license to <strong>Unassigned</strong>, the edit screen offers <strong>Zoom Meetings Basic</strong> below it. Zoom's help center describes that check box this way: "If selected, the user can host and schedule meetings up to 40 minutes." Without it, the user can still sign in and join meetings, but can't schedule or host their own.</p>
<p>Add-ons go with the license. Large Meeting and Webinar add-ons need a Zoom Workplace license, so Zoom says a user who loses it "will also be prevented from having those additional licenses".</p>
<p>Side by side, the three actions look like this:</p>
<table>
    <thead>
        <tr><th></th><th>Remove the license</th><th>Deactivate</th><th>Delete</th></tr>
    </thead>
    <tbody>
        <tr><td>Signing in</td><td>Still works</td><td>Blocked</td><td>Account is gone</td></tr>
        <tr><td>Hosting</td><td>Up to 40 minutes with Meetings Basic</td><td>None</td><td>None</td></tr>
        <tr><td>Can you undo it?</td><td>Yes</td><td>Yes</td><td>No</td></tr>
        <tr><td>Seat on your plan</td><td>Stays</td><td>Stays</td><td>Stays</td></tr>
    </tbody>
</table>
<p><img src="{{ asset('images/blog/zoom-deactivated-user-still-using-a-license/compare.webp') }}" alt="Remove the license, deactivate or delete: signing in still works, is blocked, or the account is gone; hosting is up to 40 minutes with Meetings Basic, or none; the first two can be undone; the seat on your plan stays in all three." width="1600" height="900" loading="lazy" decoding="async" class="w-full rounded-2xl"></p>
<p>The last row is the one that matters for the invoice. None of the three changes how many licenses you pay for.</p>
<p>If you aren't sure who is staying but not hosting, don't guess. <a href="{{ route('blog.show', 'zoom-inactive-users-report-explained') }}">Our explainer on the inactive users report</a> shows how to get that list from Zoom.</p>

<h2>Check: are any deactivated users still Licensed?</h2>
<p>It's still worth a quick check, because not every account looks the way the documentation describes. Accounts with several plans, bundles, or users who were deactivated before a license change can leave loose ends.</p>
<ol>
    <li>Go to <strong>User Management → Users</strong>.</li>
    <li>Filter by status <strong>Deactivated</strong>.</li>
    <li>Look at the license column. Anyone still shown with a Zoom Workplace or Meetings license should be cleaned up.</li>
    <li>Check add-ons too: Webinar, Large Meeting and Zoom Phone licenses are assigned per user.</li>
</ol>
<p>Then look at the bigger number. On the billing page, compare how many licenses you bought with how many are assigned. The difference is what you're paying for and not using, whether it came from deactivations, old invites, or overbuying at the last renewal.</p>

<h2>Your options</h2>

<h3>1. Reassign the seat</h3>
<p>If you're hiring, this is the cheapest fix: give the unassigned license to the next new starter instead of buying one. Nothing changes on the bill, but you avoid adding to it.</p>

<h3>2. Reduce the license quantity</h3>
<p>If you don't need the seat, lower the count on your plan. In the web portal this is under <strong>Plan Management</strong> or <strong>Account Management → Billing</strong>, depending on your account. You need to be the owner, an admin, or have a role with billing permissions. You can only remove licenses that aren't assigned, and the change applies at the end of the billing cycle. If your account has custom pricing or a signed contract, you'll need to ask Zoom or your reseller instead.</p>

<h3>3. Delete the user, with a data transfer</h3>
<p>Deleting a user is permanent. Zoom removes "the user, including their settings, meetings, webinars, recordings, and more." Before you delete, Zoom lets you transfer their meetings, webinars, cloud recordings, clips, whiteboards, notes and docs to another user. Meetings scheduled with their Personal Meeting ID can't be transferred. Delete when you're sure nobody needs their data, or after you've moved it.</p>

<h3>4. Unlink the user</h3>
<p>Unlinking removes the user from your account and gives them their own free Basic Zoom account, with their settings, meetings and recordings. This suits contractors and people who used a personal email, not staff whose recordings belong to the company.</p>

<h3>If a deactivated user still shows as Licensed</h3>
<p>Change their license to <strong>Unassigned</strong> with <strong>Zoom Meetings Basic</strong> in the user's edit screen, or select several and use <strong>Change Licenses</strong>. If the portal won't let you change a deactivated user, reactivate them, downgrade, and deactivate again. Do it in one sitting so they aren't left active.</p>

<h2>When Zoom won't let you remove a user</h2>
<p>Sometimes the problem isn't the seat. There's a name in the user list, often one nobody recognizes and still marked Licensed, and the portal won't let you delete it. Zoom documents three reasons for that, and each has its own fix.</p>
<ul>
    <li><strong>You aren't the owner or an admin.</strong> Deactivating, unlinking and deleting users all need account owner or admin access.</li>
    <li><strong>The user is an admin.</strong> Zoom says: "If you need to delete a user with an Admin role, you need to convert them first to a member." Click <strong>Edit</strong> next to their name, change the role from Admin to Member, and save. You need permission to edit roles to do it. The same applies before you deactivate an admin.</li>
    <li><strong>The user never activated their account.</strong> Zoom's rule is: "You can't deactivate, unlink, or delete users that haven't activated their account." These are pending invitations, and they sit under the <strong>Pending</strong> status.</li>
</ul>
<p>Unlinking has one more limit. Zoom won't let you unlink a user whose email address is at one of your managed domains.</p>

<h3>Removing a Licensed user nobody recognizes</h3>
<p>Don't start with Delete. Deleting is the one step here you can't take back, so work up to it:</p>
<ol>
    <li><strong>Check the role.</strong> If the user is an admin, convert them to a member first.</li>
    <li><strong>Deactivate the user.</strong> In <strong>User Management → Users</strong>, click the <strong>More</strong> icon (…) at the end of their row, then <strong>Deactivate</strong>. This removes the license and blocks sign-in, and you can reverse it.</li>
    <li><strong>Wait for someone to notice.</strong> If the account belongs to a colleague or a shared mailbox, you'll hear about it, and <strong>Activate</strong> brings it back.</li>
    <li><strong>Delete with a data transfer.</strong> Click <strong>More</strong>, then <strong>Delete</strong>, select what should move to another user, and choose <strong>Transfer Data then Delete</strong>.</li>
</ol>
<p><img src="{{ asset('images/blog/zoom-deactivated-user-still-using-a-license/steps.webp') }}" alt="Four steps to remove a user nobody recognizes: check the role, deactivate the user, wait for someone to notice, delete with a data transfer." width="1600" height="900" loading="lazy" decoding="async" class="w-full rounded-2xl"></p>
<p>The user who receives the data has to be Licensed. The other button, <strong>Delete Now Without Data Transfer</strong>, does what it says: Zoom's page warns that if you don't transfer these items, "they will be permanently deleted." The person isn't shut out of Zoom for good, though. Zoom says they can create a new account with the same email address if they have access to it.</p>
<p>In the user list, Zoom only lets you delete deactivated users one at a time. For more than a handful, use <strong>Import</strong> on the Users page: the <strong>Update Users</strong> tab takes a CSV file with <strong>Delete users</strong> as the action.</p>

<h2>Automating the clean-up</h2>
<p>The lasting fix is a routine rather than a one-off clean-up:</p>
<ul>
    <li><strong>Offboarding:</strong> add "check the license was released" to your leaver checklist, next to deactivating the account.</li>
    <li><strong>Monthly:</strong> compare purchased and assigned licenses. If the gap is growing, stop buying seats until you've used it up.</li>
    <li><strong>Before renewal:</strong> reduce the quantity to what you'll actually use, well before the renewal date. <a href="{{ route('blog.show', 'how-to-free-up-zoom-licenses') }}">Our guide to freeing up Zoom licenses</a> shows how to work out that number.</li>
</ul>
<p>Zoom can also do the deleting for you. On the <strong>Advanced</strong> tab of the Users page, <strong>Delete Deactivated Users</strong> has a toggle that deletes deactivated users after a number of days you choose, with an optional email to admins 7 days before anyone is permanently deleted. Zoom notes that "This setting does not work retroactively", so it only covers users deactivated after you turn it on. Zoom's page doesn't say whether anything is transferred when a user is deleted this way, so turn it on only if the data transfer is already part of your offboarding.</p>
<p><a href="{{ route('home') }}">SeatTrim</a> tracks this for you. It shows purchased versus assigned seats, flags any deactivated user who still holds a license, and reminds owners and admins before renewal with the seat count to reduce to. If you'd like the numbers first, the <a href="{{ route('free-audit') }}">free Zoom license audit</a> runs one scan and gives you a report of idle, pending and unassigned Licensed seats.</p>
