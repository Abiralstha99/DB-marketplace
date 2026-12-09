-- CS360 Campus Marketplace sample data. Import after schema.sql into empty tables.
--
-- Written by hand so every row follows the rules in erd.dbml
-- (for example, nobody makes an offer on their own listing).
--
-- All people are fictional except the demo account for Nick Pinto. No address is a real mailbox.
-- Test login for every sample user except Nick: password CampusMarket-Test-2026
-- Nick's demo account (nick.pinto@test.com) has its own password: goodpass!
-- These passwords are for this sample data only. Never reuse them anywhere real.
--
-- Handy test accounts:
--   Admin:      test.dwhitfield@gettysburg.edu
--   Demo:       nick.pinto@test.com             (deals on the Buying, Selling and Completed tabs)
--   Student:    test.alindqvist@gettysburg.edu  (lots of deals, buying and selling)
--   Student:    test.tkowalski@gettysburg.edu   (lots of deals, buying and selling)
--   No deals:   test.moyelaran@gettysburg.edu   (admin), test.jcastellano@gettysburg.edu (new, never logged in)
--   Suspended:  test.rbrandt@gettysburg.edu
--   Banned:     test.dvasquez@gettysburg.edu

-- 12 users: 2 admins, 8 active students, 1 suspended, 1 banned
INSERT INTO users
  (user_id, email, password_hash, first_name, last_name, class_year, role, account_status, suspended_until, created_at, last_login_at)
VALUES
  (1,  'test.dwhitfield@gettysburg.edu',  '$2y$12$oiIlwRDl2jmPHJoTkDAWvuITeJ9bFd5vKb7ny9gDETLZFKvNhU2OO', 'Dana',   'Whitfield',  NULL, 'admin',   'active',    NULL,                  '2026-08-15 09:00:00', '2026-12-01 08:30:00'),
  (2,  'test.moyelaran@gettysburg.edu',   '$2y$12$19WE0ISFHLjTldh8DCPH3OalVDmH9uPdIcZF1c3flmlczNyRLssSa', 'Marcus', 'Oyelaran',   2027, 'admin',   'active',    NULL,                  '2026-08-15 09:10:00', '2026-11-30 16:20:00'),
  (3,  'test.alindqvist@gettysburg.edu',  '$2y$12$jfiekEVnluV747XTnf8QBe/qZXUKRofPc9VU3q6g4VrLh2aHw8quK', 'Alex',   'Lindqvist',  2027, 'student', 'active',    NULL,                  '2026-08-24 13:05:00', '2026-12-01 21:10:00'),
  (4,  'test.sreyes@gettysburg.edu',      '$2y$12$2emtj/szqq55NoAKm/4qje60T2jshr78QYLp9b83wzT3USQVk2xqC', 'Sam',    'Reyes',      2028, 'student', 'active',    NULL,                  '2026-08-25 10:40:00', '2026-12-01 07:45:00'),
  (5,  'test.tkowalski@gettysburg.edu',   '$2y$12$ayX1a38ryvZErGCm.7OK3.F.2.54GF7blwhtV/360MV2cUh5ZiPeu', 'Taylor', 'Kowalski',   2029, 'student', 'active',    NULL,                  '2026-08-26 18:22:00', '2026-11-30 09:35:00'),
  (6,  'test.mpatel@gettysburg.edu',      '$2y$12$ojFfJUpvGXoAzEHaKBoL2.kYHThvmqE4hFkqAPezCzxbbo8R8o0ZW', 'Morgan', 'Patel',      2027, 'student', 'active',    NULL,                  '2026-08-27 11:15:00', '2026-11-30 12:05:00'),
  (7,  'test.jnakamura@gettysburg.edu',   '$2y$12$TTreDHebVzFQ3TKvh8CxuO1Z8S3uQ0i5cykvKdu4JVaXsn7s164O.', 'Jordan', 'Nakamura',   2028, 'student', 'active',    NULL,                  '2026-08-28 20:30:00', '2026-11-29 17:40:00'),
  (8,  'test.cokafor@gettysburg.edu',     '$2y$12$qzCaQ7othwsekzRJx8Nokuqx6FGayhREAq3uhVwQ/HPCs7cZQKXZ6', 'Casey',  'Okafor',     2030, 'student', 'active',    NULL,                  '2026-08-30 14:00:00', '2026-12-01 18:15:00'),
  (9,  'test.rbrandt@gettysburg.edu',     '$2y$12$Axgzo8PvWdE2YTMxIIPn.ejx7KEf/CL3KeAbSuZhsxePcSe5Q4QSm', 'Riley',  'Brandt',     2029, 'student', 'suspended', '2026-12-20 00:00:00', '2026-09-02 09:50:00', '2026-10-13 08:00:00'),
  (10, 'test.dvasquez@gettysburg.edu',    '$2y$12$k7mVxY8etEsbAztxlARruuP9MC6mvbnZCP3QHoZip7fJBZqcGARIG', 'Drew',   'Vasquez',    2028, 'student', 'banned',    NULL,                  '2026-09-03 16:45:00', '2026-09-24 22:10:00'),
  (11, 'test.jcastellano@gettysburg.edu', '$2y$12$fpVTFje1nal1e2u7BhewjuODqZw88PzBEZOannPq8syzZAIj0m4uy', 'Jamie',  'Castellano', 2030, 'student', 'active',    NULL,                  '2026-11-28 14:00:00', NULL),
  (12, 'nick.pinto@test.com',             '$2y$12$wdhZ2MLB2GR1FspZRoSXFO5YcUpptPMRlK9rT0HEXtILjuAWL87d.', 'Nick',   'Pinto',      2027, 'student', 'active',    NULL,                  '2026-09-01 12:00:00', '2026-12-01 20:00:00');

