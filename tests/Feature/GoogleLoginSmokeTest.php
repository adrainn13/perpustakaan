<?php

use App\Jobs\KirimEmailSelamatDatang;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

uses(RefreshDatabase::class);

it('menampilkan tombol login google di halaman login', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Login dengan Google')
        ->assertSee(route('google.redirect'), false);
});

it('mengarahkan ke google saat tombol diklik', function () {
    $this->get(route('google.redirect'))
        ->assertRedirectContains('accounts.google.com');
});

it('membuat user baru, dispatch job, dan notifikasi ke admin dari callback google', function () {
    Queue::fake();
    Notification::fake();

    $admin = User::create([
        'name' => 'Admin', 'email' => 'admin@test.test', 'password' => 'secret',
    ]);
    $admin->forceFill(['level' => 'admin'])->save();

    $googleUser = (new SocialiteUser)->map([
        'id' => '1234567890',
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'avatar' => 'https://lh3.googleusercontent.com/a/foto.png',
    ]);

    $provider = Mockery::mock(Laravel\Socialite\Two\GoogleProvider::class);
    $provider->shouldReceive('user')->andReturn($googleUser);
    Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

    $this->get(route('google.callback'))
        ->assertRedirect(route('home'))
        ->assertSessionHas('success');

    $baru = User::where('email', 'budi@example.com')->firstOrFail();
    expect($baru->google_id)->toBe('1234567890')
        ->and($baru->avatar)->toBe('https://lh3.googleusercontent.com/a/foto.png')
        ->and($baru->level)->toBe('user')
        ->and($baru->email_verified_at)->not->toBeNull();

    $this->assertAuthenticatedAs($baru);
    Queue::assertPushed(KirimEmailSelamatDatang::class);
    Notification::assertSentTo($admin, UserBaruNotification::class);
});

it('menampilkan dan menandai notifikasi di halaman home', function () {
    $admin = User::create([
        'name' => 'Admin', 'email' => 'admin2@test.test', 'password' => 'secret',
    ]);
    $admin->forceFill(['level' => 'admin'])->save();

    $user = User::create([
        'name' => 'Budi', 'email' => 'budi2@example.com', 'password' => 'secret',
    ]);

    $admin->notify(new UserBaruNotification($user));
    expect($admin->fresh()->unreadNotifications)->toHaveCount(1);

    $this->actingAs($admin)->get(route('home'))
        ->assertOk()
        ->assertSee('Notifikasi')
        ->assertSee('Pengguna baru mendaftar via Google: Budi')
        ->assertSee('Tandai semua dibaca');

    $this->actingAs($admin)
        ->from(route('home'))
        ->post(route('notifikasi.baca'))
        ->assertRedirect(route('home'));

    expect($admin->fresh()->unreadNotifications)->toHaveCount(0);
});

it('menampilkan avatar di navbar bila ada', function () {
    $user = User::create([
        'name' => 'Budi', 'email' => 'budi3@example.com', 'password' => 'secret',
        'avatar' => 'https://lh3.googleusercontent.com/a/foto.png',
    ]);

    $this->actingAs($user)->get(route('home'))
        ->assertOk()
        ->assertSee('https://lh3.googleusercontent.com/a/foto.png', false);
});

it('merender email selamat datang', function () {
    $user = User::create([
        'name' => 'Budi', 'email' => 'budi4@example.com', 'password' => 'secret',
    ]);

    $html = (new App\Mail\SelamatDatangMail($user))->render();

    expect($html)->toContain('Buka Perpustakaan')
        ->and($html)->toContain('Halo Budi');
});
