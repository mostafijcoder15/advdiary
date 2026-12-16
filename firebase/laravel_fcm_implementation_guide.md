# Laravel & `advdiary_admin` FCM Implementation Guide (Step-by-Step)

You have already downloaded the Firebase Service Account JSON for project **`ADV Diary` (`orbital-ethos-326015`)**. Follow the steps below on the **Laravel Backend** and **`advdiary_admin` Flutter App**.

---

## Step 1: Place the Service Account JSON on Laravel Server

1. Rename the downloaded file to `advdiary-firebase-credentials.json` and place it at:
   `storage/app/firebase/advdiary-firebase-credentials.json`
2. Add this line to `.gitignore` in Laravel so it is never committed:
   ```gitignore
   /storage/app/firebase/*.json
   ```
3. Add the path to `.env`:
   ```env
   FIREBASE_CREDENTIALS=/var/www/your-laravel-path/storage/app/firebase/advdiary-firebase-credentials.json
   ```
   *(On local Windows/Mac dev, use your full local path to `storage/app/firebase/advdiary-firebase-credentials.json`.)*

---

## Step 2: Install `kreait/laravel-firebase`

```bash
composer require kreait/laravel-firebase
php artisan vendor:publish --provider="Kreait\Laravel\Firebase\ServiceProvider" --tag=config
```

Verify `config/firebase.php` uses `env('FIREBASE_CREDENTIALS')`.

---

## Step 3: Create `user_fcm_tokens` Table Migration

```bash
php artisan make:migration create_user_fcm_tokens_table
```

```php
Schema::create('user_fcm_tokens', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->text('device_token');
    $table->string('device_type', 20)->default('android'); // android | ios
    $table->string('device_id')->nullable();
    $table->timestamps();

    $table->index('user_id');
});
```

Run migration:
```bash
php artisan migrate
```

---

## Step 4: Create `FcmNotificationService` in Laravel

Create `app/Services/FcmNotificationService.php`:

```php
<?php

namespace App\Services;

use App\Models\UserFcmToken;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Exception\Messaging\NotFound;
use Kreait\Firebase\Exception\Messaging\InvalidMessage;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\ApnsConfig;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FcmNotificationService
{
    public function __construct(protected Messaging $messaging) {}

    public function sendToTopic(
        string $topic,
        string $title,
        string $body,
        array $data = [],
        ?string $imageUrl = null
    ): void {
        $message = CloudMessage::new()->withTopic($topic)
            ->withNotification(Notification::create($title, $body, $imageUrl))
            ->withData($this->stringifyData($data))
            ->withAndroidConfig($this->androidConfig())
            ->withApnsConfig($this->apnsConfig());

        $this->messaging->send($message);
    }

    public function sendToUser(
        int $userId,
        string $title,
        string $body,
        array $data = [],
        ?string $imageUrl = null
    ): void {
        $tokens = UserFcmToken::where('user_id', $userId)
            ->pluck('device_token')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($tokens)) {
            return;
        }

        $stringData = $this->stringifyData($data);

        foreach ($tokens as $token) {
            try {
                $message = CloudMessage::new()->withToken($token)
                    ->withNotification(Notification::create($title, $body, $imageUrl))
                    ->withData($stringData)
                    ->withAndroidConfig($this->androidConfig())
                    ->withApnsConfig($this->apnsConfig());

                $this->messaging->send($message);
            } catch (NotFound|InvalidMessage $e) {
                // Remove stale/unregistered token automatically
                UserFcmToken::where('device_token', $token)->delete();
                Log::info('Removed stale FCM token', ['error' => $e->getMessage()]);
            } catch (\Throwable $e) {
                Log::error('FCM send error', ['error' => $e->getMessage()]);
            }
        }
    }

    protected function stringifyData(array $data): array
    {
        $result = [];
        foreach ($data as $key => $value) {
            $result[(string) $key] = (string) ($value ?? '');
        }
        return $result;
    }

    protected function androidConfig(): AndroidConfig
    {
        return AndroidConfig::fromArray([
            'priority' => 'high',
            'notification' => [
                'channel_id' => 'advdiary_high_importance',
                'sound' => 'default',
            ],
        ]);
    }

    protected function apnsConfig(): ApnsConfig
    {
        return ApnsConfig::fromArray([
            'payload' => [
                'aps' => [
                    'sound' => 'default',
                ],
            ],
        ]);
    }
}
```

