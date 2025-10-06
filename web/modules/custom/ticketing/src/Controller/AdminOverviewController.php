<?php

namespace Drupal\ticketing\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Link;
use Drupal\Core\Url;

/**
 * Admin overview page for Ticketing.
 */
class AdminOverviewController extends ControllerBase {

  /**
   * Overview page with links to entity collections.
   *
   * @return array
   *   Render array.
   */
  public function overview(): array {
    $items = [
      Link::fromTextAndUrl('Seat maps', Url::fromRoute('entity.seatmap.collection'))->toRenderable(),
      Link::fromTextAndUrl('Seat groups', Url::fromRoute('entity.seatgroup.collection'))->toRenderable(),
      Link::fromTextAndUrl('Shows', Url::fromRoute('entity.show.collection'))->toRenderable(),
      Link::fromTextAndUrl('Seats', Url::fromRoute('entity.seat.collection'))->toRenderable(),
      Link::fromTextAndUrl('Tickets', Url::fromRoute('entity.ticket.collection'))->toRenderable(),
    ];

    return [
      '#theme' => 'item_list',
      '#title' => $this->t('Ticketing administration'),
      '#items' => $items,
    ];
  }

}