<?php

return [
    'pending_expiration_minutes' => (int) env(
        'BOOKING_PENDING_EXPIRATION_MINUTES',
        30
    ),
];