---

## Step 5: Add User Token & Admin Send Endpoints (`routes/api.php`)

### 5.1 User App Endpoints (Auth: `auth:sanctum` / existing user middleware)
- `POST /api/save_fcm_token`:
  - Validates `device_token` (required string), `device_type` (`android|ios`).
  - Removes duplicate rows with the same `device_token` for other users, then saves/updates for `auth()->id()`.
- `POST /api/remove_fcm_token`:
  - Validates `device_token` (required string).
  - Deletes matching token row for `auth()->id()`.

### 5.2 Admin App Endpoint (Auth: Admin middleware)
- `POST /api/admin/send_notification`:
```php
public function sendNotification(Request $request, FcmNotificationService $fcm)
{
    $validated = $request->validate([
        'target_type' => 'required|in:all_users,user',
        'user_id'     => 'required_if:target_type,user|nullable|integer',
        'title'       => 'required|string|max:255',
        'body'        => 'required|string',
        'route'       => 'nullable|string',
        'id'          => 'nullable|string',
        'url'         => 'nullable|string',
        'image_url'   => 'nullable|url',
    ]);

    $route = strtoupper($validated['route'] ?? 'HOME');
    $data = [
        'type'  => $route === 'COMMENTS' ? 'support_message' : 'general',
        'route' => $route,
        'id'    => $validated['id'] ?? '',
        'url'   => $validated['url'] ?? '',
    ];

    if ($validated['target_type'] === 'all_users') {
        $fcm->sendToTopic('all_users', $validated['title'], $validated['body'], $data, $validated['image_url'] ?? null);
    } else {
        $fcm->sendToUser((int) $validated['user_id'], $validated['title'], $validated['body'], $data, $validated['image_url'] ?? null);
    }

    return response()->json([
        'status' => true,
        'msg'    => 'Notification sent successfully',
    ]);
}
```

---

## Step 6: Wire Support In-App Messaging Auto-Push

1. **When Admin replies (`advdiary_admin` / web admin):**
   After saving the reply in your support comment controller, call:
   ```php
   $fcm->sendToUser(
       $ticket->user_id,
       'Support Reply',
       \Illuminate\Support\Str::limit($commentText, 100),
       [
           'type'   => 'support_message',
           'route'  => 'COMMENTS',
           'id'     => (string) $ticket->id,
           'sender' => 'admin',
       ]
   );
   ```
2. **When User creates a ticket or replies (`/ajax/create_support_token` or `/ajax/add_support_token_comment`):**
   (Optional, if `advdiary_admin` subscribes to `admin_support` topic) call:
   ```php
   $fcm->sendToTopic(
       'admin_support',
       'New Support Message',
       \Illuminate\Support\Str::limit($messageText, 100),
       [
           'type'   => 'support_message',
           'route'  => 'COMMENTS',
           'id'     => (string) $ticket->id,
           'sender' => 'client',
       ]
   );
   ```

---

## Step 7: `advdiary_admin` Flutter App Checklist

1. **Send Notification Screen:** Build a simple form (`target_type`: All Users / Specific User, `title`, `body`, `route`, `id`, `url`) that calls `POST /api/admin/send_notification` with the admin Bearer token.
2. **Receive User Support Alerts (if desired):**
   - Register `advdiary_admin` Android/iOS apps inside the **same Firebase project (`orbital-ethos-326015`)**.
   - Add `firebase_core` + `firebase_messaging` + `flutter_local_notifications` to `advdiary_admin`.
   - On admin login, call `FirebaseMessaging.instance.subscribeToTopic('admin_support')`.

---

## Step 8: End-to-End Verification Checklist

1. Log in on `advdiary` app ➔ verify `POST /save_fcm_token` stores a row in `user_fcm_tokens`.
2. Call `POST /api/admin/send_notification` with `target_type: "all_users"`, `route: "TODAY_CASE_LIST"` ➔ verify notification arrives and tapping opens `Today's Case List`.
3. Open a Support ticket in `advdiary` (`Routes.COMMENTS`) and send an admin reply ➔ verify the new message appears live in `advdiary` without manual refresh.
4. Close `advdiary` completely (terminated), send a notification with `route: "CASE_DETAILS"` and valid `id` ➔ tap notification and verify Splash ➔ Home ➔ Case Details opens cleanly.
