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
    ): bool {
        try {
            $message = CloudMessage::new()->withTopic($topic)
                ->withNotification(Notification::create($title, $body, $imageUrl))
                ->withData($this->stringifyData($data))
                ->withAndroidConfig($this->androidConfig())
                ->withApnsConfig($this->apnsConfig());

            $this->messaging->send($message);

            return true;
        } catch (\Throwable $e) {
            Log::error('FCM topic send error', [
                'topic' => $topic,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public function sendToUser(
        int $userId,
        string $title,
        string $body,
        array $data = [],
        ?string $imageUrl = null
    ): bool {
        $tokens = UserFcmToken::where('user_id', $userId)
            ->pluck('device_token')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($tokens)) {
            Log::info('No FCM tokens found for user', ['user_id' => $userId]);

            return false;
        }

        $stringData = $this->stringifyData($data);
        $sent = false;

        foreach ($tokens as $token) {
            try {
                $message = CloudMessage::new()->withToken($token)
                    ->withNotification(Notification::create($title, $body, $imageUrl))
                    ->withData($stringData)
                    ->withAndroidConfig($this->androidConfig())
                    ->withApnsConfig($this->apnsConfig());

                $this->messaging->send($message);

                $sent = true;
            } catch (NotFound|InvalidMessage $e) {
                // Remove stale/unregistered token automatically
                UserFcmToken::where('device_token', $token)->delete();
                Log::info('Removed stale FCM token', ['error' => $e->getMessage()]);
            } catch (\Throwable $e) {
                Log::error('FCM send error', ['error' => $e->getMessage()]);
            }
        }

        return $sent;
    }

    /** Build the exact data payload the Flutter app expects. */
    protected function buildData(string $route, string $id, string $url): array
    {
        $route = strtoupper($route ?: 'HOME');

        return [
            'type'  => $route === 'COMMENTS' ? 'support_message' : 'general',
            'route' => $route,
            'id'    => (string) $id,
            'url'   => (string) $url,
        ];
    }

    /**
     * Send from the web admin panel using the exact same payload contract as
     * the mobile API, so the existing Flutter notification handler keeps working.
     */
    public function sendToTargets(
        string $targetType,
        ?int $userId,
        string $title,
        string $body,
        string $route = 'HOME',
        string $id = '',
        string $url = '',
        ?string $imageUrl = null
    ): bool {
        $data = $this->buildData($route, $id, $url);

        return $targetType === 'all_users'
            ? $this->sendToTopic('all_users', $title, $body, $data, $imageUrl)
            : $this->sendToUser((int) $userId, $title, $body, $data, $imageUrl);
    }

    /** Send to several users at once; returns the number of users reached. */
    public function sendToUsers(
        array $userIds,
        string $title,
        string $body,
        string $route = 'HOME',
        string $id = '',
        string $url = '',
        ?string $imageUrl = null
    ): int {
        $data = $this->buildData($route, $id, $url);
        $sent = 0;

        foreach (array_unique(array_filter($userIds)) as $userId) {
            if ($this->sendToUser((int) $userId, $title, $body, $data, $imageUrl)) {
                $sent++;
            }
        }

        return $sent;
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