-- 7 categories: the 6 landing page tiles plus Lab Supplies
INSERT INTO categories (category_id, name) VALUES
  (1, 'Textbooks'),
  (2, 'Furniture'),
  (3, 'Electronics'),
  (4, 'Clothing'),
  (5, 'Dorm Supplies'),
  (6, 'Free Stuff'),
  (7, 'Lab Supplies');

-- 33 listings: 17 active, 14 sold, 1 deleted by the seller, 1 removed by an admin.
-- 30 to 33 are for Nick's demo account (30 and 31 his for sale, 32 his sold, 33 bought by him).
-- Every category has an active listing. Price 0.00 = free.
INSERT INTO listings
  (listing_id, seller_id, category_id, title, description, price, item_condition, pickup_location, status, created_at, updated_at, sold_at)
VALUES
  (1,  3, 1, 'Database Systems textbook',             'Used for CS 360 last spring. Some highlighting in the first few chapters, otherwise clean.', 45.00, 'good',     'Musselman Library',      'sold',    '2026-09-01 10:15:00', '2026-09-06 15:30:00', '2026-09-06 15:30:00'),
  (2,  4, 1, 'Calculus: Early Transcendentals',       'Hardcover, 8th edition. No writing inside and the spine is in great shape.',                 60.00, 'like_new', 'Glatfelter Hall',        'sold',    '2026-09-02 17:30:00', '2026-09-09 12:15:00', '2026-09-09 12:15:00'),
  (3,  5, 2, 'Wood frame futon couch',                'Folds flat into a bed. Seat is 54 inches wide. You need a car or a friend to move it.',      80.00, 'fair',     'Quarry Suites',          'sold',    '2026-09-05 12:00:00', '2026-09-18 11:00:00', '2026-09-14 16:00:00'),
  (4,  6, 3, 'TI-84 Plus graphing calculator',        'Works perfectly. New batteries installed in August.',                                        55.00, 'good',     'College Union Building', 'sold',    '2026-09-10 10:00:00', '2026-09-18 13:45:00', '2026-09-18 13:45:00'),
  (5,  7, 4, 'Navy hoodie, size M',                   'Navy with a gray lined hood. Worn twice, it just doesn''t fit me.',                         15.00, 'like_new', 'Servo',                  'sold',    '2026-09-15 18:00:00', '2026-09-20 17:00:00', '2026-09-20 17:00:00'),
  (6,  3, 5, 'Mini fridge, 3.2 cu ft',                'Keeps drinks cold and has a small freezer shelf. Cleaned and ready for a new room.',         40.00, 'good',     'Hanson Hall',            'sold',    '2026-09-20 14:30:00', '2026-09-28 18:30:00', '2026-09-28 18:30:00'),
  (7,  8, 7, 'Lab coat and goggles set',              'Bought for General Chemistry and never used. Coat is size S.',                               20.00, 'new',      'McCreary Hall',          'sold',    '2026-09-25 10:00:00', '2026-10-02 14:00:00', '2026-10-02 14:00:00'),
  (8,  4, 1, 'Principles of Microeconomics, 9th ed.', 'Paperback with a few notes in the margins. Access code has already been used.',               35.00, 'good',     'Musselman Library',      'active',  '2026-10-26 08:15:00', '2026-10-26 08:15:00', NULL),
  (9,  6, 6, 'Desk lamp, free to a good home',        'Neck still bends, but the base is cracked. Free, just pick it up.',                           0.00, 'poor',     'Hanson Hall',            'sold',    '2026-11-01 11:00:00', '2026-11-02 18:30:00', '2026-11-02 18:30:00'),
  (10, 9, 3, 'Wireless earbuds, sealed box',          'Brand new and sealed. Selling for a fraction of the store price, message me fast.',          25.00, 'new',      NULL,                     'removed', '2026-10-10 21:00:00', '2026-10-13 09:15:00', NULL),
  (11, 3, 1, 'Organic Chemistry, 3rd edition',        'Used for CHEM 203 and 204. Comes with the solutions manual. Light pencil notes in chapter 4.', 50.00, 'good',  'Musselman Library',      'active',  '2026-11-10 14:00:00', '2026-11-10 14:00:00', NULL),
  (12, 3, 2, 'Adjustable standing desk',              'Raises from sitting to standing height. Fits a monitor and a laptop.',                       60.00, 'good',     'Hanson Hall',            'active',  '2026-11-18 19:30:00', '2026-11-18 19:30:00', NULL),
  (13, 3, 3, 'Bluetooth speaker',                     'Small speaker, about 8 hours of battery. Charging cable included.',                          25.00, 'good',     NULL,                     'active',  '2026-11-27 12:00:00', '2026-11-27 12:00:00', NULL),
  (14, 3, 5, 'Twin XL sheet set',                     'Still in the package. Bought the wrong color.',                                              15.00, 'new',      'Hanson Hall',            'deleted', '2026-11-05 16:00:00', '2026-11-15 10:00:00', NULL),
  (15, 3, 4, 'Gray puffer jacket, size L',            'Warm hooded puffer, worn one winter. All the zippers work.',                                 35.00, 'good',     'Servo',                  'sold',    '2026-11-19 09:00:00', '2026-11-24 17:00:00', '2026-11-24 17:00:00'),
  (16, 5, 3, 'Wireless keyboard and mouse',           'Both work well and include the USB receiver. Lowered the price from $25.',                  20.00, 'good',     'College Union Building', 'active',  '2026-11-14 13:00:00', '2026-11-15 08:00:00', NULL),
  (17, 5, 3, 'Black desk lamp',                       'Bendable neck, bulb included. Just upgraded to a bigger lamp.',                              12.00, 'good',     'Musselman Library',      'active',  '2026-11-16 18:00:00', '2026-11-16 18:00:00', NULL),
  (18, 5, 5, 'Over-the-door mirror',                  'Full length, hangs on any dorm door. Small chip in one corner.',                              10.00, 'fair',     'Quarry Suites',          'sold',    '2026-11-11 12:00:00', '2026-11-20 16:00:00', '2026-11-20 16:00:00'),
  (19, 4, 1, 'Intro to Psychology textbook',          'Paperback with some highlighting. Good for PSYC 101.',                                       30.00, 'fair',     'Glatfelter Hall',        'active',  '2026-11-08 11:00:00', '2026-11-08 11:00:00', NULL),
  (20, 4, 6, 'Plastic storage bins, free',            'Several bins with lids. A few lids are cracked. Take as many as you want.',                   0.00, 'poor',     'Hanson Hall',            'active',  '2026-11-29 10:00:00', '2026-11-29 10:00:00', NULL),
  (21, 6, 2, 'Small bookshelf',                       'Three shelves, already assembled and light enough to carry.',                                20.00, 'good',     'College Union Building', 'active',  '2026-11-12 10:00:00', '2026-11-12 10:00:00', NULL),
  (22, 6, 5, 'Box fan',                               'Three speeds. A little loud on high but works fine.',                                        10.00, 'fair',     'Quarry Suites',          'active',  '2026-11-24 10:00:00', '2026-11-24 10:00:00', NULL),
  (23, 6, 4, 'Gettysburg College crewneck, size S',   'Orange crewneck, worn a few times.',                                                         18.00, 'like_new', 'Servo',                  'active',  '2026-11-23 14:00:00', '2026-11-23 14:00:00', NULL),
  (24, 7, 5, 'Electric kettle',                       'Boils water in about two minutes. Auto shut-off works.',                                     12.00, 'like_new', 'Servo',                  'active',  '2026-11-20 15:00:00', '2026-11-20 15:00:00', NULL),
  (25, 7, 2, 'Bean bag chair',                        'Large bean bag. The gray cover comes off for washing.',                                      30.00, 'good',     'Hanson Hall',            'active',  '2026-11-09 17:00:00', '2026-11-09 17:00:00', NULL),
  (26, 7, 7, 'Chemistry lab coat, size M',            'Never worn, still folded from the store.',                                                   15.00, 'new',      'McCreary Hall',          'active',  '2026-11-26 11:00:00', '2026-11-26 11:00:00', NULL),
  (27, 8, 7, 'Dissection kit',                        'Full kit for BIO 112 lab, never opened.',                                                    18.00, 'new',      'McCreary Hall',          'sold',    '2026-11-03 12:00:00', '2026-11-07 15:00:00', '2026-11-07 15:00:00'),
  (28, 8, 7, 'Safety goggles, 2 pairs',               'Anti-fog and they fit over glasses.',                                                         8.00, 'new',      'McCreary Hall',          'sold',    '2026-11-04 09:00:00', '2026-11-06 13:00:00', '2026-11-06 13:00:00'),
  (29, 8, 6, 'Moving boxes, free',                    'About ten flattened boxes, a few medium and a few large.',                                    0.00, 'good',     'Quarry Suites',          'active',  '2026-11-30 13:00:00', '2026-11-30 13:00:00', NULL),
  (30, 12, 3, 'Computer monitor, 24 inch',            'HDMI and VGA inputs, and the stand tilts. Power cable included.',                            60.00, 'good',     'Glatfelter Hall',        'active',  '2026-11-06 15:00:00', '2026-11-06 15:00:00', NULL),
  (31, 12, 1, 'Data Structures textbook',             'Used for CS 216. No writing inside.',                                                        40.00, 'good',     'Musselman Library',      'active',  '2026-11-07 10:00:00', '2026-11-07 10:00:00', NULL),
  (32, 12, 2, 'Desk chair',                           'Rolling chair with arm rests. The seat cushion is a little worn.',                           35.00, 'fair',     'Hanson Hall',            'sold',    '2026-10-20 12:00:00', '2026-10-26 17:00:00', '2026-10-26 17:00:00'),
  (33, 7,  5, 'Rice cooker',                          'Makes up to 3 cups. Used a handful of times.',                                               25.00, 'like_new', 'Servo',                  'sold',    '2026-10-28 13:00:00', '2026-11-02 12:00:00', '2026-11-02 12:00:00');

