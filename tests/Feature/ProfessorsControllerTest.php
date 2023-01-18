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

}
