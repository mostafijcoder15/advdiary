<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserFcmToken;
use App\Services\FcmNotificationService;
use Illuminate\Support\Facades\DB;
use Kreait\Firebase\Contract\Messaging;
use Mockery;
use Tests\TestCase;

class PushNotificationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        DB::rollBack();
        parent::tearDown();
    }

    private function admin(): User
    {
        return User::factory()->create(['user_type' => 2, 'status' => 1]);
    }

    private function client(): User
    {
        return User::factory()->create(['user_type' => 1, 'status' => 1]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard/push-notification')->assertRedirect();
        $this->post('/dashboard/push-notification/send', [])->assertRedirect();
    }

    public function test_client_cannot_open_or_send(): void
    {
        $this->actingAs($this->client())
            ->get('/dashboard/push-notification')
            ->assertForbidden();

        $this->actingAs($this->client())
            ->post('/dashboard/push-notification/send', [
                'target_type' => 'all_users',
                'title' => 'Hi',
                'body' => 'Test',
            ])
            ->assertForbidden();
    }

    public function test_admin_can_open_page_with_checkbox_list(): void
    {
        $client = $this->client();

        $this->actingAs($this->admin())
            ->get('/dashboard/push-notification')
            ->assertOk()
            ->assertSee('Push Notification')
            ->assertSee('All Users')
            ->assertSee('Selected Users')
            ->assertSee('name="user_ids[]"', false)
            ->assertSee('value="' . $client->id . '"', false);
    }

    public function test_validation_errors_are_returned(): void
    {
        $this->actingAs($this->admin())
            ->from('/dashboard/push-notification')
            ->post('/dashboard/push-notification/send', [
                'target_type' => 'all_users',
            ])
            ->assertRedirect('/dashboard/push-notification')
            ->assertSessionHasErrors(['title', 'body']);

        $this->actingAs($this->admin())
            ->from('/dashboard/push-notification')
            ->post('/dashboard/push-notification/send', [
                'target_type' => 'selected_users',
                'title' => 'T',
                'body' => 'B',
            ])
            ->assertSessionHasErrors(['user_ids']);
    }

    public function test_id_required_for_case_details_and_url_for_web_url(): void
    {
        $this->actingAs($this->admin())
            ->from('/dashboard/push-notification')
            ->post('/dashboard/push-notification/send', [
                'target_type' => 'all_users',
                'title' => 'T',
                'body' => 'B',
                'route' => 'CASE_DETAILS',
            ])
            ->assertSessionHas('message', 'ID is required for CASE_DETAILS')
            ->assertSessionHas('alert-type', 'error');

        $this->actingAs($this->admin())
            ->from('/dashboard/push-notification')
            ->post('/dashboard/push-notification/send', [
                'target_type' => 'all_users',
                'title' => 'T',
                'body' => 'B',
                'route' => 'WEB_URL',
            ])
            ->assertSessionHas('message', 'URL is required for WEB_URL');
    }

    public function test_admin_broadcast_success_and_failure(): void
    {
        $fcm = Mockery::mock(FcmNotificationService::class);
        $fcm->shouldReceive('sendToTargets')
            ->once()
            ->with('all_users', null, 'Title', 'Body', 'HOME', '', '', null)
            ->andReturnTrue();
        $this->app->instance(FcmNotificationService::class, $fcm);

        $this->actingAs($this->admin())
            ->from('/dashboard/push-notification')
            ->post('/dashboard/push-notification/send', [
                'target_type' => 'all_users',
                'title' => 'Title',
                'body' => 'Body',
            ])
            ->assertSessionHas('message', 'Notification sent successfully')
            ->assertSessionHas('alert-type', 'success');

        $fcm2 = Mockery::mock(FcmNotificationService::class);
        $fcm2->shouldReceive('sendToTargets')->once()->andReturnFalse();
        $this->app->instance(FcmNotificationService::class, $fcm2);

        $this->actingAs($this->admin())
            ->from('/dashboard/push-notification')
            ->post('/dashboard/push-notification/send', [
                'target_type' => 'all_users',
                'title' => 'Title',
                'body' => 'Body',
            ])
            ->assertSessionHas('message', 'Notification could not be sent (delivery failed)')
            ->assertSessionHas('alert-type', 'error');
    }

    public function test_selected_users_success_partial_and_failure(): void
    {
        $a = $this->client();
        $b = $this->client();
        $c = $this->client();
        $ids = [$a->id, $b->id, $c->id];

        $fcm = Mockery::mock(FcmNotificationService::class);
        $fcm->shouldReceive('sendToUsers')
            ->once()
            ->with($ids, 'T', 'B', 'HOME', '', '', null)
            ->andReturn(3);
        $this->app->instance(FcmNotificationService::class, $fcm);

        $this->actingAs($this->admin())
            ->from('/dashboard/push-notification')
            ->post('/dashboard/push-notification/send', [
                'target_type' => 'selected_users',
                'user_ids' => $ids,
                'title' => 'T',
                'body' => 'B',
            ])
            ->assertSessionHas('message', 'Notification sent to 3 users')
            ->assertSessionHas('alert-type', 'success');

        $fcm2 = Mockery::mock(FcmNotificationService::class);
        $fcm2->shouldReceive('sendToUsers')->once()->andReturn(2);
        $this->app->instance(FcmNotificationService::class, $fcm2);

        $this->actingAs($this->admin())
            ->from('/dashboard/push-notification')
            ->post('/dashboard/push-notification/send', [
                'target_type' => 'selected_users',
                'user_ids' => $ids,
                'title' => 'T',
                'body' => 'B',
            ])
            ->assertSessionHas('message', 'Sent to 2 of 3 users')
            ->assertSessionHas('alert-type', 'warning');

        $fcm3 = Mockery::mock(FcmNotificationService::class);
        $fcm3->shouldReceive('sendToUsers')->once()->andReturn(0);
        $this->app->instance(FcmNotificationService::class, $fcm3);

        $this->actingAs($this->admin())
            ->from('/dashboard/push-notification')
            ->post('/dashboard/push-notification/send', [
                'target_type' => 'selected_users',
                'user_ids' => $ids,
                'title' => 'T',
                'body' => 'B',
            ])
            ->assertSessionHas('message', 'Notification could not be sent to any selected user')
            ->assertSessionHas('alert-type', 'error');
    }

    public function test_payload_matches_mobile_app_contract(): void
    {
        $captured = null;
        $messaging = Mockery::mock(Messaging::class);
        $messaging->shouldReceive('send')
            ->once()
            ->with(Mockery::on(function ($message) use (&$captured) {
                $captured = json_decode(json_encode($message), true);

                return true;
            }));

        $service = new FcmNotificationService($messaging);

        $this->assertTrue($service->sendToTargets('all_users', null, 'Title', 'Body', 'comments', '42', '', null));

        $this->assertSame('all_users', $captured['topic']);
        $this->assertSame('Title', $captured['notification']['title']);
        $this->assertSame('Body', $captured['notification']['body']);
        $this->assertSame('support_message', $captured['data']['type']);
        $this->assertSame('COMMENTS', $captured['data']['route']);
        $this->assertSame('42', $captured['data']['id']);
        $this->assertSame('', $captured['data']['url']);
        $this->assertSame('advdiary_high_importance', $captured['android']['notification']['channel_id']);
        $this->assertSame('high', $captured['android']['priority']);
        $this->assertSame('default', $captured['apns']['payload']['aps']['sound']);
    }

    public function test_token_payload_matches_mobile_app_contract(): void
    {
        $user = $this->client();
        UserFcmToken::create([
            'user_id'      => $user->id,
            'device_token' => 'test-device-token',
            'device_type'  => 'android',
        ]);

        $captured = null;
        $messaging = Mockery::mock(Messaging::class);
        $messaging->shouldReceive('send')
            ->once()
            ->with(Mockery::on(function ($message) use (&$captured) {
                $captured = json_decode(json_encode($message), true);

                return true;
            }));

        $service = new FcmNotificationService($messaging);

        $this->assertTrue($service->sendToUser($user->id, 'Title', 'Body', [
            'type'  => 'general',
            'route' => 'TODAY_CASE_LIST',
            'id'    => '',
            'url'   => '',
        ]));

        $this->assertSame('test-device-token', $captured['token']);
        $this->assertSame('TODAY_CASE_LIST', $captured['data']['route']);
        $this->assertSame('advdiary_high_importance', $captured['android']['notification']['channel_id']);
    }

    public function test_send_to_users_returns_reached_count(): void
    {
        $a = $this->client();
        $b = $this->client();

        UserFcmToken::create(['user_id' => $a->id, 'device_token' => 'token-a', 'device_type' => 'android']);
        // $b intentionally has no device token.

        $messaging = Mockery::mock(Messaging::class);
        $messaging->shouldReceive('send')->once();

        $service = new FcmNotificationService($messaging);

        $this->assertSame(1, $service->sendToUsers([$a->id, $b->id], 'T', 'B'));
    }
}
