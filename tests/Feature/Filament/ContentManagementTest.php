<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\CategoryResource\Pages\CreateCategory;
use App\Filament\Resources\CategoryResource\Pages\EditCategory;
use App\Filament\Resources\CategoryResource\Pages\ListCategories;
use App\Filament\Resources\PostResource\Pages\CreatePost;
use App\Filament\Resources\PostResource\Pages\EditPost;
use App\Filament\Resources\PostResource\Pages\ListPosts;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteAction as TableDeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->actingAs($this->admin);
    }

    public function test_every_page_renders(): void
    {
        $post = Post::factory()->create();

        foreach (['/categories', '/categories/create', "/categories/{$post->CategoryId}/edit", '/posts', '/posts/create', "/posts/{$post->PostId}/edit"] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_category_can_be_created_and_slug_follows_the_name(): void
    {
        Livewire::test(CreateCategory::class)
            ->fillForm(['Name' => 'Company News'])
            ->assertFormSet(['Slug' => 'company-news'])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect('/categories');

        $category = Category::where('Slug', 'company-news')->sole();
        $this->assertSame($this->admin->UserId, $category->CreatedBy);
    }

    public function test_category_update_keeps_the_slug_and_records_the_editor(): void
    {
        $category = Category::factory()->create(['Slug' => 'original']);

        Livewire::test(EditCategory::class, ['record' => $category->CategoryId])
            ->fillForm(['Name' => 'Renamed'])
            ->call('save')
            ->assertHasNoFormErrors();

        $category->refresh();
        $this->assertSame('Renamed', $category->Name);
        $this->assertSame('original', $category->Slug);
        $this->assertSame($this->admin->UserId, $category->UpdatedBy);
    }

    public function test_category_name_must_be_unique(): void
    {
        $category = Category::factory()->create();

        Livewire::test(CreateCategory::class)
            ->fillForm(['Name' => $category->Name])
            ->call('create')
            ->assertHasFormErrors(['Name' => 'unique']);
    }

    public function test_category_with_posts_cannot_be_deleted(): void
    {
        $category = Post::factory()->create()->category;
        $empty = Category::factory()->create();

        Livewire::test(ListCategories::class)
            ->callTableAction(TableDeleteAction::class, $category)
            ->assertNotified('Deletion failed')
            ->callTableAction(TableDeleteAction::class, $empty);
        Livewire::test(EditCategory::class, ['record' => $category->CategoryId])
            ->callAction(DeleteAction::class)
            ->assertNotified('Deletion failed');

        $this->assertModelExists($category);
        $this->assertModelMissing($empty);
    }

    public function test_draft_post_can_be_created(): void
    {
        $category = Category::factory()->create();

        Livewire::test(CreatePost::class)
            ->fillForm(['Title' => 'Hello World', 'Slug' => 'hello-world', 'CategoryId' => $category->CategoryId, 'Content' => '<p>Hi</p>'])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect('/posts');

        $post = Post::where('Slug', 'hello-world')->sole();
        $this->assertSame('draft', $post->Status);
        $this->assertNull($post->PublishedAt);
        $this->assertTrue($post->createdByUser->is($this->admin));
    }

    public function test_post_needs_a_title_category_and_content(): void
    {
        Livewire::test(CreatePost::class)
            ->call('create')
            ->assertHasFormErrors(['Title' => 'required', 'CategoryId' => 'required', 'Content' => 'required']);
    }

    public function test_publish_date_is_set_once_and_cleared_when_unpublished(): void
    {
        $post = Post::factory()->create();
        $save = fn (array $data) => Livewire::test(EditPost::class, ['record' => $post->PostId])
            ->fillForm($data)
            ->call('save')
            ->assertHasNoFormErrors();

        $this->travelTo('2026-01-01 10:00:00');
        $save(['Status' => 'published']);
        $this->travelTo('2026-02-01 10:00:00');
        $save(['Title' => 'Changed']);
        $this->assertSame('2026-01-01', $post->fresh()->PublishedAt->toDateString());

        $save(['Status' => 'draft']);
        $this->assertNull($post->fresh()->PublishedAt);
    }

    public function test_image_is_stored_replaced_and_removed_with_the_post(): void
    {
        Storage::fake('public');
        $post = Post::factory()->create();
        $upload = fn () => Livewire::test(EditPost::class, ['record' => $post->PostId])
            ->fillForm(['FeaturedImage' => [$this->png()]])
            ->call('save')
            ->assertHasNoFormErrors();

        $upload();
        $first = $post->fresh()->FeaturedImage;
        $this->assertStringStartsWith('posts/', $first);
        Storage::disk('public')->assertExists($first);

        Livewire::test(EditPost::class, ['record' => $post->PostId])
            ->fillForm(['Title' => 'Same image'])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertSame($first, $post->fresh()->FeaturedImage);
        Storage::disk('public')->assertExists($first);

        $upload();
        $second = $post->fresh()->FeaturedImage;
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);

        $post->fresh()->delete();
        Storage::disk('public')->assertMissing($second);
    }

    public function test_only_images_up_to_five_megabytes_are_accepted(): void
    {
        Storage::fake('public');
        $post = Post::factory()->create();
        $files = [
            UploadedFile::fake()->createWithContent('image.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'),
            UploadedFile::fake()->createWithContent('notes.txt', 'text'),
            $this->png(str_repeat('0', 5 * 1024 * 1024)),
        ];

        foreach ($files as $file) {
            Livewire::test(EditPost::class, ['record' => $post->PostId])
                ->fillForm(['FeaturedImage' => [$file]])
                ->call('save')
                ->assertHasFormErrors(['FeaturedImage']);
        }

        $this->assertNull($post->fresh()->FeaturedImage);
    }

    /**
     * A real 1x1 PNG, because UploadedFile::fake()->image() needs the GD extension.
     */
    private function png(string $padding = ''): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent('image.png', $png.$padding);
    }

    public function test_posts_can_be_searched_and_filtered(): void
    {
        $draft = Post::factory()->create(['Title' => 'Alpha']);
        $published = Post::factory()->create(['Title' => 'Beta', 'Status' => 'published']);

        Livewire::test(ListPosts::class)
            ->searchTable('Alpha')
            ->assertCanSeeTableRecords([$draft])
            ->assertCanNotSeeTableRecords([$published])
            ->searchTable('')
            ->filterTable('Status', 'published')
            ->assertCanSeeTableRecords([$published])
            ->assertCanNotSeeTableRecords([$draft])
            ->resetTableFilters()
            ->filterTable('CategoryId', $draft->CategoryId)
            ->assertCanSeeTableRecords([$draft])
            ->assertCanNotSeeTableRecords([$published]);
    }
}
