<?php

namespace App\Support;

/**
 * TEMPORARY FRONTEND PREVIEW DATA
 *
 * Mirrors the FoundIt domain model (User, Admin, Category, Location, Item, Claim, Recovery, Notification)
 * so Blade views can be developed, tested, and demonstrated before backend Eloquent/API endpoints are wired.
 * Replace each method call in FrontendController with real Eloquent queries / services once backend is ready.
 */
class FoundItMockData
{
    public static function currentUser(): array
    {
        return [
            'id' => 104,
            'full_name' => 'Samuel Adeyemi',
            'email' => 's.adeyemi@university.edu',
            'phone' => '+234 803 412 8890',
            'department' => 'Computer Science',
            'student_id' => 'CSC/2023/0418',
            'initials' => 'SA',
            'is_active' => true,
            'email_verified_at' => '2026-09-14 09:20:00',
            'created_at' => '2026-09-14',
        ];
    }

    public static function currentAdmin(): array
    {
        return [
            'id' => 1,
            'full_name' => 'Dr. Amina Bello',
            'display_name' => 'Amina Bello',
            'email' => 'a.bello@university.edu',
            'phone' => '+234 802 900 1124',
            'role' => 'SUPER',
            'office' => 'Student Affairs — Property Desk',
            'initials' => 'AB',
            'created_at' => '2025-01-10',
        ];
    }

    public static function categories(): array
    {
        return [
            ['id' => 1, 'name' => 'Electronics', 'description' => 'Laptops, phones, tablets, chargers, headphones, and USB drives.', 'items_count' => 28, 'is_active' => true],
            ['id' => 2, 'name' => 'ID Cards & Documents', 'description' => 'Student ID cards, library cards, passports, and official permits.', 'items_count' => 19, 'is_active' => true],
            ['id' => 3, 'name' => 'Bags & Backpacks', 'description' => 'Backpacks, laptop sleeves, totes, and gym bags.', 'items_count' => 14, 'is_active' => true],
            ['id' => 4, 'name' => 'Keys & Access Cards', 'description' => 'Dormitory keys, car keys, padlocks, and key fobs.', 'items_count' => 16, 'is_active' => true],
            ['id' => 5, 'name' => 'Academic Supplies', 'description' => 'Scientific calculators, textbooks, notebooks, and lab coats.', 'items_count' => 11, 'is_active' => true],
            ['id' => 6, 'name' => 'Personal Accessories', 'description' => 'Eyeglasses, watches, water bottles, and umbrellas.', 'items_count' => 15, 'is_active' => true],
            ['id' => 7, 'name' => 'Sports Equipment', 'description' => 'Rackets, footballs, and fitness gear.', 'items_count' => 4, 'is_active' => false],
        ];
    }

    public static function locations(): array
    {
        return [
            ['id' => 1, 'name' => 'Main Campus', 'type' => 'CAMPUS', 'parent_id' => null, 'parent_name' => '—', 'address' => 'University Road, North Gate', 'items_count' => 62, 'is_active' => true],
            ['id' => 2, 'name' => 'Central University Library', 'type' => 'LIBRARY', 'parent_id' => 1, 'parent_name' => 'Main Campus', 'address' => 'Academic Core, Block A', 'items_count' => 24, 'is_active' => true],
            ['id' => 3, 'name' => 'Reading Hall — 2nd Floor', 'type' => 'ROOM', 'parent_id' => 2, 'parent_name' => 'Central University Library', 'address' => 'Library Level 2, East Wing', 'items_count' => 11, 'is_active' => true],
            ['id' => 4, 'name' => 'Faculty of Engineering', 'type' => 'FACULTY', 'parent_id' => 1, 'parent_name' => 'Main Campus', 'address' => 'Engineering Complex', 'items_count' => 18, 'is_active' => true],
            ['id' => 5, 'name' => 'Computer Science Lab 204', 'type' => 'LABORATORY', 'parent_id' => 4, 'parent_name' => 'Faculty of Engineering', 'address' => 'CS Building, 2nd Floor', 'items_count' => 9, 'is_active' => true],
            ['id' => 6, 'name' => 'Faculty of Science', 'type' => 'FACULTY', 'parent_id' => 1, 'parent_name' => 'Main Campus', 'address' => 'Science Quadrangle', 'items_count' => 14, 'is_active' => true],
            ['id' => 7, 'name' => 'Lecture Theatre B (LT-B)', 'type' => 'CLASSROOM', 'parent_id' => 6, 'parent_name' => 'Faculty of Science', 'address' => 'Science Block, Ground Floor', 'items_count' => 8, 'is_active' => true],
            ['id' => 8, 'name' => 'Student Union Building', 'type' => 'BUILDING', 'parent_id' => 1, 'parent_name' => 'Main Campus', 'address' => 'Central Plaza', 'items_count' => 13, 'is_active' => true],
            ['id' => 9, 'name' => 'Cafeteria & Food Court', 'type' => 'PUBLIC_AREA', 'parent_id' => 8, 'parent_name' => 'Student Union Building', 'address' => 'SUB Ground Floor', 'items_count' => 7, 'is_active' => true],
            ['id' => 10, 'name' => 'South Annex Campus', 'type' => 'CAMPUS', 'parent_id' => null, 'parent_name' => '—', 'address' => 'Medical & Law Precinct', 'items_count' => 9, 'is_active' => true],
        ];
    }

