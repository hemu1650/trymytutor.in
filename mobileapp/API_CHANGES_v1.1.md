# Mobile API v1.1 — changes for the app

## Auth (breaking)
- `auth/login`, `auth/admin-login` return `access_token`, `refresh_token`, `expires_in`, `refresh_expires_in`. The access token is also returned as `token` for older builds.
- `access_token` is a JWT (HS256) that expires in 15 minutes. Its claims are `sub`, `role`, `jti`, `iat`, `exp`. Send it as `Authorization: Bearer <jwt>`.
- The app may read `role` and `exp` from the JWT, but must not rely on them for security. The server re-checks every request, and a logged-out token is rejected immediately.
- `refresh_token` is an opaque 64-hex string that expires in 30 days.
- Store both tokens only in Android Keystore-backed storage or the iOS Keychain. Never write them to logs.
- `POST auth/refresh {refresh_token}` → new pair. Refresh tokens rotate: use each once. Reusing an old one logs out that session family.
- `POST auth/logout` (Bearer) revokes the session; `{ "all_devices": true }` revokes every session of the user.
- `GET auth/me` → profile of the signed-in user.
- Admin OTP: `auth/send-otp` with `role: "admin"` (was `parent`).
- Phone must be a 10-digit Indian mobile (`+91`/`0` prefixes accepted).
- Parent tokens issued before v1.1 are revoked; parents sign in again.
- On 401 with `code: "token_expired"` call `auth/refresh`, then retry once.

## Guest browsing (no token needed)
`discovery/categories`, `discovery/skills?query=&category_id=`, `discovery/locations`, `public/search-tutors?subject=&category_id=&max_rate=&gender=&page=`, `public/tutor-profile?tutor_id=`.

## New endpoints
| Route | Body / query |
|---|---|
| `GET parent/requirements` | — |
| `POST parent/close-requirement` | `requirement_id` |
| `POST parent/book-demo` | adds optional `requirement_id` (book a bidder) |
| `POST parent/rate-booking` | `attendance: present\|absent`, `rating` (needed for present), `tags[]` |
| `GET parent/auction-bids` | adds `sort: best\|price\|rating` |
| `POST tutor/accept-agreement` | `accepted: true` |
| `POST tutor/skip-lead` | `lead_id`, optional `undo: true` |
| `POST tutor/respond-booking` | `booking_id`, `response: accept\|decline` |
| `POST tutor/complete-booking` | `booking_id` (demo date must be today or past) |
| `POST tutor/update-subjects` | `subjects[]` (catalogue names) or `skill_ids[]`, `classes[]`, `boards[]` |
| `POST tutor/update-availability` | `slots[]`, `radius_km` (1-50), optional `hourly_rate` |
| `GET chat/history` | parents pass `tutor_id`, tutors pass `parent_id`; optional `after_id` |
| `POST chat/send` | `receiver_id`, `message` |

## Rules
- Booking states: `requested → accepted|declined → completed`, or `cancelled`.
- A parent can hold 5 active demo requests and keep 3 open requirements.
- A tutor can bid once per lead. Tutors only see leads, lead details and bids after admin approval.
- A tutor sees the student's phone and address only after accepting the booking.
- Chat opens once a demo booking exists. Bids alone do not open chat.
- Timestamps are ISO-8601.
- Errors use HTTP status codes: 401, 403, 404, 409, 422, 429.
