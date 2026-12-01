CREATE DATABASE IF NOT EXISTS cone_vanille
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
    
USE cone_vanille;

-- 1. Table province

CREATE TABLE IF NOT EXISTS province (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(60) NOT NULL UNIQUE,
    code CHAR(2) NOT NULL UNIQUE,
    PRIMARY KEY (id)
) ENGINE=InnoDB;


-- 2. Table city

CREATE TABLE IF NOT EXISTS city (
    id INT NOT NULL AUTO_INCREMENT,
    province_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE INDEX id_city_name (province_id, name),
    INDEX fk_city_province (province_id),
    CONSTRAINT fk_city_province
        FOREIGN KEY (province_id)
        REFERENCES province(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT
) ENGINE=InnoDB;


-- 3. Table user

CREATE TABLE IF NOT EXISTS user (
    id INT NOT NULL AUTO_INCREMENT,
    first_name VARCHAR(60) NOT NULL,
    last_name VARCHAR(60) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('client', 'owner', 'admin') NOT NULL DEFAULT 'client',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB;


-- 4. Table customer_profile

CREATE TABLE IF NOT EXISTS customer_profile (
    id INT NOT NULL AUTO_INCREMENT,
    city_id INT DEFAULT NULL,
    user_id INT NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    birth_date DATE DEFAULT NULL,
    postal_code CHAR(7) DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE INDEX user_id (user_id),
    INDEX fk_customer_profile_city (city_id),
    INDEX fk_customer_profile_user (user_id),
    CONSTRAINT fk_customer_profile_city
        FOREIGN KEY (city_id)
        REFERENCES city(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,
    CONSTRAINT fk_customer_profile_user
        FOREIGN KEY (user_id)
        REFERENCES user(id)
        ON DELETE CASCADE
        ON UPDATE NO ACTION
) ENGINE=InnoDB;


-- 5. Table shop

CREATE TABLE IF NOT EXISTS shop (
    id INT NOT NULL AUTO_INCREMENT,
    owner_id INT DEFAULT NULL,
    city_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    address VARCHAR(255) NOT NULL,
    postal_code CHAR(7) NOT NULL,
    latitude DECIMAL(9,6) DEFAULT NULL,
    longitude DECIMAL(9,6) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX fk_shop_user (owner_id),
    INDEX fk_shop_city (city_id),
    CONSTRAINT fk_shop_user
        FOREIGN KEY (owner_id)
        REFERENCES user(id)
        ON DELETE SET NULL
        ON UPDATE RESTRICT,
    CONSTRAINT fk_shop_city
        FOREIGN KEY (city_id)
        REFERENCES city(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT
) ENGINE=InnoDB;


-- 6. Table category

CREATE TABLE IF NOT EXISTS category (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    PRIMARY KEY (id)
) ENGINE=InnoDB;


-- 7. Table shop_image

CREATE TABLE IF NOT EXISTS shop_image (
    id INT NOT NULL AUTO_INCREMENT,
    shop_id INT NOT NULL,
    image_url VARCHAR(2048) NOT NULL,
    position INT NOT NULL,
    PRIMARY KEY (id),
    UNIQUE INDEX shop_position (shop_id, position),
    CONSTRAINT fk_shop_image_shop
        FOREIGN KEY (shop_id)
        REFERENCES shop(id)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
    CHECK (position BETWEEN 1 AND 3)
) ENGINE=InnoDB;


-- 8. Table review

CREATE TABLE IF NOT EXISTS review (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    shop_id INT NOT NULL,
    rating INT NOT NULL,
    comment TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE INDEX fk_review_shop (shop_id, user_id),
    INDEX fk_review_user (user_id),
    CONSTRAINT fk_review_user
        FOREIGN KEY (user_id)
        REFERENCES user(id)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
    CONSTRAINT fk_review_shop
        FOREIGN KEY (shop_id)
        REFERENCES shop(id)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
    CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;


-- 9. Table favorite

CREATE TABLE IF NOT EXISTS favorite (
    user_id INT NOT NULL,
    shop_id INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, shop_id),
    INDEX fk_favorite_shop (shop_id),
    CONSTRAINT fk_favorite_user
        FOREIGN KEY (user_id)
        REFERENCES user(id)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
    CONSTRAINT fk_favorite_shop
        FOREIGN KEY (shop_id)
        REFERENCES shop(id)
        ON DELETE CASCADE
        ON UPDATE RESTRICT
) ENGINE=InnoDB;


-- 10. Table product

CREATE TABLE IF NOT EXISTS product (
    id INT NOT NULL AUTO_INCREMENT,
    shop_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    INDEX fk_product_shop (shop_id),
    CONSTRAINT fk_product_shop
        FOREIGN KEY (shop_id)
        REFERENCES shop(id)
        ON DELETE CASCADE
        ON UPDATE RESTRICT,
    CHECK (price >= 0),
    CHECK (is_active IN (0, 1))
) ENGINE=InnoDB;


-- 11. Table customer_order

CREATE TABLE IF NOT EXISTS customer_order (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_number VARCHAR(20) NOT NULL,
    status ENUM('paid', 'cancelled') NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE INDEX order_number (order_number),
    INDEX fk_customer_order_user (user_id),
    CONSTRAINT fk_customer_order_user
        FOREIGN KEY (user_id)
        REFERENCES user(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT
) ENGINE=InnoDB;


-- 12. Table order_item

CREATE TABLE IF NOT EXISTS order_item (
    id INT NOT NULL AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(8,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE INDEX order_product (order_id, product_id),
    INDEX fk_order_item_customer_order (order_id),
    INDEX fk_order_item_product (product_id),
    CONSTRAINT fk_order_item_customer_order
        FOREIGN KEY (order_id)
        REFERENCES customer_order(id)
        ON DELETE CASCADE
        ON UPDATE NO ACTION,
    CONSTRAINT fk_order_item_product
        FOREIGN KEY (product_id)
        REFERENCES product(id)
        ON DELETE NO ACTION
        ON UPDATE NO ACTION,
    CHECK (quantity > 0),
    CHECK (unit_price >= 0)
) ENGINE=InnoDB;

-- 13. Table shop_has_category

CREATE TABLE IF NOT EXISTS shop_has_category (
    shop_id INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (shop_id, category_id),
    INDEX fk_shop_has_category_category (category_id),
    INDEX fk_shop_has_category_shop (shop_id),
    CONSTRAINT fk_shop_has_category_shop
        FOREIGN KEY (shop_id)
        REFERENCES shop(id)
        ON DELETE CASCADE
        ON UPDATE NO ACTION,
    CONSTRAINT fk_shop_has_category_category
        FOREIGN KEY (category_id)
        REFERENCES category(id)
        ON DELETE CASCADE
        ON UPDATE NO ACTION
) ENGINE=InnoDB;