    public static function items(): array
    {
        return [
            [
                'id' => 1001,
                'reference' => 'FND-2026-1001',
                'title' => 'Silver 14-inch Laptop in Charcoal Sleeve',
                'type' => 'FOUND',
                'status' => 'OPEN',
                'category_id' => 1,
                'category' => 'Electronics',
                'location_id' => 3,
                'location' => 'Reading Hall — 2nd Floor',
                'location_path' => 'Main Campus / Central University Library / Reading Hall — 2nd Floor',
                'incident_date' => '2026-12-15',
                'reported_at' => '2026-12-15 16:40',
                'reporter_id' => 108,
                'reporter_name' => 'Grace Okafor',
                'photo' => '/images/items/laptop.svg',
                'description' => 'Found left on a study carrel near the east windows after the afternoon reading block. Placed in a dark charcoal padded sleeve with a charger cable tucked in the front pocket.',
                // PRIVATE — NEVER DISPLAYED ON PUBLIC PAGES
                'private_identifying_details' => 'Brand: Dell Latitude 5430. Serial ending in 8K92. Small hexagonal sticker on underside near hinge. Lockscreen shows a mountain sunrise photo.',
            ],
            [
                'id' => 1002,
                'reference' => 'LST-2026-1002',
                'title' => 'University Student ID Card on Teal Lanyard',
                'type' => 'LOST',
                'status' => 'OPEN',
                'category_id' => 2,
                'category' => 'ID Cards & Documents',
                'location_id' => 7,
                'location' => 'Lecture Theatre B (LT-B)',
                'location_path' => 'Main Campus / Faculty of Science / Lecture Theatre B (LT-B)',
                'incident_date' => '2026-12-16',
                'reported_at' => '2026-12-16 11:15',
                'reporter_id' => 104,
                'reporter_name' => 'Samuel Adeyemi',
                'photo' => '/images/items/id-card.svg',
                'description' => 'Misplaced after the 9:00 AM Algorithms lecture. Attached to a woven teal campus lanyard with a clear plastic holder.',
                'private_identifying_details' => 'Matric number CSC/2023/0418. Slight scratch across the barcode on the back. Includes a library access slip inside the pouch.',
            ],
            [
                'id' => 1003,
                'reference' => 'FND-2026-1003',
                'title' => 'Matte Navy Over-Ear Wireless Headphones',
                'type' => 'FOUND',
                'status' => 'UNDER_REVIEW',
                'category_id' => 1,
                'category' => 'Electronics',
                'location_id' => 5,
                'location' => 'Computer Science Lab 204',
                'location_path' => 'Main Campus / Faculty of Engineering / Computer Science Lab 204',
                'incident_date' => '2026-12-14',
                'reported_at' => '2026-12-14 18:05',
                'reporter_id' => 104,
                'reporter_name' => 'Samuel Adeyemi',
                'photo' => '/images/items/headphones.svg',
                'description' => 'Discovered beside workstation 14 after the evening lab practical. Turned in to the lab attendant and logged on FoundIt.',
                'private_identifying_details' => 'Sony WH-1000XM4. Right ear cushion has minor scuff. Bluetooth device name begins with "Ibrahim-".',
            ],
            [
                'id' => 1004,
                'reference' => 'FND-2026-1004',
                'title' => 'Casio Scientific Calculator with Slide Cover',
                'type' => 'FOUND',
                'status' => 'OPEN',
                'category_id' => 5,
                'category' => 'Academic Supplies',
                'location_id' => 7,
                'location' => 'Lecture Theatre B (LT-B)',
                'location_path' => 'Main Campus / Faculty of Science / Lecture Theatre B (LT-B)',
                'incident_date' => '2026-12-16',
                'reported_at' => '2026-12-16 14:20',
                'reporter_id' => 112,
                'reporter_name' => 'Chinedu Eze',
                'photo' => '/images/items/calculator.svg',
                'description' => 'Left on the third row from the front after the Engineering Mathematics tutorial. Functional with hard plastic cover intact.',
                'private_identifying_details' => 'Model fx-991EX ClassWiz. Initials "M.T." etched faintly on the inside of the slide cover.',
            ],
            [
                'id' => 1005,
                'reference' => 'LST-2026-1005',
                'title' => 'Navy Canvas Backpack with Amber Trim',
                'type' => 'LOST',
                'status' => 'MATCHED',
                'category_id' => 3,
                'category' => 'Bags & Backpacks',
                'location_id' => 9,
                'location' => 'Cafeteria & Food Court',
                'location_path' => 'Main Campus / Student Union Building / Cafeteria & Food Court',
                'incident_date' => '2026-12-13',
                'reported_at' => '2026-12-13 15:50',
                'reporter_id' => 115,
                'reporter_name' => 'Fatima Yusuf',
                'photo' => '/images/items/backpack.svg',
                'description' => 'Left near the courtyard seating area during lunch hour. Contains two spiral notebooks and a pencil pouch.',
                'private_identifying_details' => 'Front zipper pull replaced with a small brass ring. Contains a green Organic Chemistry notebook with name inside cover.',
            ],
            [
                'id' => 1006,
                'reference' => 'FND-2026-1006',
                'title' => 'Bunch of 3 Keys with Teal Silicone Tag',
                'type' => 'FOUND',
                'status' => 'OPEN',
                'category_id' => 4,
                'category' => 'Keys & Access Cards',
                'location_id' => 8,
                'location' => 'Student Union Building',
                'location_path' => 'Main Campus / Student Union Building',
                'incident_date' => '2026-12-15',
                'reported_at' => '2026-12-15 10:12',
                'reporter_id' => 109,
                'reporter_name' => 'David Mensah',
                'photo' => '/images/items/keys.svg',
                'description' => 'Picked up near the main entrance notice board of the Student Union Building.',
                'private_identifying_details' => 'One Yale brass key, one silver padlock key, one hostel key stamped "H4-212". Teal tag has phone last 4 digits written on back.',
            ],
            [
                'id' => 1007,
                'reference' => 'FND-2026-1007',
                'title' => 'Insulated Teal Stainless Water Bottle (750ml)',
                'type' => 'FOUND',
                'status' => 'RESOLVED',
                'category_id' => 6,
                'category' => 'Personal Accessories',
                'location_id' => 2,
                'location' => 'Central University Library',
                'location_path' => 'Main Campus / Central University Library',
                'incident_date' => '2026-12-10',
                'reported_at' => '2026-12-10 17:30',
                'reporter_id' => 104,
                'reporter_name' => 'Samuel Adeyemi',
                'photo' => '/images/items/bottle.svg',
                'description' => 'Left on the ground-floor return desk in the Central Library.',
                'private_identifying_details' => 'Small dent near the base; black screw-top lid with carrying loop.',
            ],
            [
                'id' => 1008,
                'reference' => 'LST-2026-1008',
                'title' => 'Dark Rim Prescription Eyeglasses in Case',
                'type' => 'LOST',
                'status' => 'OPEN',
                'category_id' => 6,
                'category' => 'Personal Accessories',
                'location_id' => 5,
                'location' => 'Computer Science Lab 204',
                'location_path' => 'Main Campus / Faculty of Engineering / Computer Science Lab 204',
                'incident_date' => '2026-12-16',
                'reported_at' => '2026-12-16 19:05',
                'reporter_id' => 104,
                'reporter_name' => 'Samuel Adeyemi',
                'photo' => '/images/items/glasses.svg',
                'description' => 'Rectangular dark navy frame glasses inside a hard grey clamshell case. Possibly left near the projector podium.',
                'private_identifying_details' => 'Microfiber cloth inside case has "OptiCare Clinic" printed on it. Right temple hinge slightly loose.',
            ],
        ];
    }

