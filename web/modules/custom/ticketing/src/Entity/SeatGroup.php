<?php

namespace Drupal\ticketing\Entity;

use Drupal\Core\Config\Entity\ConfigEntityBase;

/**
 * Defines the SeatGroup config entity.
 *
 * @ConfigEntityType(
 *   id = "seatgroup",
 *   label = @Translation("Seat group"),
 *   handlers = {
 *     "list_builder" = "Drupal\Core\Entity\EntityListBuilder",
 *     "form" = {
 *       "add" = "Drupal\Core\Entity\EntityForm",
 *       "edit" = "Drupal\Core\Entity\EntityForm",
 *       "delete" = "Drupal\Core\Entity\EntityDeleteForm"
 *     },
 *     "route_provider" = {
 *       "html" = "Drupal\Core\Entity\Routing\AdminHtmlRouteProvider"
 *     }
 *   },
 *   admin_permission = "administer ticketing",
 *   config_prefix = "seatgroup",
 *   entity_keys = {
 *     "id" = "id",
 *     "label" = "label",
 *     "status" = "status"
 *   },
 *   links = {
 *     "collection" = "/admin/structure/ticketing/seatgroups",
 *     "canonical" = "/admin/structure/ticketing/seatgroups/{seatgroup}",
 *     "add-form" = "/admin/structure/ticketing/seatgroups/add",
 *     "edit-form" = "/admin/structure/ticketing/seatgroups/{seatgroup}/edit",
 *     "delete-form" = "/admin/structure/ticketing/seatgroups/{seatgroup}/delete"
 *   },
 *   config_export = {
 *     "id",
 *     "label",
 *     "status",
 *     "seatmap",
 *     "code",
 *     "is_ga",
 *     "ga_capacity"
 *   }
 * )
 */
class SeatGroup extends ConfigEntityBase {

  /**
   * The machine name ID.
   *
   * @var string
   */
  protected $id;

  /**
   * The label.
   *
   * @var string
   */
  protected $label;

  /**
   * Whether enabled.
   *
   * @var bool
   */
  protected $status = true;

  /**
   * Parent seatmap ID.
   *
   * @var string
   */
  protected $seatmap = '';

  /**
   * Code for the group (e.g., Orchestra).
   *
   * @var string
   */
  protected $code = '';

  /**
   * General admission flag.
   *
   * @var bool
   */
  protected $is_ga = false;

  /**
   * Capacity for GA groups.
   *
   * @var int
   */
  protected $ga_capacity = 0;

}