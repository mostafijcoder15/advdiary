<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\FcmNotificationService;
use Illuminate\Http\Request;

class PushNotificationController extends Controller
{
    /** Deep-link routes understood by the advdiary Flutter app. */
    protected array $routes = [
        'HOME'              => 'Home',
        'TODAY_CASE_LIST'   => "Today's Case List",
        'PENDING_NEXT_DATE' => 'Pending Next Date',
        'CASE_DETAILS'      => 'Case Details (id required)',
        'SUPPORT_TOKEN'     => 'Support Token List',
        'COMMENTS'          => 'Support Chat Thread (id required)',
        'PACKAGES'          => 'Packages / Subscription',
        'ARCHIVE'           => 'Archive List',
        'WEB_URL'           => 'External URL (url required)',
    ];

    protected function guardAdmin(): void
    {
        $user = auth()->user();

        // The web dashboard can also be reached by clients (user_type == 1),
        // so the send action must be restricted to admins explicitly.
        if (!$user || (int) $user->user_type !== 2) {
            abort(403, 'Admin access required');
        }
    }

    public function index()
    {
        $this->guardAdmin();

        $clients = User::where('status', 1)
            ->where('user_type', 1)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.push_notification.index', [
            'clients' => $clients,
            'routes'  => $this->routes,
        ]);
    }

    public function send(Request $request, FcmNotificationService $fcm)
    {
        $this->guardAdmin();

        $validated = $request->validate([
            'target_type' => 'required|in:all_users,selected_users',
            'user_ids'    => 'required_if:target_type,selected_users|array|min:1',
            'user_ids.*'  => 'integer|exists:users,id',
            'title'       => 'required|string|max:255',
            'body'        => 'required|string',
            'route'       => 'nullable|string',
            'id'          => 'nullable|string',
            'url'         => 'nullable|string',
            'image_url'   => 'nullable|url',
        ]);

        $route = strtoupper(trim((string) ($validated['route'] ?? '')));
        $route = $route !== '' ? $route : 'HOME';

        if (!array_key_exists($route, $this->routes)) {
            return back()->withInput()
                ->with(['message' => 'Invalid route selected', 'alert-type' => 'error']);
        }

        if (in_array($route, ['CASE_DETAILS', 'COMMENTS'], true) && empty($validated['id'])) {
            return back()->withInput()
                ->with(['message' => 'ID is required for ' . $route, 'alert-type' => 'error']);
        }

        if ($route === 'WEB_URL' && empty($validated['url'])) {
            return back()->withInput()
                ->with(['message' => 'URL is required for WEB_URL', 'alert-type' => 'error']);
        }

        $title = $validated['title'];
        $body = $validated['body'];
        $id = (string) ($validated['id'] ?? '');
        $url = (string) ($validated['url'] ?? '');
        $imageUrl = $validated['image_url'] ?? null;

        if ($validated['target_type'] === 'all_users') {
            if (!$fcm->sendToTargets('all_users', null, $title, $body, $route, $id, $url, $imageUrl)) {
                return back()->withInput()->with([
                    'message' => 'Notification could not be sent (delivery failed)',
                    'alert-type' => 'error',
                ]);
            }

            return back()->with([
                'message' => 'Notification sent successfully',
                'alert-type' => 'success',
            ]);
        }

        $userIds = array_values(array_unique(array_map('intval', $validated['user_ids'] ?? [])));
        $total = count($userIds);
        $delivered = $fcm->sendToUsers($userIds, $title, $body, $route, $id, $url, $imageUrl);

        if ($delivered === 0) {
            return back()->withInput()->with([
                'message' => 'Notification could not be sent to any selected user',
                'alert-type' => 'error',
            ]);
        }

        if ($delivered < $total) {
            return back()->withInput()->with([
                'message' => "Sent to {$delivered} of {$total} users",
                'alert-type' => 'warning',
            ]);
        }

        return back()->with([
            'message' => "Notification sent to {$delivered} users",
            'alert-type' => 'success',
        ]);
    }
}
