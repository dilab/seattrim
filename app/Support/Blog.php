<?php

namespace App\Support;

/**
 * Hub-and-spoke SEO cluster (brief §10). Each post's body lives in
 * resources/views/public/blog/posts/{slug}.blade.php; sources are listed in
 * docs/zoom-api-notes.md §15.
 */
class Blog
{
    /** @return array<string, array{title: string, description: string, type: string, published_at: string, outline: array<int, string>}> */
    public static function posts(): array
    {
        return [
            'how-to-free-up-zoom-licenses' => [
                'title' => 'How to free up Zoom licenses (without cutting anyone off)',
                'description' => 'A practical guide for Zoom admins: find deactivated, pending and idle licensed users, downgrade them safely, and right-size your seat count at renewal.',
                'type' => 'hub',
                'published_at' => '2026-10-01',
                'outline' => [
                    'Where Zoom seats go to waste: deactivated users, pending invites, idle hosts, unassigned seats',
                    'Why downgrading does not lower the bill until renewal',
                    'The safe downgrade checklist: bundles, add-ons, upcoming meetings, admins',
                    'Reading the inactive hosts report (link to spoke)',
                    'Deactivated users that still hold a license (link to spoke)',
                    'Right-sizing at renewal: the one number that matters',
                ],
            ],
            'zoom-inactive-users-report-explained' => [
                'title' => 'Zoom inactive users report, explained',
                'description' => 'What Zoom\'s active/inactive hosts report actually measures, its one-month window and six-month limit, and how to turn it into a list of licenses to reclaim.',
                'type' => 'spoke',
                'published_at' => '2026-10-08',
                'outline' => [
                    'Hosting versus logging in: the metric that matters',
                    'Where to find the report in the Zoom admin portal',
                    'Limits: one month per report, six months of history',
                    'Why last login time misleads (3-day buffer, empty for deactivated users)',
                    'From report to action: thresholds, guardrails and exclusions',
                ],
            ],
            'zoom-deactivated-user-still-using-a-license' => [
                'title' => 'Zoom deactivated user still using a license? Here is why, and the fix',
                'description' => 'Deactivating a Zoom user removes their license, but the seat stays on your bill until renewal. Check for leftovers, remove stuck users and reduce the count.',
                'type' => 'spoke',
                'published_at' => '2026-10-15',
                'outline' => [
                    'Deactivating removes the license, not the seat',
                    'Check: are any deactivated users still Licensed?',
                    'Options: reassign, reduce the quantity, delete with data transfer, unlink',
                    'Automating the clean-up',
                ],
            ],
            'reduce-zoom-license-quantity' => [
                'title' => 'How to reduce your Zoom license quantity before renewal',
                'description' => 'The order of operations for a smaller Zoom bill: free the licenses, reduce the quantity in Billing, and know when the change takes effect.',
                'type' => 'spoke',
                'published_at' => '2026-12-01',
                'outline' => [
                    'The order matters: free the seats, then reduce the quantity',
                    'Work out the number to renew at',
                    'Unassign licenses until the count fits',
                    'Where to reduce the quantity, and who can do it',
                    'When the reduction takes effect',
                    'On a contract or through a reseller',
                    'Licenses that aren\'t user seats',
                    'Making the renewal count a routine',
                ],
            ],
            'zoom-license-types' => [
                'title' => 'Zoom license types: plans, user types and add-ons explained',
                'description' => 'Zoom licenses the way an admin sees them: the account\'s plan, each user\'s type (Basic or Licensed), add-ons on top, and who needs Licensed at all.',
                'type' => 'spoke',
                'published_at' => '2026-12-08',
                'outline' => [
                    'Three layers: the plan, the user type and the add-ons',
                    'Basic: the free user type',
                    'Licensed: what a paid seat adds',
                    'Plans: Pro, Business, Business Plus and Enterprise',
                    'Add-on licenses: assigned per user, counted on their own',
                    'Billing cycle: monthly or annual, and when a change lands',
                    'Seeing all three in the portal',
                    'Who needs to be Licensed at all',
                    'Keeping license types matched to what people do',
                ],
            ],
            'how-to-cancel-zoom-subscription' => [
                'title' => 'How to cancel a Zoom subscription (or reduce it instead)',
                'description' => 'Cancel a Zoom subscription where it\'s billed: the web portal, Google Play, the App Store or a reseller. What happens next, and when to reduce seats instead.',
                'type' => 'spoke',
                'published_at' => '2026-12-15',
                'outline' => [
                    'Where the subscription is billed decides where you cancel',
                    'Canceling in the Zoom web portal: who can, and the steps',
                    'What happens after you cancel: nothing, until the term ends',
                    'Google Play, the App Store or a reseller: cancel where you pay',
                    'When the Cancel Plan option isn\'t there',
                    'Removing your card and deleting the account',
                    'If the account is staying: reduce the quantity instead',
                    'Checking the subscription before every renewal',
                ],
            ],
            'zoom-basic-license' => [
                'title' => 'Zoom Basic license: what a Basic user can and can\'t do',
                'description' => 'What a Zoom Basic license means inside a paid account: what a user keeps and loses when moved from Licensed to Basic, and how to move them back.',
                'type' => 'spoke',
                'published_at' => '2026-12-22',
                'outline' => [
                    'Basic is a user type as well as a free plan',
                    'What a Basic user can and can\'t do',
                    'What changes when you move someone from Licensed to Basic',
                    'Seeing who is Basic in User Management',
                    'Moving a user back to Licensed',
                    'Checking who is Licensed and who is Basic every quarter',
                ],
            ],
        ];
    }

    /** @return array{title: string, description: string, type: string, published_at: string, outline: array<int, string>}|null */
    public static function find(string $slug): ?array
    {
        return self::posts()[$slug] ?? null;
    }
}
