USE cone_vanille;

START TRANSACTION;

-- Provinces 
INSERT INTO province (id, name, code)
VALUES
    (1, 'Québec', 'QC'),
    (2, 'Colombie-Britannique', 'BC'),
    (3, 'Alberta', 'AB'),
    (4, 'Saskatchewan', 'SK'),
    (5, 'Manitoba', 'MB'),
    (6, 'Ontario', 'ON'),
    (7, 'Nouveau-Brunswick', 'NB'),
    (8, 'Nouvelle-Écosse', 'NS'),
    (9, 'Île-du-Prince-Édouard', 'PE'),
    (10, 'Terre-Neuve-et-Labrador', 'NL');

-- Villes 
INSERT INTO city (id, province_id, name)
VALUES
    (171, 1, 'Montréal'),
    (354, 1, 'Québec'),
    (321, 2, 'Vancouver'),
    (38, 3, 'Calgary'),
    (86, 3, 'Edmonton'),
    (230, 4, 'Regina'),
    (348, 5, 'Winnipeg'),
    (315, 6, 'Toronto'),
    (198, 6, 'Ottawa'),
    (169, 7, 'Moncton'),
    (352, 8, 'Halifax'),
    (51, 9, 'Charlottetown'),
    (353, 10, 'St. John''s');

-- clients
-- Mot de passe commun (développement uniquement) : ConeVanille2026!
INSERT INTO user (id, first_name, last_name, email, password_hash, role, created_at)
VALUES
    (1, 'Camille', 'Tremblay', 'camille@example.com', '$2y$12$C1EZwVwyzOf8ghPzFZ86Xe5RGFn.ogO/duzw4oKwk/W7MtT6CRuG.', 'client', '2026-05-04 14:20:00'),
    (2, 'Alex', 'Nguyen', 'alex@example.com', '$2y$12$C1EZwVwyzOf8ghPzFZ86Xe5RGFn.ogO/duzw4oKwk/W7MtT6CRuG.', 'client', '2026-05-11 09:45:00'),
    (3, 'Sofia', 'Benali', 'sofia@example.com', '$2y$12$C1EZwVwyzOf8ghPzFZ86Xe5RGFn.ogO/duzw4oKwk/W7MtT6CRuG.', 'client', '2026-05-18 18:05:00'),
    (4, 'Thomas', 'Roy', 'thomas@example.com', '$2y$12$C1EZwVwyzOf8ghPzFZ86Xe5RGFn.ogO/duzw4oKwk/W7MtT6CRuG.', 'client', '2026-06-02 12:30:00'),
    (5, 'Propriétaire', '1', 'owner1@example.com', '$2y$12$C1EZwVwyzOf8ghPzFZ86Xe5RGFn.ogO/duzw4oKwk/W7MtT6CRuG.', 'owner', '2026-03-01 09:00:00'),
    (6, 'Propriétaire', '2', 'owner2@example.com', '$2y$12$C1EZwVwyzOf8ghPzFZ86Xe5RGFn.ogO/duzw4oKwk/W7MtT6CRuG.', 'owner', '2026-03-01 09:00:00'),
    (7, 'Propriétaire', '3', 'owner3@example.com', '$2y$12$C1EZwVwyzOf8ghPzFZ86Xe5RGFn.ogO/duzw4oKwk/W7MtT6CRuG.', 'owner', '2026-03-01 09:00:00'),
    (8, 'Propriétaire', '4', 'owner4@example.com', '$2y$12$C1EZwVwyzOf8ghPzFZ86Xe5RGFn.ogO/duzw4oKwk/W7MtT6CRuG.', 'owner', '2026-03-01 09:00:00'),
    (9, 'Admin', 'Démo', 'admin@example.com', '$2y$12$C1EZwVwyzOf8ghPzFZ86Xe5RGFn.ogO/duzw4oKwk/W7MtT6CRuG.', 'admin', '2026-03-01 09:00:00');

