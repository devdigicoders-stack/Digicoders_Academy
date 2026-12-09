<?php

use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated admin can view website settings page', function () {
    $admin = Admin::create([
        'name' => 'Super Admin',
        'email' => 'admin@digicoders.in',
        'password' => bcrypt('password'),
    ]);

    $response = $this->actingAs($admin)->get(route('admin.settings.index'));

    $response->assertStatus(200);
    $response->assertSee('Website & System Settings', false);
});

test('authenticated admin can update website settings', function () {
    $admin = Admin::create([
        'name' => 'Super Admin',
        'email' => 'admin@digicoders.in',
        'password' => bcrypt('password'),
    ]);

    $response = $this->actingAs($admin)->post(route('admin.settings.update'), [
        'site_name' => 'DigiCoders Tech Academy',
        'site_email' => 'support@digicoders.in',
        'site_phone' => '+91 91409 67607',
    ]);

    $response->assertRedirect();
    expect(Setting::getByKey('site_name'))->toBe('DigiCoders Tech Academy');
    expect(Setting::getByKey('site_email'))->toBe('support@digicoders.in');
});

test('authenticated admin can trigger clear cache', function () {
    $admin = Admin::create([
        'name' => 'Super Admin',
        'email' => 'admin@digicoders.in',
        'password' => bcrypt('password'),
    ]);

    $response = $this->actingAs($admin)->post(route('admin.settings.clearCache'));

    $response->assertRedirect();
    $response->assertSessionHas('success');
});

test('public topbar shows admission for 2027 and campuses with online mode by default', function () {
    $response = $this->get(route('about'));

    $response->assertSuccessful();
    $response->assertSee('Admission for 2027');
    $response->assertDontSee('New Batch Soon');
    $response->assertDontSee('Limited Seats Available');
    $response->assertSee('Lucknow');
    $response->assertSee('Kanpur');
    $response->assertSee('Gorakhpur');
    $response->assertSee('Online');
});

test('authenticated admin can update topbar announcement and branch visibility settings', function () {
    $admin = Admin::create([
        'name' => 'Super Admin',
        'email' => 'admin@digicoders.in',
        'password' => bcrypt('password'),
    ]);

    $settingsPage = $this->actingAs($admin)->get(route('admin.settings.index'));
    $settingsPage->assertSuccessful();
    $settingsPage->assertSee('topbar_announcement', false);
    $settingsPage->assertSee('topbar_show_kanpur', false);
    $settingsPage->assertSee('topbar_show_gorakhpur', false);
    $settingsPage->assertSee('topbar_show_online', false);

    $updateResponse = $this->actingAs($admin)->post(route('admin.settings.update'), [
        'topbar_announcement' => 'Admissions Open 2027-28',
        'topbar_show_lucknow' => '1',
        'topbar_lucknow_label' => 'Lucknow HQ',
        'topbar_show_kanpur' => '0',
        'topbar_kanpur_label' => 'Kanpur',
        'topbar_show_gorakhpur' => '1',
        'topbar_gorakhpur_label' => 'Gorakhpur Branch',
        'topbar_show_online' => '1',
        'topbar_online_label' => 'Online Live',
    ]);

    $updateResponse->assertRedirect();

    $settings = Setting::pluck('value', 'key')->toArray();

    $rendered = view('layouts.header', ['settings' => $settings])->render();

    expect($rendered)
        ->toContain('Admissions Open 2027-28')
        ->toContain('Lucknow HQ')
        ->toContain('Gorakhpur Branch')
        ->toContain('Online Live')
        ->not->toContain('>Kanpur<');
});