    public static function claims(): array
    {
        return [
            [
                'id' => 501,
                'reference' => 'CLM-2026-0501',
                'item_id' => 1003,
                'item_reference' => 'FND-2026-1003',
                'item_title' => 'Matte Navy Over-Ear Wireless Headphones',
                'item_photo' => '/images/items/headphones.svg',
                'item_location' => 'Computer Science Lab 204',
                'item_private_details' => 'Sony WH-1000XM4. Right ear cushion has minor scuff. Bluetooth device name begins with "Ibrahim-".',
                'claimant_id' => 118,
                'claimant_name' => 'Ibrahim Musa',
                'claimant_email' => 'i.musa@university.edu',
                'claimant_phone' => '+234 806 211 9482',
                'ownership_evidence' => 'These are my Sony WH-1000XM4 headphones. When powered on, they pair as "Ibrahim-XM4". The right ear cup cushion has a small scuff from my backpack zipper, and I still have the original purchase receipt from August 2025.',
                'status' => 'PENDING',
                'submitted_at' => '2026-12-15 09:30',
                'reviewed_at' => null,
                'admin_notes' => '',
                'recovery_recorded' => false,
            ],
            [
                'id' => 502,
                'reference' => 'CLM-2026-0502',
                'item_id' => 1001,
                'item_reference' => 'FND-2026-1001',
                'item_title' => 'Silver 14-inch Laptop in Charcoal Sleeve',
                'item_photo' => '/images/items/laptop.svg',
                'item_location' => 'Reading Hall — 2nd Floor',
                'item_private_details' => 'Brand: Dell Latitude 5430. Serial ending in 8K92. Small hexagonal sticker on underside near hinge. Lockscreen shows a mountain sunrise photo.',
                'claimant_id' => 104,
                'claimant_name' => 'Samuel Adeyemi',
                'claimant_email' => 's.adeyemi@university.edu',
                'claimant_phone' => '+234 803 412 8890',
                'ownership_evidence' => 'It is a Dell Latitude 5430. The serial number ends in 8K92, there is a small hexagonal Linux sticker near the bottom hinge, and the Windows lockscreen wallpaper is a sunrise over mountains. I can unlock it in person at the Property Desk.',
                'status' => 'APPROVED',
                'submitted_at' => '2026-12-15 18:10',
                'reviewed_at' => '2026-12-16 10:15',
                'admin_notes' => 'Ownership details match the private inspection record (serial suffix, sticker placement, and lockscreen). Approved for in-person handover upon presenting Student ID.',
                'recovery_recorded' => false, // Approved, awaiting physical handover!
            ],
            [
                'id' => 503,
                'reference' => 'CLM-2026-0503',
                'item_id' => 1006,
                'item_reference' => 'FND-2026-1006',
                'item_title' => 'Bunch of 3 Keys with Teal Silicone Tag',
                'item_photo' => '/images/items/keys.svg',
                'item_location' => 'Student Union Building',
                'item_private_details' => 'One Yale brass key, one silver padlock key, one hostel key stamped "H4-212". Teal tag has phone last 4 digits written on back.',
                'claimant_id' => 121,
                'claimant_name' => 'Tunde Bakare',
                'claimant_email' => 't.bakare@university.edu',
                'claimant_phone' => '+234 805 771 3019',
                'ownership_evidence' => 'Lost my room keys near the cafeteria. There are 4 silver keys on a black ring.',
                'status' => 'REJECTED',
                'submitted_at' => '2026-12-15 14:40',
                'reviewed_at' => '2026-12-16 08:50',
                'admin_notes' => 'Description does not match the item on record (incorrect key count, key types, and tag color).',
                'recovery_recorded' => false,
            ],
            [
                'id' => 504,
                'reference' => 'CLM-2026-0504',
                'item_id' => 1007,
                'item_reference' => 'FND-2026-1007',
                'item_title' => 'Insulated Teal Stainless Water Bottle (750ml)',
                'item_photo' => '/images/items/bottle.svg',
                'item_location' => 'Central University Library',
                'item_private_details' => 'Small dent near the base; black screw-top lid with carrying loop.',
                'claimant_id' => 104,
                'claimant_name' => 'Samuel Adeyemi',
                'claimant_email' => 's.adeyemi@university.edu',
                'claimant_phone' => '+234 803 412 8890',
                'ownership_evidence' => 'My teal 750ml bottle has a noticeable small dent right near the bottom rim and a matte black screw cap with a carry loop.',
                'status' => 'APPROVED',
                'submitted_at' => '2026-12-11 08:20',
                'reviewed_at' => '2026-12-11 11:05',
                'admin_notes' => 'Verified against physical item at the Library desk.',
                'recovery_recorded' => true,
            ],
            [
                'id' => 505,
                'reference' => 'CLM-2026-0505',
                'item_id' => 1004,
                'item_reference' => 'FND-2026-1004',
                'item_title' => 'Casio Scientific Calculator with Slide Cover',
                'item_photo' => '/images/items/calculator.svg',
                'item_location' => 'Lecture Theatre B (LT-B)',
                'item_private_details' => 'Model fx-991EX ClassWiz. Initials "M.T." etched faintly on the inside of the slide cover.',
                'claimant_id' => 104,
                'claimant_name' => 'Samuel Adeyemi',
                'claimant_email' => 's.adeyemi@university.edu',
                'claimant_phone' => '+234 803 412 8890',
                'ownership_evidence' => 'Submitted by mistake — found my own calculator in my study desk drawer.',
                'status' => 'CANCELLED',
                'submitted_at' => '2026-12-16 15:00',
                'reviewed_at' => null,
                'admin_notes' => 'Cancelled by claimant prior to administrative review.',
                'recovery_recorded' => false,
            ],
        ];
    }

