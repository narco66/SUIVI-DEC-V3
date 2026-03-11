<?php

namespace Database\Factories;

use App\Models\Decision;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        return [
            'documentable_type' => Decision::class,
            'documentable_id' => Decision::query()->value('id') ?? Decision::factory(),
            'title' => 'Document '.fake()->sentence(3),
            'reference' => 'DOC-'.fake()->unique()->numerify('#####'),
            'classification' => fake()->randomElement(['public', 'internal', 'confidential']),
            'status' => fake()->randomElement(['draft', 'active', 'archived']),
            'version' => fake()->numberBetween(1, 3),
            'original_name' => 'file-'.Str::lower(fake()->bothify('??##')).'.pdf',
            'storage_path' => 'documents/demo/'.Str::uuid().'.pdf',
            'mime_type' => 'application/pdf',
            'size_bytes' => fake()->numberBetween(10_000, 500_000),
            'checksum_sha256' => hash('sha256', (string) Str::uuid()),
            'description' => fake()->optional()->sentence(),
            'uploaded_by' => User::query()->value('id') ?? User::factory(),
            'validated_by' => null,
            'validated_at' => null,
        ];
    }
}