-- 16 photos, at most one per listing. The other 17 listings have no photo.
-- Photos are from Wikimedia Commons (author and license are on each file's page).
-- They aren't on Cloudinary, so cloudinary_public_id just names the sample photo.
INSERT INTO listing_images (image_id, listing_id, file_path, cloudinary_public_id, uploaded_at) VALUES
  (1,  1,  'https://upload.wikimedia.org/wikipedia/commons/thumb/7/7c/College_Textbooks.jpg/960px-College_Textbooks.jpg', 'sample/database-textbook', '2026-09-01 10:16:00'),
  (2,  3,  'https://upload.wikimedia.org/wikipedia/commons/a/aa/Futon-america.jpg', 'sample/futon', '2026-09-05 12:01:00'),
  (3,  4,  'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e0/TI-84_Plus_front.jpg/960px-TI-84_Plus_front.jpg', 'sample/ti84-calculator', '2026-09-10 10:01:00'),
  (4,  5,  'https://upload.wikimedia.org/wikipedia/commons/e/e5/Sudadera_urban.jpg', 'sample/navy-hoodie', '2026-09-15 18:01:00'),
  (5,  6,  'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f7/Haier_Mini_Refridgerator.JPG/960px-Haier_Mini_Refridgerator.JPG', 'sample/mini-fridge', '2026-09-20 14:31:00'),
  (6,  8,  'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8d/Abandoned_Art_School_24_%286342359807%29.jpg/960px-Abandoned_Art_School_24_%286342359807%29.jpg', 'sample/econ-textbook', '2026-10-26 08:16:00'),
  (7,  10, 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/90/ActiveSound_wireless_earbuds_by_Hykker_%28POJM200483%29.jpg/960px-ActiveSound_wireless_earbuds_by_Hykker_%28POJM200483%29.jpg', 'sample/earbuds', '2026-10-10 21:01:00'),
  (8,  11, 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Nuevos_libros_de_texto_gratuitos.jpg/960px-Nuevos_libros_de_texto_gratuitos.jpg', 'sample/chemistry-textbook', '2026-11-10 14:01:00'),
  (9,  12, 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/53/Office%2C_Standing_Desk_%285155525455%29.jpg/960px-Office%2C_Standing_Desk_%285155525455%29.jpg', 'sample/standing-desk', '2026-11-18 19:31:00'),
  (10, 15, 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/4a/OutDoor_2018%2C_Friedrichshafen_%281X7A0285%29.jpg/960px-OutDoor_2018%2C_Friedrichshafen_%281X7A0285%29.jpg', 'sample/puffer-jacket', '2026-11-19 09:01:00'),
  (11, 16, 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/1b/Wireless_computer_keyboard_with_mouse_an_USB_receiver.jpg/960px-Wireless_computer_keyboard_with_mouse_an_USB_receiver.jpg', 'sample/keyboard-mouse', '2026-11-14 13:01:00'),
  (12, 17, 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/fa/A_desk_lamp.jpg/960px-A_desk_lamp.jpg', 'sample/desk-lamp', '2026-11-16 18:01:00'),
  (13, 20, 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/78/Winthrop_NFH_paper_files_prepared_for_storage_19_May_2022.png/960px-Winthrop_NFH_paper_files_prepared_for_storage_19_May_2022.png', 'sample/storage-bins', '2026-11-29 10:01:00'),
  (14, 22, 'https://upload.wikimedia.org/wikipedia/commons/e/e0/Box_fan.jpg', 'sample/box-fan', '2026-11-24 10:01:00'),
  (15, 24, 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/15/Electric_kettle_phillips_white.JPG/960px-Electric_kettle_phillips_white.JPG', 'sample/kettle', '2026-11-20 15:01:00'),
  (16, 25, 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/85/Zanotta_Sacco_chair_with_houndstooth_upholstery.jpg/960px-Zanotta_Sacco_chair_with_houndstooth_upholstery.jpg', 'sample/bean-bag', '2026-11-09 17:01:00');

-- 18 favorites: nobody saves their own listing, and each was saved while the listing was active
INSERT INTO favorites (user_id, listing_id, created_at) VALUES
  (6, 1,  '2026-09-02 09:00:00'),
  (8, 2,  '2026-09-04 16:30:00'),
  (4, 3,  '2026-09-07 20:10:00'),
  (5, 8,  '2026-10-29 18:00:00'),
  (7, 8,  '2026-10-31 10:25:00'),
  (3, 9,  '2026-11-01 13:40:00'),
  (7, 9,  '2026-11-01 12:00:00'),
  (8, 9,  '2026-11-02 09:15:00'),
  (3, 25, '2026-11-10 09:00:00'),
  (4, 11, '2026-11-10 20:00:00'),
  (3, 21, '2026-11-12 18:00:00'),
  (3, 16, '2026-11-14 20:00:00'),
  (6, 17, '2026-11-17 09:00:00'),
  (5, 12, '2026-11-19 08:00:00'),
  (5, 15, '2026-11-19 12:00:00'),
  (7, 12, '2026-11-20 09:00:00'),
  (3, 24, '2026-11-21 10:00:00'),
  (8, 12, '2026-11-21 08:00:00');

-- 38 offers, covering every status. 32 to 38 are for Nick's demo account.
-- A counter marks the offer it answers 'countered' and adds a new row pointing to it (parent_offer_id).
-- made_by_id is the buyer, or the seller when the seller counters.
-- Counter chains:
--   1 -> 2           Taylor offers, Alex counters, Taylor accepts (sold)
--   14 -> 15         Taylor offers, Jordan counters, Taylor rejects the counter
--   16 -> 17         Sam offers, Alex counters, still waiting on Sam
--   20 -> 21         Alex offers, Taylor counters, still waiting on Alex
--   22 -> 23 -> 24   Taylor offers, Alex counters, Taylor counters back, Alex accepts (sold)
--   28 -> 29 -> 30   Sam offers, Morgan counters, Sam counters back, still waiting on Morgan
--   32 -> 33         Casey offers, Nick counters, still waiting on Casey
--   35 -> 36         Nick offers, Jordan counters, Nick accepts (sold)
INSERT INTO offers
  (offer_id, listing_id, buyer_id, made_by_id, parent_offer_id, amount, note, status, created_at, responded_at)
VALUES
  (1,  1,  5, 5, NULL, 40.00, 'Would you take $40?',                        'countered', '2026-09-03 11:00:00', '2026-09-04 09:30:00'),
  (2,  1,  5, 3, 1,    43.00, 'I can do $43.',                              'accepted',  '2026-09-04 09:30:00', '2026-09-05 14:00:00'),
  (3,  2,  7, 7, NULL, 55.00, NULL,                                         'accepted',  '2026-09-07 13:00:00', '2026-09-08 10:00:00'),
  (4,  2,  8, 8, NULL, 50.00, 'Can pick up any weekday.',                   'expired',   '2026-09-06 09:00:00', NULL),
  (5,  3,  6, 6, NULL, 75.00, 'I have a car and can move it myself.',       'accepted',  '2026-09-11 19:00:00', '2026-09-12 08:30:00'),
  (6,  4,  8, 8, NULL, 30.00, NULL,                                         'rejected',  '2026-09-12 15:00:00', '2026-09-13 09:00:00'),
  (7,  4,  3, 3, NULL, 50.00, NULL,                                         'accepted',  '2026-09-15 11:30:00', '2026-09-16 10:00:00'),
  (8,  5,  6, 6, NULL, 12.00, NULL,                                         'withdrawn', '2026-09-16 12:00:00', NULL),
  (9,  8,  5, 5, NULL, 30.00, 'I can meet at the library this week.',       'pending',   '2026-10-30 19:40:00', NULL),
  (10, 6,  4, 4, NULL, 38.00, NULL,                                         'accepted',  '2026-09-25 15:00:00', '2026-09-26 09:00:00'),
  (11, 27, 3, 3, NULL, 12.00, 'Would you take $12?',                        'expired',   '2026-11-04 10:00:00', NULL),
  (12, 14, 5, 5, NULL, 10.00, NULL,                                         'expired',   '2026-11-08 13:00:00', NULL),
  (13, 19, 3, 3, NULL, 20.00, 'I can meet at Glatfelter after class.',      'withdrawn', '2026-11-08 18:00:00', NULL),
  (14, 25, 5, 5, NULL, 15.00, 'Would you take $15?',                        'countered', '2026-11-09 20:00:00', '2026-11-10 12:00:00'),
  (15, 25, 5, 7, 14,   25.00, 'Lowest I can go is $25.',                    'rejected',  '2026-11-10 12:00:00', '2026-11-11 09:00:00'),
  (16, 11, 4, 4, NULL, 40.00, NULL,                                         'countered', '2026-11-11 09:30:00', '2026-11-12 08:00:00'),
  (17, 11, 4, 3, 16,   45.00, 'I can do $45 since it comes with the manual.', 'pending', '2026-11-12 08:00:00', NULL),
  (18, 18, 7, 7, NULL,  8.00, 'Could you do $8 because of the chip?',       'accepted',  '2026-11-18 19:00:00', '2026-11-19 10:00:00'),
  (19, 21, 3, 3, NULL, 10.00, NULL,                                         'rejected',  '2026-11-13 08:00:00', '2026-11-13 12:00:00'),
  (20, 16, 3, 3, NULL, 12.00, NULL,                                         'countered', '2026-11-15 10:00:00', '2026-11-15 18:00:00'),
  (21, 16, 3, 5, 20,   16.00, 'Meet me halfway at $16?',                    'pending',   '2026-11-15 18:00:00', NULL),
  (22, 15, 5, 5, NULL, 25.00, 'Would you take $25?',                        'countered', '2026-11-19 13:00:00', '2026-11-20 09:00:00'),
  (23, 15, 5, 3, 22,   32.00, 'How about $32?',                             'countered', '2026-11-20 09:00:00', '2026-11-21 11:00:00'),
  (24, 15, 5, 5, 23,   30.00, 'Can you do $30? I can pick it up at Servo.', 'accepted',  '2026-11-21 11:00:00', '2026-11-22 10:00:00'),
  (25, 12, 6, 6, NULL, 40.00, NULL,                                         'withdrawn', '2026-11-19 15:00:00', NULL),
  (26, 12, 7, 7, NULL, 50.00, 'Can pick it up this weekend.',               'pending',   '2026-11-20 11:00:00', NULL),
  (27, 12, 8, 8, NULL, 45.00, NULL,                                         'pending',   '2026-11-21 16:00:00', NULL),
  (28, 23, 4, 4, NULL, 12.00, NULL,                                         'countered', '2026-11-24 09:00:00', '2026-11-24 15:00:00'),
  (29, 23, 4, 6, 28,   16.00, 'Could do $16.',                              'countered', '2026-11-24 15:00:00', '2026-11-25 10:00:00'),
  (30, 23, 4, 4, 29,   14.00, 'Would $14 work?',                            'pending',   '2026-11-25 10:00:00', NULL),
  (31, 24, 3, 3, NULL, 10.00, 'Is $10 okay?',                               'pending',   '2026-11-29 19:00:00', NULL),
  (32, 31, 8, 8, NULL, 25.00, 'Would you take $25?',                        'countered', '2026-11-21 14:00:00', '2026-11-22 09:00:00'),
  (33, 31, 8, 12, 32,  32.00, 'Could do $32, there''s no writing in it.',    'pending',   '2026-11-22 09:00:00', NULL),
  (34, 32, 4, 4, NULL, 30.00, 'I can pick it up tonight.',                  'accepted',  '2026-10-22 18:00:00', '2026-10-23 09:00:00'),
  (35, 33, 12, 12, NULL, 15.00, 'Would you take $15?',                      'countered', '2026-10-29 10:00:00', '2026-10-29 20:00:00'),
  (36, 33, 12, 7, 35,  20.00, 'I can do $20.',                              'accepted',  '2026-10-29 20:00:00', '2026-10-30 08:00:00'),
  (37, 22, 12, 12, NULL, 8.00, 'Can pick up at Quarry this week.',          'pending',   '2026-11-26 16:00:00', NULL),
  (38, 19, 12, 12, NULL, 18.00, NULL,                                       'rejected',  '2026-11-09 12:00:00', '2026-11-10 09:00:00');

-- 14 transactions, one for each sold listing.
-- 6, 7, 9 and 10 were bought at the asking price with no offer. 8 was a free item.
INSERT INTO transactions (transaction_id, listing_id, buyer_id, offer_id, final_price, completed_at) VALUES
  (1,  1,  5, 2,    43.00, '2026-09-06 15:30:00'),
  (2,  2,  7, 3,    55.00, '2026-09-09 12:15:00'),
  (3,  3,  6, 5,    75.00, '2026-09-14 16:00:00'),
  (4,  4,  3, 7,    50.00, '2026-09-18 13:45:00'),
  (5,  6,  4, 10,   38.00, '2026-09-28 18:30:00'),
  (6,  5,  8, NULL, 15.00, '2026-09-20 17:00:00'),
  (7,  7,  6, NULL, 20.00, '2026-10-02 14:00:00'),
  (8,  9,  8, NULL,  0.00, '2026-11-02 18:30:00'),
  (9,  28, 3, NULL,  8.00, '2026-11-06 13:00:00'),
  (10, 27, 4, NULL, 18.00, '2026-11-07 15:00:00'),
  (11, 18, 7, 18,    8.00, '2026-11-20 16:00:00'),
  (12, 15, 5, 24,   30.00, '2026-11-24 17:00:00'),
  (13, 32, 4, 34,   30.00, '2026-10-26 17:00:00'),
  (14, 33, 12, 36,  20.00, '2026-11-02 12:00:00');

-- 15 reviews: the reviewer and reviewee are always the two people in the sale.
-- Both sides reviewed: 1, 3, 6, 10. Only the buyer: 2, 4, 5, 7, 8, 9. Only the seller: 11.
-- Nobody yet: 12 (Alex and Taylor can both still leave one).
INSERT INTO reviews (review_id, transaction_id, reviewer_id, reviewee_id, rating, comment, created_at) VALUES
  (1,  1,  5, 3, 5, 'Book was exactly as described and the meetup was easy.',    '2026-09-07 10:00:00'),
  (2,  1,  3, 5, 5, 'On time and friendly.',                                     '2026-09-07 12:00:00'),
  (3,  2,  7, 4, 4, 'Great book, took a couple of days to set up a meetup.',     '2026-09-10 18:30:00'),
  (4,  3,  6, 5, 3, 'Futon was smaller than the listing said.',                  '2026-09-15 09:45:00'),
  (5,  3,  5, 6, 5, 'Showed up with a car and moved it without any trouble.',    '2026-09-15 11:20:00'),
  (6,  4,  3, 6, 5, 'Calculator works great.',                                   '2026-09-19 14:00:00'),
  (7,  5,  4, 3, 4, 'Fridge works, but it runs a little loud.',                  '2026-09-29 20:15:00'),
  (8,  7,  6, 8, 5, NULL,                                                        '2026-10-03 08:30:00'),
  (9,  6,  8, 7, 2, 'Hoodie had a stain that was not in the description.',       '2026-09-21 10:00:00'),
  (10, 6,  7, 8, 1, 'Kept changing the meetup time and showed up an hour late.', '2026-09-21 11:00:00'),
  (11, 8,  8, 6, 5, 'Thanks for the free lamp!',                                 '2026-11-03 09:00:00'),
  (12, 9,  3, 8, 4, 'Goggles were as described. Took a while to hear back.',     '2026-11-07 10:00:00'),
  (13, 10, 4, 8, 5, 'Kit was still sealed.',                                     '2026-11-08 12:00:00'),
  (14, 10, 8, 4, 5, 'Quick and easy pickup.',                                    '2026-11-08 13:00:00'),
  (15, 11, 5, 7, 4, 'Picked up on time.',                                        '2026-11-21 09:00:00');

-- 13 conversations: one thread per buyer per listing
INSERT INTO conversations (conversation_id, listing_id, buyer_id, created_at) VALUES
  (1,  1,  5,  '2026-09-03 10:45:00'),
  (2,  2,  7,  '2026-09-06 20:00:00'),
  (3,  3,  6,  '2026-09-11 18:40:00'),
  (4,  4,  3,  '2026-09-15 11:00:00'),
  (5,  6,  10, '2026-09-22 20:15:00'),
  (6,  8,  5,  '2026-10-30 19:45:00'),
  (7,  9,  8,  '2026-11-02 09:30:00'),
  (8,  11, 4,  '2026-11-11 09:35:00'),
  (9,  12, 7,  '2026-11-20 11:05:00'),
  (10, 16, 3,  '2026-11-15 10:05:00'),
  (11, 15, 5,  '2026-11-19 13:05:00'),
  (12, 20, 8,  '2026-11-30 15:00:00'),
  (13, 10, 5,  '2026-10-11 09:00:00');

-- 22 messages: the sender is always the buyer in the thread or the seller of the listing.
-- read_at NULL = unread. Alex has an unread message as a seller (thread 9) and as a buyer (thread 10).
INSERT INTO messages (message_id, conversation_id, sender_id, body, sent_at, read_at) VALUES
  (1,  1,  5,  'Hi, is the database book still available? I''m in CS 360 this fall.',  '2026-09-03 10:45:00', '2026-09-03 11:30:00'),
  (2,  1,  3,  'Yes it is. I countered your offer at $43, and we can meet at Musselman.', '2026-09-04 09:35:00', '2026-09-04 13:00:00'),
  (3,  2,  7,  'Is the calculus book still for sale? I could meet at Glatfelter.',     '2026-09-06 20:00:00', '2026-09-06 21:15:00'),
  (4,  3,  6,  'Will the futon fit in a small SUV?',                                   '2026-09-11 18:40:00', '2026-09-11 19:10:00'),
  (5,  3,  5,  'Should be fine with the back seats folded down.',                      '2026-09-11 19:30:00', '2026-09-11 19:45:00'),
  (6,  4,  3,  'Does the calculator come with a link cable?',                          '2026-09-15 11:00:00', '2026-09-15 11:20:00'),
  (7,  5,  10, 'Answer me already. You are wasting my time and you will regret ignoring me.', '2026-09-22 20:15:00', '2026-09-22 22:00:00'),
  (8,  6,  5,  'Would you take $30 for the econ book? I just sent an offer.',          '2026-10-30 19:45:00', NULL),
  (9,  7,  8,  'Is the lamp still free? I could grab it tonight.',                     '2026-11-02 09:30:00', '2026-11-02 11:50:00'),
  (10, 7,  6,  'Yes! Meet me in the Hanson lobby after 6.',                            '2026-11-02 12:00:00', NULL),
  (11, 8,  4,  'Hi! Does the organic chem book come with the solutions manual?',       '2026-11-11 09:35:00', '2026-11-11 10:00:00'),
  (12, 8,  3,  'Yes, the manual is included. I countered at $45.',                     '2026-11-12 08:05:00', '2026-11-12 09:00:00'),
  (13, 9,  7,  'Hi Alex, I can pick up the desk Saturday if you accept my offer.',     '2026-11-20 11:05:00', NULL),
  (14, 10, 3,  'Does the keyboard have a number pad?',                                 '2026-11-15 10:05:00', '2026-11-15 12:00:00'),
  (15, 10, 5,  'It does. I sent a counter at $16.',                                    '2026-11-15 18:05:00', NULL),
  (16, 11, 5,  'Is the jacket warm enough for January?',                               '2026-11-19 13:05:00', '2026-11-19 14:00:00'),
  (17, 11, 3,  'Definitely, I wore it all last winter.',                               '2026-11-19 14:10:00', '2026-11-19 15:00:00'),
  (18, 11, 5,  'Great, see you at Servo at 5 on Monday.',                              '2026-11-22 10:30:00', '2026-11-22 11:00:00'),
  (19, 12, 8,  'Are the storage bins still available? I can come by tonight.',         '2026-11-30 15:00:00', NULL),
  (20, 13, 5,  'Are these the noise cancelling ones?',                                 '2026-10-11 09:00:00', '2026-10-11 09:30:00'),
  (21, 13, 9,  'Yes. I also sell phone chargers and speakers cheap, tell your friends!!', '2026-10-11 09:40:00', '2026-10-11 12:00:00'),
  (22, 13, 9,  'Last chance for the cheap chargers, message me!',                      '2026-10-12 08:00:00', '2026-10-12 09:00:00');

-- 9 reports, covering every reason and status
INSERT INTO reports
  (report_id, reporter_id, reported_user_id, reported_listing_id, reason, details, status, reviewed_by, resolution_note, created_at, reviewed_at)
VALUES
  (1, 4, 9,  10,   'scam',            'The price is far too low for sealed earbuds, and the photos look like stock images.', 'actioned',     1,    'Listing removed and seller suspended.',               '2026-10-12 10:30:00', '2026-10-13 09:15:00'),
  (2, 7, 9,  10,   'prohibited_item', 'These look counterfeit.',                                                             'actioned',     1,    'Same listing as report 1.',                           '2026-10-12 16:05:00', '2026-10-13 09:20:00'),
  (3, 3, 10, NULL, 'harassment',      'Sent me a threatening message about my mini fridge listing.',                         'actioned',     2,    'Warned, then banned after the behavior continued.',   '2026-09-23 08:10:00', '2026-09-25 17:00:00'),
  (4, 4, 6,  9,    'spam',            'This looks like a duplicate post.',                                                   'dismissed',    2,    'Only one lamp listing exists, so no rule was broken.', '2026-11-02 13:00:00', '2026-11-03 10:00:00'),
  (5, 3, 4,  8,    'inappropriate',   'The listing photo has an off-topic joke written on the cover.',                       'under_review', 2,    NULL,                                                  '2026-11-01 15:30:00', NULL),
  (6, 6, 5,  3,    'other',           'The futon was smaller than the listing said.',                                        'escalated',    1,    'Listing corrected and sent to a senior moderator.',   '2026-09-16 08:45:00', '2026-09-18 11:00:00'),
  (7, 5, 9,  NULL, 'spam',            'Sent me repeated promotional messages in October.',                                   'open',         NULL, NULL,                                                  '2026-11-03 09:40:00', NULL),
  (8, 7, 9,  NULL, 'scam',            'Took my payment for earbuds and never showed up.',                                    'open',         NULL, NULL,                                                  '2026-11-05 18:20:00', NULL),
  (9, 8, 5,  17,   'prohibited_item', 'I think this kind of lamp is not allowed in the dorms.',                              'open',         NULL, NULL,                                                  '2026-11-28 20:00:00', NULL);

-- 7 moderation actions, covering every action type. Each is taken by an admin.
INSERT INTO moderation_actions
  (action_id, admin_id, target_user_id, target_listing_id, report_id, action_type, reason, expires_at, created_at)
VALUES
  (1, 2, 10,   NULL, 3,    'warn',           'Warned about a threatening message to a seller.',     NULL,                  '2026-09-23 12:00:00'),
  (2, 2, 10,   NULL, 3,    'ban',            'Harassment continued after a warning.',               NULL,                  '2026-09-25 17:00:00'),
  (3, 1, NULL, 3,    6,    'edit_listing',   'Corrected the futon''s width in the description.',    NULL,                  '2026-09-18 11:00:00'),
  (4, 1, NULL, 10,   1,    'remove_listing', 'Likely counterfeit goods, reported by two students.', NULL,                  '2026-10-13 09:15:00'),
  (5, 1, 9,    NULL, 2,    'suspend',        'Posted a likely counterfeit listing.',                '2026-12-20 00:00:00', '2026-10-13 09:20:00'),
  (6, 2, 8,    NULL, NULL, 'suspend',        'Reposted the same listing repeatedly.',               '2026-10-12 00:00:00', '2026-10-05 14:00:00'),
  (7, 2, 8,    NULL, NULL, 'reinstate',      'Suspension served and no further problems.',          NULL,                  '2026-10-12 00:05:00');
