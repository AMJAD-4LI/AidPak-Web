-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2026 at 06:33 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `first_aid_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','super_admin') DEFAULT 'admin',
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `profile_image`, `created_at`, `updated_at`, `last_login`) VALUES
(1, 'admin', 'admintesings@aidpak.com', '$2y$10$Uai.cDbbt0dAPVzrRIuFmOm4sO.xAhc.OqZZF6ZJTxqgjsM9aGuaS', 'Administrator', 'super_admin', NULL, '2026-05-10 06:44:39', '2026-05-13 04:21:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `name_ur` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `description_ur` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `name_ur`, `description`, `slug`, `description_ur`, `icon`, `created_at`, `updated_at`, `status`) VALUES
(1, 'Cardiac Emergency', 'قلبی ایمرجنسی', 'Heart-related emergencies requiring immediate attention', NULL, 'قلب سے متعلق ایمرجنسی جو فوری توجہ کی ضرورت ہے', 'bi-heart-pulse-fill', '2026-05-06 09:47:29', '2026-05-06 09:47:29', 'active'),
(2, 'Trauma & Injury', 'ٹراوما اور زخم', 'Physical injuries including fractures and wounds', NULL, 'جسمانی زخمات بشمول ہڈی ٹوٹنے اور زخم', 'bi-bandaid-fill', '2026-05-06 09:47:29', '2026-05-06 09:47:29', 'active'),
(3, 'Burns & Scalds', 'جلن اور دھات', 'Thermal injuries requiring specific treatment', NULL, 'گرمی کے زخم جو مخصوص علاج کی ضرورت ہیں', 'bi-fire', '2026-05-06 09:47:29', '2026-05-06 09:47:29', 'active'),
(4, 'Poisoning', 'زہر', 'Ingestion or exposure to toxic substances', NULL, 'زہریلے مواد کا استعمال یا ان کے ساتھ رابطہ', 'bi-skull', '2026-05-06 09:47:29', '2026-05-06 09:47:29', 'active'),
(5, 'Respiratory Emergency', 'سانس کی ایمرجنسی', 'Breathing difficulties and airway issues', NULL, 'سانس لینے میں دشواری اور ہوا کی نالی کے مسائل', 'bi-lungs-fill', '2026-05-06 09:47:29', '2026-05-06 09:47:29', 'active'),
(6, 'Other Emergencies', 'دیگر ایمرجنسیاں', 'Various other medical emergencies', NULL, 'دیور طبی ایمرجنسیاں', 'bi-exclamation-triangle-fill', '2026-05-06 09:47:29', '2026-05-06 09:47:29', 'active'),
(7, 'Cardiac Emergency', 'قلبی ایمرجنسی', 'Heart-related emergencies requiring immediate attention', NULL, 'قلب سے متعلق ایمرجنسی جو فوری توجہ کی ضرورت ہے', 'bi-heart-pulse-fill', '2026-05-06 09:47:46', '2026-05-06 09:47:46', 'active'),
(8, 'Trauma & Injury', 'ٹراوما اور زخم', 'Physical injuries including fractures and wounds', NULL, 'جسمانی زخمات بشمول ہڈی ٹوٹنے اور زخم', 'bi-bandaid-fill', '2026-05-06 09:47:46', '2026-05-06 09:47:46', 'active'),
(9, 'Burns & Scalds', 'جلن اور دھات', 'Thermal injuries requiring specific treatment', NULL, 'گرمی کے زخم جو مخصوص علاج کی ضرورت ہیں', 'bi-fire', '2026-05-06 09:47:46', '2026-05-06 09:47:46', 'active'),
(10, 'Poisoning', 'زہر', 'Ingestion or exposure to toxic substances', NULL, 'زہریلے مواد کا استعمال یا ان کے ساتھ رابطہ', 'bi-skull', '2026-05-06 09:47:46', '2026-05-06 09:47:46', 'active'),
(11, 'Respiratory Emergency', 'سانس کی ایمرجنسی', 'Breathing difficulties and airway issues', NULL, 'سانس لینے میں دشواری اور ہوا کی نالی کے مسائل', 'bi-lungs-fill', '2026-05-06 09:47:46', '2026-05-06 09:47:46', 'active'),
(12, 'Other Emergencies', 'دیگر ایمرجنسیاں', 'Various other medical emergencies', NULL, 'دیور طبی ایمرجنسیاں', 'bi-exclamation-triangle-fill', '2026-05-06 09:47:46', '2026-05-06 09:47:46', 'active'),
(13, 'CPR', 'سی پی آر', 'Cardiopulmonary Resuscitation Guide', NULL, 'کارڈیوپلمونری ریسسیٹیشن گائیڈ', 'bi-heart-pulse-fill', '2026-05-08 22:08:08', '2026-05-08 22:08:08', 'active'),
(14, 'Burns', 'جلن', 'Burn Treatment and First Aid', NULL, 'جلن کا علاج اور پہلا امداد', 'bi-fire', '2026-05-08 22:08:08', '2026-05-08 22:08:08', 'active'),
(15, 'Bleeding', 'خون بہاؤ', 'Bleeding Control Techniques', NULL, 'خون بہاؤ کنٹرول تکنیک', 'bi-droplet-fill', '2026-05-08 22:08:08', '2026-05-08 22:08:08', 'active'),
(16, 'Choking', 'گھٹن', 'Choking Relief Procedures', NULL, 'گھٹن ریلیف طریقے', 'bi-lungs-fill', '2026-05-08 22:08:08', '2026-05-08 22:08:08', 'active'),
(17, 'Fractures', 'ہڈی ٹوٹنا', 'Broken Bone Management', NULL, 'ٹوٹی ہڈی کا انتظام', 'bi-bone-break', '2026-05-08 22:08:08', '2026-05-08 22:08:08', 'active'),
(18, 'Cardiac Emergency', 'قلبی ایمرجنسی', 'Heart-related emergencies requiring immediate attention', NULL, 'قلب سے متعلق ایمرجنسی جو فوری توجہ کی ضرورت ہے', 'bi-heart-pulse-fill', '2026-05-10 06:29:43', '2026-05-10 06:29:43', 'active'),
(19, 'Trauma & Injury', 'ٹراوما اور زخم', 'Physical injuries including fractures and wounds', NULL, 'جسمانی زخمات بشمول ہڈی ٹوٹنے اور زخم', 'bi-bandaid-fill', '2026-05-10 06:29:43', '2026-05-10 06:29:43', 'active'),
(20, 'Burns & Scalds', 'جلن اور دھات', 'Thermal injuries requiring specific treatment', NULL, 'گرمی کے زخم جو مخصوص علاج کی ضرورت ہیں', 'bi-fire', '2026-05-10 06:29:43', '2026-05-10 06:29:43', 'active'),
(21, 'Poisoning', 'زہر', 'Ingestion or exposure to toxic substances', NULL, 'زہریلے مواد کا استعمال یا ان کے ساتھ رابطہ', 'bi-skull', '2026-05-10 06:29:43', '2026-05-10 06:29:43', 'active'),
(22, 'Respiratory Emergency', 'سانس کی ایمرجنسی', 'Breathing difficulties and airway issues', NULL, 'سانس لینے میں دشواری اور ہوا کی نالی کے مسائل', 'bi-lungs-fill', '2026-05-10 06:29:43', '2026-05-10 06:29:43', 'active'),
(23, 'Other Emergencies', 'دیگر ایمرجنسیاں', 'Various other medical emergencies', NULL, 'دیور طبی ایمرجنسیاں', 'bi-exclamation-triangle-fill', '2026-05-10 06:29:43', '2026-05-10 06:29:43', 'active'),
(24, 'CPR & Basic Life Support', NULL, 'Essential life-saving techniques', 'cpr-basic-life-support', NULL, 'heart-pulse', '2026-05-10 06:46:52', '2026-05-10 06:46:52', 'active'),
(25, 'Burns & Scalds', NULL, 'Treatment for burns and scald injuries', 'burns-scalds', NULL, 'fire', '2026-05-10 06:46:52', '2026-05-10 06:46:52', 'active'),
(26, 'Fractures & Sprains', NULL, 'Managing broken bones and sprains', 'fractures-sprains', NULL, 'bone', '2026-05-10 06:46:52', '2026-05-10 06:46:52', 'active'),
(27, 'Bleeding & Wounds', NULL, 'First aid for cuts and bleeding', 'bleeding-wounds', NULL, 'bandage', '2026-05-10 06:46:52', '2026-05-10 06:46:52', 'active'),
(28, 'Poisoning & Overdose', NULL, 'Emergency response to poisoning', 'poisoning-overdose', NULL, 'skull-crossbones', '2026-05-10 06:46:52', '2026-05-10 06:46:52', 'active'),
(29, 'Choking & Suffocation', NULL, 'Help for choking emergencies', 'choking-suffocation', NULL, 'wind', '2026-05-10 06:46:52', '2026-05-10 06:46:52', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `contact_info`
--

CREATE TABLE `contact_info` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `value_text` varchar(255) DEFAULT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `icon_class` varchar(50) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_info`
--