-- Profils clients de démonstration. Champs facultatifs laissés à NULL.
INSERT INTO customer_profile (id, user_id, city_id)
VALUES
    (1, 1, 171),
    (2, 2, 315),
    (3, 3, 354),
    (4, 4, 171);

-- Crèmeries du Cone
-- Codes postaux indicatifs, 
INSERT INTO shop (id, owner_id, city_id, name, description, address, postal_code, created_at)
VALUES
    (1, 8, 171, 'Les Givrés', 'Artisan glacier montréalais proposant des crèmes glacées, des sorbets et des options véganes dans plusieurs quartiers.', '2730, rue Masson', 'H1Y 0A0', '2026-04-01 10:00:00'),
    (2, 5, 171, 'Crèmerie Meu Meu', 'Crèmerie de la rue Saint-Denis connue pour ses parfums de crème glacée et ses sorbets.', '4458, rue Saint-Denis', 'H2J 0A0', '2026-04-02 10:00:00'),
    (3, 6, 171, 'Hoche Glacé', 'Bar laitier d''Hochelaga offrant de la crème glacée molle classique ou végane, des sorbets, des boissons rafraîchissantes et du café.', '2225, avenue Bennett', 'H1V 0A0', '2026-04-03 10:00:00'),
    (4, 7, 171, 'Le Blueboy', 'Bar laitier du Plateau-Mont-Royal servant des créations glacées colorées, de la crème glacée molle et des garnitures variées.', '150, avenue du Mont-Royal Est', 'H2T 0A0', '2026-04-04 10:00:00'),
    (5, 8, 321, 'Earnest Ice Cream', 'Glacier artisanal de Vancouver proposant des crèmes glacées en boules ou en pots ainsi que plusieurs parfums végétaliens sans produits laitiers.', '3992 Fraser Street', 'V5V 0A0', '2026-04-05 10:00:00'),
    (6, 5, 38, 'Village Ice Cream', 'Boutique originale de Village Ice Cream, où les crèmes glacées sont préparées sur place chaque jour avec plusieurs parfums végétaliens.', '431 10 Avenue SE', 'T2G 0A0', '2026-04-06 10:00:00'),
    (7, 6, 86, 'Kind Ice Cream', 'Glacier indépendant d''Edmonton préparant des crèmes glacées en petits lots, dont des sorbets et une gamme sans produits laitiers.', '9551 76 Avenue NW', 'T6C 0A0', '2026-04-07 10:00:00'),
    (8, 7, 230, 'Dandy''s Artisan Ice Cream', 'Glacier artisanal de Regina préparant ses crèmes glacées en petits lots avec des garnitures maison et des options végétaliennes.', '4570 Albert Street', 'S4S 0A0', '2026-04-08 10:00:00'),
    (9, 8, 348, 'Chaeban Ice Cream', 'Glacier familial de Winnipeg fabriquant ses crèmes glacées localement, avec une gamme végétalienne sans produits laitiers.', '390 Osborne Street', 'R3L 0A0', '2026-04-09 10:00:00'),
    (10, 5, 315, 'ruru baked', 'Crèmerie torontoise produisant en petits lots des crèmes glacées de type custard et quelques parfums végétaliens.', '659 Lansdowne Avenue', 'M6H 0A0', '2026-04-10 10:00:00'),
    (11, 6, 198, 'Moo Shu Ice Cream & Kitchen', 'Crèmerie d''Ottawa reconnue pour ses parfums originaux et changeants, ses cornets gaufrés maison et ses options végétaliennes.', '1130 Wellington Street West, local 1', 'K1Y 0A0', '2026-04-11 10:00:00'),
    (12, 7, 354, 'Tutto Gelato', 'Gelateria de tradition italienne établie à Québec, proposant du gelato artisanal, des sorbets aux fruits et des granités.', '716, rue Saint-Jean', 'G1R 0A0', '2026-04-12 10:00:00'),
    (13, 8, 169, 'Lost & Found Ice Cream', 'Crèmerie de Moncton fabriquant ses glaces en petits lots et servant aussi de la crème glacée molle maison, avec plusieurs options alimentaires.', '108 St. George Street', 'E1C 0A0', '2026-04-13 10:00:00'),
    (14, 5, 352, 'Dee Dee''s Ice Cream', 'Crèmerie locale établie à Halifax depuis 2010, proposant des crèmes glacées maison et des sorbets.', '5668 Nora Bernard Street', 'B3K 0A0', '2026-04-14 10:00:00'),
    (15, 6, 51, 'Truckin'' Roll', 'Commerce saisonnier de Charlottetown spécialisé dans la crème glacée roulée préparée sur commande, avec des options végétaliennes.', '20 Church Street', 'C1A 0A0', '2026-04-15 10:00:00'),
    (16, 7, 353, 'Sweet Rock Ice Cream', 'Crèmerie de St. John''s préparant des glaces artisanales inspirées de Terre-Neuve avec des ingrédients locaux lorsque possible.', '174 Water Street', 'A1C 0A0', '2026-04-16 10:00:00');

