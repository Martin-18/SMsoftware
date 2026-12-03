<?php

namespace Database\Factories;

use App\Models\SiteEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteEvent>
 */
class SiteEventFactory extends Factory
{
    /**
     * Define the model's default state: a visit to the home page.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => SiteEvent::TYPE_VISIT,
            'path' => '/',
            'label' => null,
            'source' => 'directo',
            'device' => 'desktop',
            'visitor_hash' => hash('sha256', fake()->uuid()),
            'created_at' => now(),
        ];
    }

    /**
     * A click on a WhatsApp button from the given page.
     */
    public function whatsapp(string $path = '/'): static
    {
        return $this->state(fn (): array => [
            'type' => SiteEvent::TYPE_WHATSAPP,
            'path' => $path,
        ]);
    }

    /**
     * A click on a cybersecurity "Avísame" button for the given plan.
     */
    public function avisame(string $label): static
    {
        return $this->state(fn (): array => [
            'type' => SiteEvent::TYPE_AVISAME,
            'path' => '/ciberseguridad',
            'label' => $label,
        ]);
    }
}
