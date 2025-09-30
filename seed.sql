INSERT INTO users (name, email, password_hash, is_admin) VALUES
('Администратор', 'test@test.ru', '$2y$12$DB.FNvNO5JSKNDV7QFyEyOjRMK9FxfIwNfFMRVLOTTKlRsH5o6ewW', 1); 

INSERT INTO pets (name, description, image_url, available, shelter_since) VALUES
('Король', 'Игривый лабрадор-ретривер с сердцем, полным любви.', 'assets/images/unsplash-pg-ubp-dl-jh-3-e0.png', 1, DATE_SUB(CURDATE(), INTERVAL 90 DAY)),
('Балу', 'Любопытный и ласковый оранжевый кот, хорошо ладит с другими кошками.', 'assets/images/unsplash-pg-ubp-dl-jh-3-e1.png', 1, DATE_SUB(CURDATE(), INTERVAL 60 DAY)),
('Тэя', 'Умный и активный золотистый ретривер, любит прогулки.', 'assets/images/unsplash-pg-ubp-dl-jh-3-e2.png', 1, DATE_SUB(CURDATE(), INTERVAL 30 DAY)),
('Альма', 'Спокойная и ласковая кошка, обожает уют.', 'assets/images/unsplash-pg-ubp-dl-jh-3-e3.png', 1, DATE_SUB(CURDATE(), INTERVAL 120 DAY)),
('Жуля', 'Малышка с добрым нравом, ищет любящую семью.', 'assets/images/unsplash-pg-ubp-dl-jh-3-e4.png', 1, DATE_SUB(CURDATE(), INTERVAL 10 DAY)),
('Сэм', 'Энергичный друг для активных людей.', 'assets/images/unsplash-pg-ubp-dl-jh-3-e5.png', 1, DATE_SUB(CURDATE(), INTERVAL 200 DAY));