    public static function recoveries(): array
    {
        return [
            [
                'id' => 301,
                'handover_reference' => 'REC-2026-0301',
                'item_reference' => 'FND-2026-1007',
                'item_title' => 'Insulated Teal Stainless Water Bottle (750ml)',
                'claim_reference' => 'CLM-2026-0504',
                'claimant_name' => 'Samuel Adeyemi',
                'claimant_email' => 's.adeyemi@university.edu',
                'admin_name' => 'Dr. Amina Bello',
                'recovered_at' => '2026-12-11 14:35',
                'handover_notes' => 'Claimant presented valid Student ID (CSC/2023/0418) and signed the physical property release register at Student Affairs Desk.',
            ],
            [
                'id' => 302,
                'handover_reference' => 'REC-2026-0302',
                'item_reference' => 'FND-2026-0988',
                'item_title' => 'Black Leather Bi-Fold Wallet',
                'claim_reference' => 'CLM-2026-0489',
                'claimant_name' => 'Zainab Lawal',
                'claimant_email' => 'z.lawal@university.edu',
                'admin_name' => 'Mr. Kelvin Osei',
                'recovered_at' => '2026-12-09 16:10',
                'handover_notes' => 'Verified contents and campus ID inside wallet. Handed over in person with dual confirmation.',
            ],
            [
                'id' => 303,
                'handover_reference' => 'REC-2026-0303',
                'item_reference' => 'FND-2026-0974',
                'item_title' => 'USB-C 65W Laptop Power Adapter',
                'claim_reference' => 'CLM-2026-0472',
                'claimant_name' => 'Chinedu Eze',
                'claimant_email' => 'c.eze@university.edu',
                'admin_name' => 'Dr. Amina Bello',
                'recovered_at' => '2026-12-06 11:45',
                'handover_notes' => 'Serial tag on power brick matched claimant photograph. Signed release completed.',
            ],
        ];
    }

