<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;

class ProfessorsControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_index()
    {
        User::where(['is_professor' => true])->delete();

        $profs = User::factory()
            ->count(5)
            ->state(['is_professor' => true])
            ->state(['is_admin' => false])
            ->hasTimeslots(10)
            ->hasNotifications(5)
            ->create();

        $tempUser = User::factory()
            ->count(1)
            ->state(['is_professor' => false])
            ->state(['is_admin' => false])
            ->create()[0];
        $response = $this->actingAs($tempUser)->get('/api/professors');
        
        $response->assertJson(fn (AssertableJson $json) => 
            $json->has(5)
                ->first(fn ($prof) =>
                    $prof->has('name')->has('faculty')->etc()
                )
    );


        $response->assertStatus(200);
    }
}
