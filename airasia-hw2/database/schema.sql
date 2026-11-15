CREATE TABLE IF NOT EXISTS account (
    account_id INTEGER PRIMARY KEY,
    user_id INTEGER NOT NULL,
    account_type TEXT NOT NULL,
    points_balance INTEGER NOT NULL
);

CREATE TABLE IF NOT EXISTS giftcard (
    card_id INTEGER PRIMARY KEY,
    card_name TEXT NOT NULL,
    card_type TEXT NOT NULL,
    card_value FLOAT NOT NULL,
    points_required INTEGER NOT NULL
);