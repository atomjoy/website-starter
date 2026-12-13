<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    public function definition(): array
    {
        $title = $this->faker->sentence(3);
        $slugLevels = $this->faker->words(rand(1, 3));
        $slug = collect($slugLevels)->map(fn($word) => Str::slug($word))->implode('-');

        return [
            'title' => rtrim($title, '.'),
            'slug' => $slug,
            'link_name' => ucfirst(str_replace('-', ' ', $slug)),
            'description' => $this->faker->sentence(12),
            'content' => $this->generateHtmlContent(),
            'show_form' => $this->faker->boolean(70),
            'show_menu' => true,
            'show_footer' => true,
            'footer' => $this->faker->boolean(30),
            'header' => $this->faker->boolean(30), // Random %
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Generates an example HTML structure for the content field
     */
    private function generateHtmlContent(): string
    {
        return "<h2>" . $this->faker->sentence(4) . "</h2>" .
            "<p>" . $this->faker->paragraph(3) . "</p>" .
            "<p>" . $this->faker->paragraph(2) . "</p>";
    }
}
