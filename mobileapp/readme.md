# TryMyTutor mobile API handoff

The API is PHP/PDO and reads/writes the existing website tables (`users`, `tutors`, `leads`, and `lead_assignments`). App changes to profiles, requirements, demos, bids, ratings, and approvals therefore appear in the existing website/admin data. There is no separate mobile copy of business records.

## Deployment setup

Set these environment variables in Apache/PHP before deploying:

* `MOBILE_DB_HOST`, `MOBILE_DB_NAME`, `MOBILE_DB_USER`, `MOBILE_DB_PASS`; set `MOBILE_TRUSTED_PROXIES` to comma-separated proxy IPs only when TLS terminates at a trusted reverse proxy.
* Connect the `sendOtp()` method in `controllers/AuthController.php` to the selected SMS provider before enabling real sign-in. OTPs expire in five minutes, are stored hashed, have attempt and request limits, and cannot be returned by production API responses.
* Serve the API only over HTTPS. Tokens are random opaque bearer values; only SHA-256 token hashes are stored, tokens expire in 30 days, and logout revokes a token.

The API creates `mobile_api_tokens` and `mobile_api_otps` tables on the first API request. The DB user needs permission to create these tables. For a managed deployment, create these tables through a reviewed migration and remove CREATE permission from the runtime account afterward.

## Sign-in and requests

1. `POST /mobileapp/api/v1/auth/send-otp` with JSON `{ "phone": "+91...", "role": "parent" }` (use `tutor` for tutor sign-in; for admins send role `parent` OTP to the registered admin phone).
2. Enter the actual SMS OTP into `POST /mobileapp/api/v1/auth/login` for parents/tutors, or `/auth/admin-login` for admin, with phone and OTP.
3. Store the returned `token` in OS secure storage (Keychain/Keystore), not plain preferences. Send `Authorization: Bearer <token>` on protected requests.
4. `POST /mobileapp/api/v1/auth/logout` revokes the current token.

IDs in request bodies/queries do not establish identity. Parent and tutor IDs come from the token, and admin endpoints require an admin account from the existing `users.is_admin` field. Tutor browse and discovery endpoints also require a valid token. Only OTP request and OTP verification are unauthenticated bootstrap routes. Legacy `?action=` routes are disabled.

## Main route groups

* Auth: `/auth/send-otp`, `/auth/login`, `/auth/admin-login`, `/auth/logout`
* Discovery: `/discovery/categories`, `/discovery/skills`, `/discovery/locations`
* Parent (authenticated) tutor browse: `/public/search-tutors`, `/public/tutor-profile`; Parent: `/parent/book-demo`, `/parent/post-requirement`, `/parent/auction-bids`, `/parent/my-tutors`, booking actions, profile
* Tutor: checklist, subjects, availability, matching leads, lead details, bids, agenda, profile
* Chat: conversations, history, send
* Admin: ops overview, action resolution, approvals queue, tutor approval

All routes are under `/api/v1/`. See `LIVE_APIS.md` for example requests. Add `Authorization: Bearer <token>` to each protected curl request (parent, tutor, chat, admin, and logout).

## Security and production limitations

`setup_db.php` is disabled and direct web access to every file in `mobileapp/` except `api.php` is denied by `.htaccess`. It previously dropped tables and seeded mock records in website tables; do not restore that behavior on a live database. The testbench is development-only. Production OTP delivery is not enabled until a real SMS adapter is wired in. Admin mobile login uses OTP sent to the registered admin phone.

## Checks

PHP syntax checks pass for all API PHP files. A live integration test still requires the configured local/live database and SMS provider; do not test against production data with mock records.