    public static function users(): array
    {
        return [
            ['id' => 104, 'full_name' => 'Samuel Adeyemi', 'email' => 's.adeyemi@university.edu', 'phone' => '+234 803 412 8890', 'department' => 'Computer Science', 'reports_count' => 4, 'claims_count' => 3, 'is_active' => true, 'joined_at' => '2026-09-14'],
            ['id' => 108, 'full_name' => 'Grace Okafor', 'email' => 'g.okafor@university.edu', 'phone' => '+234 809 341 5520', 'department' => 'Library & Information Science', 'reports_count' => 3, 'claims_count' => 0, 'is_active' => true, 'joined_at' => '2026-09-18'],
            ['id' => 109, 'full_name' => 'David Mensah', 'email' => 'd.mensah@university.edu', 'phone' => '+234 802 558 1190', 'department' => 'Mechanical Engineering', 'reports_count' => 2, 'claims_count' => 1, 'is_active' => true, 'joined_at' => '2026-10-02'],
            ['id' => 112, 'full_name' => 'Chinedu Eze', 'email' => 'c.eze@university.edu', 'phone' => '+234 807 190 4431', 'department' => 'Electrical Engineering', 'reports_count' => 2, 'claims_count' => 1, 'is_active' => true, 'joined_at' => '2026-10-11'],
            ['id' => 115, 'full_name' => 'Fatima Yusuf', 'email' => 'f.yusuf@university.edu', 'phone' => '+234 803 662 9812', 'department' => 'Biochemistry', 'reports_count' => 1, 'claims_count' => 1, 'is_active' => true, 'joined_at' => '2026-10-20'],
            ['id' => 118, 'full_name' => 'Ibrahim Musa', 'email' => 'i.musa@university.edu', 'phone' => '+234 806 211 9482', 'department' => 'Software Engineering', 'reports_count' => 1, 'claims_count' => 1, 'is_active' => true, 'joined_at' => '2026-11-04'],
            ['id' => 121, 'full_name' => 'Tunde Bakare', 'email' => 't.bakare@university.edu', 'phone' => '+234 805 771 3019', 'department' => 'Economics', 'reports_count' => 0, 'claims_count' => 2, 'is_active' => false, 'joined_at' => '2026-11-15'],
        ];
    }

