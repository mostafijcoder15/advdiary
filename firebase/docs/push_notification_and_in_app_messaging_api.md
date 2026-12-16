# Backend API & FCM Specification: Push Notification, Deep Link & Support In-App Messaging

**Base URL:** `https://advdiary.lawsuitbd.com/api`  
**Authentication Header (All `/ajax/*` endpoints):**
```http
Authorization: Bearer <access_token>
Accept: application/json
Content-Type: application/json
```

---

## 1. FCM Device Token API Endpoints (New)

A user can log in from multiple devices (Android / iOS), so it is recommended to store tokens in a dedicated table such as `user_fcm_tokens` (`id`, `user_id`, `device_token`, `device_type`, `device_id`, `created_at`, `updated_at`).

### 1.1 Save / Update FCM Device Token
Called by the app right after login and whenever Firebase refreshes the registration token (`onTokenRefresh`).

- **Method & Endpoint:** `POST /save_fcm_token`
- **Request Body:**
```json
{
  "device_token": "eXampleFCMTokenString...",
  "device_type": "android",
  "device_id": "optional-unique-device-id"
}
```
  - `device_token` (`string`, **required**): FCM registration token from Firebase.
  - `device_type` (`string`, **required**): `"android"` or `"ios"`.
  - `device_id` (`string`, *optional*): Unique device identifier.
- **Expected Logic:**
  - `updateOrCreate` by `device_token` (or `(user_id, device_id)` if `device_id` is provided) and bind it to `auth()->id()`.
- **Success Response (`200 OK`):**
```json
{
  "status": true,
  "msg": "FCM token saved successfully"
}
```

### 1.2 Remove FCM Device Token (On Logout)
Called when the user logs out so personal notifications stop arriving on that device. (Alternatively, `POST /auth/logout` can also accept an optional `device_token` and delete it there.)

- **Method & Endpoint:** `POST /remove_fcm_token`
- **Request Body:**
```json
{
  "device_token": "eXampleFCMTokenString..."
}
```
- **Success Response (`200 OK`):**
```json
{
  "status": true,
  "msg": "FCM token removed successfully"
}
```

---

## 2. Standard FCM Push Notification Payload (HTTP v1 API)

Send push notifications from Laravel using **Firebase Cloud Messaging (FCM HTTP v1 API)**.
> **Important:** In FCM HTTP v1, all values inside the `data` object **must be Strings** (e.g., `"123"`, not `123`).

### 2.1 Topic-Based Notification (Broadcast to All Users)
The app subscribes users to:
- `all_users` — General notices, updates, and announcements for all users.

**Payload Example (Topic):**
```json
{
  "message": {
    "topic": "all_users",
    "notification": {
      "title": "নতুন নোটিশ",
      "body": "সিস্টেম মেইনটেন্যান্স সংক্রান্ত জরুরি বিজ্ঞপ্তি"
    },
    "data": {
      "type": "general",
      "route": "HOME",
      "id": "",
      "url": ""
    },
    "android": {
      "priority": "high",
      "notification": {
        "channel_id": "advdiary_high_importance"
      }
    },
    "apns": {
      "payload": {
        "aps": {
          "sound": "default"
        }
      }
    }
  }
}
```

### 2.2 Per-User Notification (`device_token`)
**Payload Example (Single Device Token):**
```json
{
  "message": {
    "token": "<user_device_token>",
    "notification": {
      "title": "আজকের মামলার তালিকা",
      "body": "আপনার আজ ৩টি মামলার শুনানি রয়েছে।"
    },
    "data": {
      "type": "case_reminder",
      "route": "TODAY_CASE_LIST",
      "id": "",
      "url": ""
    },
    "android": {
      "priority": "high",
      "notification": {
        "channel_id": "advdiary_high_importance"
      }
    },
    "apns": {
      "payload": {
        "aps": {
          "sound": "default"
        }
      }
    }
  }
}
```

---

## 3. Deep Link `route` & `id` Mapping Table

When a user taps a notification, the app reads `data.route` and `data.id` to navigate to the corresponding screen:

| `data.route` | `data.id` Required? | Target App Screen | Use Case |
| :--- | :---: | :--- | :--- |
| `"HOME"` | No (`""`) | Home / Dashboard (`Routes.HOME`) | General notice / default |
| `"TODAY_CASE_LIST"` | No (`""`) | Today's Case List (`Routes.TODAY_CASE_LIST`) | Daily hearing reminder |
| `"PENDING_NEXT_DATE"` | No (`""`) | Pending Next Date (`Routes.PENDING_NEXT_DATE`) | Cases pending next date update |
| `"CASE_DETAILS"` | **Yes** (`case_id`) | Specific Case Details (`Routes.CASE_DETAILS`) | Specific case reminder / update |
| `"SUPPORT_TOKEN"` | No (`""`) | Support Token List (`Routes.SUPPORT_TOKEN`) | General support update |
| `"COMMENTS"` | **Yes** (`token_id`) | Specific Support Chat Thread (`Routes.COMMENTS`) | **In-App Support Messaging** (admin reply) |
| `"PACKAGES"` | No (`""`) | Packages / Subscription (`Routes.PACKAGES`) | Subscription expiry / offer |
| `"ARCHIVE"` | No (`""`) | Archive List (`Routes.ARCHIVE`) | Archive-related notification |
| `"WEB_URL"` | No (`data.url` required) | External Browser / WebView | Opening an external URL |

---

## 4. Support In-App Messaging (`advdiary` <-> `advdiary_admin`)

Support messages remain stored in the existing Laravel database and APIs (`/ajax/support_token`, `/ajax/create_support_token`, `/ajax/support_token_comment_details`, `/ajax/add_support_token_comment`), with **FCM providing real-time synchronization**:

### 4.1 Admin -> User (`advdiary_admin` or Web Admin replies to a ticket)
When an admin adds a reply/comment to a support token, the backend should save the comment and immediately send an FCM push to the ticket owner's `device_token`(s):

```json
{
  "message": {
    "token": "<user_device_token>",
    "notification": {
      "title": "Support Reply",
      "body": "<preview of admin reply>"
    },
    "data": {
      "type": "support_message",
      "route": "COMMENTS",
      "id": "<support_token_id>",
      "sender": "admin"
    },
    "android": {
      "priority": "high",
      "notification": {
        "channel_id": "advdiary_high_importance"
      }
    },
    "apns": {
      "payload": {
        "aps": {
          "sound": "default"
        }
      }
    }
  }
}
```
- **If `advdiary` is in Foreground:** The app automatically refreshes `getSupportTokenDetails` (and `getTokens`) so the new message appears live in the chat screen.
- **If `advdiary` is in Background/Terminated:** Tapping the notification deep-links directly into that ticket's `Routes.COMMENTS` chat screen.

### 4.2 User -> Admin (`advdiary` creates a ticket or sends a message)
When a user creates a token (`/ajax/create_support_token`) or sends a reply (`/ajax/add_support_token_comment`), the backend can similarly send an FCM push to `advdiary_admin` device tokens (or an admin topic such as `admin_support`) with `type: "support_message"` and `id: "<support_token_id>"` so `advdiary_admin` updates in real time as well.
