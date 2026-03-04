<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Property;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PropertyVisibilityTest extends TestCase
{
    // Removing RefreshDatabase to keep existing data for inspection if needed, 
    // or use it if we want a clean state. Let's use it for a clean test.
    use RefreshDatabase;

    public function test_hidden_properties_are_visible_in_admin_index()
    {
        // 1. Create an admin and authenticate
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
        $this->actingAs($admin, 'admin');

        // 2. Create a visible property
        $visible = Property::create([
            'title' => 'Visible House',
            'price' => 100000,
            'location_manual' => 'Jaffna',
            'images' => ['test.jpg'],
            'type' => 'House',
            'display' => 0,
        ]);

        // 3. Create a hidden property
        $hidden = Property::create([
            'title' => 'Hidden House',
            'price' => 200000,
            'location_manual' => 'Jaffna',
            'images' => ['test.jpg'],
            'type' => 'House',
            'display' => 1,
        ]);

        // 4. Visit admin properties index
        $response = $this->get(route('admin.properties.index'));

        // 5. Assert both are visible in the table
        $response->assertStatus(200);
        $response->assertSee('Visible House');
        $response->assertSee('Hidden House');
        $response->assertSee('Visible');
        $response->assertSee('Hidden');
    }

    public function test_toggle_functionality()
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
        $this->actingAs($admin, 'admin');

        $property = Property::create([
            'title' => 'Toggle Test',
            'price' => 100000,
            'location_manual' => 'Jaffna',
            'images' => ['test.jpg'],
            'type' => 'House',
            'display' => 0,
        ]);

        // Toggle to hidden
        $response = $this->post(route('admin.properties.display', $property->id));
        $response->assertRedirect();
        $this->assertEquals(1, $property->fresh()->display);

        // Toggle back to visible
        $response = $this->post(route('admin.properties.display', $property->id));
        $response->assertRedirect();
        $this->assertEquals(0, $property->fresh()->display);
    }
}
