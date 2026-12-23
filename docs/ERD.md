# TripDesk database design

## Entity relationship diagram

```mermaid
erDiagram
    USERS ||--o| TRAVEL_AGENCIES : "owns (agent)"
    USERS ||--o{ BOOKINGS : "makes (customer)"
    USERS ||--o{ REVIEWS : "writes (customer)"
    TRAVEL_AGENCIES ||--o{ DESTINATIONS : has
    TRAVEL_AGENCIES ||--o{ PACKAGES : sells
    DESTINATIONS ||--o{ PACKAGES : "featured in"
    PACKAGES ||--o{ ITINERARIES : "day by day"
    PACKAGES ||--o{ ACTIVITIES : "optional extras"
    PACKAGES ||--o{ DEPARTURES : "scheduled on"
    PACKAGES ||--o{ REVIEWS : receives
    DEPARTURES ||--o{ BOOKINGS : "booked for"
    BOOKINGS ||--o{ BOOKING_ACTIVITIES : includes
    ACTIVITIES ||--o{ BOOKING_ACTIVITIES : "chosen in"
    BOOKINGS ||--o| REVIEWS : "reviewed by"

    USERS { bigint id PK
        string email UK
        string role "agent|customer" }
    TRAVEL_AGENCIES { bigint id PK
        bigint user_id FK,UK
        string slug UK }
    DESTINATIONS { bigint id PK
        bigint travel_agency_id FK
        decimal latitude "10,7"
        decimal longitude "10,7" }
    PACKAGES { bigint id PK
        bigint travel_agency_id FK
        bigint destination_id FK
        decimal base_price "10,2"
        string status "draft|published" }
    ITINERARIES { bigint id PK
        bigint package_id FK
        smallint day_number "UK with package" }
    ACTIVITIES { bigint id PK
        bigint package_id FK
        decimal price "10,2" }
    DEPARTURES { bigint id PK
        bigint package_id FK
        date departs_on "UK with package"
        smallint capacity
        smallint seats_taken }
    BOOKINGS { bigint id PK
        string reference UK
        bigint customer_id FK
        bigint departure_id FK
        string status
        string payment_status
        decimal unit_price "10,2 snapshot"
        decimal total_price "12,2 snapshot" }
    BOOKING_ACTIVITIES { bigint id PK
        bigint booking_id FK
        bigint activity_id FK
        decimal unit_price "snapshot"
        decimal line_total }
    REVIEWS { bigint id PK
        bigint booking_id FK,UK
        bigint package_id FK
        bigint customer_id FK
        tinyint rating "1-5" }
```

## Ownership rules

| Record | Owner | Who may manage it |
|---|---|---|
| Travel agency | The agent in `travel_agencies.user_id` (one agency per agent) | That agent only |
| Destination, package, itinerary, activity, departure | The agency reachable through `travel_agency_id` (directly or via the package) | Agents of that agency only |
| Booking | The customer in `customer_id` | The customer reads and cancels their own; the package's agency agent confirms, rejects, completes and records payments |
| Booking activity | Its booking | Written once at booking time |
| Review | The customer in `customer_id` | The customer creates one per completed booking; everyone can read |

Authorization is enforced in policies (Day 3). The database backs it with the rules below.

## Integrity rules

- **Deletes cascade down the catalogue.** Deleting an agency removes its destinations, packages, itineraries, activities and departures.
- **History is protected.** `bookings.customer_id`, `bookings.departure_id`, `booking_activities.activity_id` and `packages.destination_id` use `RESTRICT`, so records with bookings cannot be deleted.
- **Prices are snapshots.** Bookings and booking activities copy prices at booking time, so later package edits never change past bookings. All money columns are `DECIMAL`, never float.
- **Capacity.** `departures.seats_taken` is updated under a row lock (`lockForUpdate`) inside a transaction. It is never allowed to exceed `capacity`.
- **Uniqueness.** One day number per package, one departure per package per date, one activity per booking line, one review per booking, one agency per agent.
- **Enforced in application code, not SQL:** rating range 1-5, status transitions (`BookingStatus::canTransitionTo`), and that a review's booking is completed.
