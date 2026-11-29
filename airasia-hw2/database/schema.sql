CREATE TABLE IF NOT EXISTS user (
    user_id INTEGER PRIMARY KEY,
    username TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL,
    role TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS account (
    account_id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL,
    account_type TEXT NOT NULL,
    points_balance INTEGER NOT NULL,
    FOREIGN KEY (user_id) REFERENCES user (user_id)
);

CREATE TABLE IF NOT EXISTS giftcard (
    card_id INTEGER PRIMARY KEY,
    card_name TEXT NOT NULL,
    card_type TEXT NOT NULL,
    card_value FLOAT NOT NULL,
    points_required INTEGER NOT NULL
);

CREATE TABLE IF NOT EXISTS redemption (
    redeem_id INTEGER PRIMARY KEY,
    date TEXT NOT NULL,
    account_id INTEGER NOT NULL,
    card_id INTEGER NOT NULL,
    points_redeemed INTEGER NOT NULL,
    FOREIGN KEY (account_id) REFERENCES account (account_id),
    FOREIGN KEY (card_id) REFERENCES giftcard (card_id)
);