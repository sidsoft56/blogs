<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_lists_only_published_posts(): void
    {
        $user = User::factory()->create();

        Post::create([
            'user_id' => $user->id,
            'title' => 'Published Post',
            'body' => 'Published body',
            'is_published' => true,
        ]);

        Post::create([
            'user_id' => $user->id,
            'title' => 'Draft Post',
            'body' => 'Draft body',
            'is_published' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Published Post')
            ->assertDontSee('Draft Post');
    }

    public function test_post_slug_is_auto_generated_and_unique(): void
    {
        $user = User::factory()->create();

        $first = Post::create(['user_id' => $user->id, 'title' => 'Hello World', 'body' => 'Body']);
        $second = Post::create(['user_id' => $user->id, 'title' => 'Hello World', 'body' => 'Body']);

        $this->assertSame('hello-world', $first->slug);
        $this->assertSame('hello-world-2', $second->slug);
    }

    public function test_guest_can_toggle_like_and_duplicates_are_prevented(): void
    {
        $post = Post::create([
            'user_id' => User::factory()->create()->id,
            'title' => 'Likeable',
            'body' => 'Body',
        ]);

        $this->postJson(route('blog.like', $post))
            ->assertOk()
            ->assertJson(['liked' => true, 'likes_count' => 1]);

        $this->assertDatabaseCount('likes', 1);

        $this->postJson(route('blog.like', $post))
            ->assertOk()
            ->assertJson(['liked' => false, 'likes_count' => 0]);

        $this->assertDatabaseCount('likes', 0);
    }

    public function test_guest_and_authenticated_users_can_comment(): void
    {
        $post = Post::create([
            'user_id' => User::factory()->create()->id,
            'title' => 'Commentable',
            'body' => 'Body',
        ]);

        $this->post(route('blog.comments.store', $post), [
            'guest_name' => 'Guest User',
            'body' => 'Nice post!',
        ])->assertRedirect();

        $this->assertDatabaseHas('comments', ['guest_name' => 'Guest User', 'user_id' => null]);

        $user = User::factory()->create();

        $this->actingAs($user)->post(route('blog.comments.store', $post), [
            'body' => 'Member comment',
        ])->assertRedirect();

        $this->assertDatabaseHas('comments', ['body' => 'Member comment', 'user_id' => $user->id]);
    }

    public function test_guest_comment_requires_name(): void
    {
        $post = Post::create([
            'user_id' => User::factory()->create()->id,
            'title' => 'Post',
            'body' => 'Body',
        ]);

        $this->post(route('blog.comments.store', $post), ['body' => 'Missing name'])
            ->assertSessionHasErrors('guest_name');
    }

    public function test_contact_form_stores_message_and_honeypot_is_ignored(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Jane',
            'email' => 'jane@example.com',
            'subject' => 'Hello',
            'message' => 'Can we talk?',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseCount('contact_messages', 1);

        $this->post(route('contact.store'), [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'message' => 'Spam',
            'website' => 'https://spam.example',
        ])->assertRedirect();

        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_draft_post_is_hidden_from_guests_but_visible_to_admin(): void
    {
        $post = Post::create([
            'user_id' => User::factory()->create()->id,
            'title' => 'Secret Draft',
            'body' => 'Body',
            'is_published' => false,
        ]);

        $this->get(route('blog.show', $post))->assertNotFound();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get(route('blog.show', $post))->assertOk();
    }

    public function test_admin_middleware_blocks_guests_and_non_admins(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_admin_can_create_post_with_image_and_delete_removes_file(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Uploaded Post',
            'body' => 'Post body',
            'is_published' => '1',
            'image' => UploadedFile::fake()->image('featured.jpg'),
        ]);

        $response->assertRedirect(route('admin.posts.index'));

        $post = Post::firstOrFail();
        $this->assertNotNull($post->image_path);
        Storage::disk('public')->assertExists($post->image_path);

        $this->actingAs($admin)->delete(route('admin.posts.destroy', $post))->assertRedirect(route('admin.posts.index'));
        Storage::disk('public')->assertMissing($post->image_path);
        $this->assertDatabaseCount('posts', 0);
    }

    public function test_admin_can_manage_comments_and_messages(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $post = Post::create(['user_id' => $admin->id, 'title' => 'Post', 'body' => 'Body']);
        $comment = Comment::create(['post_id' => $post->id, 'guest_name' => 'Spammer', 'body' => 'Spam']);

        $this->actingAs($admin)->get(route('admin.comments.index'))->assertOk();
        $this->actingAs($admin)->delete(route('admin.comments.destroy', $comment))->assertRedirect();
        $this->assertDatabaseCount('comments', 0);

        $message = ContactMessage::create([
            'name' => 'Jane',
            'email' => 'jane@example.com',
            'message' => 'Hello',
        ]);

        $this->actingAs($admin)->get(route('admin.messages.index'))->assertOk();
        $this->actingAs($admin)->patch(route('admin.messages.read', $message))->assertRedirect();
        $this->assertTrue($message->fresh()->is_read);

        $this->actingAs($admin)->delete(route('admin.messages.destroy', $message))->assertRedirect();
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_admin_login_redirects_to_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
            'is_admin' => true,
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_language_switch_translates_the_interface(): void
    {
        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('Explore stories that spark curiosity')
            ->assertSee('data-theme-toggle', false);

        $this->get(route('language.switch', 'hi'))->assertRedirect();

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('कहानियों की दुनिया में आपका स्वागत है');

        $this->get(route('language.switch', 'fr'))->assertNotFound();
    }
}
