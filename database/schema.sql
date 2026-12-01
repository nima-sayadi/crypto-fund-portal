-- Crypto Fund Portal database schema.
-- Requires MySQL 8.0+ or MariaDB 10.6+.
--
--   mysql -u <user> -p <database> < database/schema.sql
--   mysql -u <user> -p <database> < database/seed.sql
--
-- All DATETIME columns hold UTC. Money columns are DECIMAL(20,6), in USDT.

SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE TABLE users (
    id                 INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    email              VARCHAR(255)     NOT NULL,
    name               VARCHAR(100)     NOT NULL,
    phone              VARCHAR(20)      NULL,
    role               ENUM('user', 'admin', 'super_admin') NOT NULL DEFAULT 'user',
    -- Investor questionnaire answers, as a JSON object keyed by question id.
    profile_answers    TEXT             NULL,
    profile_completion TINYINT UNSIGNED NOT NULL DEFAULT 0,
    created_at         DATETIME         NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    UNIQUE KEY uq_users_phone (phone),
    KEY idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- One-time email login codes. Only a keyed hash of each code is stored.
CREATE TABLE login_codes (
    id          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    email       VARCHAR(255)     NOT NULL,
    code_hash   CHAR(64)         NOT NULL,
    ip_address  VARCHAR(45)      NOT NULL,
    attempts    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    expires_at  DATETIME         NOT NULL,
    consumed_at DATETIME         NULL,
    created_at  DATETIME         NOT NULL,
    PRIMARY KEY (id),
    KEY idx_login_codes_email (email, created_at),
    KEY idx_login_codes_ip (ip_address, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE funds (
    id              TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name            VARCHAR(100)     NOT NULL,
    description     TEXT             NULL,
    -- low | medium | high; used for colour coding in the UI.
    risk_level      ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
    -- Latest NAV (price of one unit). NULL until the first NAV is recorded.
    current_nav     DECIMAL(20, 6)   NULL,
    -- Fee charged per unit when the unit is redeemed (sold back).
    redemption_fee  DECIMAL(20, 6)   NOT NULL DEFAULT 0,
    -- Where investors send USDT when buying units.
    deposit_address VARCHAR(255)     NULL,
    deposit_network VARCHAR(20)      NULL,
    sort_order      TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Daily NAV per fund; feeds the charts and the return calculations.
CREATE TABLE nav_history (
    id         INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    fund_id    TINYINT UNSIGNED NOT NULL,
    nav_date   DATE             NOT NULL,
    nav        DECIMAL(20, 6)   NOT NULL,
    updated_at DATETIME         NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_nav_history_fund_date (fund_id, nav_date),
    CONSTRAINT fk_nav_history_fund FOREIGN KEY (fund_id) REFERENCES funds (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Investors' own wallets, used to receive redemption payouts once approved.
CREATE TABLE user_wallets (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NOT NULL,
    address    VARCHAR(255) NOT NULL,
    network    VARCHAR(20)  NOT NULL,
    status     ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at DATETIME     NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_user_wallets_address (user_id, network, address),
    KEY idx_user_wallets_status (status),
    CONSTRAINT fk_user_wallets_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Buy (issue) and sell (redeem) orders.
--
-- An approved buy order is a "lot": remaining_units tracks how many of its units
-- the investor still holds. Approving a sell order consumes lots oldest-first
-- (FIFO) and charges each consumed unit the redemption fee its lot was bought with.
CREATE TABLE orders (
    id                      INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    user_id                 INT UNSIGNED     NOT NULL,
    fund_id                 TINYINT UNSIGNED NOT NULL,
    type                    ENUM('buy', 'sell') NOT NULL,
    units                   INT UNSIGNED     NOT NULL,
    nav_at_request          DECIMAL(20, 6)   NOT NULL,
    -- market: any price. limit: buy only at or below / sell only at or above nav_at_request.
    price_preference        ENUM('market', 'limit') NOT NULL DEFAULT 'market',
    status                  ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',

    -- Buy orders: where the investor was told to pay, and the fee snapshot for this lot.
    deposit_address         VARCHAR(255)     NULL,
    deposit_network         VARCHAR(20)      NULL,
    redemption_fee_per_unit DECIMAL(20, 6)   NULL,
    remaining_units         INT UNSIGNED     NULL,

    -- Sell orders: where the payout goes.
    payout_wallet_id        INT UNSIGNED     NULL,
    payout_address          VARCHAR(255)     NULL,
    payout_network          VARCHAR(20)      NULL,

    -- Transfer proof. Buy: the investor's payment. Sell: the admin's payout.
    proof_url               VARCHAR(500)     NULL,
    proof_file              VARCHAR(100)     NULL,

    -- Set on approval. Buy: total_amount = amount paid.
    -- Sell: total_amount = gross value, fee_amount = redemption fees, payout_amount = net paid out.
    total_amount            DECIMAL(20, 6)   NULL,
    fee_amount              DECIMAL(20, 6)   NULL,
    payout_amount           DECIMAL(20, 6)   NULL,

    created_at              DATETIME         NOT NULL,
    decided_at              DATETIME         NULL,
    decided_by              INT UNSIGNED     NULL,
    PRIMARY KEY (id),
    KEY idx_orders_holdings (user_id, fund_id, type, status),
    KEY idx_orders_status (status),
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE RESTRICT,
    CONSTRAINT fk_orders_fund FOREIGN KEY (fund_id) REFERENCES funds (id) ON DELETE RESTRICT,
    CONSTRAINT fk_orders_payout_wallet FOREIGN KEY (payout_wallet_id) REFERENCES user_wallets (id) ON DELETE SET NULL,
    CONSTRAINT fk_orders_decided_by FOREIGN KEY (decided_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- recipient_id NULL means the notification is for the admin team.
CREATE TABLE notifications (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    recipient_id INT UNSIGNED NULL,
    sender       VARCHAR(100) NOT NULL,
    message      TEXT         NOT NULL,
    link         VARCHAR(255) NULL,
    is_read      TINYINT(1)   NOT NULL DEFAULT 0,
    created_at   DATETIME     NOT NULL,
    PRIMARY KEY (id),
    KEY idx_notifications_recipient (recipient_id, is_read),
    CONSTRAINT fk_notifications_recipient FOREIGN KEY (recipient_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- One support conversation per investor (user_id); messages from either side.
CREATE TABLE support_messages (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id         INT UNSIGNED NOT NULL,
    sender          ENUM('user', 'support') NOT NULL,
    author_id       INT UNSIGNED NULL,
    body            TEXT         NOT NULL,
    attachment      VARCHAR(100) NULL,
    attachment_name VARCHAR(255) NULL,
    -- Read by the other side (support reads user messages, the user reads support replies).
    is_read         TINYINT(1)   NOT NULL DEFAULT 0,
    created_at      DATETIME     NOT NULL,
    PRIMARY KEY (id),
    KEY idx_support_messages_user (user_id, id),
    CONSTRAINT fk_support_messages_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_support_messages_author FOREIGN KEY (author_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
