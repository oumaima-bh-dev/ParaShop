USE app_stage_parapharmacie;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE order_items;
TRUNCATE TABLE orders;
TRUNCATE TABLE products;
TRUNCATE TABLE brands;
TRUNCATE TABLE categories;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO users (id, name, email, password, role, phone, address, status, created_at, updated_at) VALUES
(1, 'Administrateur ParaShop', 'admin@parashop.test', '$2y$12$tL73ZvZGLBY.XBtMprWYLO0PwPbFWx5IOnZocW0UU/1Y2pl2Cf9mS', 'admin', '+212 600 000 001', 'Espace administration', 'active', NOW(), NOW()),
(2, 'Client Demo', 'client@parashop.test', '$2y$12$tL73ZvZGLBY.XBtMprWYLO0PwPbFWx5IOnZocW0UU/1Y2pl2Cf9mS', 'customer', '+212 600 000 002', '12 Rue Santé, Casablanca', 'active', NOW(), NOW());

INSERT INTO categories (id, name, description, created_at, updated_at) VALUES
(1, 'Soins visage', 'Crèmes, sérums et nettoyants pour le visage.', NOW(), NOW()),
(2, 'Bébé & maman', 'Produits doux pour bébé et maternité.', NOW(), NOW()),
(3, 'Hygiène', 'Hygiène quotidienne et soins corporels.', NOW(), NOW()),
(4, 'Compléments alimentaires', 'Vitamines, minéraux et bien-être.', NOW(), NOW()),
(5, 'Solaire', 'Protection solaire et après-soleil.', NOW(), NOW());

INSERT INTO brands (id, name, description, created_at, updated_at) VALUES
(1, 'Dermacare', 'Soins dermatologiques haute tolérance.', NOW(), NOW()),
(2, 'BioVital', 'Compléments et produits naturels.', NOW(), NOW()),
(3, 'BabySoft', 'Gamme bébé hypoallergénique.', NOW(), NOW()),
(4, 'SunProtect', 'Protection solaire experte.', NOW(), NOW());

INSERT INTO products (id, category_id, brand_id, name, short_description, description, usage_advice, price, stock_quantity, image, status, created_at, updated_at) VALUES
(1, 1, 1, 'Crème hydratante visage', 'Hydratation 24h pour peaux sensibles.', 'Crème légère enrichie en actifs apaisants pour maintenir l’hydratation et renforcer la barrière cutanée.', 'Appliquer matin et soir sur peau propre.', 129.00, 24, NULL, 'active', NOW(), NOW()),
(2, 1, 1, 'Gel nettoyant doux', 'Nettoyant sans savon pour usage quotidien.', 'Nettoie le visage sans dessécher, adapté aux peaux normales à sensibles.', 'Faire mousser sur peau humide puis rincer.', 89.00, 18, NULL, 'active', NOW(), NOW()),
(3, 2, 3, 'Lingettes bébé hypoallergéniques', 'Paquet de 72 lingettes sans alcool.', 'Lingettes ultra douces pour nettoyer la peau fragile de bébé.', 'Refermer après utilisation.', 35.00, 60, NULL, 'active', NOW(), NOW()),
(4, 3, 1, 'Gel douche surgras', 'Flacon 500 ml pour peaux sèches.', 'Gel douche enrichi en agents relipidants pour préserver le confort cutané.', 'Utilisation quotidienne sous la douche.', 74.00, 3, NULL, 'active', NOW(), NOW()),
(5, 4, 2, 'Vitamine C 1000 mg', 'Boîte de 20 comprimés effervescents.', 'Complément alimentaire contribuant au fonctionnement normal du système immunitaire.', '1 comprimé par jour dans un verre d’eau. Ne pas dépasser la dose recommandée.', 58.00, 31, NULL, 'active', NOW(), NOW()),
(6, 5, 4, 'Écran solaire SPF50+', 'Très haute protection UVA/UVB.', 'Fluide solaire invisible adapté au visage et au cou.', 'Appliquer généreusement avant exposition et renouveler fréquemment.', 149.00, 0, NULL, 'active', NOW(), NOW());

INSERT INTO orders (id, user_id, order_number, status, subtotal, shipping_fee, total, payment_method, customer_name, customer_email, customer_phone, shipping_address, created_at, updated_at) VALUES
(1, 2, 'CMD-20260701-1001', 'delivered', 218.00, 25.00, 243.00, 'cash_on_delivery', 'Client Demo', 'client@parashop.test', '+212 600 000 002', '12 Rue Santé, Casablanca', DATE_SUB(NOW(), INTERVAL 12 DAY), DATE_SUB(NOW(), INTERVAL 9 DAY)),
(2, 2, 'CMD-20260710-1002', 'confirmed', 149.00, 25.00, 174.00, 'card', 'Client Demo', 'client@parashop.test', '+212 600 000 002', '12 Rue Santé, Casablanca', DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY));

INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total, created_at) VALUES
(1, 1, 'Crème hydratante visage', 129.00, 1, 129.00, DATE_SUB(NOW(), INTERVAL 12 DAY)),
(1, 2, 'Gel nettoyant doux', 89.00, 1, 89.00, DATE_SUB(NOW(), INTERVAL 12 DAY)),
(2, 6, 'Écran solaire SPF50+', 149.00, 1, 149.00, DATE_SUB(NOW(), INTERVAL 5 DAY));
