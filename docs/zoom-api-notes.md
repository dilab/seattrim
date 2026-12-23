# Zoom API notes (verified)

Everything SeatTrim relies on from the Zoom platform, with where it was verified. Rule from the build brief:
**no Zoom field, path, scope or limit goes into code without a row here.** If a row says *unverified*, the
code must treat it as unknown (e.g. "upcoming meetings could not be checked" → protected).

Verification date: **2026-09-25**. Method: Zoom's reference pages are client-rendered, but every product
page embeds its OpenAPI document and exposes it for download. Those documents were downloaded and read
directly, which is more reliable than scraping the rendered page:

| Product | Reference page | OpenAPI download |
| --- | --- | --- |
| Users | https://developers.zoom.us/docs/api/users/ | https://developers.zoom.us/api-hub/users/methods/endpoints.json |
| Meetings (includes `/report/*`) | https://developers.zoom.us/docs/api/meetings/ | https://developers.zoom.us/api-hub/meetings/methods/endpoints.json |
| Billing (master-account section) | https://developers.zoom.us/docs/api/billing/ma/ | https://developers.zoom.us/api-hub/billing/ma/master.json |
| Phone | https://developers.zoom.us/docs/api/phone/ | https://developers.zoom.us/api-hub/phone/methods/endpoints.json |
| Rooms | https://developers.zoom.us/docs/api/rooms/ | https://developers.zoom.us/api-hub/rooms/methods/endpoints.json |
| Marketplace webhooks | https://developers.zoom.us/docs/api/marketplace/events/ | – |

