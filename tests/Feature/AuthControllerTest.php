<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class AuthControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_register()
    {
        User::where(['email' => 'test@hof-university.de'])->delete();

        $response = $this->withHeaders(['Accept' => 'application/json', 'Content-Type' => 'application/json'])
                ->postJson('/api/register', ['name' => 'MyName', 'password' => 'password', 'email' => 'test@hof-university.de', 'faculty' => 'testFaculty']);
        $response->assertStatus(200);
        $this->assertNotNull($response['access_token']);
        $this->assertNotNull($response['token_type']);
        $this->assertEquals($response['roles'], ['student']);
    }
    public function test_login(){
        User::where(['email' => 'test@hof-university.de'])->update(['is_pending' => false, 'email_verified_at' => now()]);
        
        $response = $this->withHeaders(['Accept' => 'application/json', 'Content-Type' => 'application/json'])
                ->postJson('/api/login', ['password' => 'password', 'email' => 'test@hof-university.de']);
        
        $response->assertStatus(200);
        $this->assertNotNull($response['access_token']);
        $this->assertNotNull($response['token_type']);
        $this->assertEquals($response['roles'], ['student']);
    }

    public function test_login_invalid(){
        #User::where(['email' => 'testInvalid@hof-university.de'])->update(['is_pending' => false, 'email_verified_at' => now()]);
        
        $response = $this->withHeaders(['Accept' => 'application/json', 'Content-Type' => 'application/json'])
                ->postJson('/api/login', ['password' => 'password1', 'email' => 'test@hof-university.de']);
        
        $response->assertStatus(401);

        $response = $this->withHeaders(['Accept' => 'application/json', 'Content-Type' => 'application/json'])
                ->postJson('/api/login', ['password' => 'password', 'email' => 'testInvalid@hof-university.de']);
        
        $response->assertStatus(401);
    }
}
