<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;

class ProfessorsControllerTest extends TestCase
{

    private $tempUser;
    private $tempAdmin;

    public function setUp(): void {
        parent::setUp();
        $this->tempUser = User::factory()
            ->count(1)
            ->state(['is_professor' => false])
            ->state(['is_admin' => false])
            ->create()[0];

        $this->tempAdmin = User::factory()
            ->count(1)
            ->state(['is_professor' => false])
            ->state(['is_admin' => true])
            ->create()[0];
    }

    public function tearDown(): void {
        User::destroy($this->tempUser->id);
        User::destroy($this->tempAdmin->id);
        parent::tearDown();
    }

    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_index()
    {
        User::where(['is_professor' => true])->delete();

        User::factory()
            ->count(5)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create();

        $response = $this->actingAs($this->tempUser)->get('/api/professors');

        $response->assertJson(fn (AssertableJson $json) =>
            $json->has(5)
                ->first(fn ($prof) =>
                    $prof->has('name')->has('faculty')->etc()
                )
        );

        $response->assertStatus(200);
    }

    public function test_index_unhappy()
    {
        User::where(['is_professor' => true])->delete();

        User::factory()
            ->count(5)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create();

        $response = $this->withHeader("Accept", "application/json")->get('/api/professors');

        $response->assertUnauthorized();
    }

    function test_store() {
        User::where(['email' => 'test@hof-university.de'])->delete();

        $prof = array(
            'name' => 'Prof. Test',
            'email' => 'test@hof-university.de',
            'faculty' => 'Informatik',
        );

        $response = $this->actingAs($this->tempAdmin)->post('/api/professors', $prof);

        $response->assertCreated();
        $response->assertJson($prof);
        $this->assertNotNull($response['id']);

        $createdProf = User::whereId($response['id'])->where('is_professor', true)->first();
        $this->assertNotNull($createdProf);
        $this->assertNull($createdProf['email_verified_at']);
        $this->assertEquals(false, $createdProf['is_pending']);
        $this->assertEquals(true, $createdProf['needs_password_change']);
    }

    function test_store_unhappy1_invalid_email() {
        User::where(['email' => 'test@not-hof-university.de'])->delete();
        User::where(['is_professor' => true])->delete();

        $prof = array(
            'name' => 'Prof. Test',
            'email' => 'test@not-hof-university.de',
            'faculty' => 'Informatik',
        );

        $response = $this->actingAs($this->tempAdmin)->post('/api/professors', $prof);

        $response->assertStatus(400);
        $this->assertArrayHasKey("errors", $response);
        $this->assertArrayNotHasKey('id', $response);

        $createdProf = User::where('is_professor', true)->where("email", "test@not-hof-university.de")->first();
        $this->assertNull($createdProf);
    }

    function test_store_unhappy2_same_mail_twice() {
        User::where(['email' => 'test@hof-university.de'])->delete();
        User::where(['is_professor' => true])->delete();

        $prof = array(
            'name' => 'Prof. Test',
            'email' => 'test@hof-university.de',
            'faculty' => 'Informatik',
        );

        //first registration
        $response = $this->actingAs($this->tempAdmin)->post('/api/professors', $prof);

        $response->assertStatus(201);
        $this->assertArrayHasKey("id", $response);

        $createdProf = User::where('is_professor', true)->where("email", "test@hof-university.de")->first();
        $this->assertNotNull($createdProf);

        //second registration
        $response = $this->actingAs($this->tempAdmin)->post('/api/professors', $prof);

        $response->assertStatus(400);
        $this->assertArrayHasKey("errors", $response);
        $this->assertArrayNotHasKey('id', $response);

        $createdProf = User::where('is_professor', true)->where("email", "test@not-hof-university.de")->first();
        $this->assertNull($createdProf);
    }

    function test_show(){
        User::where(['is_professor' => true])->delete();

        $currentUser = User::factory()
            ->count(1)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create()[0];

        $prof = array(
            'name' => $currentUser->name,
            'email' => $currentUser->email,
            'faculty' => $currentUser->faculty,
        );

        $response = $this->actingAs($this->tempUser)->get('/api/professors/'.$currentUser->id);

        $response->assertJson($prof);

        $response->assertStatus(200);

        User::where(['is_professor' => true])->delete();
    }

    function test_show_unhappy_invalid_id(){
        User::where(['is_professor' => true])->delete();

        $response = $this->actingAs($this->tempUser)->get('/api/professors/'.-1);

        $this->assertArrayHasKey("message", $response);
        $this->assertArrayNotHasKey("id", $response);

        $response->assertStatus(404);

        User::where(['is_professor' => true])->delete();
    }

    function test_destroy(){

        User::where(['is_professor' => true])->delete();

        $currentUser = User::factory()
            ->count(1)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create()[0];

        $response = $this->actingAs($this->tempAdmin)->delete('/api/professors/'.$currentUser->id);

        $response->assertStatus(200);

        $this->assertNull(User::whereId($currentUser->id)->first());

        User::where(['is_professor' => true])->delete();
    }

