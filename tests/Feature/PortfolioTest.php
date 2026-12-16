<?php

namespace Tests\Feature;

use App\Models\Partner;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('paginas')]
    public function test_las_paginas_cargan(string $url): void
    {
        $this->withoutVite();

        $this->get($url)->assertOk()->assertSee('id="app"', false);
    }

    public static function paginas(): array
    {
        return [['/'], ['/contact'], ['/projects']];
    }

    #[DataProvider('endpoints')]
    public function test_los_endpoints_responden_una_lista(string $endpoint): void
    {
        $this->getJson("/api/v1/$endpoint")->assertOk()->assertExactJson([]);
    }

    public static function endpoints(): array
    {
        return [['projects'], ['tags'], ['attributes'], ['skills'], ['partners'], ['hobbies']];
    }

    public function test_los_proyectos_traen_tags_y_partner_del_mas_nuevo_al_mas_viejo(): void
    {
        $partner = Partner::forceCreate(['key' => 'wecode', 'name' => 'WeCode', 'order' => 1]);
        $tag = Tag::forceCreate(['key' => 'game', 'name' => 'Juegos']);
        Project::forceCreate(['key' => 'viejo', 'name' => 'Viejo', 'created_at' => '2016-01-01']);
        Project::forceCreate(['key' => 'nuevo', 'name' => 'Nuevo', 'created_at' => '2020-01-01', 'partner_id' => $partner->id])
            ->tags()->attach($tag);

        $this->getJson('/api/v1/projects')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.key', 'nuevo')
            ->assertJsonPath('0.partner.key', 'wecode')
            ->assertJsonPath('0.tags.0.key', 'game')
            ->assertJsonMissingPath('0.tags.0.pivot')
            ->assertJsonPath('1.key', 'viejo');
    }

    public function test_no_muestra_los_registros_borrados(): void
    {
        Partner::forceCreate(['key' => 'tinka', 'name' => 'Tinka', 'order' => 1])->delete();

        $this->getJson('/api/v1/partners')->assertOk()->assertExactJson([]);
    }
}
