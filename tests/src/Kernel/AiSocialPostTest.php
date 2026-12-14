<?php

namespace Drupal\Tests\ai_social_posts\Kernel;

use Drupal\KernelTests\KernelTestBase;
use Drupal\ai_social_posts\Entity\AiSocialPost;
use Drupal\ai_social_posts\Entity\AiSocialPostType;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Test basic CRUD operations for our AiSocialPost entity type.
 *
 * @group ai_social_posts
 *
 * @ingroup ai_social_posts
 */
#[Group('ai_social_posts')]
#[RunTestsInSeparateProcesses]
class AiSocialPostTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'ai_social_posts',
    'field',
    'filter',
    'node',
    'system',
    'text',
    'user',
  ];

  /**
   * Basic CRUD operations on a AiSocialPost entity.
   */
  public function testEntity(): void {
    $this->installEntitySchema('user');
    $this->installEntitySchema('node');
    $this->installEntitySchema('ai_social_post');

    AiSocialPostType::create([
      'id' => 'test_post',
      'label' => 'Test post',
    ])->save();

    $entity = AiSocialPost::create([
      'type' => 'test_post',
      'user_id' => 0,
    ]);
    $this->assertNotNull($entity);
    $this->assertEquals(SAVED_NEW, $entity->save());
    $this->assertEquals(SAVED_UPDATED, $entity->setOwnerId(1)->save());
    $entity_id = $entity->id();
    $this->assertNotEmpty($entity_id);

    $loaded = AiSocialPost::load($entity_id);
    $this->assertSame('test_post', $loaded->bundle());
    $this->assertEquals(1, $loaded->getOwnerId());

    $entity->delete();
    $this->assertNull(AiSocialPost::load($entity_id));
  }

}