-- Libellés 
INSERT INTO category (id, name)
VALUES
    (1, 'Crème glacée'),
    (2, 'Gelato'),
    (3, 'Crème glacée molle'),
    (5, 'Sorbet'),
    (6, 'Crème glacée roulée'),
    (9, 'Granité'),
    (10, 'Options véganes'),
    (11, 'Sans produits laitiers'),
    (12, 'Autres options alimentaires');

-- Catégories associées aux crèmeries

INSERT INTO shop_has_category (shop_id, category_id)
VALUES
    (1, 1),
    (1, 5),
    (1, 10),
    (2, 1),
    (2, 5),
    (3, 3),
    (3, 10),
    (4, 3),
    (5, 11),
    (6, 1);

-- Images des crèmeries

INSERT INTO shop_image (id, shop_id, image_url, position)
VALUES
    (1, 1, 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=1200&q=80', 1),
    (2, 2, 'https://images.unsplash.com/photo-1501443762994-82bd5dace89a?auto=format&fit=crop&w=1200&q=80', 1),
    (3, 3, 'https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?auto=format&fit=crop&w=1200&q=80', 1),
    (4, 4, 'https://images.unsplash.com/photo-1488900128323-21503983a07e?auto=format&fit=crop&w=1200&q=80', 1),
    (5, 5, 'https://images.unsplash.com/photo-1567206563064-6f60f40a2b57?auto=format&fit=crop&w=1200&q=80', 1),
    (6, 6, 'https://images.unsplash.com/photo-1570197788417-0e82375c9371?auto=format&fit=crop&w=1200&q=80', 1),
    (7, 7, 'https://images.unsplash.com/photo-1576506295286-5cda18df43e7?auto=format&fit=crop&w=1200&q=80', 1),
    (8, 8, 'https://images.unsplash.com/photo-1579954115545-a95591f28bfc?auto=format&fit=crop&w=1200&q=80', 1),
    (9, 1, 'https://images.unsplash.com/photo-1560008581-09826d1de69e?auto=format&fit=crop&w=1200&q=80', 2),
    (10, 1, 'https://images.unsplash.com/photo-1563589173312-476d8c36b242?auto=format&fit=crop&w=1200&q=80', 3);

-- Avis des clients

INSERT INTO review (id, shop_id, user_id, rating, comment, created_at)
VALUES
    (1, 1, 1, 5, 'Beaucoup de choix et un sorbet vraiment rafraîchissant.', '2026-06-14 19:10:00'),
    (2, 1, 2, 4, 'Les parfums sont délicieux et le service est rapide.', '2026-07-03 20:25:00'),
    (3, 1, 3, 5, 'Texture très crémeuse et saveurs bien équilibrées.', '2026-07-19 15:40:00'),
    (4, 2, 2, 5, 'Une belle sélection de parfums.', '2026-06-21 18:50:00'),
    (5, 2, 4, 4, 'Le cornet était généreux et délicieux.', '2026-07-11 14:15:00'),
    (6, 3, 1, 5, 'Très bonnes options véganes.', '2026-06-28 20:05:00'),
    (7, 3, 3, 4, 'Un bon choix de produits sans lactose.', '2026-07-08 17:35:00'),
    (8, 3, 4, 5, 'La crème glacée à la pistache était excellente.', '2026-07-24 21:00:00'),
    (9, 4, 1, 4, 'Des garnitures originales et une belle présentation.', '2026-07-01 16:45:00'),
    (10, 4, 2, 5, 'Une très belle découverte.', '2026-07-27 19:30:00');

-- Crèmeries favorites des clients

INSERT INTO favorite (user_id, shop_id, created_at)
VALUES
    (1, 1, '2026-06-14 19:15:00'),
    (1, 3, '2026-06-28 20:10:00'),
    (2, 2, '2026-06-21 18:55:00'),
    (2, 4, '2026-07-27 19:35:00'),
    (3, 1, '2026-07-19 15:45:00'),
    (4, 3, '2026-07-24 21:05:00'),
    (1, 7, '2026-06-20 17:55:00'),
    (1, 11, '2026-06-29 19:25:00'),
    (2, 6, '2026-06-18 19:10:00'),
    (3, 8, '2026-07-14 18:20:00');

-- Produits des crèmeries

INSERT INTO product (id, shop_id, name, price, is_active)
VALUES
    (1, 1, 'Crème glacée à la vanille', 4.50, 1),
    (2, 1, 'Crème glacée au chocolat', 4.75, 1),
    (3, 1, 'Sorbet à la mangue', 5.00, 1),
    (4, 2, 'Crème glacée à la fraise', 4.50, 1),
    (5, 2, 'Coupe glacée au caramel', 6.50, 1),
    (6, 3, 'Crème glacée végane', 5.50, 1),
    (7, 3, 'Cornet à la pistache', 5.75, 1),
    (8, 4, 'Crème glacée aux biscuits', 6.00, 1),
    (9, 5, 'Sorbet au citron', 4.25, 1),
    (10, 6, 'Crème glacée à la noix de coco', 5.25, 0);

-- Commandes des clients

INSERT INTO customer_order (id, user_id, order_number, status, created_at)
VALUES
    (1, 1, 'CMD-2026-001', 'paid', '2026-07-01 14:30:00'),
    (2, 2, 'CMD-2026-002', 'paid', '2026-07-02 15:45:00'),
    (3, 3, 'CMD-2026-003', 'paid', '2026-07-03 16:20:00'),
    (4, 4, 'CMD-2026-004', 'cancelled', '2026-07-04 13:15:00'),
    (5, 1, 'CMD-2026-005', 'paid', '2026-07-05 17:30:00'),
    (6, 2, 'CMD-2026-006', 'paid', '2026-07-06 18:00:00'),
    (7, 3, 'CMD-2026-007', 'cancelled', '2026-07-07 14:45:00'),
    (8, 4, 'CMD-2026-008', 'paid', '2026-07-08 15:30:00'),
    (9, 1, 'CMD-2026-009', 'paid', '2026-07-09 19:15:00'),
    (10, 2, 'CMD-2026-010', 'paid', '2026-07-10 16:30:00');

-- Articles des commandes

INSERT INTO order_item (id, order_id, product_id, quantity, unit_price, subtotal)
VALUES
    (1, 1, 1, 2, 4.50, 9.00),
    (2, 2, 2, 3, 4.75, 14.25),
    (3, 3, 3, 2, 5.00, 10.00),
    (4, 4, 4, 1, 4.50, 4.50),
    (5, 5, 5, 2, 6.50, 13.00),
    (6, 6, 6, 3, 5.50, 16.50),
    (7, 7, 7, 2, 5.75, 11.50),
    (8, 8, 8, 1, 6.00, 6.00),
    (9, 9, 9, 4, 4.25, 17.00),
    (10, 10, 1, 3, 4.50, 13.50);


COMMIT;