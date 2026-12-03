<?php

use App\Models\SiteEvent;

test('the stats page shows the totals of the selected period', function () {
    $this->travelTo('2026-12-02 15:00:00');
    SiteEvent::factory()->create(['created_at' => now()]);
    SiteEvent::factory()->create(['created_at' => now()->subDays(10)]);
    SiteEvent::factory()->create(['created_at' => now()->subDays(40)]);
    SiteEvent::factory()->whatsapp('/diseno')->create(['created_at' => now()->subDays(2)]);
    SiteEvent::factory()->avisame('Blindaje Total')->create(['created_at' => now()->subDay()]);

    $month = $this->withSession(['admin_logged_in' => true])->get(route('admin.stats', ['dias' => 30]));
    $week = $this->withSession(['admin_logged_in' => true])->get(route('admin.stats', ['dias' => 7]));

    $month->assertOk()->assertViewHas('totals', ['visits' => 2, 'visitors' => 2, 'whatsapp' => 1, 'avisame' => 1]);
    $week->assertOk()->assertViewHas('totals', ['visits' => 1, 'visitors' => 1, 'whatsapp' => 1, 'avisame' => 1]);
});

test('repeated visits from the same visitor count as one visitor', function () {
    SiteEvent::factory()->count(3)->create(['visitor_hash' => str_repeat('a', 64)]);

    $response = $this->withSession(['admin_logged_in' => true])->get(route('admin.stats'));

    $response->assertViewHas('totals', ['visits' => 3, 'visitors' => 1, 'whatsapp' => 0, 'avisame' => 0]);
});

test('an invalid period falls back to 30 days', function (string $days) {
    $response = $this->withSession(['admin_logged_in' => true])->get(route('admin.stats', ['dias' => $days]));

    $response->assertOk()->assertViewHas('days', 30);
})->with(['abc', '365', '0']);

test('visits are grouped by Colombian day', function () {
    $this->travelTo('2026-12-03 12:00:00');
    SiteEvent::factory()->create(['created_at' => '2026-12-03 04:30:00']);

    $response = $this->withSession(['admin_logged_in' => true])->get(route('admin.stats', ['dias' => 7]));

    $response->assertViewHas('visitsPerDay', [
        '2026-11-27' => 0, '2026-11-28' => 0, '2026-11-29' => 0, '2026-11-30' => 0,
        '2026-12-01' => 0, '2026-12-02' => 1, '2026-12-03' => 0,
    ]);
});

test('the stats page breaks the activity down by page, source, device and plan', function () {
    SiteEvent::factory()->count(2)->create(['path' => '/diseno', 'source' => 'google', 'device' => 'mobile']);
    SiteEvent::factory()->create(['path' => '/', 'source' => 'whatsapp', 'device' => 'desktop']);
    SiteEvent::factory()->whatsapp('/servicios-tecnicos')->count(3)->create();
    SiteEvent::factory()->avisame('Escudo Esencial')->create();

    $response = $this->withSession(['admin_logged_in' => true])->get(route('admin.stats'));

    $response->assertOk()
        ->assertViewHas('topPages', ['/diseno' => 2, '/' => 1])
        ->assertViewHas('sources', ['google' => 2, 'whatsapp' => 1])
        ->assertViewHas('devices', ['mobile' => 2, 'desktop' => 1])
        ->assertViewHas('whatsappByPage', ['/servicios-tecnicos' => 3])
        ->assertViewHas('avisameByPlan', ['Escudo Esencial' => 1]);
});

test('stored paths are escaped on the stats page', function () {
    SiteEvent::factory()->create(['path' => '/<script>alert(1)</script>']);

    $response = $this->withSession(['admin_logged_in' => true])->get(route('admin.stats'));

    $response->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('/<script>alert(1)</script>');
});

test('the admin menu links to the statistics page', function () {
    $response = $this->withSession(['admin_logged_in' => true])->get(route('admin.services'));

    $response->assertOk()->assertSee(route('admin.stats'), false);
});

test('the stats page counts in the database without loading every event', function () {
    SiteEvent::factory()->count(5)->create();
    SiteEvent::factory()->whatsapp('/diseno')->count(2)->create();
    $loadedModels = 0;
    SiteEvent::retrieved(function () use (&$loadedModels): void {
        $loadedModels++;
    });

    $response = $this->withSession(['admin_logged_in' => true])->get(route('admin.stats'));

    $response->assertOk()->assertViewHas('totals', ['visits' => 5, 'visitors' => 5, 'whatsapp' => 2, 'avisame' => 0]);
    expect($loadedModels)->toBe(0);
});
