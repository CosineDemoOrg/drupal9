<?php

namespace Drupal\ticketing\Entity;

use Drupal\Core\Config\Entity\ConfigEntityBase;

/**
 * Defines the SeatMap config entity.
 *
 * @ConfigEntityType(
 *   id = "seatmap",
 *   label = @Translation("Seat map"),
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
 *   config_prefix = "seatmap",
 *   bundle_of = "",
 *   entity_keys = {
 *     "id" = "id",
 *     "label" = "label",
 *     "status" = "status"
 *   },
 *   links = {
 *     "collection" = "/admin/structure/ticketing/seatmaps",
 *     "canonical" = "/admin/structure/ticketing/seatmaps/{seatmap}",
 *     "add-form" = "/admin/structure/ticketing/seatmaps/add",
 *     "edit-form" = "/admin/structure/ticketing/seatmaps/{seatmap}/edit",
 *     "delete-form" = "/admin/structure/ticketing/seatmaps/{seatmap}/delete"
 *   },
 *   config_export = {
 *     "id",
 *     "label",
 *     "status",
 *     "venue",
 *     "version",
 *     "layout_type",
 *     "layout_data"
 *   }
 * )
 */
class SeatMap extends ConfigEntityBase {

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
   * Venue name or identifier.
   *
   * @var string
   */
  protected $venue = '';

  /**
   * Version string.
   *
   * @var string
   */
  protected $version = 'v1';

  /**
   * Layout type (assigned, ga, hybrid).
   *
   * @var string
   */
  protected $layout_type = 'assigned';

  /**
   * Layout data (JSON or external reference).
   *
   * @var string
   */
  protected $layout_data = '';

}