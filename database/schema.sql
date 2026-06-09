-- ================================================================
-- HS Code Agent – Database Schema & Seed Data
-- Run this in Navicat MySQL or phpMyAdmin
-- ================================================================

-- Create database
CREATE DATABASE IF NOT EXISTS hscode_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE hscode_db;

-- ── Main table ────────────────────────────────────────────────
DROP TABLE IF EXISTS hs_codes;

CREATE TABLE hs_codes (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hs_code       VARCHAR(20)   NOT NULL COMMENT 'HS Code (e.g. 8471.30)',
    description   TEXT          NOT NULL COMMENT 'Product description (EN)',
    base_uom      VARCHAR(50)   DEFAULT NULL COMMENT 'Base Unit of Measure',
    material_type VARCHAR(100)  DEFAULT NULL COMMENT 'Material type/category',
    division      VARCHAR(100)  DEFAULT NULL COMMENT 'Trade division/section',
    unit          VARCHAR(50)   DEFAULT NULL COMMENT 'Statistical unit',
    created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Indexes
    INDEX idx_hs_code (hs_code),
    FULLTEXT INDEX ft_description (description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- SEED DATA – 25 sample HS Code rows for UI testing
-- Covers electronics, textiles, chemicals, machinery, food
-- ================================================================
INSERT INTO hs_codes (hs_code, description, base_uom, material_type, division, unit) VALUES

-- Electronics / IT
('8471.30', 'Portable digital automatic data-processing machines, weighing not more than 10 kg, consisting of at least a central processing unit, a keyboard and a display (laptops, notebooks)', 'EA', 'Electronics', 'Machinery & Mechanical Appliances', 'u'),
('8471.41', 'Other digital automatic data-processing machines comprising in the same housing at least a central processing unit and an input and output unit (desktop computers)', 'EA', 'Electronics', 'Machinery & Mechanical Appliances', 'u'),
('8517.12', 'Telephones for cellular networks or for other wireless networks (smartphones, mobile phones)', 'EA', 'Electronics', 'Electrical Machinery', 'u'),
('8517.62', 'Machines for the reception, conversion and transmission or regeneration of voice, images or other data, including switching and routing apparatus (routers, switches)', 'EA', 'Electronics', 'Electrical Machinery', 'u'),
('8528.72', 'Other monitors and projectors, not incorporating television reception apparatus: color LCD monitors', 'EA', 'Electronics', 'Electrical Machinery', 'u'),
('8507.60', 'Lithium-ion electric storage batteries and parts thereof, for portable electronic devices', 'EA', 'Electronics', 'Electrical Machinery', 'u'),
('8542.31', 'Electronic integrated circuits: processors and controllers, whether or not combined with memories, converters, logic circuits, amplifiers, clock and timing circuits', 'EA', 'Semiconductor', 'Electrical Machinery', 'u'),

-- Textiles
('6203.42', 'Men''s or boys'' trousers and shorts of cotton, not knitted or crocheted', 'EA', 'Textiles', 'Textiles & Clothing', 'u'),
('6204.62', 'Women''s or girls'' trousers, bib and brace overalls, breeches and shorts of cotton', 'EA', 'Textiles', 'Textiles & Clothing', 'u'),
('5209.11', 'Woven fabrics of cotton, containing 85% or more by weight of cotton, weighing more than 200 g/m2, plain weave, unbleached', 'MTR', 'Textiles', 'Textiles & Clothing', 'm'),
('6110.20', 'Jerseys, pullovers, sweatshirts, waistcoats and similar articles of cotton, knitted or crocheted', 'EA', 'Textiles', 'Textiles & Clothing', 'u'),

-- Machinery
('8413.70', 'Other centrifugal pumps for liquids, including submersible pumps (not for domestic use)', 'EA', 'Machinery', 'Machinery & Mechanical Appliances', 'u'),
('8481.20', 'Valves for oleohydraulic or pneumatic transmissions, check valves, pressure-reducing valves', 'EA', 'Machinery', 'Machinery & Mechanical Appliances', 'u'),
('8422.30', 'Machinery for filling, closing, sealing or labelling bottles, cans, boxes, bags or other containers; machinery for capsuling bottles, jars, tubes', 'EA', 'Machinery', 'Machinery & Mechanical Appliances', 'u'),
('8423.81', 'Other weighing machinery having a maximum weighing capacity not exceeding 30 kg (industrial scales)', 'EA', 'Machinery', 'Machinery & Mechanical Appliances', 'u'),

-- Chemical
('2902.20', 'Benzene (benzol), as a chemical raw material for industrial use', 'KGM', 'Chemical', 'Chemical Products', 'kg'),
('3808.91', 'Insecticides, put up in forms or packings for retail sale or as preparations or articles', 'KGM', 'Chemical', 'Chemical Products', 'kg'),
('3923.30', 'Carboys, bottles, flasks and similar articles of plastics for the conveyance or packing of goods', 'KGM', 'Plastics', 'Plastics & Rubber', 'kg'),

-- Food & Agriculture
('0901.11', 'Coffee, not roasted, not decaffeinated, green coffee beans', 'KGM', 'Food', 'Prepared Foodstuffs', 'kg'),
('1006.30', 'Semi-milled or wholly milled rice, whether or not polished or glazed (white rice)', 'KGM', 'Food', 'Prepared Foodstuffs', 'kg'),
('0805.10', 'Oranges, fresh or dried, including navel oranges, blood oranges, Valencia oranges', 'KGM', 'Food', 'Live Animals & Animal Products', 'kg'),
('1701.99', 'Other cane or beet sugar and chemically pure sucrose in solid form, refined white sugar', 'KGM', 'Food', 'Prepared Foodstuffs', 'kg'),

-- Automotive
('8708.99', 'Other parts and accessories of motor vehicles not elsewhere specified (auto parts)', 'EA', 'Automotive', 'Vehicles, Aircraft & Vessels', 'u'),
('4011.10', 'New pneumatic tyres, of rubber for motor cars (passenger vehicles, station wagons)', 'EA', 'Rubber', 'Plastics & Rubber', 'u'),

-- Steel / Metal
('7208.51', 'Flat-rolled products of iron or non-alloy steel, of a width of 600 mm or more, hot-rolled, not in coils, not further worked than hot-rolled, of a thickness exceeding 10 mm (steel plates)', 'KGM', 'Steel', 'Base Metals', 'kg');

-- ================================================================
-- IMPORT GUIDE for 300,000+ rows from Excel
--
-- Step 1: Export your Excel file to CSV (UTF-8 encoding)
--         Columns order: hs_code, description, base_uom, material_type, division, unit
--
-- Step 2: In Navicat → Import Wizard → CSV
--         Or use this LOAD DATA command (edit path first):
-- ================================================================

/*
-- LOAD DATA INFILE (run in batches for 300k rows)
LOAD DATA LOCAL INFILE 'C:/path/to/your/hscode_data.csv'
INTO TABLE hs_codes
CHARACTER SET utf8mb4
FIELDS TERMINATED BY ','
OPTIONALLY ENCLOSED BY '"'
LINES TERMINATED BY '\n'
IGNORE 1 ROWS  -- skip header row
(hs_code, description, base_uom, material_type, division, unit);
*/

-- ================================================================
-- Verify
-- ================================================================
SELECT COUNT(*) AS total_rows FROM hs_codes;
SELECT * FROM hs_codes LIMIT 5;

-- Test FULLTEXT search
SELECT
    hs_code,
    LEFT(description, 80) AS desc_preview,
    ROUND(MATCH(description) AGAINST ('laptop portable computer' IN NATURAL LANGUAGE MODE), 4) AS score
FROM hs_codes
WHERE MATCH(description) AGAINST ('laptop portable computer' IN NATURAL LANGUAGE MODE)
ORDER BY score DESC;
