<?php

namespace Drupal\ai_social_posts\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Entity type hook implementations for ai_social_posts.
 *
 * Keep this class free of dependencies. Drupal invokes these hooks while the
 * entity type manager is still collecting its definitions, so a service that
 * needs the entity type manager causes a circular reference on Drupal 10.
 */
class AiSocialPostsEntityTypeHooks {

  /**
   * Implements hook_entity_type_build().
   */
  #[Hook('entity_type_build')]
  public function entityTypeBuild(array &$entity_types) {
    /** @var \Drupal\Core\Entity\EntityTypeInterface[] $entity_types */
    if (isset($entity_types['ai_social_post'])) {
      // Set the admin route for the entity type.
      $entity_types['ai_social_post']->set('admin_permission', 'administer ai_social_post entity');
      // Ensure all link templates are properly set.
      $entity_types['ai_social_post']->setLinkTemplate('add-page', '/ai_social_post/add');
      $entity_types['ai_social_post']->setLinkTemplate('collection', '/admin/content/ai-social-posts');
      // Ensure all routes are marked as admin routes.
      $entity_types['ai_social_post']->set('route_provider', [
        'html' => 'Drupal\Core\Entity\Routing\AdminHtmlRouteProvider',
      ]);
    }
  }

}
