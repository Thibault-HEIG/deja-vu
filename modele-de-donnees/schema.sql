USE clothes_match; -- "jf9wxp_dejavu" for production

CREATE TABLE IF NOT EXISTS seasons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(20) NOT NULL,
    avg_temperature INT NOT NULL,
    icon_name VARCHAR(50) -- file name in img/icons/, without ".svg"
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    secret_token VARCHAR(32) NOT NULL UNIQUE,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hashed_token CHAR(64) NOT NULL UNIQUE, -- SHA-256 of the token sent by email, never the token itself
    expires_at DATETIME NOT NULL,
    user_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users (id)
);


CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    img_url VARCHAR(500) NOT NULL,
    category VARCHAR(20) NOT NULL,
    season_id INT NOT NULL,
    hue INT NOT NULL, -- [0,360]
    saturation INT NOT NULL, -- [0,100]
    brightness INT NOT NULL, -- [0,100]
    user_rate INT NOT NULL,
    user_id INT NOT NULL,
    is_deleted BOOLEAN NOT NULL DEFAULT false,
    FOREIGN KEY (user_id) REFERENCES users (id),
    FOREIGN KEY (season_id) REFERENCES seasons (id)
);

CREATE TABLE IF NOT EXISTS outfits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_top INT NOT NULL,
    id_bottom INT NOT NULL,
    id_shoes INT NOT NULL,
    id_jacket INT,
    id_accessory INT,
    timestamp TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    season_harmony DOUBLE NOT NULL, -- [0,1]
    -- color_harmony = (1 - season_harmony)
    seed_item_id INT,
    season_wish_id INT,
    FOREIGN KEY (id_top) REFERENCES items (id),
    FOREIGN KEY (id_bottom) REFERENCES items (id),
    FOREIGN KEY (id_shoes) REFERENCES items (id),
    FOREIGN KEY (id_jacket) REFERENCES items (id),
    FOREIGN KEY (id_accessory) REFERENCES items (id),
    FOREIGN KEY (seed_item_id) REFERENCES items (id),
    FOREIGN KEY (season_wish_id) REFERENCES seasons (id)
);
