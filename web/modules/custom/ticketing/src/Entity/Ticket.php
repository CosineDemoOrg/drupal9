<?php

namespace Drupal\ticketing\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;

/**
 * Defines the Ticket content entity.
 *
 * @ContentEntityType(
 *   id = "ticket",
 *   label = @Translation("Ticket"),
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
 *   base_table = "ticket",
 *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "label" = "code"
 *   },
 *   links = {
 *     "canonical" = "/admin/structure/ticketing/tickets/{ticket}",
 *     "add-form" = "/admin/structure/ticketing/tickets/add",
 *     "edit-form" = "/admin/structure/ticketing/tickets/{ticket}/edit",
 *     "delete-form" = "/admin/structure/ticketing/tickets/{ticket}/delete",
 *     "collection" = "/admin/structure/ticketing/tickets"
 *   }
 * )
 */
class Ticket extends ContentEntityBase {

  /**
   * Defines base fields.
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type): array {
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['code'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Code'))
      ->setSettings(['max_length' => 64]);

    $fields['show'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Show'))
      ->setSetting('target_type', 'show')
      ->setRequired(TRUE);

    $fields['seat'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Seat'))
      ->setSetting('target_type', 'seat')
      ->setRequired(FALSE);

    $fields['ticket_type'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Ticket type'))
      ->setSettings(['max_length' => 128]);

    $fields['price'] = BaseFieldDefinition::create('decimal')
      ->setLabel(t('Price'))
      ->setSettings([
        'precision' => 10,
        'scale' => 2,
      ])
      ->setDefaultValue('0.00');

    $fields['status'] = BaseFieldDefinition::create('list_string')
      ->setLabel(t('Status'))
      ->setSettings([
        'allowed_values' => [
          'reserved' => 'Reserved',
          'pending' => 'Pending payment',
          'paid' => 'Paid',
          'checked_in' => 'Checked-in',
          'refunded' => 'Refunded',
          'voided' => 'Voided',
        ],
      ])
      ->setDefaultValue('reserved');

    $fields['hold_expires'] = BaseFieldDefinition::create('timestamp')
      ->setLabel(t('Hold expires'))
      ->setRequired(FALSE);

    return $fields;
  }

}