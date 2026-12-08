<?php

namespace Database\Factories;

use App\Models\PortalApp;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PortalApp>
 */
class PortalAppFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => ucwords($name),
            'slug' => PortalApp::generateUniqueSlug($name),
            'description' => fake()->sentence(10),
            'url' => fake()->url(),
            'category' => fake()->randomElement(PortalApp::CATEGORIES),
            'owner_label' => fake()->name(),
            'accent_color' => fake()->randomElement(['#2563EB', '#0D9488', '#D97706', '#7C3AED', '#E11D48', '#059669']),
            'status' => PortalApp::STATUS_ACTIVE,
            'is_featured' => false,
            'open_in_new_tab' => true,
            'sort_order' => fake()->numberBetween(1, 20),
            'clicks_count' => 0,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (): array => ['is_featured' => true]);
    }

    public function comingSoon(): static
    {
        return $this->state(fn (): array => [
            'status' => PortalApp::STATUS_COMING_SOON,
            'url' => null,
        ]);
    }
}
