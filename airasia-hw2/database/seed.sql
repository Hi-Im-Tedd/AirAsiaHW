INSERT OR IGNORE INTO user (
    user_id,
    username,
    password,
    first_name,
    last_name,
    role
)
VALUES
(1, 'pjones', '$2y$10$TekpgN5nuyiVlNWTGUeFE.H8aUD3GgTzDoPtMbc/AE7HJcpYSLuxO', 'Paul', 'Jones', 'Customer'),
(2, 'bsmith', '$2y$10$AnT8r0Y4AgxJCeS9YCWR4uWfQjBvdYgXb4fm363c.gYzOioeVXGxe', 'Bob', 'Smith', 'Admin'),
(3, 'admin3', '$2y$10$PjZZu0uhcK9yHGF7o7ZgXOmJtqy9XOtJCVkTUKDZArki1Xp9WxFeC', 'Legacy', 'Admin', 'Admin'),
(4, 'customer4', '$2y$10$1cyrEgvOsmVYW5FW8XZdB.sqVYZjizv4iR379.vL2MM8tDsLsZW6a', 'Legacy', 'Customer', 'Customer'),
(5, 'customer5', '$2y$10$auUVhbOKKGZPYpCXfJiq8OzZ.3TLmWQqMWDek541.NN.KNkRFLiVO', 'Legacy', 'Customer', 'Customer');

INSERT OR IGNORE INTO account (
    user_id,
    account_type,
    points_balance
)
VALUES 
(1, 'Customer', 10000),
(2, 'Admin', 50000),
(3, 'Admin', 20000),
(4, 'Customer', 80000),
(5, 'Customer', 30000);


INSERT OR IGNORE INTO giftcard (
    card_name,
    card_type,
    card_value,
    points_required
)
VALUES
('Amazon Gift Card', 'E-Gift Card', 50.00, 5000),
('Starbucks Gift Card', 'Physical Card', 25.00, 2500),
('iTunes Gift Card', 'E-Gift Card', 100.00, 10000),
('Google Play Gift Card', 'E-Gift Card', 75.00, 7500),
('Netflix Gift Card', 'E-Gift Card', 30.00, 3000),
('Uber Gift Card', 'E-Gift Card', 40.00, 4000),
('Spotify Gift Card', 'E-Gift Card', 20.00, 2000),
('Target Gift Card', 'Physical Card', 60.00, 6000),
('Walmart Gift Card', 'Physical Card', 35.00, 3500),
('Best Buy Gift Card', 'E-Gift Card', 80.00, 8000),
('Sephora Gift Card', 'E-Gift Card', 55.00, 5500),
('Macy''s Gift Card', 'Physical Card', 45.00, 4500),
('Home Depot Gift Card', 'Physical Card', 70.00, 7000),
('Xbox Gift Card', 'E-Gift Card', 90.00, 9000),
('PlayStation Gift Card', 'E-Gift Card', 65.00, 6500),
('Airbnb Gift Card', 'E-Gift Card', 120.00, 12000),
('Grubhub Gift Card', 'E-Gift Card', 15.00, 1500),
('Lowe''s Gift Card', 'Physical Card', 50.00, 5000),
('CVS Gift Card', 'Physical Card', 30.00, 3000),
('Petco Gift Card', 'E-Gift Card', 25.00, 2500);