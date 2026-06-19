# Project Report: TurfEase

## 1. Abstract
**TurfEase** is a web-based sports facility booking and management system designed to simplify the process of finding and booking sports turfs. It bridges the gap between turf owners and sports enthusiasts by providing a centralized platform for real-time slot booking, tournament registration, and equipment renting. The system ensures efficient management of resources, dynamic pricing, and seamless user experiences.

## 2. Introduction
In the growing culture of urban sports, finding available play grounds (turfs) is often a manual and tedious process involving phone calls and manual record-keeping. TurfEase automates this by offering an intuitive interface where users can view turf details, check availability, and make secure bookings. Additionally, it supports value-added services like tournament participation and equipment rentals.

## 3. Problem Statement
*   **Manual Booking:** Traditional methods involve calling turf owners to check for open slots, leading to double bookings and miscommunication.
*   **Lack of Information:** Users often lack details about amenities, pricing, and turf quality before visiting.
*   **Inefficient Management:** Turf owners struggle with manual scheduling, payment tracking, and managing peak-hour demand.
*   **Limited Access:** Information regarding local tournaments and equipment rentals is often fragmented.

## 4. Proposed Solution
TurfEase provides a comprehensive solution with the following features:
*   **Real-time Availability:** Users can see live slot status (Booked/Available).
*   **Dynamic Pricing:** Automated calculation of prices based on peak hours, weekends, and membership tiers.
*   **Integrated Ecosystem:** Combines turf booking, tournament registration, and equipment ordering in one portal.
*   **Review System:** Allows users to rate and review turfs to ensure quality and transparency.

## 5. System Modules

### 5.1 User Module
*   **Authentication:** Secure Registration and Login (Role-based).
*   **Dashboard:** View booking history, order status, and notifications.
*   **Profile Management:** Update personal details and password.

### 5.2 Booking Module
*   **Turf Discovery:** Browse turfs with images, amenities, and location.
*   **Slot Selection:** Interactive time-slot selection for specific dates.
*   **Dynamic Pricing Engine:**
    *   **Weekend Surcharge:** Automatic price adjustment for Saturdays and Sundays.
    *   **Peak Hour Logic:** Higher rates for evening slots (e.g., 6 PM - 10 PM).
    *   **Membership Discounts:** Special rates for Gold tier members.
*   **Weather Integration:** Display of weather forecasts for the booking date.

### 5.3 Tournament Module
*   **Listing:** View upcoming and ongoing tournaments.
*   **Registration:** Register teams for tournaments.
*   **Status Tracking:** Track payment and approval status (Pending, Approved, Paid).

### 5.4 Equipment Module
*   **Inventory:** Browse available sports equipment.
*   **Ordering:** Rent or buy equipment directly through the platform.
*   **Stock Management:** Automatic deduction of stock upon ordering and return logic on cancellation.

### 5.5 Admin/Partner Module
*   **Turf Management:** Add/Edit turf details, pricing, and images.
*   **Booking Oversight:** View all bookings and manage cancellations.
*   **Approvals:** Approve tournament registrations.

## 6. Technology Stack

### Frontend
*   **HTML5 & CSS3:** For structure and styling.
*   **JavaScript (Vanilla):** For client-side logic (AJAX, DOM manipulation).
*   **Responsive Design:** Ensures compatibility across mobile and desktop devices.

### Backend
*   **PHP:** Core server-side scripting language.
*   **PDO (PHP Data Objects):** For secure database interactions.

### Database
*   **MySQL:** Relational database management system.

### Tools & Environment
*   **XAMPP:** Local web server environment.
*   **VS Code:** Development IDE.

## 7. Database Design
The system utilizes a relational database with the following key tables:

1.  **`users`**: Stores user credentials, roles (admin/partner/user), and membership details.
2.  **`turfs`**: Stores turf information, location, base price, and ratings.
3.  **`time_slots`**: Manages availability for specific dates and times per turf.
4.  **`bookings`**: Links users to time slots and turfs with status tracking.
5.  **`reviews`**: Stores user ratings and comments for turfs.
6.  **`tournaments`**: Details of sports events.
7.  **`tournament_registrations`**: Tracks team sign-ups and payment status.
8.  **`equipment`**: Inventory of sports gear.
9.  **`equipment_orders`**: Tracks user orders for equipment.
10. **`notifications`**: System alerts for users.

## 8. Implementation Details (Key Code Snippets)

### Dynamic Pricing Logic
The system calculates prices dynamically to maximize revenue and manage demand.
```php
function calculateDynamicPrice($basePrice, $date, $startTime, $membershipTier) {
    $price = $basePrice;
    $isWeekend = (date('N', strtotime($date)) >= 6);
    $hour = intval(date('H', strtotime($startTime)));
    $isPeak = ($hour >= 18 && $hour <= 22);

    if ($isWeekend) $price *= 1.20; // 20% Surcharge
    if ($isPeak) $price *= 1.20;    // 20% Surcharge
    if ($membershipTier === 'gold') $price *= 0.90; // 10% Discount

    return ['total' => round($price, 2)];
}
```

### Slot Generation
Time slots are automatically generated for a date if they don't exist, ensuring the system is always ready for future bookings.
```php
// From book.php
if (!$slotsExist) {
    for ($hour = 6; $hour < 23; $hour++) {
        $startTime = sprintf('%02d:00:00', $hour);
        $endTime = sprintf('%02d:00:00', $hour + 1);
        // Insert into DB...
    }
}
```

## 9. Future Enhancements
*   **Mobile App:** Developing a React Native mobile application (referenced by `sidebar.tsx` components found in the codebase).
*   **Payment Gateway:** Full integration with providers like Razorpay or Stripe.
*   **Social Features:** Team formation and player finder features.

## 10. Conclusion
TurfEase successfully digitizes the sports facility management process. By offering features like dynamic pricing, real-time availability, and a unified platform for turfs, tournaments, and equipment, it provides significant value to both business owners and sports enthusiasts. The modular design allows for easy scalability and future feature additions.