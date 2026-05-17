<?php
declare(strict_types=1);

/**
 * Simple demo users storage (no database).
 * - role: "admin" | "anggota"
 *
 * NOTE: For production, move to database and hash passwords.
 */

return [
    [
        'id' => 1,
        'username' => 'admin',
        'password' => 'admin123',
        'name' => 'Admin Bajak Laut',
        'role' => 'admin',
    ],
    [
        'id' => 2,
        'username' => 'anggota',
        'password' => 'anggota123',
        'name' => 'Anggota Bajak Laut',
        'role' => 'anggota',
    ],
];

