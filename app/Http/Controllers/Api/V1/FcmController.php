<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Helpers\ApiTokenManager;
use App\Models\UserFcmToken;
use App\Services\FcmNotificationService;
use Illuminate\Http\Request;

class FcmController extends Controller
{
    /** Resolve the authenticated API user (custom_token middleware). */
    protected function authUser()
    {
        return ApiTokenManager::init()->user();
    }

    /**
     * POST /api/save_fcm_token
     * Save or refresh an FCM device token for the authenticated user.
     */
    public function save_fcm_token(Request $request)
    {
        $user = $this->authUser();
        if (!$user) {
            return response()->json(['status' => false, 'msg' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'device_token' => 'required|string',
            'device_type'  => 'required|in:android,ios',
            'device_id'    => 'nullable|string',
        ]);

        $userId       = (int) $user->id;
        $deviceToken  = $validated['device_token'];
        $deviceType   = $validated['device_type'];
        $deviceId     = $validated['device_id'] ?? null;

        // Remove duplicate rows with the same device_token for other users
        UserFcmToken::where('device_token', $deviceToken)
            ->where('user_id', '!=', $userId)
            ->delete();

        if ($deviceId) {
            UserFcmToken::updateOrCreate(
                ['user_id' => $userId, 'device_id' => $deviceId],
                ['device_token' => $deviceToken, 'device_type' => $deviceType]
            );
        } else {
            UserFcmToken::updateOrCreate(
                ['device_token' => $deviceToken],
                ['user_id' => $userId, 'device_type' => $deviceType, 'device_id' => null]
            );
        }

        return response()->json([
            'status' => true,
            'msg'    => 'FCM token saved successfully',
        ]);
    }

    /**
     * POST /api/remove_fcm_token
     * Remove the device token (call on logout).
     */
    public function remove_fcm_token(Request $request)
    {
        $user = $this->authUser();
        if (!$user) {
            return response()->json(['status' => false, 'msg' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'device_token' => 'required|string',
        ]);

        UserFcmToken::where('device_token', $validated['device_token'])
            ->where('user_id', $user->id)
            ->delete();

        return response()->json([
            'status' => true,
            'msg'    => 'FCM token removed successfully',
        ]);
    }

    /**
     * POST /api/admin/send_notification
     * Admin-only broadcast / targeted push (advdiary_admin app).
     */
    public function sendNotification(Request $request, FcmNotificationService $fcm)
    {
        $user = $this->authUser();
        if (!$user) {
            return response()->json(['status' => false, 'msg' => 'Unauthorized'], 401);
        }

        // Admin middleware equivalent — this project uses user_type == 2 for admin/superadmin
        if ((int) ($user->user_type ?? 0) !== 2) {
            return response()->json(['status' => false, 'msg' => 'Admin access required'], 403);
        }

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

        $sent = $validated['target_type'] === 'all_users'
            ? $fcm->sendToTopic('all_users', $validated['title'], $validated['body'], $data, $validated['image_url'] ?? null)
            : $fcm->sendToUser((int) $validated['user_id'], $validated['title'], $validated['body'], $data, $validated['image_url'] ?? null);

        if (!$sent) {
            return response()->json([
                'status' => false,
                'msg'    => 'Notification could not be sent (no devices or delivery failed)',
            ], 500);
        }

        return response()->json([
            'status' => true,
            'msg'    => 'Notification sent successfully',
        ]);
    }
}
