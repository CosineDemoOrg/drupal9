<?php

namespace Drupal\ticketing_checkout\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\DependencyInjection\ContainerInterface;

class TicketingController extends ControllerBase {

  public static function create(ContainerInterface $container) {
    return new static();
  }

  public function events() {
    $events = [
      [
        'id' => 'spring-fest',
        'name' => 'Spring Music Fest',
        'date' => '2025-04-20',
        'location' => 'City Park Amphitheater',
        'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff50?w=1200&q=80&auto=format&fit=crop',
      ],
      [
        'id' => 'tech-conf',
        'name' => 'Tech Conference 2025',
        'date' => '2025-05-12',
        'location' => 'Downtown Convention Center',
        'image' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=1200&q=80&auto=format&fit=crop',
      ],
      [
        'id' => 'art-expo',
        'name' => 'Modern Art Expo',
        'date' => '2025-06-02',
        'location' => 'Museum of Contemporary Arts',
        'image' => 'https://images.unsplash.com/photo-1520975922284-5f5730330b8c?w=1200&q=80&auto=format&fit=crop',
      ],
    ];

    return [
      '#theme' => 'ticketing_checkout_events',
      '#events' => $events,
    ];
  }

  public function ticketSelect($event) {
    $event_map = [
      'spring-fest' => [
        'name' => 'Spring Music Fest',
        'date' => '2025-04-20',
        'location' => 'City Park Amphitheater',
      ],
      'tech-conf' => [
        'name' => 'Tech Conference 2025',
        'date' => '2025-05-12',
        'location' => 'Downtown Convention Center',
      ],
      'art-expo' => [
        'name' => 'Modern Art Expo',
        'date' => '2025-06-02',
        'location' => 'Museum of Contemporary Arts',
      ],
    ];

    $event_info = $event_map[$event] ?? [
      'name' => 'Unknown Event',
      'date' => '',
      'location' => '',
    ];

    $ticket_types = [
      ['id' => 'general', 'name' => 'General Admission', 'price' => 49.00, 'description' => 'Access to main stage.'],
      ['id' => 'vip', 'name' => 'VIP', 'price' => 149.00, 'description' => 'Front-row seating, lounge access.'],
      ['id' => 'student', 'name' => 'Student', 'price' => 29.00, 'description' => 'Valid student ID required.'],
    ];

    return [
      '#theme' => 'ticketing_checkout_select',
      '#event_id' => $event,
      '#event' => $event_info,
      '#ticket_types' => $ticket_types,
    ];
  }

  public function checkout($event, Request $request) {
    $selected = [
      'event_id' => $event,
      'items' => [
        ['type' => 'General Admission', 'qty' => 2, 'unit_price' => 49.00],
        ['type' => 'VIP', 'qty' => 1, 'unit_price' => 149.00],
      ],
    ];
    $subtotal = 0;
    foreach ($selected['items'] as $item) {
      $subtotal += $item['qty'] * $item['unit_price'];
    }
    $fees = round($subtotal * 0.1, 2);
    $total = $subtotal + $fees;

    return [
      '#theme' => 'ticketing_checkout_checkout',
      '#selected' => $selected,
      '#subtotal' => $subtotal,
      '#fees' => $fees,
      '#total' => $total,
    ];
  }

  public function confirmation($order) {
    $order_info = [
      'order_id' => $order,
      'status' => 'Confirmed',
      'email' => 'customer@example.com',
      'items' => [
        ['type' => 'General Admission', 'qty' => 2, 'unit_price' => 49.00],
        ['type' => 'VIP', 'qty' => 1, 'unit_price' => 149.00],
      ],
      'total' => 247.80,
    ];

    return [
      '#theme' => 'ticketing_checkout_confirmation',
      '#order' => $order_info,
    ];
  }

  public function orders() {
    $orders = [
      [
        'order_id' => 'INV-10001',
        'event' => 'Spring Music Fest',
        'date' => '2025-04-20',
        'total' => 98.00,
        'status' => 'Confirmed',
      ],
      [
        'order_id' => 'INV-10002',
        'event' => 'Tech Conference 2025',
        'date' => '2025-05-12',
        'total' => 149.00,
        'status' => 'Pending',
      ],
      [
        'order_id' => 'INV-10003',
        'event' => 'Modern Art Expo',
        'date' => '2025-06-02',
        'total' => 49.00,
        'status' => 'Cancelled',
      ],
    ];

    return [
      '#theme' => 'ticketing_checkout_orders',
      '#orders' => $orders,
    ];
  }

}