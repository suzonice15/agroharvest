<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_page_returns_a_successful_response(): void
    {
        $this->get('/')->assertOk()->assertSee('Growing a');
    }

    public function test_contact_form_validates_and_stores(): void
    {
        $this->post('/contact', [])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
        $this->post('/contact', ['name' => 'A B', 'email' => 'a@b.co', 'subject' => 'Hello', 'message' => 'A valid message here.'])
            ->assertRedirect();
        $this->assertDatabaseCount('contact_messages', 1);
    }
}
