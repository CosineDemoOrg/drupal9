<?php

namespace Drupal\ticketing\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;

/**
 * Defines the Seat content entity.
 *
 * @ContentEntityType(
 *   id = "seat",
 *   label = @Translation("Seat"),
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
 *   base_table = "seat",
 *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "label" = "label"
 *   },
 *   links = {
 *     "canonical" = "/admin/structure/ticketing/seats/{seat}",
 *     "add-form" = "/admin/structure/ticketing/seats/add",
 *     "edit-form" = "/admin/structure/ticketing/seats/{seat}/edit",
 *     "delete-form" = "/admin/structure/ticketing/seats/{seat}/delete",
 *     "collection" = "/admin/structure/ticketing/seats"
 *   }
 * )
 */
class Seat extends ContentEntityBase {

  /**
   * Defines base fields.
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['label'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Label'))
      ->setSettings(['max_length' => 255]);

    $fields['seatmap'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Seat map'))
      ->setSetting('target_type', 'seatmap');

    $fields['seatgroup'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Seat group'))
      ->setSetting('target_type', 'seatgroup');

    $fields['section'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Section'))
      ->setSettings(['max_length' => 255]);

    $fields['row'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Row'))
      ->setSettings(['max_length' => 64]);

    $fields['number'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Number'))
      ->setSettings(['max_length' => 64]);

    $fields['attributes'] = BaseFieldDefinition::create('string_long')
      ->setLabel(t('Attributes'))
      ->setDescription(t('Comma-separated attributes like wheelchair, aisle, premium'));

    $fields['active'] = BaseFieldDefinition::create('boolean')
      ->setLabel(t('Active'))
      ->setDefaultValue(TRUE);

    return $fields;
  }

}