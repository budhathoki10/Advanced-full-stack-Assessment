<?php

namespace Tests\Feature\Agent;

use App\Models\Booking;
use App\Models\Departure;
use App\Models\Destination;
use App\Models\TravelAgency;
use App\Models\User;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class DestinationImageTest extends TestCase
{
    use RefreshDatabase;

    private array $temporaryFiles = [];

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    protected function tearDown(): void
    {
        foreach ($this->temporaryFiles as $file) {
            fclose($file);
        }

        parent::tearDown();
    }

    private function realUpload(string $name, string $content): UploadedFile
    {
        // Laravel's fake files infer MIME from the name; use real MIME detection for spoofing tests.
        $file = tmpfile();
        fwrite($file, $content);
        $this->temporaryFiles[] = $file;

        return new UploadedFile(stream_get_meta_data($file)['uri'], $name, 'image/jpeg', UPLOAD_ERR_OK, true);
    }

    private function details(array $changes = []): array
    {
        return array_replace([
            'name' => 'Pokhara', 'country' => 'Nepal', 'latitude' => 28.2, 'longitude' => 83.9,
            'title' => 'Pokhara Adventure', 'base_price' => '15000.50', 'duration_days' => 3,
        ], $changes);
    }

    private function destinationWithImage(): Destination
    {
        $path = UploadedFile::fake()->image('old.png')->store('destinations', 'public');

        return Destination::factory()->create(['image_path' => $path]);
    }

    public function test_create_and_edit_forms_accept_images_and_edit_shows_the_current_cover(): void
    {
        $destination = $this->destinationWithImage();
        $this->actingAs($destination->agency->owner);

        $this->get(route('agent.destinations.create'))->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('type="file"', false)
            ->assertSee('accept="image/jpeg,image/png,image/webp"', false);
        $this->get(route('agent.destinations.edit', $destination))->assertOk()
            ->assertSee(Storage::disk('public')->url($destination->image_path), false)
            ->assertSee('Current cover image.');
    }

    public function test_image_is_optional(): void
    {
        $agency = TravelAgency::factory()->create();
        $this->actingAs($agency->owner)->post(route('agent.destinations.store'), $this->details())
            ->assertSessionHasNoErrors()->assertRedirect(route('agent.destinations.index'));

        $this->assertNull(Destination::sole()->image_path);
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_jpeg_png_and_webp_are_stored_publicly_with_generated_filenames(): void
    {
        foreach (['jpg', 'png', 'webp'] as $extension) {
            $agency = TravelAgency::factory()->create();
            $this->actingAs($agency->owner)->post(route('agent.destinations.store'), $this->details([
                'image' => UploadedFile::fake()->image('original.'.$extension)->size(2048),
                'image_path' => 'destinations/forged.jpg',
            ]))->assertSessionHasNoErrors()->assertRedirect(route('agent.destinations.index'));

            $destination = $agency->destinations()->sole();
            $this->assertStringStartsWith('destinations/', $destination->image_path);
            $this->assertStringNotContainsString('original.', $destination->image_path);
            $this->assertNotSame('destinations/forged.jpg', $destination->image_path);
            Storage::disk('public')->assertExists($destination->image_path);
        }
    }

    public function test_non_images_svg_gif_and_oversized_images_are_rejected_without_saving_files(): void
    {
        $agency = TravelAgency::factory()->create();
        $this->actingAs($agency->owner);
        $invalid = [
            $this->realUpload('fake.jpg', 'This is text, not an image.'),
            $this->realUpload('vector.jpg', '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"></svg>'),
            UploadedFile::fake()->image('animation.gif'),
            UploadedFile::fake()->image('large.png')->size(2049),
        ];
        foreach ($invalid as $image) {
            $this->post(route('agent.destinations.store'), $this->details(['image' => $image]))
                ->assertSessionHasErrors('image');
        }

        $this->assertSame(0, Destination::count());
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_other_validation_errors_prevent_the_image_being_stored(): void
    {
        $agency = TravelAgency::factory()->create();
        $this->actingAs($agency->owner)->post(route('agent.destinations.store'), $this->details([
            'latitude' => 100, 'image' => UploadedFile::fake()->image('valid.png'),
        ]))->assertSessionHasErrors('latitude');

        $this->assertSame(0, Destination::count());
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_replacing_an_image_removes_the_old_file_after_saving(): void
    {
        $destination = $this->destinationWithImage();
        $oldPath = $destination->image_path;
        $this->actingAs($destination->agency->owner)
            ->put(route('agent.destinations.update', $destination), $this->details([
                'image' => UploadedFile::fake()->image('replacement.png'),
            ]))->assertSessionHasNoErrors()->assertRedirect(route('agent.destinations.index'));

        $this->assertNotSame($oldPath, $destination->fresh()->image_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($destination->fresh()->image_path);
        $this->assertCount(1, Storage::disk('public')->allFiles());
    }

    public function test_edit_without_a_new_image_keeps_the_existing_file_and_ignores_a_forged_path(): void
    {
        $destination = $this->destinationWithImage();
        $oldPath = $destination->image_path;
        $this->actingAs($destination->agency->owner)
            ->put(route('agent.destinations.update', $destination), $this->details([
                'image_path' => 'destinations/someone-elses.png',
            ]))->assertSessionHasNoErrors();

        $this->assertSame($oldPath, $destination->fresh()->image_path);
        Storage::disk('public')->assertExists($oldPath);
    }

    public function test_an_invalid_replacement_preserves_the_original_file_and_record(): void
    {
        $destination = $this->destinationWithImage();
        $oldPath = $destination->image_path;
        $originalName = $destination->name;
        $this->actingAs($destination->agency->owner)
            ->put(route('agent.destinations.update', $destination), $this->details([
                'image' => $this->realUpload('photo.jpg', 'Invalid image'),
            ]))->assertSessionHasErrors('image');

        $this->assertSame($oldPath, $destination->fresh()->image_path);
        $this->assertSame($originalName, $destination->fresh()->name);
        Storage::disk('public')->assertExists($oldPath);
        $this->assertCount(1, Storage::disk('public')->allFiles());
    }

    public function test_deleting_a_destination_removes_its_image(): void
    {
        $destination = $this->destinationWithImage();
        $path = $destination->image_path;
        $this->actingAs($destination->agency->owner)
            ->delete(route('agent.destinations.destroy', $destination))->assertSessionHas('success');

        $this->assertModelMissing($destination);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_a_booking_blocking_deletion_also_preserves_the_image(): void
    {
        $destination = $this->destinationWithImage();
        $departure = Departure::factory()->for($destination)->create();
        Booking::factory()->for($departure)->create();
        $this->actingAs($destination->agency->owner)
            ->delete(route('agent.destinations.destroy', $destination))->assertSessionHas('error');

        $this->assertModelExists($destination);
        Storage::disk('public')->assertExists($destination->image_path);
    }

    public function test_another_agency_cannot_replace_or_delete_the_image(): void
    {
        $destination = $this->destinationWithImage();
        $oldPath = $destination->image_path;
        $this->actingAs(TravelAgency::factory()->create()->owner)
            ->put(route('agent.destinations.update', $destination), $this->details([
                'image' => UploadedFile::fake()->image('replacement.png'),
            ]))->assertForbidden();
        $this->delete(route('agent.destinations.destroy', $destination))->assertForbidden();

        $this->assertSame($oldPath, $destination->fresh()->image_path);
        Storage::disk('public')->assertExists($oldPath);
        $this->assertCount(1, Storage::disk('public')->allFiles());
    }

    public function test_customers_and_agents_without_an_agency_cannot_upload(): void
    {
        foreach ([User::factory()->customer()->create(), User::factory()->agent()->create()] as $user) {
            $this->actingAs($user)->post(route('agent.destinations.store'), $this->details([
                'image' => UploadedFile::fake()->image('photo.png'),
            ]))->assertForbidden();
        }

        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_a_storage_failure_is_reported_without_creating_a_record(): void
    {
        $agency = TravelAgency::factory()->create();
        $disk = Mockery::mock(FilesystemAdapter::class);
        $disk->shouldReceive('putFileAs')->once()->andReturn(false);
        Storage::shouldReceive('disk')->with('public')->andReturn($disk);

        $this->actingAs($agency->owner)->post(route('agent.destinations.store'), $this->details([
            'image' => UploadedFile::fake()->image('photo.png'),
        ]))->assertSessionHasErrors('image');

        $this->assertSame(0, Destination::count());
    }

    public function test_a_failed_database_create_rolls_back_the_row_and_removes_the_upload(): void
    {
        $agency = TravelAgency::factory()->create();
        Destination::created(fn () => throw new RuntimeException('Simulated database save failure.'));
        $this->withoutExceptionHandling();

        try {
            $this->actingAs($agency->owner)->post(route('agent.destinations.store'), $this->details([
                'image' => UploadedFile::fake()->image('photo.png'),
            ]));
            $this->fail('The simulated save failure was not raised.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulated database save failure.', $exception->getMessage());
        }

        $this->assertSame(0, Destination::count());
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_a_failed_database_update_preserves_the_original_and_removes_the_new_upload(): void
    {
        $destination = $this->destinationWithImage();
        $oldPath = $destination->image_path;
        $oldName = $destination->name;
        Destination::updated(fn () => throw new RuntimeException('Simulated database update failure.'));
        $this->withoutExceptionHandling();

        try {
            $this->actingAs($destination->agency->owner)
                ->put(route('agent.destinations.update', $destination), $this->details([
                    'image' => UploadedFile::fake()->image('replacement.png'),
                ]));
            $this->fail('The simulated update failure was not raised.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulated database update failure.', $exception->getMessage());
        }

        $this->assertSame($oldPath, $destination->fresh()->image_path);
        $this->assertSame($oldName, $destination->fresh()->name);
        Storage::disk('public')->assertExists($oldPath);
        $this->assertCount(1, Storage::disk('public')->allFiles());
    }

    public function test_catalogue_uses_the_public_disk_url_even_when_the_default_disk_is_private(): void
    {
        config(['filesystems.default' => 'local', 'filesystems.disks.local.url' => 'https://private.invalid']);
        $destination = $this->destinationWithImage();
        $destination->update(['status' => 'published']);

        $this->get('/')->assertOk()
            ->assertSee(Storage::disk('public')->url($destination->image_path), false)
            ->assertDontSee('https://private.invalid');
    }
}
