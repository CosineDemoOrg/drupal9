<?php

namespace Drupal\ticketing\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;

/**
 * Defines the Show content entity.
 *
 * @ContentEntityType(
 *   id = "show",
 *   label = @Translation("Show"),
 *   handlers = {
 *     "list_builder" = "Drupal\Core\Entity\EntityListBuilder",
 *     "form" = {
 *       "add" = "Drupal\Core\Entity\ContentEntityForm",
 *       "edit" = "Drupal\Core\Entity\ContentEntityForm",
 *       "delete" = "Drupal\Core\Entity\ContentEntityDeleteForm"
 *     },
 *     "route_provider" = {
 *       "html" = "Drupal\Core\Entity\Routing\AdminHtmlRouteProvider"
 *     }
 *   },
 *   admin_permission = "administer ticketing",
 *   base_table = "show",
 *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "label" = "title"
 *   },
 *   links = {
 *     "canonical" = "/admin/structure/ticketing/shows/{show}",
 *     "add-form" = "/admin/structure/ticketing/shows/add",
 *     "edit-form" = "/admin/structure/ticketing/shows/{show}/edit",
 *     "delete-form" = "/admin/structure/ticketing/shows/{show}/delete",
 *     "collection" = "/admin/structure/ticketing/shows"
 *   }
 * )
 */
class Show extends ContentEntityBase {

  /**
   * Defines base fields.
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['title'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Title'))
      ->setRequired(TRUE)
      ->setSettings([
        'max_length' => 255,
      ]);

    $fields['venue'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Venue'))
      ->setSettings([
        'max_length' => 255,
      ]);

    $fields['seatmap'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Seat map'))
      ->setSetting('target_type', 'seatmap');

    $fields['start_time'] = BaseFieldDefinition::create('timestamp')
      ->setLabel(t('Start time'))
      ->setRequired(TRUE);

    $fields['end_time'] = BaseFieldDefinition::create('timestamp')
      ->setLabel(t('End time'))
      ->setRequired(FALSE);

    $fields['status'] = BaseFieldDefinition::create('list_string')
      ->setLabel(t('Status'))
      ->setSettings([
        'allowed_values' => [
          'scheduled' => 'Scheduled',
          'onsale' => 'On sale',
          'closed' => 'Sales closed',
          'canceled' => 'Canceled',
        ],
      ])
      ->setDefaultValue('scheduled');

    return $fields;
  }

}