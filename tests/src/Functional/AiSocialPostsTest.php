<?php

namespace Drupal\Tests\ai_social_posts\Functional;

use Drupal\Tests\BrowserTestBase;
use Drupal\ai_social_posts\Entity\AiSocialPost;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the AI Social Post administration pages.
 *
 * @group ai_social_posts
 */
#[Group('ai_social_posts')]
#[RunTestsInSeparateProcesses]
class AiSocialPostsTest extends BrowserTestBase {

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'ai_social_posts',
    'ai_social_posts_x',
    'node',
    // ckeditor_ai_agent 2.x creates a taxonomy vocabulary on install without
    // declaring a dependency on the taxonomy module.
    'taxonomy',
  ];

  /**
   * Tests the list, add and view pages of AI Social Posts.
   */
  public function testAdminPages(): void {
    $assert = $this->assertSession();
    $admin = $this->drupalCreateUser([
      'access administration pages',
      'access content overview',
      'administer ai_social_post entity',
      'administer ai_social_post types',
      'view ai_social_post entity',
      'add ai_social_post entity',
      'edit ai_social_post entity',
      'delete ai_social_post entity',
    ]);
    $this->drupalLogin($admin);

    // The post type list shows the type that the submodule provides.
    $this->drupalGet('admin/structure/ai-social-post-types');
    $assert->statusCodeEquals(200);
    $assert->pageTextContains('X');

    // The add page links to the add form of the post type.
    $this->drupalGet('admin/content/ai-social-posts/add');
    $assert->statusCodeEquals(200);
    $this->drupalGet('admin/content/ai-social-posts/add/x_post');
    $assert->statusCodeEquals(200);
    $assert->fieldExists('post[0][value]');

    // A saved post appears in the list with its operations and renders on
    // its own page through the ai_social_post theme hook.
    $post = AiSocialPost::create([
      'type' => 'x_post',
      'user_id' => $admin->id(),
      'post' => [
        'value' => 'Hello from the AI Social Posts test',
        'format' => 'plain_text',
      ],
    ]);
    $post->save();

    $this->drupalGet('admin/content/ai-social-posts');
    $assert->statusCodeEquals(200);
    $assert->pageTextContains('Hello from the AI Social Posts test');
    $assert->linkByHrefExists('admin/content/ai-social-posts/' . $post->id() . '/edit');

    $this->drupalGet('admin/content/ai-social-posts/' . $post->id());
    $assert->statusCodeEquals(200);
    $assert->elementExists('css', 'article.ai-social-post');
    $assert->pageTextContains('Posted on');

    $this->drupalGet('admin/content/ai-social-posts/' . $post->id() . '/edit');
    $assert->statusCodeEquals(200);
    $assert->fieldExists('post[0][value]');
  }

}
