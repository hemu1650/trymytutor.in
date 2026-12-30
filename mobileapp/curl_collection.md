# TryMyTutor Mobile App - cURL & Postman Environment Guide

## 🌐 Environments Setup

| Environment | Base URL | API v1 Prefix |
|---|---|---|
| **Local (WAMP)** | `http://localhost/trymytutor.in/mobileapp` | `http://localhost/trymytutor.in/mobileapp/api/v1` |
| **Live (Production)** | `https://trymytutor.in/mobileapp` | `https://trymytutor.in/mobileapp/api/v1` |

---

## 📦 1-Click Postman Setup

Postman me test karne ke liye:
1. Import Collection: **[TryMyTutor_Mobile_API.postman_collection.json](file:///C:/wamp64/www/trymytutor.in/mobileapp/TryMyTutor_Mobile_API.postman_collection.json)**
2. Import Environments:
   - **[TryMyTutor_Local.postman_environment.json](file:///C:/wamp64/www/trymytutor.in/mobileapp/TryMyTutor_Local.postman_environment.json)** (for Local testing)
   - **[TryMyTutor_Live.postman_environment.json](file:///C:/wamp64/www/trymytutor.in/mobileapp/TryMyTutor_Live.postman_environment.json)** (for Live testing)

Postman ke top-right corner se bas **Local** ya **Live** select karein aur kisi bhi API ko direct **Send** karein!

---

## ⚡ Direct cURLs (Local vs Live)

### 1. View All APIs Index
**Local**:
```bash
curl --location --request GET 'http://localhost/trymytutor.in/mobileapp/api/v1/'
```
**Live**:
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/'
```

---

### 2. Send OTP
**Local**:
```bash
curl --location --request POST 'http://localhost/trymytutor.in/mobileapp/api/v1/auth/send-otp' \
--header 'Content-Type: application/json' \
--data-raw '{
    "phone": "+91 98123 45231"
}'
```
**Live**:
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/auth/send-otp' \
--header 'Content-Type: application/json' \
--data-raw '{
    "phone": "+91 98123 45231"
}'
```

---

### 3. Login / Signup (Parent)
**Local**:
```bash
curl --location --request POST 'http://localhost/trymytutor.in/mobileapp/api/v1/auth/login' \
--header 'Content-Type: application/json' \
--data-raw '{
    "phone": "+91 98123 45231",
    "otp": "123456",
    "role": "parent",
    "name": "Nandani Kumari"
}'
```
**Live**:
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/auth/login' \
--header 'Content-Type: application/json' \
--data-raw '{
    "phone": "+91 98123 45231",
    "otp": "123456",
    "role": "parent",
    "name": "Nandani Kumari"
}'
```

---

### 4. Search Tutors
**Local**:
```bash
curl --location --request GET 'http://localhost/trymytutor.in/mobileapp/api/v1/parent/search-tutors?subject=Maths&max_rate=500&gender=M'
```
**Live**:
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/parent/search-tutors?subject=Maths&max_rate=500&gender=M'
```

---

### 5. Book Free Demo
**Local**:
```bash
curl --location --request POST 'http://localhost/trymytutor.in/mobileapp/api/v1/parent/book-demo' \
--header 'Content-Type: application/json' \
--data-raw '{
    "parent_id": 1,
    "tutor_id": 101,
    "date": "2026-08-10",
    "slot": "5:00 pm",
    "remarks": "Weak in trigonometry"
}'
```
**Live**:
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/parent/book-demo' \
--header 'Content-Type: application/json' \
--data-raw '{
    "parent_id": 1,
    "tutor_id": 101,
    "date": "2026-08-10",
    "slot": "5:00 pm",
    "remarks": "Weak in trigonometry"
}'
```

---

### 6. Post Requirement (Live Auction)
**Local**:
```bash
curl --location --request POST 'http://localhost/trymytutor.in/mobileapp/api/v1/parent/post-requirement' \
--header 'Content-Type: application/json' \
--data-raw '{
    "parent_id": 1,
    "subject_class": "Maths · Class 10 · CBSE",
    "timing": "Mon / Wed / Fri · 5–6 pm · 1 hr",
    "budget": "₹350–500",
    "remarks": "Board exam in March"
}'
```
**Live**:
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/parent/post-requirement' \
--header 'Content-Type: application/json' \
--data-raw '{
    "parent_id": 1,
    "subject_class": "Maths · Class 10 · CBSE",
    "timing": "Mon / Wed / Fri · 5–6 pm · 1 hr",
    "budget": "₹350–500",
    "remarks": "Board exam in March"
}'
```

---

### 7. Get Matching Leads (Tutor)
**Local**:
```bash
curl --location --request GET 'http://localhost/trymytutor.in/mobileapp/api/v1/tutor/matching-leads?tutor_id=101'
```
**Live**:
```bash
curl --location --request GET 'https://trymytutor.in/mobileapp/api/v1/tutor/matching-leads?tutor_id=101'
```

---

### 8. Send Chat Message
**Local**:
```bash
curl --location --request POST 'http://localhost/trymytutor.in/mobileapp/api/v1/chat/send' \
--header 'Content-Type: application/json' \
--data-raw '{
    "sender_type": "parent",
    "sender_id": 1,
    "receiver_type": "tutor",
    "receiver_id": 101,
    "message": "Demo tomorrow 5 pm works?"
}'
```
**Live**:
```bash
curl --location --request POST 'https://trymytutor.in/mobileapp/api/v1/chat/send' \
--header 'Content-Type: application/json' \
--data-raw '{
    "sender_type": "parent",
    "sender_id": 1,
    "receiver_type": "tutor",
    "receiver_id": 101,
    "message": "Demo tomorrow 5 pm works?"
}'
```