    public static function userNotifications(): array
    {
        return [
            ['id' => 1, 'title' => 'Ownership Claim Approved', 'message' => 'Your claim CLM-2026-0502 for "Silver 14-inch Laptop in Charcoal Sleeve" has been approved. Please visit the Student Affairs Property Desk with your Student ID to complete physical handover.', 'type' => 'EMAIL', 'is_read' => false, 'created_at' => '2 hours ago'],
            ['id' => 2, 'title' => 'Potential Match Detected', 'message' => 'A newly reported found item in Lecture Theatre B shares location and category details with your lost report LST-2026-1002.', 'type' => 'IN_APP', 'is_read' => false, 'created_at' => '5 hours ago'],
            ['id' => 3, 'title' => 'Report Published Successfully', 'message' => 'Your lost item report "Dark Rim Prescription Eyeglasses in Case" (LST-2026-1008) is now active and searchable.', 'type' => 'IN_APP', 'is_read' => true, 'created_at' => 'Yesterday'],
            ['id' => 4, 'title' => 'Recovery Handover Confirmed', 'message' => 'Recovery REC-2026-0301 for "Insulated Teal Stainless Water Bottle" has been officially recorded.', 'type' => 'EMAIL', 'is_read' => true, 'created_at' => 'Dec 11, 2026'],
        ];
    }

    public static function adminNotifications(): array
    {
        return [
            ['id' => 11, 'title' => 'New Ownership Claim Submitted', 'message' => 'Ibrahim Musa submitted claim CLM-2026-0501 for Matte Navy Over-Ear Wireless Headphones (FND-2026-1003).', 'type' => 'IN_APP', 'is_read' => false, 'created_at' => '35 minutes ago'],
            ['id' => 12, 'title' => 'Approved Claim Awaiting Handover', 'message' => 'Claim CLM-2026-0502 (Silver 14-inch Laptop) was approved 24 hours ago and has not yet been recorded as physically handed over.', 'type' => 'EMAIL', 'is_read' => false, 'created_at' => '3 hours ago'],
            ['id' => 13, 'title' => 'High-Value Found Item Logged', 'message' => 'Grace Okafor reported a found laptop in Central University Library (FND-2026-1001).', 'type' => 'IN_APP', 'is_read' => true, 'created_at' => 'Dec 15, 2026'],
            ['id' => 14, 'title' => 'User Account Deactivated', 'message' => 'Account for Tunde Bakare was deactivated following repeated unsubstantiated claim attempts.', 'type' => 'IN_APP', 'is_read' => true, 'created_at' => 'Dec 14, 2026'],
        ];
    }

    public static function adminActivity(): array
    {
        return [
            ['action' => 'Approved ownership claim CLM-2026-0502', 'actor' => 'Dr. Amina Bello', 'time' => '2 hours ago', 'tone' => 'teal'],
            ['action' => 'Rejected claim CLM-2026-0503 (evidence mismatch)', 'actor' => 'Dr. Amina Bello', 'time' => '5 hours ago', 'tone' => 'danger'],
            ['action' => 'Recorded physical handover REC-2026-0301', 'actor' => 'Dr. Amina Bello', 'time' => 'Dec 11, 2026', 'tone' => 'teal'],
            ['action' => 'Added child location "Reading Hall — 2nd Floor"', 'actor' => 'Mr. Kelvin Osei', 'time' => 'Dec 10, 2026', 'tone' => 'navy'],
            ['action' => 'Updated item FND-2026-1003 status to UNDER_REVIEW', 'actor' => 'Mr. Kelvin Osei', 'time' => 'Dec 10, 2026', 'tone' => 'amber'],
        ];
    }
}

