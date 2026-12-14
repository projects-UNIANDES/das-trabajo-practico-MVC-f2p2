-- Hardware store database (MySQL / MariaDB).
-- Safe to run more than once: it does not drop tables or duplicate seed rows.

CREATE DATABASE IF NOT EXISTS hardware_store
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE hardware_store;

CREATE TABLE IF NOT EXISTS categories (
    id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code        VARCHAR(30)   NOT NULL UNIQUE,
    name        VARCHAR(120)  NOT NULL,
    description TEXT          NULL,
    category_id INT UNSIGNED  NOT NULL,
    unit        VARCHAR(20)   NOT NULL DEFAULT 'unit',
    price       DECIMAL(10,2) NOT NULL DEFAULT 0,
    stock       INT UNSIGNED  NOT NULL DEFAULT 0,
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories (id)
) ENGINE = InnoDB;

INSERT IGNORE INTO categories (id, name) VALUES
    (1, 'Hand Tools'),
    (2, 'Power Tools'),
    (3, 'Construction Materials'),
    (4, 'Plumbing'),
    (5, 'Electrical'),
    (6, 'Paint'),
    (7, 'Fasteners');

INSERT IGNORE INTO products (code, name, description, category_id, unit, price, stock) VALUES
    ('HT-001', 'Claw Hammer 16 oz',          'Steel head, fiberglass handle.',        1, 'unit',   12.50,  35),
    ('HT-002', 'Screwdriver Set 6 pcs',      'Flat and Phillips tips.',               1, 'box',     9.90,  20),
    ('HT-003', 'Tape Measure 5 m',           'Metric and imperial blade.',            1, 'unit',    6.75,  48),
    ('PT-001', 'Cordless Drill 20V',         'Includes battery and charger.',         2, 'unit',   89.00,   6),
    ('PT-002', 'Angle Grinder 4.5"',         '850 W motor.',                          2, 'unit',   54.90,   4),
    ('CM-001', 'Portland Cement 50 kg',      'General use cement.',                   3, 'bag',     8.40, 120),
    ('CM-002', 'Rebar 12 mm x 12 m',         'Corrugated steel bar.',                 3, 'unit',   11.20,  60),
    ('PL-001', 'PVC Pipe 1/2" x 6 m',        'Pressure pipe for water lines.',        4, 'unit',    4.30,  75),
    ('PL-002', 'Teflon Tape 1/2"',           'Thread seal tape.',                     4, 'roll',    0.80, 200),
    ('EL-001', 'Electrical Wire 12 AWG',     'Copper THHN wire.',                     5, 'meter',   0.65, 500),
    ('EL-002', 'LED Bulb 9W',                'Cool white, E27 base.',                 5, 'unit',    2.10,   8),
    ('PA-001', 'Latex Paint White',          'Interior/exterior use.',                6, 'gallon', 18.90,  25),
    ('FA-001', 'Wood Screws 1 1/2" (100)',   'Zinc plated.',                          7, 'box',     3.60,  40),
    ('FA-002', 'Steel Nails 2"',             'Sold by weight.',                      7, 'kg',      2.25,  90);
