# âš¡ TryMyTutor Mobile App - Quick Live cURLs (1-Click Postman Import)

---

### 1.1 Send OTP
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/auth/send-otp' \
--header 'Content-Type: application/json' \
--data-raw '{
    "phone": "+91 74632 91854",
    "role": "parent"
}'
```

---

### 1.2 Login / Signup (Parent)
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/auth/login' \
--header 'Content-Type: application/json' \
--data-raw '{
    "name": "Priya Sharma",
    "phone": "+91 74632 91854",
    "otp": "<OTP_RECEIVED_BY_SMS>",
    "role": "parent"
}'
```

---

### 1.3 Login / Onboarding (Tutor)
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/auth/login' \
--header 'Content-Type: application/json' \
--data-raw '{
    "name": "Rahul Verma",
    "phone": "+91 98765 43210",
    "otp": "<OTP_RECEIVED_BY_SMS>",
    "role": "tutor"
}'
```

Use the `token` returned by login as `Authorization: Bearer <token>` on **every API request below**, including tutor search/profile and discovery. Search/profile require a parent token; discovery accepts any valid signed-in app role. The account ID fields shown in older examples are informational only; the API resolves the account from the token.

Tutor browsing requires a parent bearer token: use `/api/v1/public/search-tutors` and `/api/v1/public/tutor-profile?tutor_id=...`. Admin sign-in uses `/api/v1/auth/admin-login` after requesting a parent-role OTP for the registered admin phone.

Only the OTP request and OTP verification routes are available without an existing token so a user can sign in. Logout, tutor catalog/profile, discovery, parent, tutor, chat, admin, and the API index require a valid bearer token.

---

### 2.1 Get Categories
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/discovery/categories'
```

---

### 2.2 Get Skills / Sub-Subjects
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/discovery/skills?category_id=6'
```

---

### 2.3 Search Locations
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/discovery/locations?query=Lajpat'
```

---

### 3.1 Search & Filter Tutors (Parent)
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/public/search-tutors?subject=Maths&max_rate=500&gender=M'
```

---

### 3.2 Get Tutor Profile Details
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/public/tutor-profile?tutor_id=101'
```

---

### 3.3 Book Free Demo (Parent)
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/parent/book-demo' \
--header 'Content-Type: application/json' \
--data-raw '{
    "parent_id": 16,
    "tutor_id": 101,
    "date": "2026-11-30",
    "slot": "5:00 pm",
    "remarks": "Weak in Mathematics"
}'
```

---

### 3.4 Post Requirement / Live Auction (Parent)
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/parent/post-requirement' \
--header 'Content-Type: application/json' \
--data-raw '{
    "parent_id": 16,
    "subject_class": "Maths Â· Class 10 Â· CBSE",
    "timing": "Mon / Wed / Fri Â· 5â€“6 pm Â· 1 hr",
    "budget": "â‚¹350â€“500",
    "remarks": "Board exam in March"
}'
```

---

### 3.5 Get Live Bids for Requirement (Parent)
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/parent/auction-bids?requirement_id=1'
```

---

### 3.6 Get My Tutors / Active Bookings (Parent)
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/parent/my-tutors?parent_id=16'
```

---

### 3.7 Reschedule Booking (Parent)
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/parent/reschedule-booking' \
--header 'Content-Type: application/json' \
--data-raw '{
    "booking_id": 1,
    "new_date": "2026-12-02",
    "new_slot": "6:00 pm"
}'
```

---

### 3.8 Rate Completed Class (Parent)
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/parent/rate-booking' \
--header 'Content-Type: application/json' \
--data-raw '{
    "booking_id": 1,
    "rating": 5,
    "tags": ["Punctual", "Concept Clarity", "Friendly"],
    "feedback": "Excellent tutor, explained concepts very well."
}'
```

---

### 3.9 Get Parent Profile
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/parent/profile?parent_id=16'
```

---

### 3.10 Update Parent Profile
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/parent/update-profile' \
--header 'Content-Type: application/json' \
--data-raw '{
    "parent_id": 16,
    "name": "Priya Sharma",
    "email": "priya.sharma@example.com",
    "location": "South Extension, Delhi",
    "class_pref": "Class 10",
    "board_pref": "CBSE",
    "budget_pref": "â‚¹400â€“600"
}'
```

---

### 4.1 Get Onboarding Checklist (Tutor)
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/tutor/checklist?tutor_id=101'
```

---

### 4.2 Update Subjects & Classes (Tutor)
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/tutor/update-subjects' \
--header 'Content-Type: application/json' \
--data-raw '{
    "tutor_id": 101,
    "subjects": ["Maths", "Physics", "Chemistry"],
    "classes": ["Class 9", "Class 10", "Class 11"]
}'
```

---

### 4.3 Update Availability & Rate (Tutor)
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/tutor/update-availability' \
--header 'Content-Type: application/json' \
--data-raw '{
    "tutor_id": 101,
    "slots": ["4:00 pm", "5:00 pm", "6:00 pm", "7:00 pm"],
    "hourly_rate": 500,
    "travel_radius_km": 8
}'
```

---

### 4.4 Get Matching Leads (Tutor)
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/tutor/matching-leads?tutor_id=101'
```

---

### 4.5 Submit Bid / Quote on Lead (Tutor)
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/tutor/submit-bid' \
--header 'Content-Type: application/json' \
--data-raw '{
    "tutor_id": 101,
    "lead_id": 1,
    "bid_amount": 450,
    "pitch": "I have 5+ years experience in CBSE Class 10 Maths with 100% pass record."
}'
```

---

### 4.6 Get Today Agenda / Schedule (Tutor)
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/tutor/agenda?tutor_id=101'
```

---

### 4.7 Get Tutor Profile & Stats
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/tutor/profile?tutor_id=101'
```

---

### 5.1 Get Conversations List (Chat)
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/chat/conversations?user_type=parent&user_id=16'
```

---

### 5.2 Get Chat History
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/chat/history?parent_id=16&tutor_id=101'
```

---

### 5.3 Send Message (Chat)
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/chat/send' \
--header 'Content-Type: application/json' \
--data-raw '{
    "sender_type": "parent",
    "sender_id": 16,
    "receiver_type": "tutor",
    "receiver_id": 101,
    "message": "Hi, is tomorrow 5:00 PM confirmed for demo?"
}'
```

---

### 6.1 Get Ops Overview & Blockers (Admin)
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/admin/ops-overview'
```

---

### 6.2 Get Pending Approvals Queue (Admin)
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/admin/pending-approvals'
```

---

### 6.3 Approve Tutor (Admin)
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/admin/approve-tutor' \
--header 'Content-Type: application/json' \
--data-raw '{
    "tutor_id": 101,
    "interview_status": "Pass",
    "id_verified": 1
}'
```