Guide pages read in full: OAuth (https://developers.zoom.us/docs/integrations/oauth/), Webhooks
(https://developers.zoom.us/docs/api/webhooks/), Rate limits (https://developers.zoom.us/docs/api/rate-limits/),
Pagination (https://developers.zoom.us/docs/api/pagination/), Errors (https://developers.zoom.us/docs/api/errors/),
Create an OAuth app (https://developers.zoom.us/docs/integrations/create/), Before you start
(https://developers.zoom.us/docs/build-flow/before-you-build/), End user authorization
(https://developers.zoom.us/docs/integrations/end-user-auth/), App review process
(https://developers.zoom.us/docs/distribute/app-review-process/), App review guidelines
(https://developers.zoom.us/docs/distribute/app-review-guidelines/), Common rejection reasons
(https://developers.zoom.us/docs/distribute/app-submission/common-rejection-issues/), Submit apps for review
(https://developers.zoom.us/docs/distribute/app-submission/submit-apps-review/), App credentials
(https://developers.zoom.us/docs/build-flow/basic-info/app-credentials/), EU requirements
(https://developers.zoom.us/docs/distribute/eu-requirements/).

Re-verify: before M2 (OAuth + client), before M3 (report windows), before M5 (update-user error codes), and
before submission (M10). Zoom's changelog: https://developers.zoom.us/changelog/.

---

## 1. Capability → endpoint → granular scope

| Capability (brief §3) | Endpoint | Granular scope | Rate-limit label | Verified |
| --- | --- | --- | --- | --- |
| List users, all statuses | `GET /users?status=active\|inactive\|pending` | `user:read:list_users:admin` | MEDIUM | ✅ Users spec |
| Read one user | `GET /users/{userId}` | `user:read:user:admin` | LIGHT | ✅ Users spec |
| Read a user's add-on flags (phone, webinar, large meeting, …) | `GET /users/{userId}/settings` → `feature` object | `user:read:settings:admin` | MEDIUM | ✅ Users spec |
| Update user type (Licensed ↔ Basic) | `PATCH /users/{userId}` body `{"type": 1\|2}` | `user:update:user:admin` | LIGHT | ✅ Users spec |
| Active/inactive host report | `GET /report/users?type=active\|inactive&from&to` | `report:read:list_users:admin` | HEAVY | ✅ Meetings spec |
| Plan usage (purchased vs used seats) | `GET /accounts/me/plans/usage` | `billing:read:plan_usage:admin` | HEAVY | ✅ Billing spec, ⚠ see §6 |
| Fallback seat counts | `GET /users/summary` | `user:read:summary:admin` | MEDIUM | ✅ Users spec |
| Upcoming meetings for a user | `GET /users/{userId}/meetings?type=upcoming` | `meeting:read:list_meetings:admin` | MEDIUM | ✅ Meetings spec |
| Zoom Phone assignment | **No phone scope needed.** `feature.zoom_phone` on `GET /users/{userId}/settings` | (covered by `user:read:settings:admin`) | – | ✅ Users spec |
| Zoom Rooms list (only if we need it, see §8) | `GET /rooms` | `zoom_rooms:read:list_rooms:admin` | MEDIUM | ✅ Rooms spec, **not requested in v1** |

Granular scope names come from the `x-granular-scopes` extension in each OpenAPI operation. The legacy
"classic" scopes (`user:read:admin`, `report:read:admin`, `account:read:admin`, …) are still listed by Zoom
but we only request granular ones. The scopes list lives in `config/zoom.php`.

The phone API (`GET /phone/users/{userId}`, scope `phone:read:user:admin`) exists but is unnecessary
because the user-settings `feature.zoom_phone` boolean already tells us whether the user has Zoom Phone.
`PATCH /users/{userId}` also accepts `feature.zoom_phone=false`, which *removes* the phone license and
unassigns numbers, so we never send `feature` in an update body.

## 2. OAuth (General app, admin-managed)

Source: https://developers.zoom.us/docs/integrations/oauth/ and https://developers.zoom.us/docs/integrations/create/

| Item | Value |
| --- | --- |
| Authorize URL | `https://zoom.us/oauth/authorize?response_type=code&client_id=…&redirect_uri=…&state=…` |
| Token URL | `POST https://zoom.us/oauth/token` with `Authorization: Basic base64(client_id:client_secret)` and form/query params `grant_type=authorization_code&code=…&redirect_uri=…` |
| Refresh | same URL, `grant_type=refresh_token&refresh_token=…`. Response contains a **new** `refresh_token`; "always use the latest refresh token for the next refresh request". |
| Access token lifetime | 1 hour (`expires_in: 3600`) |
| Refresh token lifetime | 90 days |
| Revoke | `POST https://zoom.us/oauth/revoke?token=<access_token>` with the same Basic header → `{"status":"success"}` |
| Token response fields | `access_token`, `token_type`, `refresh_token`, `expires_in`, `scope` (space-separated), `api_url` |
| Re-consent | "If you've updated scopes or webhook settings, Zoom will prompt the user to authorize again" |
| Who can authorize | Account-level (`:admin`) scopes must be authorized by a user whose Zoom role has the matching permissions (e.g. usage reports for `report:*`). Doc: end-user-auth page. |
| Admin-managed meaning | "Account admins add and manage the app. Depending on the scope, the app can access and manage the user data of users on their account." |
| Dev vs prod credentials | Two client ID/secret pairs. Use **production** credentials for the first review submission, **development** credentials for update submissions. |

Not stated in docs but standard: `state` is echoed back on the redirect. We generate it per install and
verify it in the callback.

`invalid_grant` on refresh is not enumerated in Zoom's OAuth doc; it is the standard RFC 6749 error and is
what Zoom returns when a refresh token was revoked or rotated away (developer-forum reports). Treat any
`4xx` from the token endpoint during refresh as "connection needs re-authorization", mark `revoked`, notify
owners.

## 3. Users

`GET /users` (Users spec):

- Query: `status` (`active` default, `inactive` = deactivated, `pending`), `page_size` (spec says
  `maximum: 2000`, default 30; the Pagination guide says "light data retrieval: up to 300 items per page".
  **We send 300**, the lower of the two, until a live test proves 2000 works), `next_page_token` (15-minute
  expiry), `role_id`, `include_fields`, `license`. `page_number` is deprecated.
- Response: `next_page_token`, `page_count`, `page_size`, `total_records`, `users[]`.
- Per-user fields we store: `id` (**not returned for `pending` users** — key pending members by email),
  `email`, `first_name`, `last_name`, `display_name`, `type`, `status`, `dept`, `group_ids[]`,
  `role_id` (`"0"` = Owner in the examples; the Roles API gives names), `user_created_at`
  (`created_at` is deprecated: "date and time when this user's latest login type was created"),
  `last_login_time`, `last_client_version`, `plan_united_type`, `license_info_list[]`, `login_types[]`.
- `type` enum: `1` Basic, `2` Licensed, `4` "Unassigned without Meetings Basic", `99` None (struck through,
  SSO-create only). We treat only `2` as "holds a seat"; `4` and `99` are stored raw and bucketed `healthy`.
- `last_login_time` has a documented **three-day buffer**: "if user first logged in on 2020-01-01 and then
  logged out and logged in on 2020-01-02, this value will still reflect 2020-01-01… if the user logs in on
  2020-01-04, the value will reflect [that]". Use only as a secondary signal. (Empty for deactivated users:
  observed in the field, not stated in the spec.)
- `status` enum: `active`, `inactive` ("A deactivated user"), `pending`.

`GET /users/{userId}` adds `role_name`, `account_id`, `zoom_one_type` (Zoom Workplace bundle option),
`plan_united_type`, `license_info_list[]` (`license_type` = `MEETING` | `ZOOM_WORKPLACE_BUNDLE`,
`license_option`, `subscription_id`), `pmi`, `use_pmi`, `job_title`, `location`, `phone_numbers[]`.
Note: "Users who have not activated their account will have a `pending` status. These users' `created_at`
timestamp will also display the time at which the API call was made, not the account's creation date."

`GET /users/summary` → `licensed_users_count`, `basic_users_count`, `on_prem_users_count`,
`room_users_count`, `pending_users_count`, `join_only_users_count`, `total_users_count`. Cheap cross-check
for pagination completeness (compare `licensed_users_count` with what we paged).

## 4. Bundles and add-ons (guardrails)

Bundle detection **from the user object alone** (no extra scope):

- `zoom_one_type` (on `GET /users/{userId}`): non-zero means a Zoom Workplace / Zoom One bundle. Values are
  bit flags (16 = Business Plus US/CA Unlimited, 4 = Enterprise, …, education and government variants).
- `plan_united_type` (on list and single): present only if the user is on a Zoom United plan (bundle with
  Phone). Any value ⇒ bundled.
- `license_info_list[]` with `license_type = "ZOOM_WORKPLACE_BUNDLE"` ⇒ bundled. Only returned "for accounts
  with multiple subscription plans enabled that contain duplicate plans".
- `PATCH /users/{userId}` doc: "If a Zoom Workplace series plan is configured as the account's base plan,
  you can directly assign the corresponding Zoom Workplace license by setting type = 2" and error 300
  "You can't change the type or plan_united_type or zoom_one_type at the same time" / 2039 "You can't turn
  off your Zoom One license now because you don't have enough basic licenses."

**Decision 2026-10-13 (Marketplace review):** a bundle no longer protects a user. The reviewer's account,
like most accounts sold since Zoom renamed its plans to "Zoom Workplace", only has bundle licenses, so the
old rule (`zoom_one_type > 0` or `plan_united_type` set or a `ZOOM_WORKPLACE_BUNDLE` entry ⇒ protected
"Workplace/United bundle", unknown ⇒ protected "license bundle unknown") blocked every downgrade. The bundle
fields are still read and stored (`has_bundled_license`, `bundle_known`) for the member drawer and to choose
the PATCH strategy. What still protects a user whose bundle includes Phone is `feature.zoom_phone` (below).

PATCH semantics for bundled users, **from the 2026-10-13 users spec, unverified on a real bundle account**:

- `PATCH /users/{userId}` accepts only one of `type`, `zoom_one_type`, `plan_united_type` per request
  (error 300 "You can't change the \"type\" or \"plan_united_type\" or \"zoom_one_type\" at the same time.").
- `type` doc: "If a Zoom Workplace series plan is configured as the account's base plan, you can directly
  assign the corresponding Zoom Workplace license by setting type = 2." So on a base-plan account `type`
  alone moves the bundle with the seat, in both directions.
- `zoom_one_type: 0` = "Turn off Zoom Workplace license"; refused with error 300 "You can't turn off your
  Zoom One license now because you are having Zoom One as your basic plan type." when the bundle *is* the base
  plan. The PATCH enum omits `4` (Workplace Enterprise) and `8` (Enterprise Plus), which `GET` can return, so
  those options cannot be re-applied through the API.
- `plan_united_type: "none"` = "Turn off Zoom United type".
- Error 2039 "You can't turn off your Zoom One/United license now because you don't have enough basic
  licenses." and 2033 (maximum Basic users) are license-pool problems the admin must fix in Zoom Billing.

So `DowngradeMember` sends `type = 1` first, re-reads the user, and only if they are still Licensed with the
bundle on (or Zoom answered 300 on a bundled user) sends `zoom_one_type = 0` / `plan_united_type = "none"`.
The bundle option found on the user is recorded on the audit row (`license_actions.bundle_before`).
`RestoreMember` sends `type = 2`, re-reads, and re-applies the recorded option when it did not come back.
The fake client models the base-plan account by default and the add-on account via `withBundleAsAddOn()`.

Add-ons come from `GET /users/{userId}/settings` → `feature` object (scope `user:read:settings:admin`):
`zoom_phone` (bool), `webinar` (bool) + `webinar_capacity`, `large_meeting` (bool) + `large_meeting_capacity`,
`meeting_capacity`, `zoom_events`, `zoom_events_unlimited`, `zoom_whiteboard`, `zoom_whiteboard_plus`,
`zoom_revenue_accelerator`, `zoom_scheduler`, `zoom_clips_plus`, `zoom_translated_captions`,
`zoom_customer_managed_key`, `zoom_workforce_management`, `zoom_quality_management`, `concurrent_meeting`
(`Basic|Plus|None`), plus a `license_info_list[]` for these add-on license types. Any true add-on ⇒
protected in v1. Only fetched for downgrade candidates (MEDIUM label, one call per candidate).

## 5. Host activity report

`GET /report/users` (Meetings spec, tag Reports):

- "Retrieve a host report for a specified period of time **within the last six months**. The report time
  range is **limited to a month**." `from`/`to` are `yyyy-mm-dd`, both required.
- `type` = `active` | `inactive`. "An active host is defined as any user who has hosted at least one
  meeting during the month specified… An inactive host is any user who has not hosted any meetings during
  the specified period."
- `page_size` max **300**, `next_page_token`, optional `group_id`.
- Response: `from`, `to`, `total_records`, `total_meetings`, `total_meeting_minutes`, `total_participants`,
  `users[]` with `id`, `email`, `user_name`, `dept`, `type`, `meetings`, `meeting_minutes`, `participants`,
  `custom_attributes[]`.
- Prerequisite: **Pro or higher plan.** Error `200 No permission` on 400.
- Rate-limit label **HEAVY** (Pro: 10/s, Business+: 40/s, shared daily cap 30k/60k).

Scan plan (brief §6.3): windows of ≤30 days ending now, `[0,30) [30,60) [60,90)` and up to `[150,180)`
when the org threshold is 180. "One month" is read conservatively as 30 days; a calendar-month window can
be 31 days and Zoom does not say which it means. Six-month lookback means anything older than ~180 days is
unavailable — the 180-day threshold is the maximum we can offer.

Hosting = `meetings ≥ 1` in the *active* report for that window. The *inactive* report is used only as a
cross-check (an id in neither report for a window is a data-quality warning).

## 6. Plan usage (seats purchased vs used)

`GET /accounts/{accountId}/plans/usage` (Billing spec, master-account section):

- "This API supports standard and master accounts and subaccounts. To get a **standard account's** plan
  usage, use the `account:read:admin` scope. Enter `me` as the value of the `accountId` path parameter."
- Granular scopes listed: `billing:read:plan_usage:master`, **`billing:read:plan_usage:admin`**. We request
  the `:admin` one and call `/accounts/me/plans/usage`.
- ⚠ The same operation also says "Prerequisite: Master account on a paid Pro, Business or Enterprise plan"
  and its 400 is `200 Only available for paid account`. The two statements conflict for ordinary (non-master)
  accounts. Developer-forum threads (e.g. https://devforum.zoom.us/t/scope-for-get-plan-usage/38604) report
  the call working on standard accounts with the account-read scope. **Must be confirmed on a real Pro
  account in M2.** If the scope is not selectable or the call 400s, fall back to `GET /users/summary`
  (licensed/basic/pending counts) and mark `purchased` unknown → the `unassigned` bucket is hidden and the
  dashboard says so.
- Rate-limit label HEAVY. One call per scan.
- Response fields we use: `plan_base.hosts` (purchased), `plan_base.usage` (assigned), `plan_base.pending`,
  `plan_base.active_hosts`, `plan_base.type`; arrays `plan_zoom_one[]`, `plan_zoom_one_premier[]`,
  `plan_zoom_one_edu_*[]`, `plan_united` (object) with the same `hosts/usage/pending` shape;
  `plan_webinar[]`, `plan_large_meeting[]`, `plan_zoom_rooms`, `plan_zoom_events[]`. Everything else is
  stored raw in the snapshot JSON.
- `unassigned = hosts − usage` per plan object; the dashboard sums base + Workplace/United bundles.

## 7. Update user type (downgrade/restore)

`PATCH /users/{userId}` body `{"type": 1}` (Basic) or `{"type": 2}` (Licensed). Success is **204** with an
empty body, so we must re-fetch to confirm (brief §7).

Documented error codes to map explicitly (all HTTP 400 unless noted):

| Code | Meaning (doc text, abbreviated) | SeatTrim handling |
| --- | --- | --- |
| 200 | "A Zoom Room user cannot be changed to a free user type" / other admin-only fields | Skip, reason from message; flag `is_room` |
| 300 | "You cannot change the user type to 'Basic' because this user has an upcoming Zoom Events scheduled." / "You can't change the type or plan_united_type or zoom_one_type at the same time." / "…because you are having Zoom One as your basic plan type." | Zoom Events: fail with message. On a bundled user otherwise: fall back to turning the bundle off through its own field (§4) |
| 1001 (404) | User does not exist | Mark member removed, skip |
| 1108 | "Permission requirements to change the user type of this user were not met." | Fail with message (installer's role lacks permission) |
| 1109 | "Host is not a paid user." | Skip (already Basic) |
| 1120 | Invitation expired, userId invalid | Mark removed, skip |
| 2033 / 3412 | Account reached maximum Basic users | Fail: "Zoom has reached its maximum number of Basic users" + Zoom's text |
| 2034 / 2038 / 3412 | Reached maximum paying users / subscription has no licenses | Restore fails "no free seat" (brief §7) |
| 2039 | "You can't turn off your Zoom One/United license now because you don't have enough basic licenses." | Fail: "Zoom has no free Basic license to move this user onto" + Zoom's text |
| 4700 | Invalid access token / missing scope | Refresh or mark connection `error` |
| 429 | Rate limit | Retry per §9 |

**Unverified:** whether `PATCH /users/{userId}` with `type` succeeds for a user whose `status` is
`inactive` (deactivated). Zoom's spec neither allows nor forbids it. The web portal lets an admin change the
type of a deactivated user, which suggests the API does too, but this is not documented. **Test on a real
account in M5** before the `deactivated_licensed` bucket offers one-click downgrade. Until then the bucket
shows the manual alternative (reactivate → downgrade → deactivate; deletion is v2 and documented only).

**Unverified:** the 2025 developer-forum report of update-user failing on Business Plus. Searches on
2026-09-25 did not surface the thread. The error table above is exhaustive for the spec; anything
unlisted is stored verbatim in `license_actions.fail_reason`.

## 8. Zoom Rooms

- `GET /users/summary.room_users_count` confirms rooms are counted as users on the account.
- `GET /rooms` returns `id`, `room_id`, `name`, `location_id`, `status`, `tag_ids[]` — **no user id or
  email**, so it cannot be joined to `/users` rows. Scope `zoom_rooms:read:list_rooms:admin`, prerequisite
  "Pro or higher plan with Zoom Room license".
- `PATCH /users/{userId}` error 200 "A Zoom Room user cannot be changed to a free user type" is the only
  documented signal that a `/users` row is a room.
- **Unverified:** how (or whether) a Zoom Room appears in `GET /users` and `GET /report/users`. Plan: never
  auto-downgrade a member that is absent from the users list; treat error 200 "Zoom Room user" as
  `is_room=true` and protect it going forward; revisit after a live scan on an account with rooms. The rooms
  scope is **not** requested in v1.

## 9. Rate limits and retries

Source: https://developers.zoom.us/docs/api/rate-limits/ (table copied verbatim).

| Label | Free | Pro | Business+ |
| --- | --- | --- | --- |
| Light | 4/s, 6000/day | 30/s | 80/s |
| Medium | 2/s, 2000/day | 20/s | 60/s |
| Heavy | 1/s, 1000/day | 10/s* | 40/s* |
| Resource-intensive | 10/min, 30,000/day | 10/min* | 20/min* |

\* Pro: 30,000 requests/day combined for heavy + resource-intensive. Business+: 60,000/day.

- Limits are **per account, shared by all apps installed on the account** — SeatTrim competes with the
  customer's other integrations, so be frugal.
- 429 messages: "You have reached the maximum per-second rate limit for this API. Try again later." and
  "You have reached the maximum daily rate limit for this API. Refer to the response header for details on
  when you can make another request." The doc says "refer to the response header" without naming it; we
  honour `Retry-After` if present, else exponential backoff (1s, 2s, 4s… capped at 60s, max 5 tries).
- Guide's own advice: wait before retrying, backoff, cache, prefer webhooks to polling.
- 5xx: "Implement retry logic with exponential backoff and jitter."
- Per-scan budget for a 2,000-seat org on Pro: users list ≈ 7 medium calls ×3 statuses, report ≈ 6 windows
  × 2 types × 7 pages = 84 heavy calls, plan usage 1 heavy, settings+meetings only for candidates. Well
  inside limits; heavy calls are serialised per connection anyway.

Tracking id: Zoom's webhook example headers show `x-zm-trackingid`; the API reference does not document a
response header for REST calls. `ZoomClient` stores `x-zm-trackingid` when present and leaves the column
null otherwise (**unverified for REST responses**).

## 10. Pagination

Source: https://developers.zoom.us/docs/api/pagination/

- Loop on `next_page_token` until it is an empty string; keep every other query parameter identical between
  pages. Token expires after 15 minutes.
- `page_number` is deprecated on `/users`.
- Completeness check (brief §5): after listing, compare licensed count with `GET /users/summary
  .licensed_users_count` and with `plan_base.usage`; a mismatch is a scan warning, not a failure.

## 11. Webhooks

Source: https://developers.zoom.us/docs/api/webhooks/

- Endpoint requirements: public HTTPS (TLS 1.2+, CA cert), FQDN, accepts POST JSON, responds 200/204
  **within 3 seconds** — so the controller only verifies and queues.
- **CRC validation**: body `{"event":"endpoint.url_validation","payload":{"plainToken":"…"},"event_ts":…}`.
  Respond 200 with `{"plainToken": <same>, "encryptedToken": hex(HMAC-SHA256(secret_token, plainToken))}`.
  Zoom re-validates every 72 hours and disables the subscription after 6 consecutive failures.
- **Signature**: `message = "v0:" + x-zm-request-timestamp + ":" + rawBody`;
  `signature = "v0=" + hex(HMAC-SHA256(secret_token, message))`; compare with `x-zm-signature` using a
  constant-time compare. Use the raw request body, not a re-encoded one.
- Retries: for 5xx (and some transport errors) Zoom retries at +5 min, +20 min, +60 min. No retry on 4xx.
  Our handler must be idempotent.
- Deauthorization: event `app_deauthorized`, payload `account_id`, `user_id`, `client_id`,
  `deauthorization_time`, `signature`. Sent to the **Deauthorization Notification Endpoint URL** set on the
  app listing page. "After receiving a deauthorization webhook event, apps must delete all associated user
  data." Only production (published) apps receive it: "Private apps or apps in development do not trigger
  deauthorization notifications." Verify it like any other webhook (secret token; the old verification token
  was deprecated Oct 2023).
- **Data-deletion deadline: unverified.** Current docs say "must delete all associated user data" with no
  number of days. The old Data Compliance API (which carried a 10-day expectation) is being deprecated
  per Zoom's announcements page. SeatTrim deletes synchronously-queued on receipt (minutes, not days), so
  any future stated deadline is met.
- We also subscribe to `user.deactivated`, `user.activated`, `user.updated`, `user.deleted`, `user.created`
  (Users webhook events) to keep members fresh between scans. Payloads not yet verified; do that in M2 when
  wiring the handler.

## 12. Errors

Source: https://developers.zoom.us/docs/api/errors/. Body shape `{"code": 300, "message": "…",
"errors": [{"field": "…", "message": "…"}]}`. 4700 = invalid access token / missing scopes. Standard 400,
401, 403, 404, 409, 429, 5xx.

## 13. Marketplace review facts we design around

- Documentation URL must cover **adding, using, removing** the app, including "how user data is handled
  after removal" (common-rejection page). → M9 docs pages.
- All metadata URLs (privacy, terms, support, docs) must be on a domain we own; no Google Drive.
- Each scope needs a written justification and test steps; redundant scopes are rejected.
- Support page must list hours, first-response SLA, and contact channels.
- Test plan + test credentials go in the Release Notes / Test account fields.
- First submission uses **production** client ID; updates use **development** client ID.
- Domain verification (TXT / HTML file / meta tag) for every domain in the listing URLs.
- EU DSA: business name, address, phone, email displayed on the listing; traders also supply bank name,
  last four digits of account and an ID document (not displayed). Company name must match the privacy
  policy exactly (StaticMaker Pte Ltd).
- Review SLA: first response within 72 hours, typically 36.


---

## 14. Implementation decisions that follow from the above

- **Pending invites** are classified `pending_licensed` and are eligible once older than the new-hire window,
  regardless of the account's plan mix (until 2026-10-13 they were protected as "license bundle unknown" on
  accounts with bundle plans; bundles no longer protect, see §4). They are addressed by email in `PATCH`.
- **Zoom Rooms** are not detectable up front; they become protected after the first `PATCH` answers error
  200 "A Zoom Room user cannot be changed to a free user type". The fixture account contains two rooms to
  exercise this path.
- **Windows** are 30 days (≤31 per request). Threshold 30/60/90 uses three windows; 180 uses six.
- **Unknown hosting** (report failed or scope missing) never marks anyone idle.
- **Demo organizations** (`settings.demo = true`) are served by `FakeZoomClient` even with `ZOOM_DRIVER=http`,
  through `DelegatingZoomApi`; their tokens are fake and never refreshed.

---

## 15. Blog sources (checked 2026-09-28)

Every Zoom claim in `resources/views/public/blog/posts/*` traces to one of these. Re-check before editing a post.

| Claim | Source |
| --- | --- |
| "Deactivating a user will remove all licenses associated with a user"; data kept; delete is permanent; transferable items; PMI meetings not transferable; unlink gives a free Basic account with data | Zoom KB0066997 "Deactivating, unlinking, or deleting users" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0066997 |
| "License reductions take effect at the end of your current billing cycle, not immediately."; path: profile picture or initials → Plans and Billing → Plan Management or Current Plans tab → Manage or Edit Current Plan → Number of users (the total to keep) → Place Order; "For information about Zoom plans and minimum license requirements, view our Plans and Pricing options"; unassigning first "required for Online accounts"; Direct accounts (bought through Zoom Sales) may use a mark-for-removal process (checked 2026-12-16). Also, from the 2026-09-28 check: billing role; custom pricing / contract → contact Zoom | Zoom KB0057881 "Reducing the quantity of licenses" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0057881 |
| Downgrade: Edit → Unassigned + Zoom Meetings Basic ("up to 40 minutes"); bulk Change Licenses | Zoom KB0064911 "Assigning or removing Zoom licenses from users" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0064911 |
| CSV: Import → Update Users; value "Unassigned with Zoom Meetings Basic"; blank fields don't change; < 9999 rows | Zoom KB0068315 "Batch importing, exporting, or updating users" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0068315 |
| Inactive Hosts: "users who did not host a meeting or webinar during a specific period"; Account Management → Reports → Usage reports | Zoom KB0060623 "Getting started with Zoom reporting" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0060623 |
| Reports show meetings that ended at least 15 minutes ago; ≤ 1 month per report | Zoom KB0059073 "Generating Active Host reports" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0059073 |
| Six-month history, one-month range, active/inactive host definitions, Pro+ prerequisite | §5 above (`GET /report/users`) |
| `last_login_time` three-day buffer | §3 above |
| Pending counted separately in plan usage | §6 above (`plan_base.pending`) |
| Upcoming Zoom Events block change to Basic (error 300); bundles may refuse (2039) or need their own field (§4) | §7 above |
| Add-on plans (Webinar, Large Meeting) and Zoom Rooms are separate plan objects with their own purchased/assigned counts | §6 above (`plan_webinar[]`, `plan_large_meeting[]`, `plan_zoom_rooms`) |
| "A Zoom Room user cannot be changed to a free user type" (error 200); assigning a license fails when the plan has none left (2034 / 2038) | §7 and §8 above |
| Active Hosts report: Account Management → Reports → Usage Reports → Meeting and webinar history → By hosts (tab also called "By Users"); From/To within a month, Search; filters meetings/webinars and paid/Basic; By hosts and By meetings/webinars columns; Search by host; Export (CSV); user email → Export as CSV File / Generate details report → Report Queue tab (Download, Delete; no retention period stated); needs Usage Reports permission (checked 2026-12-04) | Zoom KB0059073 "Generating Active Host reports" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0059073 |
| Account reports: owner, admin or custom role with access to Usage reports; profile picture → Admin Center → Reports; tabs Usage reports, User activity reports, Settings reports. Personal reports: any member; profile picture → Profile → Reports; own Meetings & Webinars. Usage reports: Daily (new users, meetings, participants, meeting minutes per day), Meeting and webinar history, Inactive Hosts, Upcoming meetings and webinars. User activity reports: Sign in/Sign out (IP address, platform, version), Admin activity logs (settings, role and license assignments) (checked 2026-12-04) | Zoom KB0060623 "Getting started with Zoom reporting" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0060623 |
| Stop auto payment = cancel plan: profile picture → Plans and billing → Cancel Plan; owner, admin or custom role with billing privileges; "Your cancellation becomes effective on your next renewal date"; active "until the end of your current billing term"; sales quote → Account Executive or Zoom Support; reseller / Google Play / App Store purchases excluded (checked 2026-12-02) | Zoom KB0066687 "Canceling your Zoom subscription" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0066687 |
| Deactivation from the user's side: "Deactivating a user will prevent them from signing in to their Zoom account or utilizing any of the features."; sign-in attempt shows a message that the account has been disabled; not searchable, Deactivated indication for a starred contact; "Although the licenses have been removed, the settings will remain intact."; Activate, and "You will need to reassign any licenses they had before deactivation."; owner or admin access; "You can't deactivate, unlink, or delete users that haven't activated their account."; "If you need to delete a user with an Admin role, you need to convert them first to a member." (Edit → Role Admin → Member → Save, needs role edit permission; same before deactivating an admin); no unlinking a user at a managed domain; More (…) → Deactivate; More → Delete → Transfer Data then Delete / Delete Now Without Data Transfer; transfer target must be Licensed; "if you do not transfer these, they will be permanently deleted."; deleted user can create a new account with the same email address; deactivated users deleted one at a time unless by CSV (Import → Update Users → Delete users); Advanced tab → Delete Deactivated Users → "Delete deactivated users after a specified number of days", optional admin email 7 days before, "This setting does not work retroactively." (checked 2026-12-09) | Zoom KB0066997 "Deactivating, unlinking, or deleting users from your account" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0066997 |
| Zoom Workplace drop-down → Unassigned, with the Zoom Meetings Basic check box: "If selected, the user can host and schedule meetings up to 40 minutes."; unselected, the user can sign in and join meetings but not schedule or host; Large Meeting, Webinar and Zoom Events add-ons require a Zoom Workplace license, and removing it means the user "will also be prevented from having those additional licenses" (checked 2026-12-09) | Zoom KB0064911 "Assigning or removing Zoom licenses from users" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0064911 |
| "Licenses grant users access to specific Zoom functionality and products based on their assigned permissions"; Edit User: Zoom Workplace drop-down (available license / Unassigned) and Licenses and add-ons section; assigned license "they can use it immediately"; Zoom Meetings Basic selected: "the user can host and schedule meetings up to 40 minutes", cleared: "can sign in and join meetings, but they will not be able to schedule or host their own meetings"; add-ons "may include Large Meeting, Zoom Webinars, Zoom Phone, Zoom Events, Zoom Sessions, Zoom Revenue Accelerator, Zoom Whiteboard Plus, Zoom Translated Captions, Visitor Management, and more"; "Before a user can have a Large Meeting, Webinar, and/or Zoom Events add-on license, they must have a Zoom Workplace license.", and removing that license prevents those add-ons; "Many licenses and add-ons depend on a Zoom Workplace license."; size chosen on assignment; "Licenses of the same type, such as Webinar and Large Meeting, do not compound or stack when multiple of the same type are assigned to a user."; error "only paid users can enable this feature" = add-on without its base license (checked 2026-12-08) | Zoom KB0064911 "Assigning or removing Zoom licenses from users" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0064911 |
| "Different plans have different license amounts"; basic users on the account "who are not assigned any licenses or permissions"; "licensed users are able to host meetings up to 30 hours in duration"; free account shows "Zoom Workplace Basic plan", paid tile "Zoom Workplace Pro"; Pro or Business bought and upgraded in the web portal, Enterprise → contact Sales; license count options depend on plan type; subscription cycle chosen at checkout; Pro → Business mid-period credited a prorated amount; added licenses prorated for the rest of the payment period; reduction at the end of the subscription term "with no refund or credit", licenses kept until then; same add-on cannot be bought on different billing cycles; different sizes of one add-on (Webinar 500 and Webinar 1000); a monthly product "will then renew for the full price on your next monthly billing date"; owner, admin or custom role with billing privileges (checked 2026-12-08) | Zoom KB0063375 "Upgrading your account and add-ons" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0063375 |
| Account type: profile picture → Admin Center (owner or admin) → Account profile → Basic Information shows account type and account owner; members: Profile → Account profile; Zoom Meetings Basic permission "allows users to host meetings up to 40 minutes in duration"; own licenses and permissions on Profile under Account, where a paid Zoom Workplace license shows the maximum participants per hosted meeting next to Zoom Meetings (checked 2026-12-08) | Zoom KB0060684 "Identifying your account type, role, and licenses" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0060684 |
| "Most Zoom plans can be billed monthly or annually"; "The change takes effect at the end of the current term."; monthly base plan → add-ons billed monthly, annual base plan → add-ons monthly or annually; direct sales quote → Account Executive (checked 2026-12-08) | Zoom KB0061653 "Changing your Zoom billing cycle to monthly or annual" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0061653 |
| Account types "Basic (free with a credit card), Pro, Business, Education, or Enterprise"; Users page tabs Users, Pending (invited, not yet activated), Advanced; Users tab columns include licenses; Advanced → User Summary: "Total number of users and the number of users assigned to each license and permission type" (checked 2026-12-08) | Zoom KB0061789 "Managing users" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0061789 |
| Business Plus, Enterprise and Enterprise Plus are Zoom Workplace bundle options, with education and government variants; a Zoom United plan is a bundle with Phone | §4 above (`zoom_one_type`, `plan_united_type`) |
| Cancellation method "depends on how you purchased your subscription": online from Zoom → billing portal; direct sales quote → try the portal, else Account Executive or Zoom Support, "All requested changes will take effect at the end of the subscription term indicated on the quote."; Google Play / App Store → Google or Apple; managed by another account or organization → account administrator; Basic: "You don't have a paid subscription."; requirements (owner, admin or custom role with billing privileges; able to sign in to the account that owns the subscription; bought directly from Zoom); profile picture → Plans and billing → Current Plans or Plan Management tab (plans with renewal dates) → Cancel Plan → confirm; email confirmation, pending cancellation until the end of the term; "If your account includes active add-ons, you must cancel the add-ons first before you can cancel your base plan."; add-ons of each subscription canceled separately; "Canceling your plan does not automatically generate a refund."; "Refer to Zoom's Terms of Service for refund details."; Cancel Plan unavailable or grayed out → Account Executive or Zoom Virtual Agent chat, type "cancel"; "cloud recordings are available for 30 days, then permanently deleted and unrecoverable"; "A payment method cannot be removed while any active subscription, unpaid invoice, or pending cancellation exists."; "To stop future charges, cancel all subscriptions first, then remove your card details after your current term ends."; reactivate "any time before the end of the term when the cancellation takes effect" (Reactivate / Reactivate Plan → Proceed & Reactivate, each subscription individually) (checked 2026-12-15) | Zoom KB0066687 "Canceling your Zoom subscription" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0066687 |
| Subscriptions "renew automatically at the end of each billing cycle unless canceled before the renewal date"; renewal charges and charges already processed non-refundable per Zoom's Terms of Service; monthly active to the end of the current billing period, annual to the end of the current subscription term; account "automatically changes to a Basic account after the subscription expires"; third-party billing provider (Apple App Store, Google Play, another reseller) → cancel with that provider, "Zoom Support cannot cancel or refund subscriptions managed by third-party billing platforms."; cancellation may be unavailable with unpaid invoices, third-party management, a subscription type that requires Zoom Support assistance, or no access to the account's email address; unpaid balance: Plans and billing → Payment History or Invoice History tab → select invoice → Continue, then cancel; direct-sale quoted account → Account Executive; lost email access "may prevent self-service cancellation"; lost email access → links the separate article KB0065866 on being unable to access the email address (checked 2026-12-15) | Zoom KB0083524 "Troubleshooting Zoom subscription cancellation or renewal charges" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0083524 |
| "You cannot cancel a Google Play-billed Zoom subscription from your Zoom account, Zoom web portal, or through Zoom Support."; Android: Play Store app, purchasing Google account, Account icon → Payments and Subscriptions → Subscriptions → Zoom → Cancel subscription; web: My subscriptions → Manage → Cancel subscription; available until the last day of the period paid for, then no renewal and a free Basic account; "Deleting the Zoom mobile app does not cancel your subscription." (checked 2026-12-15) | Zoom KB0066821 "Canceling a Zoom subscription purchased through Google Play" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0066821 |
| "Zoom cannot cancel or manage subscriptions billed by Apple."; from app version 6.5.0 new iPhone and iPad users in the US can purchase through the Zoom website, and a zoom.us subscription is canceled in the Zoom account; iOS: Settings → name → Subscriptions → Zoom → Cancel Subscription; macOS: App Store app → name → Account Settings → Subscriptions Manage → Zoom Edit → Cancel Subscription (checked 2026-12-15) | Zoom KB0059292 "Canceling a Zoom subscription on the Apple App Store" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0059292 |
| "If you have a paid account, you must cancel your subscription and wait until the current billing cycle has ended (once the cancellation takes effect) before you can terminate your account."; requirements: Basic (free) account, Owner role; Admin → Account Management → Account Profile → Terminate My Account → password → Delete; permanent (checked 2026-12-15) | Zoom KB0067341 "Deleting your Zoom account" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0067341 |
| Removing a card: Plans and Billing → Billing Management tab (ellipsis → Remove payment method → Remove) or Billing Information tab (Payment Method section → Delete → Yes); with an active subscription a card can be deleted only if another eligible payment method is available; no unpaid invoices (checked 2026-12-15) | Zoom KB0066174 "Updating or deleting your credit card" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0066174 |
| "Your meeting will automatically end based on the idle time, type of account, and number of participants."; "Almost all meetings scheduled and hosted by Basic (free) users, on Free and Paid accounts, are limited to 40 minutes." (1 host or 0 host with 1 or more participants; a host alone is not restricted while the meeting stays active); "A meeting started without the host present is still limited by the actual host's time limit"; paid licenses: 30 hours; "Users with Basic (free) licenses on Pro, Business, or Enterprise accounts are limited to the free license meeting durations."; a paid Zoom Room joining a Basic user's meeting lifts the limit for that session (not used in the posts: never-write list) (checked 2026-12-22) | Zoom KB0067966 "Understanding time limits for Zoom Meetings" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0067966 |
| "In order to start a cloud recording, you must be a Licensed user on a paid account."; downgraded to a free account → cloud recordings "set to be deleted after 30 days" unless the account resubscribes within that period (checked 2026-12-22) | Zoom KB0058550 "Troubleshooting missing cloud recordings" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0058550 |
| "If your account has been downgraded or your license removed, cloud recording is unavailable until the license is restored." (checked 2026-12-22) | Zoom KB0058972 "Troubleshooting cloud recording not starting or stopping" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0058972 |
| "If the account was downgraded to Basic, cloud recordings are deleted after 30 days." (account-level; nothing stated for one user moved to Basic inside a paid account) (checked 2026-12-22) | Zoom KB0083769 "Troubleshooting missing Zoom meeting recordings" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0083769 |
| Profile page → Account section → "To the right of License, verify Zoom Meetings says Pro and not Basic"; a paid license "must be manually assigned" or the profile still shows Basic "and meetings will end after 40 minutes"; assigning: Users → Edit → Zoom Workplace drop-down → available license → Save, "they can use it immediately to host their meeting"; app may show old status: "Sign out of the Zoom desktop app, mobile app, and Zoom web portal", then sign back in with the same email (checked 2026-12-22) | Zoom KB0070458 "Meetings ending after 40 minutes even with a Pro license issue" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0070458 |
| Requirements: account owner or admin privileges; "To assign licenses, you must have available licenses that are not currently assigned to other users"; individual assign: Edit at the end of the user row → Zoom Workplace drop-down → available license → Licenses and add-ons check boxes, size for Large Meeting, Webinar or Zoom Events → Save; bulk: check box left of each user → Change Licenses drop-down → confirm in the pop-up → Save; removing a Zoom Workplace license: "they will also be prevented from having those additional licenses or add-ons assigned, such as the Large Meeting add-on or a Zoom Webinars license" (re-read 2026-12-22) | Zoom KB0064911 "Assigning or removing Zoom licenses from users" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0064911 |
| Users tab: "Current users in the account", view or edit licenses, "Export users to a CSV file"; column settings: gear icon → select the user information to display (role, licenses and more) → Confirm; Users and admins can check their own licenses and permissions on the Profile page under Account (KB0060684) (re-read 2026-12-22) | Zoom KB0061789 "Managing users" https://support.zoom.com/hc/en/article?id=zm_kb&sysparm_article=KB0061789 |

**Decision 2026-09-28:** KB0066997 says deactivation removes licenses, so a deactivated user classified
`deactivated_licensed` is treated as an anomaly, not a headline category. The classifier is unchanged (it only
fires when Zoom returns `type = 2` for an `inactive` user); the dashboard and weekly digest list it after
pending and idle and hide it at 0; landing, free-audit and docs copy say leavers' cost shows up as unassigned
seats. The demo fixture keeps one such user so the path stays exercised.

**Real-account check:** deactivate a Licensed test user and see whether `GET /users?status=inactive` returns
`type = 2`. If it never does, remove the bucket in a later version.