    function test_destroy_unhappy1_actor_is_not_admin(){

        User::where(['is_professor' => true])->delete();

        $currentUser = User::factory()
            ->count(1)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create()[0];

        $response = $this->actingAs($this->tempUser)->delete('/api/professors/'.$currentUser->id);

        $response->assertStatus(403);
        $this->assertArrayHasKey("message", $response);

        $this->assertNotNull(User::whereId($currentUser->id)->first());

        User::where(['is_professor' => true])->delete();
    }

    function test_destroy_unhappy2_invalid_user_id(){

        User::where(['is_professor' => true])->delete();

        $currentUser = User::factory()
            ->count(1)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create()[0];

        $response = $this->actingAs($this->tempAdmin)->delete('/api/professors/'.-1);

        $response->assertStatus(404);
        $this->assertArrayHasKey("message", $response);

        $this->assertNotNull(User::whereId($currentUser->id)->first());

        User::where(['is_professor' => true])->delete();
    }

    function test_update(){

        User::where(['is_professor' => true])->delete();

        $currentUser = User::factory()
            ->count(1)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create()[0];

        $prof = array(
            'name' => "New Test Name",
            'email' => "newtest@hof-university.de",
            'faculty' => "notInformatik",
        );

        $response = $this->actingAs($this->tempAdmin)->put('/api/professors/'.$currentUser->id, $prof);

        $response->assertStatus(200);

        $response->assertJson($prof);
        $this->assertEquals($prof["name"], User::whereId($currentUser->id)->first()->name);
        $this->assertEquals($prof["email"], User::whereId($currentUser->id)->first()->email);
        $this->assertEquals($prof["faculty"], User::whereId($currentUser->id)->first()->faculty);

        User::where(['is_professor' => true])->delete();
    }

    function test_update_unhappy1_actor_is_not_admin(){

        User::where(['is_professor' => true])->delete();

        $currentUser = User::factory()
            ->count(1)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create()[0];

        $prof = array(
            'name' => "New Test Name",
            'email' => "newtest@hof-university.de",
            'faculty' => "notInformatik",
        );

        $response = $this->actingAs($this->tempUser)->put('/api/professors/'.$currentUser->id, $prof);

        $response->assertStatus(403);

        $response->assertJsonMissing($prof);
        $this->assertArrayHasKey("message", $response);

        $this->assertNotEquals($prof["name"], User::whereId($currentUser->id)->first()->name);
        $this->assertNotEquals($prof["email"], User::whereId($currentUser->id)->first()->email);
        $this->assertNotEquals($prof["faculty"], User::whereId($currentUser->id)->first()->faculty);

        User::where(['is_professor' => true])->delete();
    }

    function test_update_unhappy2_new_values_are_the_old_ones(){

        User::where(['is_professor' => true])->delete();

        $currentUser = User::factory()
            ->count(1)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create()[0];

        $prof = array(
            'name' => $currentUser->name,
            'email' => $currentUser->email,
            'faculty' => $currentUser->faculty,
        );

        $response = $this->actingAs($this->tempAdmin)->put('/api/professors/'.$currentUser->id, $prof);

        $response->assertStatus(400);

        $response->assertJsonMissing($prof);
        $this->assertArrayHasKey("message", $response);
        
        $this->assertEquals($prof["name"], User::whereId($currentUser->id)->first()->name);
        $this->assertEquals($prof["email"], User::whereId($currentUser->id)->first()->email);
        $this->assertEquals($prof["faculty"], User::whereId($currentUser->id)->first()->faculty);

        User::where(['is_professor' => true])->delete();
    }

    function test_update_unhappy3_invalid_email(){

        User::where(['is_professor' => true])->delete();

        $currentUser = User::factory()
            ->count(1)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create()[0];

        $prof = array(
            'name' => "New Test Name",
            'email' => "newtest@not-hof-university.de",
            'faculty' => "notInformatik",
        );

        $response = $this->actingAs($this->tempAdmin)->put('/api/professors/'.$currentUser->id, $prof);

        $response->assertStatus(400);

        $response->assertJsonMissing($prof);
        $this->assertArrayHasKey("message", $response);

        $this->assertNotEquals($prof["name"], User::whereId($currentUser->id)->first()->name);
        $this->assertNotEquals($prof["email"], User::whereId($currentUser->id)->first()->email);
        $this->assertNotEquals($prof["faculty"], User::whereId($currentUser->id)->first()->faculty);

        User::where(['is_professor' => true])->delete();
    }

    function test_update_unhappy4_same_email_twice(){

        User::where(['is_professor' => true])->delete();

        $currentUser = User::factory()
            ->count(1)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create()[0];

        $prof = array(
            'name' => "New Test Name",
            'email' => $currentUser->email,
            'faculty' => "notInformatik",
        );

        $response = $this->actingAs($this->tempAdmin)->put('/api/professors/'.$currentUser->id, $prof);

        $response->assertStatus(400);

        $response->assertJsonMissing($prof);
        $this->assertArrayHasKey("message", $response);
        
        $this->assertNotEquals($prof["name"], User::whereId($currentUser->id)->first()->name);
        $this->assertEquals($prof["email"], User::whereId($currentUser->id)->first()->email);
        $this->assertNotEquals($prof["faculty"], User::whereId($currentUser->id)->first()->faculty);

        User::where(['is_professor' => true])->delete();
    }

}