INSERT INTO `contact_info` (`id`, `title`, `description`, `value_text`, `button_text`, `button_link`, `icon_class`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Emergency Call', 'Call 1122 immediately in critical situations', '1122', 'Call 1122', 'tel:1122', 'bi-telephone-fill', 1, 1, '2026-05-10 08:01:42', '2026-05-10 08:14:26'),
(2, 'Email Support', 'Get help via email within 24 hours', 'support@aidpak.com', 'support@aidpak.com', 'mailto:support@aidpak.com', 'bi-envelope-fill', 2, 1, '2026-05-10 08:01:42', '2026-05-10 08:15:00'),
(3, 'Location', 'Karachi, Pakistan', 'Karachi, Pakistan', 'Get Directions', '#', 'bi-geo-alt-fill', 3, 1, '2026-05-10 08:01:42', '2026-05-10 08:01:42'),
(4, 'Availability', '24/7 Emergency Support', 'Always Available', 'Always Available', '#', 'bi-clock-fill', 4, 1, '2026-05-10 08:01:42', '2026-05-10 08:01:42');

-- --------------------------------------------------------

--
-- Table structure for table `emergencies`
--

CREATE TABLE `emergencies` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `title_ur` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_ur` text DEFAULT NULL,
  `symptoms` text DEFAULT NULL,
  `symptoms_ur` text DEFAULT NULL,
  `steps` longtext DEFAULT NULL,
  `steps_ur` text DEFAULT NULL,
  `do_s` text DEFAULT NULL,
  `do_s_ur` text DEFAULT NULL,
  `dont_s` text DEFAULT NULL,
  `dont_s_ur` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `video_url` varchar(500) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergencies`
--

INSERT INTO `emergencies` (`id`, `title`, `title_ur`, `description`, `description_ur`, `symptoms`, `symptoms_ur`, `steps`, `steps_ur`, `do_s`, `do_s_ur`, `dont_s`, `dont_s_ur`, `image`, `video_url`, `icon`, `category_id`, `is_featured`, `views`, `created_at`, `updated_at`) VALUES
(1, 'Heart Attack', 'دل کا دورہ', 'A heart attack occurs when blood flow to the heart is blocked, causing damage to heart muscle tissue.', 'دل کا دورہ اس وقت ہوتا ہے جب دل تک خون کا بہاؤ روک دیا جاتا ہے، جس سے دل کی پٹھی کو نقصان پہنچتا ہے.', '• Chest pain or discomfort\n• Shortness of breath\n• Pain in arms, back, neck, or jaw\n• Cold sweat\n• Nausea or lightheadedness\n• Fatigue', '• چھاتی میں درد یا بے چینی\n• سانس لینے میں دشواری\n• بازو، پٹھو، گردن یا جبڑے میں درد\n• ٹھنڈی پسینہ\n• متلی یا سر چکر\n• تھکاوٹ', '1. Call emergency services immediately (911 or local emergency number).\n2. Have the person sit down and rest in a comfortable position.\n3. Loosen any tight clothing.\n4. If the person is not allergic to aspirin and not taking blood thinners, have them chew one regular aspirin.\n5. If the person becomes unconscious, begin CPR if trained.\n6. Stay with the person until help arrives.\n7. Do NOT let the person drive themselves to the hospital.', '1. فورا ایمرجنسی سروسز کو کال کریں (911 یا مقامی ایمرجنسی نمبر)۔\n2. شخص کو آرام دہ پوزیشن میں بیٹھنے اور آرام کرنے دیں۔\n3. کسی بھی تنگ کپڑے کو کھول دیں۔\n4. اگر شخص آسپرین سے الرجی نہیں ہے اور خون رقیق کرنے والی دوا نہیں لے رہا، تو اسے ایک باقاعدہ آسپرین چبانے دیں۔\n5. اگر شخص بے ہوش ہو جائے، تو اگر تربیت یافتہ ہیں تو سی پی آر شروع کریں۔\n6. مدد آتے تک شخص کے ساتھ رہیں۔\n7. شخص کو خود اسپتال ڈرائیو کرنے نہ دیں۔', '• Call 911 immediately\n• Chew aspirin if not allergic\n• Stay calm and reassure the person', '• فورا 911 پر کال کریں\n• اگر الرجی نہیں ہے تو آسپرین چبائیں\n• پرامن رہیں اور شخص کو اطمینن دیں', '• Do NOT ignore chest pain\n• Do NOT let the person drive\n• Do NOT give food or drink', '• چھاتی کے درد کو نظر انداز نہ کریں\n• شخص کو ڈرائیو نہ کرنے دیں\n• کوئی کھانا یا پینا نہ دیں', 'heart_attack.jpg', 'https://www.youtube.com/embed/2_3rY5h-4Qs', NULL, 1, 1, 1, '2026-05-06 09:47:29', '2026-05-10 09:13:34'),
(2, 'Fracture', 'ہڈی ٹوٹنا', 'A fracture is a broken bone that can occur from trauma, overuse, or medical conditions weakening bones.', 'ہڈی ٹوٹنا ایک ٹوٹی ہوئی ہڈی ہے جو ٹراوما، زیادہ استعمال، یا طبی حالات سے ہو سکتی ہے جو ہڈیوں کو کمزور کرتی ہیں.', '• Severe pain\n• Swelling and bruising\n• Deformity or inability to move the affected area\n• Tenderness when touched\n• Visible bone protrusion (in severe cases)', '• شدید درد\n• سوجن اور چوٹ\n• بگاڑ یا متاثرہ علاقہ کو ہلانے کی ناقابلیت\n• چھونے پر درد\n• ہڈی کا باہر نکلنا (شدید کیسز میں)', '1. Do NOT move the person unless absolutely necessary.\n2. Call emergency services if the injury is severe.\n3. Immobilize the injured area using splints or padding.\n4. Apply ice packs wrapped in cloth to reduce swelling (15-20 minutes at a time).\n5. Elevate the injured area if possible.\n6. Do NOT try to realign the bone.\n7. Seek immediate medical attention.', '1. شخص کو ہلانے نہ دیں جب تک ضروری نہ ہو۔\n2. اگر زخم شدید ہے تو ایمرجنسی سروسز کو کال کریں۔\n3. متاثرہ علاقے کو سپلنٹس یا پیدنگ کا استعمال کر کے جمایں۔\n4. سوجن کم کرنے کے لیے کپڑے میں لپٹی برف کے پیکٹ لگائیں (15-20 منٹ تک)۔\n5. اگر ممکن ہو تو متاثرہ علاقے کو اونچا کریں۔\n6. ہڈی کو درست کرنے کی کوشش نہ کریں۔\n7. فورا طبی مدد حاصل کریں۔', '• Immobilize the injury\n• Apply ice to reduce swelling\n• Seek medical help', '• زخم کو جمائیں\n• سوجن کم کرنے کے لیے برف لگائیں\n• طبی مدد لیں', '• Do NOT move the injured person\n• Do NOT try to straighten the bone\n• Do NOT massage the area', '• زخمی شخص کو ہلانے نہ دیں\n• ہڈی کو سیدھا کرنے کی کوشش نہ کریں\n• علاقے کو مالش نہ کریں', 'fracture.jpg', 'https://www.youtube.com/embed/U4oY6vR0a8I', NULL, 2, 0, 0, '2026-05-06 09:47:29', '2026-05-06 09:47:29'),
(3, 'Burns', 'جلن', 'Burns are tissue damage from heat, chemicals, electricity, or radiation. Severity ranges from minor to life-threatening.', 'جلن گرمی، کیمیکل، بجلی، یا تابکاری سے ٹشو کا نقصان ہے۔ شدید معمولی سے لے کر جان لیوا تک ہو سکتی ہے.', '• Redness and pain (first-degree)\n• Blisters and swelling (second-degree)\n• White or charred skin, numbness (third-degree)\n• Difficulty breathing if airway is affected', '• سرخ ہونا اور درد (پہلی درجے)\n• بلبلیں اور سوجن (دوسری درجے)\n• سفید یا جلا ہوا جلد، بے حسی (تیسری درجے)\n• اگر ہوا کی نالی متاثر ہو تو سانس لینے میں دشواری', '1. Remove the person from the source of burn.\n2. Cool the burn with cool (not cold) running water for 10-20 minutes.\n3. Remove any jewelry or tight items from the burned area before swelling occurs.\n4. Do NOT apply ice, butter, or ointments.\n5. Cover the burn with a sterile, non-stick bandage.\n6. Take over-the-counter pain relievers if needed.\n7. Seek medical attention for severe burns, electrical burns, or chemical burns.', '1. شخص کو جلن کے ذریعے سے ہٹا دیں۔\n2. جلن کو ٹھنڈے (نہ کہ ٹھنڈے) بہتے ہوئے پانی سے 10-20 منٹ تک ٹھنڈا کریں۔\n3. سوجن سے پہلے جلے ہوئے علاقے سے کوئی زیورات یا تنگ چیزیں ہٹا دیں۔\n4. برف، مکھن، یا مرہم نہ لگائیں۔\n5. جلن کو ایک سٹرائل، غیر چپک باندیج سے ڈھانپ دیں۔\n6. اگر ضرورت ہو تو اوور دی کاؤنٹر درد کی دوا لیں۔\n7. شدید جلن، بجلی کے زخم، یا کیمیکل جلن کے لیے طبی مدد حاصل کریں۔', '• Cool with running water\n• Remove tight items quickly\n• Cover with clean bandage', '• بہتے ہوئے پانی سے ٹھنڈا کریں\n• تنگ چیزیں جلدی ہٹا دیں\n• صاف باندیج سے ڈھانپ دیں', '• Do NOT apply ice directly\n• Do NOT use butter or ointments\n• Do NOT pop blisters', '• برف براہ راست نہ لگائیں\n• مکھن یا مرہم نہ استعمال کریں\n• بلبلیں نہ پھوڑیں', 'burns.jpg', 'https://www.youtube.com/embed/vz4A0i9qNQY', NULL, 3, 1, 6, '2026-05-06 09:47:29', '2026-05-10 09:23:47'),
(4, 'Heart Attack', 'دل کا دورہ', 'A heart attack occurs when blood flow to the heart is blocked, causing damage to heart muscle tissue.', 'دل کا دورہ اس وقت ہوتا ہے جب دل تک خون کا بہاؤ روک دیا جاتا ہے، جس سے دل کی پٹھی کو نقصان پہنچتا ہے.', '• Chest pain or discomfort\n• Shortness of breath\n• Pain in arms, back, neck, or jaw\n• Cold sweat\n• Nausea or lightheadedness\n• Fatigue', '• چھاتی میں درد یا بے چینی\n• سانس لینے میں دشواری\n• بازو، پٹھو، گردن یا جبڑے میں درد\n• ٹھنڈی پسینہ\n• متلی یا سر چکر\n• تھکاوٹ', '1. Call emergency services immediately (911 or local emergency number).\n2. Have the person sit down and rest in a comfortable position.\n3. Loosen any tight clothing.\n4. If the person is not allergic to aspirin and not taking blood thinners, have them chew one regular aspirin.\n5. If the person becomes unconscious, begin CPR if trained.\n6. Stay with the person until help arrives.\n7. Do NOT let the person drive themselves to the hospital.', '1. فورا ایمرجنسی سروسز کو کال کریں (911 یا مقامی ایمرجنسی نمبر)۔\n2. شخص کو آرام دہ پوزیشن میں بیٹھنے اور آرام کرنے دیں۔\n3. کسی بھی تنگ کپڑے کو کھول دیں۔\n4. اگر شخص آسپرین سے الرجی نہیں ہے اور خون رقیق کرنے والی دوا نہیں لے رہا، تو اسے ایک باقاعدہ آسپرین چبانے دیں۔\n5. اگر شخص بے ہوش ہو جائے، تو اگر تربیت یافتہ ہیں تو سی پی آر شروع کریں۔\n6. مدد آتے تک شخص کے ساتھ رہیں۔\n7. شخص کو خود اسپتال ڈرائیو کرنے نہ دیں۔', '• Call 911 immediately\n• Chew aspirin if not allergic\n• Stay calm and reassure the person', '• فورا 911 پر کال کریں\n• اگر الرجی نہیں ہے تو آسپرین چبائیں\n• پرامن رہیں اور شخص کو اطمینن دیں', '• Do NOT ignore chest pain\n• Do NOT let the person drive\n• Do NOT give food or drink', '• چھاتی کے درد کو نظر انداز نہ کریں\n• شخص کو ڈرائیو نہ کرنے دیں\n• کوئی کھانا یا پینا نہ دیں', 'heart_attack.jpg', 'https://www.youtube.com/embed/2_3rY5h-4Qs', NULL, 1, 1, 1, '2026-05-06 09:47:46', '2026-05-10 09:13:35'),
(5, 'Fracture', 'ہڈی ٹوٹنا', 'A fracture is a broken bone that can occur from trauma, overuse, or medical conditions weakening bones.', 'ہڈی ٹوٹنا ایک ٹوٹی ہوئی ہڈی ہے جو ٹراوما، زیادہ استعمال، یا طبی حالات سے ہو سکتی ہے جو ہڈیوں کو کمزور کرتی ہیں.', '• Severe pain\n• Swelling and bruising\n• Deformity or inability to move the affected area\n• Tenderness when touched\n• Visible bone protrusion (in severe cases)', '• شدید درد\n• سوجن اور چوٹ\n• بگاڑ یا متاثرہ علاقہ کو ہلانے کی ناقابلیت\n• چھونے پر درد\n• ہڈی کا باہر نکلنا (شدید کیسز میں)', '1. Do NOT move the person unless absolutely necessary.\n2. Call emergency services if the injury is severe.\n3. Immobilize the injured area using splints or padding.\n4. Apply ice packs wrapped in cloth to reduce swelling (15-20 minutes at a time).\n5. Elevate the injured area if possible.\n6. Do NOT try to realign the bone.\n7. Seek immediate medical attention.', '1. شخص کو ہلانے نہ دیں جب تک ضروری نہ ہو۔\n2. اگر زخم شدید ہے تو ایمرجنسی سروسز کو کال کریں۔\n3. متاثرہ علاقے کو سپلنٹس یا پیدنگ کا استعمال کر کے جمایں۔\n4. سوجن کم کرنے کے لیے کپڑے میں لپٹی برف کے پیکٹ لگائیں (15-20 منٹ تک)۔\n5. اگر ممکن ہو تو متاثرہ علاقے کو اونچا کریں۔\n6. ہڈی کو درست کرنے کی کوشش نہ کریں۔\n7. فورا طبی مدد حاصل کریں۔', '• Immobilize the injury\n• Apply ice to reduce swelling\n• Seek medical help', '• زخم کو جمائیں\n• سوجن کم کرنے کے لیے برف لگائیں\n• طبی مدد لیں', '• Do NOT move the injured person\n• Do NOT try to straighten the bone\n• Do NOT massage the area', '• زخمی شخص کو ہلانے نہ دیں\n• ہڈی کو سیدھا کرنے کی کوشش نہ کریں\n• علاقے کو مالش نہ کریں', 'fracture.jpg', 'https://www.youtube.com/embed/U4oY6vR0a8I', NULL, 2, 0, 0, '2026-05-06 09:47:46', '2026-05-06 09:47:46'),
(6, 'Burns', 'جلن', 'Burns are tissue damage from heat, chemicals, electricity, or radiation. Severity ranges from minor to life-threatening.', 'جلن گرمی، کیمیکل، بجلی، یا تابکاری سے ٹشو کا نقصان ہے۔ شدید معمولی سے لے کر جان لیوا تک ہو سکتی ہے.', '• Redness and pain (first-degree)\n• Blisters and swelling (second-degree)\n• White or charred skin, numbness (third-degree)\n• Difficulty breathing if airway is affected', '• سرخ ہونا اور درد (پہلی درجے)\n• بلبلیں اور سوجن (دوسری درجے)\n• سفید یا جلا ہوا جلد، بے حسی (تیسری درجے)\n• اگر ہوا کی نالی متاثر ہو تو سانس لینے میں دشواری', '1. Remove the person from the source of burn.\n2. Cool the burn with cool (not cold) running water for 10-20 minutes.\n3. Remove any jewelry or tight items from the burned area before swelling occurs.\n4. Do NOT apply ice, butter, or ointments.\n5. Cover the burn with a sterile, non-stick bandage.\n6. Take over-the-counter pain relievers if needed.\n7. Seek medical attention for severe burns, electrical burns, or chemical burns.', '1. شخص کو جلن کے ذریعے سے ہٹا دیں۔\n2. جلن کو ٹھنڈے (نہ کہ ٹھنڈے) بہتے ہوئے پانی سے 10-20 منٹ تک ٹھنڈا کریں۔\n3. سوجن سے پہلے جلے ہوئے علاقے سے کوئی زیورات یا تنگ چیزیں ہٹا دیں۔\n4. برف، مکھن، یا مرہم نہ لگائیں۔\n5. جلن کو ایک سٹرائل، غیر چپک باندیج سے ڈھانپ دیں۔\n6. اگر ضرورت ہو تو اوور دی کاؤنٹر درد کی دوا لیں۔\n7. شدید جلن، بجلی کے زخم، یا کیمیکل جلن کے لیے طبی مدد حاصل کریں۔', '• Cool with running water\n• Remove tight items quickly\n• Cover with clean bandage', '• بہتے ہوئے پانی سے ٹھنڈا کریں\n• تنگ چیزیں جلدی ہٹا دیں\n• صاف باندیج سے ڈھانپ دیں', '• Do NOT apply ice directly\n• Do NOT use butter or ointments\n• Do NOT pop blisters', '• برف براہ راست نہ لگائیں\n• مکھن یا مرہم نہ استعمال کریں\n• بلبلیں نہ پھوڑیں', 'burns.jpg', 'https://www.youtube.com/embed/vz4A0i9qNQY', NULL, 3, 1, 9, '2026-05-06 09:47:46', '2026-05-10 09:13:29'),
(7, 'Heart Attack', 'دل کا دورہ', 'A heart attack occurs when blood flow to the heart is blocked, causing damage to heart muscle tissue.', 'دل کا دورہ اس وقت ہوتا ہے جب دل تک خون کا بہاؤ روک دیا جاتا ہے، جس سے دل کی پٹھی کو نقصان پہنچتا ہے.', '• Chest pain or discomfort\n• Shortness of breath\n• Pain in arms, back, neck, or jaw\n• Cold sweat\n• Nausea or lightheadedness\n• Fatigue', '• چھاتی میں درد یا بے چینی\n• سانس لینے میں دشواری\n• بازو، پٹھو، گردن یا جبڑے میں درد\n• ٹھنڈی پسینہ\n• متلی یا سر چکر\n• تھکاوٹ', '1. Call emergency services immediately (911 or local emergency number).\n2. Have the person sit down and rest in a comfortable position.\n3. Loosen any tight clothing.\n4. If the person is not allergic to aspirin and not taking blood thinners, have them chew one regular aspirin.\n5. If the person becomes unconscious, begin CPR if trained.\n6. Stay with the person until help arrives.\n7. Do NOT let the person drive themselves to the hospital.', '1. فورا ایمرجنسی سروسز کو کال کریں (911 یا مقامی ایمرجنسی نمبر)۔\n2. شخص کو آرام دہ پوزیشن میں بیٹھنے اور آرام کرنے دیں۔\n3. کسی بھی تنگ کپڑے کو کھول دیں۔\n4. اگر شخص آسپرین سے الرجی نہیں ہے اور خون رقیق کرنے والی دوا نہیں لے رہا، تو اسے ایک باقاعدہ آسپرین چبانے دیں۔\n5. اگر شخص بے ہوش ہو جائے، تو اگر تربیت یافتہ ہیں تو سی پی آر شروع کریں۔\n6. مدد آتے تک شخص کے ساتھ رہیں۔\n7. شخص کو خود اسپتال ڈرائیو کرنے نہ دیں۔', '• Call 911 immediately\n• Chew aspirin if not allergic\n• Stay calm and reassure the person', '• فورا 911 پر کال کریں\n• اگر الرجی نہیں ہے تو آسپرین چبائیں\n• پرامن رہیں اور شخص کو اطمینن دیں', '• Do NOT ignore chest pain\n• Do NOT let the person drive\n• Do NOT give food or drink', '• چھاتی کے درد کو نظر انداز نہ کریں\n• شخص کو ڈرائیو نہ کرنے دیں\n• کوئی کھانا یا پینا نہ دیں', 'heart_attack.jpg', 'https://www.youtube.com/embed/2_3rY5h-4Qs', NULL, 1, 1, 1, '2026-05-10 06:29:43', '2026-05-10 09:13:36'),
(8, 'Fracture', 'ہڈی ٹوٹنا', 'A fracture is a broken bone that can occur from trauma, overuse, or medical conditions weakening bones.', 'ہڈی ٹوٹنا ایک ٹوٹی ہوئی ہڈی ہے جو ٹراوما، زیادہ استعمال، یا طبی حالات سے ہو سکتی ہے جو ہڈیوں کو کمزور کرتی ہیں.', '• Severe pain\n• Swelling and bruising\n• Deformity or inability to move the affected area\n• Tenderness when touched\n• Visible bone protrusion (in severe cases)', '• شدید درد\n• سوجن اور چوٹ\n• بگاڑ یا متاثرہ علاقہ کو ہلانے کی ناقابلیت\n• چھونے پر درد\n• ہڈی کا باہر نکلنا (شدید کیسز میں)', '1. Do NOT move the person unless absolutely necessary.\n2. Call emergency services if the injury is severe.\n3. Immobilize the injured area using splints or padding.\n4. Apply ice packs wrapped in cloth to reduce swelling (15-20 minutes at a time).\n5. Elevate the injured area if possible.\n6. Do NOT try to realign the bone.\n7. Seek immediate medical attention.', '1. شخص کو ہلانے نہ دیں جب تک ضروری نہ ہو۔\n2. اگر زخم شدید ہے تو ایمرجنسی سروسز کو کال کریں۔\n3. متاثرہ علاقے کو سپلنٹس یا پیدنگ کا استعمال کر کے جمایں۔\n4. سوجن کم کرنے کے لیے کپڑے میں لپٹی برف کے پیکٹ لگائیں (15-20 منٹ تک)۔\n5. اگر ممکن ہو تو متاثرہ علاقے کو اونچا کریں۔\n6. ہڈی کو درست کرنے کی کوشش نہ کریں۔\n7. فورا طبی مدد حاصل کریں۔', '• Immobilize the injury\n• Apply ice to reduce swelling\n• Seek medical help', '• زخم کو جمائیں\n• سوجن کم کرنے کے لیے برف لگائیں\n• طبی مدد لیں', '• Do NOT move the injured person\n• Do NOT try to straighten the bone\n• Do NOT massage the area', '• زخمی شخص کو ہلانے نہ دیں\n• ہڈی کو سیدھا کرنے کی کوشش نہ کریں\n• علاقے کو مالش نہ کریں', 'fracture.jpg', 'https://www.youtube.com/embed/U4oY6vR0a8I', NULL, 2, 0, 0, '2026-05-10 06:29:43', '2026-05-10 06:29:43'),
(9, 'Burns', 'جلن', 'Burns are tissue damage from heat, chemicals, electricity, or radiation. Severity ranges from minor to life-threatening.', 'جلن گرمی، کیمیکل، بجلی، یا تابکاری سے ٹشو کا نقصان ہے۔ شدید معمولی سے لے کر جان لیوا تک ہو سکتی ہے.', '• Redness and pain (first-degree)\n• Blisters and swelling (second-degree)\n• White or charred skin, numbness (third-degree)\n• Difficulty breathing if airway is affected', '• سرخ ہونا اور درد (پہلی درجے)\n• بلبلیں اور سوجن (دوسری درجے)\n• سفید یا جلا ہوا جلد، بے حسی (تیسری درجے)\n• اگر ہوا کی نالی متاثر ہو تو سانس لینے میں دشواری', '1. Remove the person from the source of burn.\n2. Cool the burn with cool (not cold) running water for 10-20 minutes.\n3. Remove any jewelry or tight items from the burned area before swelling occurs.\n4. Do NOT apply ice, butter, or ointments.\n5. Cover the burn with a sterile, non-stick bandage.\n6. Take over-the-counter pain relievers if needed.\n7. Seek medical attention for severe burns, electrical burns, or chemical burns.', '1. شخص کو جلن کے ذریعے سے ہٹا دیں۔\n2. جلن کو ٹھنڈے (نہ کہ ٹھنڈے) بہتے ہوئے پانی سے 10-20 منٹ تک ٹھنڈا کریں۔\n3. سوجن سے پہلے جلے ہوئے علاقے سے کوئی زیورات یا تنگ چیزیں ہٹا دیں۔\n4. برف، مکھن، یا مرہم نہ لگائیں۔\n5. جلن کو ایک سٹرائل، غیر چپک باندیج سے ڈھانپ دیں۔\n6. اگر ضرورت ہو تو اوور دی کاؤنٹر درد کی دوا لیں۔\n7. شدید جلن، بجلی کے زخم، یا کیمیکل جلن کے لیے طبی مدد حاصل کریں۔', '• Cool with running water\n• Remove tight items quickly\n• Cover with clean bandage', '• بہتے ہوئے پانی سے ٹھنڈا کریں\n• تنگ چیزیں جلدی ہٹا دیں\n• صاف باندیج سے ڈھانپ دیں', '• Do NOT apply ice directly\n• Do NOT use butter or ointments\n• Do NOT pop blisters', '• برف براہ راست نہ لگائیں\n• مکھن یا مرہم نہ استعمال کریں\n• بلبلیں نہ پھوڑیں', 'burns.jpg', 'https://www.youtube.com/embed/vz4A0i9qNQY', NULL, 3, 1, 0, '2026-05-10 06:29:43', '2026-05-10 06:29:43');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_contacts`
--

CREATE TABLE `emergency_contacts` (
  `id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `service_name_ur` varchar(100) DEFAULT NULL,
  `phone_number` varchar(20) NOT NULL,
  `description` text DEFAULT NULL,
  `description_ur` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_contacts`
--

INSERT INTO `emergency_contacts` (`id`, `service_name`, `service_name_ur`, `phone_number`, `description`, `description_ur`, `icon`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Rescue 1122', 'ریسکیو 1122', '1122', 'Emergency Rescue Service', 'ایمرجنسی ریسکیو سروس', 'bi-ambulance', 'active', '2026-05-08 22:08:08', '2026-05-08 22:08:08'),
(2, 'Police 15', 'پولیس 15', '15', 'Police Emergency', 'پولیس ایمرجنسی', 'bi-shield-fill', 'active', '2026-05-08 22:08:08', '2026-05-08 22:08:08'),
(3, 'Fire Brigade 16', 'فائر بریگیڈ 16', '16', 'Fire Emergency Service', 'آگ بجھانے کی سروس', 'bi-fire-fill', 'active', '2026-05-08 22:08:08', '2026-05-08 22:08:08'),
(4, 'Ambulance 115', 'ایمبولینس 115', '115', 'Medical Emergency Service', 'طبی ایمرجنسی سروس', 'bi-truck-front-fill', 'active', '2026-05-08 22:08:08', '2026-05-08 22:08:08');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_help_cards`
--

CREATE TABLE `emergency_help_cards` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `subtitle` text DEFAULT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `icon_class` varchar(50) DEFAULT NULL,
  `bg_color` varchar(50) DEFAULT NULL,
  `border_color` varchar(50) DEFAULT NULL,
  `bg_opacity` varchar(10) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `onclick_event` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_help_cards`
--

INSERT INTO `emergency_help_cards` (`id`, `title`, `subtitle`, `button_text`, `button_link`, `icon_class`, `bg_color`, `border_color`, `bg_opacity`, `sort_order`, `is_active`, `onclick_event`, `created_at`, `updated_at`) VALUES
(1, 'Call Emergency', 'Dial 1122 for immediate emergency assistance', 'Call Now', 'tel:1122', 'bi-telephone-fill', '#ef4444', 'rgba(239,68,68,0.3)', '0.2', 1, 1, NULL, '2026-05-10 08:18:26', '2026-05-10 08:18:26'),
(2, 'Find Nearest Hospital', 'Locate closest medical facility', 'Find Hospital', 'https://www.google.com/maps/search?q=hospital+near+me', 'bi-hospital-fill', '#3b82f6', 'rgba(59,130,246,0.3)', '0.2', 2, 1, 'openGoogleMaps(event)', '2026-05-10 08:18:26', '2026-05-10 08:18:26');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_numbers`
--

CREATE TABLE `emergency_numbers` (
  `id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_numbers`
--

INSERT INTO `emergency_numbers` (`id`, `service_name`, `phone_number`, `description`, `category`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Rescue Emergency', '1122', 'Ambulance & Fire', 'Medical', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(2, 'Police Helpline', '15', 'Emergency Police Assistance', 'Police', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(3, 'Fire Brigade', '16', 'Fire Emergency Service', 'Fire', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(4, 'Edhi Ambulance', '115', 'Private Ambulance Service', 'Ambulance', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(5, 'Chhipa Ambulance', '1020', 'Private Ambulance Service', 'Ambulance', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(6, 'Aman Ambulance', '1022', 'Private Ambulance Service', 'Ambulance', 'active', '2026-05-10 08:26:49', '2026-05-10 08:32:05'),
(7, 'Blood Bank Helpline', '0800-44422', 'Blood donation and request', 'Medical', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(8, 'Child Protection Helpline', '1098', 'Child rescue and protection', 'Child Protection', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(9, 'Legal Aid Helpline', '1099', 'Legal assistance', 'Other', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(10, 'Motorway Police', '130', 'Motorway assistance', 'Police', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(11, 'Electricity Emergency', '118', 'Power outage or electric hazard', 'Other', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(12, 'Sui Gas Emergency', '1199', 'Gas leakage or fire', 'Fire', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(13, 'PDMA Disaster Helpline', '1700', 'Disaster management', 'Disaster', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(14, 'Mental Health Helpline', '1166', 'Psychological support', 'Mental Health', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(15, 'Poison Control Center', '1166', 'Poisoning emergency', 'Poison Control', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(16, 'Health Helpline', '1166', 'General health queries', 'Medical', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(17, 'Women Helpline', '1043', 'Women protection and help', 'Women Helpline', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(18, 'PTA Complaint Helpline', '0800-55055', 'Telecom complaints', 'Other', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(19, 'Civil Defense', '1334', 'Emergency response', 'Other', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(20, 'Flood / Disaster Rescue', '1700', 'Natural disaster rescue', 'Disaster', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(21, 'SIUT Emergency', '111-000-313', 'Kidney and specialized medical emergency', 'Medical', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(22, 'Jinnah Hospital Emergency', '99201300', 'Public hospital emergency', 'Medical', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(23, 'Civil Hospital Karachi', '99215740', 'Public hospital emergency', 'Medical', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(24, 'Mayo Hospital Lahore', '042-99211119', 'Public hospital emergency', 'Medical', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49'),
(25, 'PIMS Islamabad', '051-9261170', 'Public hospital emergency', 'Medical', 'active', '2026-05-10 08:26:49', '2026-05-10 08:26:49');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_steps`
--

CREATE TABLE `emergency_steps` (
  `id` int(11) NOT NULL,
  `emergency_id` int(11) NOT NULL,
  `step_number` int(11) NOT NULL,
  `instruction` text DEFAULT NULL,
  `instruction_ur` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_steps`
--

INSERT INTO `emergency_steps` (`id`, `emergency_id`, `step_number`, `instruction`, `instruction_ur`, `image`, `created_at`) VALUES
(1, 1, 1, 'Call emergency services immediately (911 or local emergency number).', 'فورا ایمرجنسی سروسز کو کال کریں (911 یا مقامی ایمرجنسی نمبر)۔', 'step1_call.jpg', '2026-05-06 09:47:29'),
(2, 1, 2, 'Have the person sit down and rest in a comfortable position.', 'شخص کو آرام دہ پوزیشن میں بیٹھنے اور آرام کرنے دیں۔', 'step2_sit.jpg', '2026-05-06 09:47:29'),
(3, 1, 3, 'Loosen any tight clothing.', 'کسی بھی تنگ کپڑے کو کھول دیں۔', 'step3_loosen.jpg', '2026-05-06 09:47:29'),
(4, 1, 4, 'If the person is not allergic to aspirin and not taking blood thinners, have them chew one regular aspirin.', 'اگر شخص آسپرین سے الرجی نہیں ہے اور خون رقیق کرنے والی دوا نہیں لے رہا، تو اسے ایک باقاعدہ آسپرین چبانے دیں۔', 'step4_aspirin.jpg', '2026-05-06 09:47:29'),
(5, 1, 1, 'Call emergency services immediately (911 or local emergency number).', 'فورا ایمرجنسی سروسز کو کال کریں (911 یا مقامی ایمرجنسی نمبر)۔', 'step1_call.jpg', '2026-05-06 09:47:46'),
(6, 1, 2, 'Have the person sit down and rest in a comfortable position.', 'شخص کو آرام دہ پوزیشن میں بیٹھنے اور آرام کرنے دیں۔', 'step2_sit.jpg', '2026-05-06 09:47:46'),
(7, 1, 3, 'Loosen any tight clothing.', 'کسی بھی تنگ کپڑے کو کھول دیں۔', 'step3_loosen.jpg', '2026-05-06 09:47:46'),
(8, 1, 4, 'If the person is not allergic to aspirin and not taking blood thinners, have them chew one regular aspirin.', 'اگر شخص آسپرین سے الرجی نہیں ہے اور خون رقیق کرنے والی دوا نہیں لے رہا، تو اسے ایک باقاعدہ آسپرین چبانے دیں۔', 'step4_aspirin.jpg', '2026-05-06 09:47:46'),
(9, 1, 1, 'Call emergency services immediately (911 or local emergency number).', 'فورا ایمرجنسی سروسز کو کال کریں (911 یا مقامی ایمرجنسی نمبر)۔', 'step1_call.jpg', '2026-05-10 06:29:43'),
(10, 1, 2, 'Have the person sit down and rest in a comfortable position.', 'شخص کو آرام دہ پوزیشن میں بیٹھنے اور آرام کرنے دیں۔', 'step2_sit.jpg', '2026-05-10 06:29:43'),
(11, 1, 3, 'Loosen any tight clothing.', 'کسی بھی تنگ کپڑے کو کھول دیں۔', 'step3_loosen.jpg', '2026-05-10 06:29:43'),
(12, 1, 4, 'If the person is not allergic to aspirin and not taking blood thinners, have them chew one regular aspirin.', 'اگر شخص آسپرین سے الرجی نہیں ہے اور خون رقیق کرنے والی دوا نہیں لے رہا، تو اسے ایک باقاعدہ آسپرین چبانے دیں۔', 'step4_aspirin.jpg', '2026-05-10 06:29:43');

-- --------------------------------------------------------

--
-- Table structure for table `feature_cards`
--

CREATE TABLE `feature_cards` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feature_cards`
--

INSERT INTO `feature_cards` (`id`, `title`, `description`, `icon`, `sort_order`, `created_at`) VALUES
(1, 'Step-by-Step Guides', 'Clear, easy-to-follow instructions for any medical emergency situation', 'bi-list-check', 0, '2026-05-10 06:29:43'),
(2, 'Emergency Contacts', 'Quick access to ambulance, hospital, and emergency services across Pakistan', 'bi-telephone-fill', 0, '2026-05-10 06:29:43'),
(3, 'Be Prepared', 'Learn essential first aid skills before emergencies happen', 'bi-shield-check', 0, '2026-05-10 06:29:43'),
(4, 'Trusted Information', 'Medical expert-reviewed content following international standards', 'bi-award-fill', 0, '2026-05-10 06:29:43');

-- --------------------------------------------------------

--
-- Table structure for table `guides`
--

CREATE TABLE `guides` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) DEFAULT NULL,
  `title_ur` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_ur` text DEFAULT NULL,
  `steps` longtext DEFAULT NULL,
  `steps_ur` text DEFAULT NULL,
  `youtube_url` varchar(500) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `video_url_en` varchar(255) DEFAULT NULL,
  `video_url_ur` varchar(255) DEFAULT NULL,
  `important_notes_en` text DEFAULT NULL,
  `important_notes_ur` text DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `priority` enum('CRITICAL','URGENT','NORMAL') DEFAULT 'NORMAL',
  `difficulty` enum('BEGINNER','INTERMEDIATE','ADVANCED') DEFAULT 'BEGINNER',
  `read_time` int(11) DEFAULT 5,
  `reminder` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guides`
--

INSERT INTO `guides` (`id`, `title`, `slug`, `title_ur`, `description`, `description_ur`, `steps`, `steps_ur`, `youtube_url`, `image`, `video_url_en`, `video_url_ur`, `important_notes_en`, `important_notes_ur`, `category_id`, `status`, `views`, `created_at`, `updated_at`, `priority`, `difficulty`, `read_time`, `reminder`) VALUES
(37, 'Burns Treatment', 'burns-treatment', NULL, 'Comprehensive guide for treating burns of all types and severity levels.', NULL, '[{\"title_en\":\"Remove from Heat Source\",\"title_ur\":\"\\u062d\\u0631\\u0627\\u0631\\u062a \\u06a9\\u06d2 \\u0630\\u0631\\u06cc\\u0639\\u06d2 \\u0633\\u06d2 \\u06c1\\u0679\\u0627\\u0626\\u06cc\\u06ba\",\"description_en\":\"Immediately move the person away from the source of the burn.\",\"description_ur\":\"\\u0641\\u0648\\u0631\\u0627\\u064b \\u0634\\u062e\\u0635 \\u06a9\\u0648 \\u062c\\u0644\\u0646 \\u06a9\\u06d2 \\u0630\\u0631\\u06cc\\u0639\\u06d2 \\u0633\\u06d2 \\u062f\\u0648\\u0631 \\u06c1\\u0679\\u0627\\u0626\\u06cc\\u06ba\\u06d4\"}]', NULL, NULL, '1778408212_Burns.jpg', 'https://www.youtube.com/embed/7YPZIvDsd_w', 'https://www.youtube.com/embed/gByeq6t99FI', 'Never apply butter, oil, or ointments to burns.', 'جلن پر مکھن، تیل، یا مرہم کبھی نہ لگائیں۔', 2, 'active', 14, '2026-05-10 09:23:11', '2026-05-12 06:07:27', 'NORMAL', 'BEGINNER', 5, NULL),
(38, 'Heart Attack First Aid', 'heart-attack-first-aid', NULL, 'Critical emergency response for suspected heart attacks.', NULL, '[{\"title_en\":\"Call Emergency Services\",\"title_ur\":\"\\u0627\\u06cc\\u0645\\u0631\\u062c\\u0646\\u0633\\u06cc \\u0633\\u0631\\u0648\\u0633\\u0632 \\u06a9\\u0648 \\u06a9\\u0627\\u0644 \\u06a9\\u0631\\u06cc\\u06ba\",\"description_en\":\"Immediately call 911 or your local emergency number.\",\"description_ur\":\"\\u0641\\u0648\\u0631\\u0627\\u064b 911 \\u06cc\\u0627 \\u0627\\u067e\\u0646\\u06d2 \\u0645\\u0642\\u0627\\u0645\\u06cc \\u0627\\u06cc\\u0645\\u0631\\u062c\\u0646\\u0633\\u06cc \\u0646\\u0645\\u0628\\u0631 \\u067e\\u0631 \\u06a9\\u0627\\u0644 \\u06a9\\u0631\\u06cc\\u06ba\\u06d4\"}]', NULL, NULL, '1778408879_CPR.jpg', 'https://www.youtube.com/embed/7YPZIvDsd_w', 'https://www.youtube.com/embed/gByeq6t99FI', 'Time is critical during a heart attack. Every minute counts.', 'دل کے دورے کے دوران وقت ناقابل یقین اہمیت رکھتا ہے۔ ہر منٹ اہمیت رکھتا ہے۔', 1, 'active', 2, '2026-05-10 09:23:11', '2026-05-11 08:17:51', 'NORMAL', 'BEGINNER', 5, NULL),
(39, 'Fracture First Aid', 'fracture-first-aid', NULL, 'Essential guide for managing suspected bone fractures.', NULL, '[{\"title_en\":\"Assess the Situation\",\"title_ur\":\"\\u0635\\u0648\\u0631\\u062a \\u062d\\u0627\\u0644 \\u06a9\\u0627 \\u062c\\u0627\\u0626\\u0632\\u06c1 \\u0644\\u06cc\\u06ba\",\"description_en\":\"Check for signs of fracture: severe pain, swelling, deformity.\",\"description_ur\":\"\\u06c1\\u0688\\u06cc \\u0679\\u0648\\u0679\\u0646\\u06d2 \\u06a9\\u06cc \\u0639\\u0644\\u0627\\u0645\\u0627\\u062a \\u06a9\\u06d2 \\u0644\\u06cc\\u06d2 \\u0686\\u06cc\\u06a9 \\u06a9\\u0631\\u06cc\\u06ba: \\u0634\\u062f\\u06cc\\u062f \\u062f\\u0631\\u062f\\u060c \\u0633\\u0648\\u062c\\u0646\\u060c \\u0628\\u06af\\u0627\\u0691\\u06d4\"}]', NULL, NULL, '1778408901_Fracture.jpg', 'https://www.youtube.com/embed/7YPZIvDsd_w', 'https://www.youtube.com/embed/gByeq6t99FI', 'Never try to straighten a broken bone or push protruding bone back in.', 'ٹوٹی ہوئی ہڈی کو سیدھا کرنے یا باہر نکلتی ہوئی ہڈی کو اندر دھیلنے کی کوشش نہ کریں۔', 3, 'active', 6, '2026-05-10 09:23:11', '2026-05-11 08:17:45', 'NORMAL', 'BEGINNER', 5, NULL),
(40, 'Choking Emergency', 'choking-emergency', NULL, 'Life-saving techniques for choking victims.', NULL, '[{\"title_en\":\"Assess Severity\",\"title_ur\":\"\\u0634\\u062f\\u062a \\u06a9\\u0627 \\u062c\\u0627\\u0626\\u0632\\u06c1 \\u0644\\u06cc\\u06ba\",\"description_en\":\"Ask \\\"Are you choking?\\\" If the person can speak, cough, or breathe.\",\"description_ur\":\"\\u067e\\u0648\\u0686\\u06be\\u06cc\\u06ba \\\"\\u06a9\\u06cc\\u0627 \\u0622\\u067e \\u06af\\u06be\\u0679 \\u0631\\u06c1\\u06d2 \\u06c1\\u06cc\\u06ba\\u061f\\\" \\u0627\\u06af\\u0631 \\u0634\\u062e\\u0635 \\u0628\\u0648\\u0644 \\u0633\\u06a9\\u062a\\u0627 \\u06c1\\u06d2\\u060c \\u06a9\\u06be\\u0627\\u0646\\u0633 \\u0633\\u06a9\\u062a\\u0627 \\u06c1\\u06d2\\u060c \\u06cc\\u0627 \\u0633\\u0627\\u0646\\u0633 \\u0644\\u06d2 \\u0633\\u06a9\\u062a\\u0627 \\u06c1\\u06d2\\u06d4\"}]', NULL, NULL, '1778408973_Choking.jpg', 'https://www.youtube.com/embed/7YPZIvDsd_w', 'https://www.youtube.com/embed/gByeq6t99FI', 'Never slap a choking person on the back while they are upright.', 'گھٹنے والے شخص کو سیدھے کھڑے ہونے پر پیٹھ پر تھپڑ نہ ماریں کیونکہ اس سے روک زیادہ خراب ہو سکتی ہے۔', 6, 'active', 0, '2026-05-10 09:23:11', '2026-05-10 10:29:33', 'NORMAL', 'BEGINNER', 5, NULL),
(41, 'Bleeding Control', 'bleeding-control', NULL, 'Essential techniques for controlling severe bleeding.', NULL, '[{\"title_en\":\"Assess the Bleeding\",\"title_ur\":\"\\u062e\\u0648\\u0646 \\u0628\\u06c1\\u0646\\u06d2 \\u06a9\\u0627 \\u062c\\u0627\\u0626\\u0632\\u06c1 \\u0644\\u06cc\\u06ba\",\"description_en\":\"Determine the severity of bleeding. Arterial bleeding spurts bright red blood.\",\"description_ur\":\"\\u062e\\u0648\\u0646 \\u0628\\u06c1\\u0646\\u06d2 \\u06a9\\u06cc \\u0634\\u062f\\u062a \\u06a9\\u0627 \\u062a\\u0639\\u06cc\\u0646 \\u06a9\\u0631\\u06cc\\u06ba\\u06d4 \\u0634\\u0631\\u06cc\\u0627\\u0646\\u06cc \\u062e\\u0648\\u0646 \\u0628\\u06c1\\u0646\\u0627 \\u0686\\u0645\\u06a9\\u062a\\u06cc \\u0633\\u0631\\u062e \\u0644\\u06c1\\u0648 \\u06a9\\u0627 \\u0641\\u0648\\u0627\\u0631\\u06c1 \\u06c1\\u06d2\\u06d4\"}]', NULL, NULL, '1778408996_bleeding.jpg', 'https://www.youtube.com/embed/7YPZIvDsd_w', 'https://www.youtube.com/embed/gByeq6t99FI', 'Never remove objects embedded in wounds as they may be controlling bleeding.', 'زخموں میں گھری ہوئی اشیاء کو کبھی نہ نکالیں کیونکہ وہ خون بہنے کو کنٹرول کر رہی ہو سکتی ہیں۔', 4, 'active', 4, '2026-05-10 09:23:11', '2026-05-10 10:29:56', 'NORMAL', 'BEGINNER', 5, NULL),
(42, 'Stroke Recognition', 'stroke-recognition', NULL, 'Critical guide for recognizing stroke symptoms and providing immediate care.', NULL, '[{\"title_en\":\"Use FAST Method\",\"title_ur\":\"FAST \\u0637\\u0631\\u06cc\\u0642\\u06c1 \\u0627\\u0633\\u062a\\u0639\\u0645\\u0627\\u0644 \\u06a9\\u0631\\u06cc\\u06ba\",\"description_en\":\"F - Face: Ask person to smile. Does one side droop?\",\"description_ur\":\"F - \\u0686\\u06c1\\u0631\\u06c1: \\u0634\\u062e\\u0635 \\u0633\\u06d2 \\u0645\\u0633\\u06a9\\u0631\\u0627\\u0646\\u06d2 \\u06a9\\u0648 \\u06a9\\u06c1\\u06cc\\u06ba\\u06d4 \\u06a9\\u06cc\\u0627 \\u0627\\u06cc\\u06a9 \\u0637\\u0631\\u0641 \\u0644\\u0679\\u06a9 \\u062c\\u0627\\u062a\\u06cc \\u06c1\\u06d2\\u061f\"}]', NULL, NULL, '1778409036_Shock.jpg', 'https://www.youtube.com/embed/7YPZIvDsd_w', 'https://www.youtube.com/embed/gByeq6t99FI', 'Time is brain - every minute counts during a stroke.', 'وقت دماغ ہے - سٹروک کے دوران ہر منٹ اہمیت رکھتا ہے۔', 1, 'active', 0, '2026-05-10 09:23:11', '2026-05-10 10:30:36', 'NORMAL', 'BEGINNER', 5, NULL),
(43, 'Electric Shock Response', 'electric-shock-response', NULL, 'Essential safety procedures for electric shock incidents.', NULL, '[{\"title_en\":\"Ensure Scene Safety\",\"title_ur\":\"\\u0645\\u0646\\u0638\\u0631 \\u06a9\\u06cc \\u062d\\u0641\\u0627\\u0638\\u062a \\u06cc\\u0642\\u06cc\\u0646\\u06cc \\u0628\\u0646\\u0627\\u0626\\u06cc\\u06ba\",\"description_en\":\"Do not touch the person until power is off.\",\"description_ur\":\"\\u062c\\u0628 \\u062a\\u06a9 \\u0628\\u062c\\u0644\\u06cc \\u0628\\u0646\\u062f \\u0646\\u06c1 \\u06c1\\u0648 \\u062c\\u0627\\u0626\\u06d2 \\u0634\\u062e\\u0635 \\u06a9\\u0648 \\u0645\\u062a \\u0686\\u06be\\u0648\\u0626\\u06cc\\u06ba\\u06d4\"}]', NULL, NULL, '1778409087_emergency-response.jpg', 'https://www.youtube.com/embed/7YPZIvDsd_w', 'https://www.youtube.com/embed/gByeq6t99FI', 'Always assume electrical injury is more severe than it appears.', 'ہمیشہ یہ فرض کریں کہ برقی چوٹ ظاہر سے زیادہ شدید ہے۔', 1, 'active', 1, '2026-05-10 09:23:11', '2026-05-10 10:31:27', 'NORMAL', 'BEGINNER', 5, NULL),
(44, 'Heat Stroke Treatment', 'heat-stroke-treatment', NULL, 'Critical emergency response for heat stroke.', NULL, '[{\"title_en\":\"Call Emergency Services\",\"title_ur\":\"\\u0627\\u06cc\\u0645\\u0631\\u062c\\u0646\\u0633\\u06cc \\u0633\\u0631\\u0648\\u0633\\u0632 \\u06a9\\u0648 \\u06a9\\u0627\\u0644 \\u06a9\\u0631\\u06cc\\u06ba\",\"description_en\":\"Call 911 immediately for heat stroke.\",\"description_ur\":\"\\u06af\\u0631\\u0645\\u06cc \\u06a9\\u06d2 \\u062f\\u0648\\u0631\\u06d2 \\u06a9\\u06d2 \\u0644\\u06cc\\u06d2 \\u0641\\u0648\\u0631\\u0627\\u064b 911 \\u067e\\u0631 \\u06a9\\u0627\\u0644 \\u06a9\\u0631\\u06cc\\u06ba\\u06d4\"}]', NULL, NULL, '1778409132_Heat.jpg', 'https://www.youtube.com/embed/7YPZIvDsd_w', 'https://www.youtube.com/embed/gByeq6t99FI', 'Heat stroke is different from heat exhaustion.', 'گرمی کا دورہ گرمی کی تھکان سے مختلف ہے۔', 5, 'active', 0, '2026-05-10 09:23:11', '2026-05-10 10:32:12', 'NORMAL', 'BEGINNER', 5, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `guide_steps`
--

CREATE TABLE `guide_steps` (
  `id` int(11) NOT NULL,
  `guide_id` int(11) NOT NULL,
  `step_number` int(11) NOT NULL,
  `step_en` text NOT NULL,
  `step_ur` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_library`
--

CREATE TABLE `media_library` (
  `id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `file_type` varchar(50) NOT NULL,
  `file_size` int(11) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(11) NOT NULL,
  `page_key` varchar(50) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `page_key`, `title`, `slug`, `content`, `meta_title`, `meta_description`, `meta_keywords`, `status`, `updated_by`, `updated_at`) VALUES
(1, 'about', 'About AidPak', NULL, '<h1>About AidPak</h1><p>AidPak is Pakistan\'s premier first aid and emergency response platform...</p>', NULL, 'About AidPak - Pakistan First Aid Emergency Platform', NULL, 'active', NULL, '2026-05-08 22:08:08'),
(2, 'contact', 'Contact Us', NULL, '<h1>Contact AidPak</h1><p>Get in touch with our team for any emergency assistance...</p>', NULL, 'Contact AidPak Emergency Services', NULL, 'active', NULL, '2026-05-08 22:08:08'),
(3, 'privacy', 'Privacy Policy', NULL, '<h1>Privacy Policy</h1><p>Your privacy is important to us...</p>', NULL, 'AidPak Privacy Policy', NULL, 'active', NULL, '2026-05-08 22:08:08'),
(4, 'terms', 'Terms of Service', NULL, '<h1>Terms of Service</h1><p>By using AidPak, you agree to...</p>', NULL, 'AidPak Terms of Service', NULL, 'active', NULL, '2026-05-08 22:08:08'),
(5, '', 'About Us', 'about-us', '<h1>About AIDPAK</h1><p>Your trusted first aid guide platform...</p>', 'About AIDPAK - First Aid Guide Platform', 'Learn about our mission to provide life-saving first aid information', NULL, '', NULL, '2026-05-10 06:46:52');

-- --------------------------------------------------------

--
-- Table structure for table `search_logs`
--

CREATE TABLE `search_logs` (
  `id` int(11) NOT NULL,
  `query` varchar(255) NOT NULL,
  `results_count` int(11) DEFAULT 0,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `search_logs`
--

INSERT INTO `search_logs` (`id`, `query`, `results_count`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 'heart attack', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 OPR/130.0.0.0', '2026-05-06 19:15:38'),
(2, 'heart attack', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 OPR/130.0.0.0', '2026-05-06 19:18:33'),
(3, 'heart attack', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 OPR/130.0.0.0', '2026-05-06 19:19:23'),
(4, 'heart attack', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 OPR/130.0.0.0', '2026-05-06 19:19:25'),
(5, 'burns', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-06 20:09:01'),
(6, 'burns', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-05-06 20:09:03'),
(7, 'heart attack', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-06 20:11:50'),
(8, 'cpr', 0, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-06 20:11:51'),
(9, 'cpr', 0, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-06 20:12:40'),
(10, 'burns', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-06 20:12:41'),
(11, 'fracture', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-06 20:12:42'),
(12, 'choking', 0, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-06 20:12:44'),
(13, 'heart attack', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-06 20:12:45'),
(14, 'heart attack', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-06 20:14:23'),
(15, 'heart attack', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0', '2026-05-06 20:26:06'),
(16, 'heart attack', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-06 20:55:49'),
(17, 'cpr', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-06 21:21:39'),
(18, 'heart attack', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 07:09:51'),
(19, 'cpr', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 07:10:00'),
(20, 'burns', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 07:10:16'),
(21, 'fracture', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 07:10:18'),
(22, 'choking', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-07 07:10:19'),
(23, 'Burns', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-08 17:18:13'),
(24, 'Ambulance', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-08 17:18:40');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('text','textarea','image','number') DEFAULT 'text',
  `description` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `updated_at`) VALUES
(1, 'website_name', 'AidPak', 'text', 'Website Name', '2026-05-08 22:08:08'),
(2, 'website_email', 'info@aidpak.com', 'text', 'Website Email', '2026-05-08 22:08:08'),
(3, 'website_phone', '+92-300-1234567', 'text', 'Website Phone Number', '2026-05-08 22:08:08'),
(4, 'website_logo', '', 'image', 'Website Logo', '2026-05-08 22:08:08'),
(5, 'maintenance_mode', '0', 'text', 'Maintenance Mode (0=off, 1=on)', '2026-05-08 22:08:08'),
(6, 'site_name', 'AIDPAK - First Aid Guide Platform', 'text', NULL, '2026-05-10 06:44:39'),
(7, 'site_email', 'info@aidpak.com', '', NULL, '2026-05-10 06:44:39'),
(8, 'site_phone', '+92 300 1234567', '', NULL, '2026-05-10 06:44:39'),
(9, 'site_logo', 'logo_1778487629.png', 'image', NULL, '2026-05-11 08:20:29'),
(10, 'site_description', 'Your trusted first aid guide platform', 'textarea', NULL, '2026-05-10 06:44:39');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_group` varchar(50) DEFAULT 'general',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_group`, `updated_at`) VALUES
(1, 'hero_badge', 'EMERGENCY READY', 'hero', '2026-05-10 06:29:43'),
(2, 'hero_title', 'Be Prepared.<br>Save Lives.', 'hero', '2026-05-10 06:29:43'),
(3, 'hero_description', 'Access life-saving first aid guides instantly. Be the hero in emergency situations with step-by-step medical instructions designed for Pakistan.', 'hero', '2026-05-10 06:29:43'),
(4, 'hero_cta_primary_text', 'Get Started', 'hero', '2026-05-10 06:29:43'),
(5, 'hero_cta_primary_link', 'signup.php', 'hero', '2026-05-10 06:29:43'),
(6, 'hero_cta_secondary_text', 'Explore Guides', 'hero', '2026-05-10 06:29:43'),
(7, 'hero_cta_secondary_link', 'guides.php', 'hero', '2026-05-10 06:29:43'),
(8, 'hero_image', 'assets/images/right2.png', 'hero', '2026-05-10 06:29:43');

-- --------------------------------------------------------

--
-- Table structure for table `stats`
--

CREATE TABLE `stats` (
  `id` int(11) NOT NULL,
  `number` varchar(20) NOT NULL,
  `label` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stats`
--

INSERT INTO `stats` (`id`, `number`, `label`, `icon`, `sort_order`, `created_at`) VALUES
(1, '10K+', 'Trusted Users', 'bi-people-fill', 0, '2026-05-10 06:29:43'),
(2, '500+', 'First Aid Guides', 'bi-book-fill', 0, '2026-05-10 06:29:43'),
(3, '1122', 'Emergency Support', 'bi-telephone-fill', 0, '2026-05-10 06:29:43'),
(4, '24/7', 'Always Ready', 'bi-clock-fill', 0, '2026-05-10 06:29:43');

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` int(11) NOT NULL,
  `ticket_id` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('open','in_progress','closed') DEFAULT 'open',
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `admin_reply` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `contact_info`
--
ALTER TABLE `contact_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emergencies`
--
ALTER TABLE `emergencies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_featured` (`is_featured`);
ALTER TABLE `emergencies` ADD FULLTEXT KEY `idx_search` (`title`,`description`,`symptoms`);

--
-- Indexes for table `emergency_contacts`
--
ALTER TABLE `emergency_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emergency_help_cards`
--
ALTER TABLE `emergency_help_cards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emergency_numbers`
--
ALTER TABLE `emergency_numbers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emergency_steps`
--
ALTER TABLE `emergency_steps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_emergency` (`emergency_id`);

--
-- Indexes for table `feature_cards`
--
ALTER TABLE `feature_cards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guides`
--
ALTER TABLE `guides`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `guide_steps`
--
ALTER TABLE `guide_steps`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_guide_step` (`guide_id`,`step_number`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indexes for table `media_library`
--
ALTER TABLE `media_library`
  ADD PRIMARY KEY (`id`),
  ADD KEY `uploaded_by` (`uploaded_by`),
  ADD KEY `idx_type` (`file_type`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `page_key` (`page_key`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `search_logs`
--
ALTER TABLE `search_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `stats`
--
ALTER TABLE `stats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_id` (`ticket_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_priority` (`priority`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `contact_info`
--
ALTER TABLE `contact_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `emergencies`
--
ALTER TABLE `emergencies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `emergency_contacts`
--
ALTER TABLE `emergency_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `emergency_help_cards`
--
ALTER TABLE `emergency_help_cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `emergency_numbers`
--
ALTER TABLE `emergency_numbers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `emergency_steps`
--
ALTER TABLE `emergency_steps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `feature_cards`
--
ALTER TABLE `feature_cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `guides`
--
ALTER TABLE `guides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `guide_steps`
--
ALTER TABLE `guide_steps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_library`
--
ALTER TABLE `media_library`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `search_logs`
--
ALTER TABLE `search_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `stats`
--
ALTER TABLE `stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `emergencies`
--
ALTER TABLE `emergencies`
  ADD CONSTRAINT `emergencies_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `emergency_steps`
--
ALTER TABLE `emergency_steps`
  ADD CONSTRAINT `emergency_steps_ibfk_1` FOREIGN KEY (`emergency_id`) REFERENCES `emergencies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `guides`
--
ALTER TABLE `guides`
  ADD CONSTRAINT `guides_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `guide_steps`
--
ALTER TABLE `guide_steps`
  ADD CONSTRAINT `guide_steps_ibfk_1` FOREIGN KEY (`guide_id`) REFERENCES `guides` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `media_library`
--
ALTER TABLE `media_library`
  ADD CONSTRAINT `media_library_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pages`
--
ALTER TABLE `pages`
  ADD CONSTRAINT `pages_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD CONSTRAINT `support_tickets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
