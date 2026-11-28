-- /sql/schema.sql

CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `key_name` VARCHAR(50) NOT NULL UNIQUE,
  `value` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `settings` (`key_name`, `value`) VALUES
('bento_text', '1600'), ('bento_print', '1800'), ('cake_small', '2500'), ('cake_kg', '1900'),
('urgent_fee', '500'), ('delivery_price', '300'), ('delivery_free_from_kg', '5'),
('decor_figures_price', '0'), ('decor_print_price', '0'), ('prepayment', '1000'),
('rating_base_count', '27'), ('rating_base_avg', '5.0'),
('contacts_phone', '+7 (952) 487-06-85'),
('contacts_address', 'рп Панковка, Великий Новгород, ул. Советская, 7'),
('contacts_vk', 'https://vk.ru/galinkintortik'),
('contacts_vk_chat', 'https://vk.me/galinkintortik'),
('contacts_max', 'https://max.ru/u/f9LHodD0cOKdSuMjEvtzeXNHP9P8t4Y8RhoyJdxoxssW1FTcn1l6P209dAM'),
('hours_mon_open', ''), ('hours_mon_close', ''), ('hours_mon_closed', '1'),
('hours_tue_open', '12:00'), ('hours_tue_close', '18:00'), ('hours_tue_closed', '0'),
('hours_wed_open', '12:00'), ('hours_wed_close', '18:00'), ('hours_wed_closed', '0'),
('hours_thu_open', '12:00'), ('hours_thu_close', '18:00'), ('hours_thu_closed', '0'),
('hours_fri_open', '12:00'), ('hours_fri_close', '18:00'), ('hours_fri_closed', '0'),
('hours_sat_open', '10:00'), ('hours_sat_close', '16:00'), ('hours_sat_closed', '0'),
('hours_sun_open', '10:00'), ('hours_sun_close', '14:00'), ('hours_sun_closed', '0');

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `fillings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `fillings` (`title`, `description`, `sort_order`) 
SELECT 'Молочная девочка с малиной', 'Нежный крем и малина', 10 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `fillings`);


CREATE TABLE IF NOT EXISTS `works` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(150) NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `price` VARCHAR(50) DEFAULT '',
  `image` VARCHAR(255) NOT NULL,
  `is_visible` TINYINT(1) DEFAULT 1,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `works` (`title`, `category`, `price`, `image`, `is_visible`, `sort_order`) 
SELECT title, category, price, image, is_visible, sort_order FROM (
  SELECT 'Бенто-торт с надписью' AS title, 'Бенто' AS category, '' AS price, 'img/bento.webp' AS image, 1 AS is_visible, 10 AS sort_order UNION ALL
  SELECT 'Розовый торт с лентами', 'Дни рождения', '', 'img/pink-bows.webp', 1, 20 UNION ALL
  SELECT 'Торт с силуэтом девушки', 'Дни рождения', '', 'img/silhouette.webp', 1, 30 UNION ALL
  SELECT 'Торт «Уже 14» с косметикой', 'Дни рождения', '', 'img/makeup.webp', 1, 40 UNION ALL
  SELECT 'Торт с шоколадными подтёками и паспортом', 'Дни рождения', '', 'img/drip14.webp', 1, 50 UNION ALL
  SELECT 'Торт-паспорт на 14 лет', 'Дни рождения', '', 'img/passport.webp', 1, 60 UNION ALL
  SELECT 'Торт с единорогами на 4 года', 'Детские', '', 'img/unicorn.webp', 1, 70 UNION ALL
  SELECT 'Торт Майнкрафт', 'Детские', '', 'img/minecraft.webp', 1, 80 UNION ALL
  SELECT 'Космический торт', 'Детские', '', 'img/space.webp', 1, 90 UNION ALL
  SELECT 'Свадебный торт с розами', 'Свадебные', '', 'img/wedding.webp', 1, 100 UNION ALL
  SELECT 'Новогодний торт с лошадью', 'Праздники', '', 'img/horse-print.webp', 1, 110 UNION ALL
  SELECT 'Новогодний торт с золотой лошадью', 'Праздники', '', 'img/horse-gold.webp', 1, 120 UNION ALL
  SELECT 'Капкейки к 8 марта', 'Праздники', '', 'img/cupcakes.webp', 1, 130
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `works`);

CREATE TABLE IF NOT EXISTS `reviews` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `rating` TINYINT NOT NULL,
  `text` TEXT NOT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `is_approved` TINYINT(1) DEFAULT 0,
  `is_imported` TINYINT(1) DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `reviews` (`name`, `rating`, `text`, `photo`, `is_approved`, `is_imported`)
SELECT name, rating, text, photo, is_approved, is_imported FROM (
  SELECT 'Ольчик' AS name, 5 AS rating, 'Тортик очень вкусный и сочный, всем гостям понравился. Рекомендую всем и теперь буду заказывать только у Галины.' AS text, NULL AS photo, 1 AS is_approved, 1 AS is_imported UNION ALL
  SELECT 'Инна', 5, 'Вкуснейший торт «молочная девочка» с нежным кремом и малиной. Сюрприз удался, все были в восторге.', NULL, 1, 1 UNION ALL
  SELECT 'Надежда', 5, 'Супер тортик, действительно очень вкусный. Брали «молочную девочку» с малиной.', NULL, 1, 1 UNION ALL
  SELECT 'Вероника', 5, 'Тортик очень вкусный! Спасибо!', NULL, 1, 1
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `reviews`);

CREATE TABLE IF NOT EXISTS `faq` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `question` VARCHAR(255) NOT NULL,
  `answer` TEXT NOT NULL,
  `sort_order` INT DEFAULT 0,
  `is_visible` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `faq` (`question`, `answer`, `sort_order`, `is_visible`) 
SELECT question, answer, sort_order, is_visible FROM (
  SELECT 'Как заказать торт?' AS question, 'Выберите начинку и оформление, свяжитесь со мной через VK, MAX или по телефону, либо оформите заявку на сайте.' AS answer, 10 AS sort_order, 1 AS is_visible UNION ALL
  SELECT 'Какая предоплата нужна?', 'Предоплата составляет 1 000 ₽ переводом на Сбербанк по номеру телефона. Цена фиксируется на момент внесения предоплаты.', 20, 1 UNION ALL
  SELECT 'Есть ли доставка?', 'Да, доставка по Панковке, Великому Новгороду, Григорово и Трубичино стоит 300 ₽ в рабочее время (от 5 кг бесплатно).', 30, 1 UNION ALL
  SELECT 'За сколько дней нужно заказывать?', 'Желательно за неделю, две или месяц до даты торжества. Срочные заказы на следующий день возможны (плюс 500 ₽).', 40, 1 UNION ALL
  SELECT 'Как хранить готовый торт?', 'Срок хранения торта 72 часа, держите его в холодильнике.', 50, 1 UNION ALL
  SELECT 'Возвращается ли предоплата при отмене?', 'Предоплата возвращается при отказе даже за день до даты, кроме случаев, когда уже куплен индивидуальный декор.', 60, 1
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `faq`);

CREATE TABLE IF NOT EXISTS `busy_dates` (
  `date` DATE PRIMARY KEY,
  `reason` VARCHAR(255) DEFAULT 'Занято'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `client_name` VARCHAR(100) NOT NULL,
  `client_phone` VARCHAR(30) NOT NULL,
  `cake_type` VARCHAR(50) NOT NULL,
  `weight` VARCHAR(50) DEFAULT NULL,
  `filling` VARCHAR(150) DEFAULT NULL,
  `decor` VARCHAR(100) DEFAULT NULL,
  `date` DATE DEFAULT NULL,
  `is_urgent` TINYINT(1) DEFAULT 0,
  `delivery` VARCHAR(50) NOT NULL,
  `comment` TEXT,
  `total_price` INT DEFAULT 0,
  `status` VARCHAR(30) DEFAULT 'новая',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rate_limits` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `ip` VARCHAR(45) NOT NULL,
  `action` VARCHAR(50) NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ip_action (ip, action, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
