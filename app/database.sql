-- ============================================
-- DakarExplore — Base de données
-- Plateforme de recherche à Dakar
-- ============================================

CREATE DATABASE IF NOT EXISTS dakarexplore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dakarexplore;

-- ============================================
-- Table : utilisateurs
-- ============================================
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Table : appartements
-- ============================================
CREATE TABLE IF NOT EXISTS appartements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    prix INT NOT NULL,
    localisation VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Table : restaurants
-- ============================================
CREATE TABLE IF NOT EXISTS restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    type_cuisine VARCHAR(100) NOT NULL,
    localisation VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Table : activites
-- ============================================
CREATE TABLE IF NOT EXISTS activites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    prix INT NOT NULL DEFAULT 0,
    localisation VARCHAR(255) NOT NULL,
    image VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Table : avis
-- ============================================
CREATE TABLE IF NOT EXISTS avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    type ENUM('appartement', 'restaurant', 'activite') NOT NULL,
    element_id INT NOT NULL,
    note TINYINT NOT NULL CHECK (note BETWEEN 1 AND 5),
    commentaire TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    INDEX idx_type_element (type, element_id)
) ENGINE=InnoDB;

-- ============================================
-- Table : favoris
-- ============================================
CREATE TABLE IF NOT EXISTS favoris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    type ENUM('appartement', 'restaurant', 'activite') NOT NULL,
    element_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favori (utilisateur_id, type, element_id)
) ENGINE=InnoDB;

-- ============================================
-- Données de démonstration
-- ============================================

-- Utilisateur de test (mot de passe: "password123")
INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES
('Amadou Diallo', 'amadou@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Fatou Sow', 'fatou@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Moussa Ndiaye', 'moussa@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Appartements
INSERT INTO appartements (titre, prix, localisation, description, image) VALUES
('Bel appartement vue mer', 350000, 'Almadies', 'Magnifique appartement de 3 pièces avec vue imprenable sur l''océan Atlantique. Entièrement meublé avec goût, cuisine équipée, salon spacieux et deux chambres climatisées. Idéal pour un séjour confortable à Dakar.', 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=600&h=400&fit=crop'),
('Studio moderne climatisé', 150000, 'Plateau', 'Studio moderne au cœur du Plateau, le centre des affaires de Dakar. Parfaitement situé à proximité des commerces, restaurants et transports. Climatisation, WiFi haut débit et sécurité 24h/24.', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&h=400&fit=crop'),
('Villa avec piscine', 750000, 'Ngor', 'Superbe villa spacieuse avec piscine privée dans le quartier résidentiel de Ngor. 4 chambres, 3 salles de bain, grand jardin tropical. Vue sur la mer et accès facile à la plage de Ngor.', 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=600&h=400&fit=crop'),
('Appartement familial', 250000, 'Mermoz', 'Grand appartement de 4 pièces idéal pour les familles. Quartier calme et sécurisé de Mermoz, proche des écoles internationales. Terrasse ombragée, parking privé et gardien.', 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=600&h=400&fit=crop'),
('Loft artistique', 200000, 'Point E', 'Loft unique au design contemporain africain dans le quartier branché de Point E. Hauts plafonds, lumière naturelle, décoration artisanale sénégalaise. Wifi fibre, climatisation et rooftop partagé.', 'https://images.unsplash.com/photo-1536376072261-38c75010e6c9?w=600&h=400&fit=crop'),
('Penthouse luxueux', 900000, 'Almadies', 'Penthouse de luxe avec terrasse panoramique sur l''océan. Finitions haut de gamme, domotique, 3 chambres en suite. Résidence sécurisée avec piscine commune et salle de sport.', 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&h=400&fit=crop'),
('Chambre chez l''habitant', 50000, 'Yoff', 'Chambre privée chez une famille sénégalaise accueillante à Yoff, village traditionnel. Expérience authentique, petit-déjeuner inclus, ambiance familiale. Proche de la plage et de l''aéroport.', 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=600&h=400&fit=crop'),
('Duplex avec terrasse', 450000, 'Fann', 'Magnifique duplex rénové avec grande terrasse ombragée. Vue sur le parc de Hann, quartier verdoyant. 3 chambres, bureau, cuisine américaine. Garage fermé et jardin privatif.', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&h=400&fit=crop'),
('Studio étudiant', 80000, 'Liberté 6', 'Studio fonctionnel et abordable, parfait pour étudiants ou jeunes professionnels. Meublé, climatisé, connexion internet. Proche de l''Université Cheikh Anta Diop et des transports en commun.', 'https://images.unsplash.com/photo-1554995207-c18c203602cb?w=600&h=400&fit=crop'),
('Résidence standing', 550000, 'Ouakam', 'Appartement de standing dans résidence gardée à Ouakam. 3 chambres, 2 salles de bain, grand balcon. Piscine commune, aire de jeux pour enfants. Proche de la Mosquée de la Divinité.', 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&h=400&fit=crop');

-- Restaurants
INSERT INTO restaurants (nom, type_cuisine, localisation, description, image) VALUES
('Le Lagon', 'Fruits de mer', 'Almadies', 'Restaurant emblématique de Dakar, Le Lagon est perché au-dessus de l''océan sur une avancée rocheuse. Spécialités de fruits de mer frais, thiéboudienne royale et cocktails au coucher du soleil. Cadre exceptionnel et service impeccable.', 'https://images.unsplash.com/photo-1552566626-52f8b828add9?w=600&h=400&fit=crop'),
('Chez Loutcha', 'Sénégalaise', 'Plateau', 'Institution culinaire de Dakar depuis plus de 30 ans. Cuisine sénégalaise authentique : yassa poulet, mafé, thiéboudienne. Ambiance chaleureuse et conviviale dans un cadre traditionnel joliment décoré.', 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600&h=400&fit=crop'),
('La Calebasse', 'Africaine fusion', 'Point E', 'Cuisine africaine revisitée avec une touche moderne. Le chef marie les saveurs traditionnelles du continent aux techniques culinaires contemporaines. Menu dégustation, carte des vins africains et décoration afro-chic.', 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&h=400&fit=crop'),
('Noflaye Beach', 'Grillades', 'Ngor', 'Restaurant les pieds dans le sable face à l''île de Ngor. Poissons et viandes grillés au feu de bois, accompagnés de sauce yassa ou dibi. Ambiance décontractée, musique live le week-end.', 'https://images.unsplash.com/photo-1544148103-0773bf10d330?w=600&h=400&fit=crop'),
('Sakura Dakar', 'Japonaise', 'Almadies', 'Le meilleur restaurant japonais de Dakar. Sushis frais préparés avec du poisson local, ramen maison, tempura croustillant. Intérieur zen avec jardin japonais. Réservation recommandée.', 'https://images.unsplash.com/photo-1579027989536-b7b1f875659b?w=600&h=400&fit=crop'),
('Le Phare', 'Française', 'Mamelles', 'Gastronomie française avec des ingrédients locaux au pied du phare des Mamelles. Vue spectaculaire, carte des vins française et sénégalaise. Idéal pour les occasions spéciales.', 'https://images.unsplash.com/photo-1550966871-3ed3cdb51f3a?w=600&h=400&fit=crop'),
('Dibi Town', 'Street food', 'Yoff', 'Le roi du dibi (viande grillée) à Dakar ! Agneau, bœuf et poulet grillés devant vous avec oignons caramélisés et moutarde piquante. Service rapide, prix imbattables, goût inoubliable.', 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=600&h=400&fit=crop'),
('Teranga Café', 'Café & Brunch', 'Mermoz', 'Café-restaurant cozy servant les meilleurs brunchs de Dakar. Café Touba, jus de bissap et bouye frais, pâtisseries maison. Espace coworking, wifi rapide et terrasse ombragée.', 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600&h=400&fit=crop'),
('Île de Gorée', 'Créole', 'Gorée', 'Restaurant historique sur l''île de Gorée, avec terrasse surplombant la mer. Cuisine créole métissée : accras, thiof grillé, salade de mangue. Une expérience culinaire et culturelle unique.', 'https://images.unsplash.com/photo-1466978913421-dad2ebd01d17?w=600&h=400&fit=crop'),
('Chez Fatou', 'Sénégalaise familiale', 'Ouakam', 'Comme à la maison ! Fatou vous accueille avec le sourire et vous sert les plats que sa grand-mère lui a appris. Thiéboudienne le vendredi, yassa le samedi, mafé le dimanche. Portions généreuses et prix doux.', 'https://images.unsplash.com/photo-1592861956120-e524fc739696?w=600&h=400&fit=crop');

-- Activités
INSERT INTO activites (nom, description, prix, localisation, image) VALUES
('Visite de l''île de Gorée', 'Excursion en chaloupe vers l''île de Gorée, site classé au patrimoine mondial de l''UNESCO. Visite de la Maison des Esclaves, du musée historique et des ruelles colorées. Guide francophone inclus, durée 4h.', 5000, 'Gorée', 'https://images.unsplash.com/photo-1489749798305-4fea3ae63d43?w=600&h=400&fit=crop'),
('Surf aux Almadies', 'Cours de surf pour tous niveaux sur les spots mythiques des Almadies. Matériel fourni, moniteur certifié. Les vagues de Dakar sont parfaites pour l''apprentissage comme pour les surfeurs confirmés.', 15000, 'Almadies', 'https://images.unsplash.com/photo-1502680390548-bdbac40b3e1c?w=600&h=400&fit=crop'),
('Marché de Sandaga', 'Visite guidée du plus grand marché de Dakar. Découvrez les tissus wax, bijoux, épices et artisanat local. Notre guide vous aidera à négocier et à découvrir les trésors cachés du marché.', 3000, 'Plateau', 'https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?w=600&h=400&fit=crop'),
('Lac Rose (Lac Retba)', 'Excursion d''une journée au célèbre Lac Rose aux eaux teintées de rose. Baignade, récolte du sel avec les travailleurs locaux, déjeuner de poisson grillé au bord du lac. Transport inclus.', 25000, 'Rufisque', 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&h=400&fit=crop'),
('Monument de la Renaissance', 'Visite du Monument de la Renaissance Africaine, la plus haute statue d''Afrique (52m). Montée au sommet pour une vue panoramique époustouflante sur Dakar et l''océan. Audio-guide disponible.', 6500, 'Ouakam', 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=600&h=400&fit=crop'),
('Parc de Hann', 'Balade dans le plus grand parc zoologique et botanique d''Afrique de l''Ouest. Lions, hippopotames, singes et centaines d''espèces d''oiseaux. Idéal pour une sortie en famille. Pique-nique autorisé.', 2000, 'Hann', 'https://images.unsplash.com/photo-1501854140801-50d01698950b?w=600&h=400&fit=crop'),
('Cours de danse sabar', 'Apprenez la danse traditionnelle sabar avec des danseurs professionnels. Rythmes envoûtants des tambours, mouvements énergiques et ambiance festive. Tous niveaux, tenue confortable recommandée.', 8000, 'Médina', 'https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?w=600&h=400&fit=crop'),
('Kayak dans les Îles de la Madeleine', 'Excursion en kayak vers les Îles de la Madeleine, parc national marin. Snorkeling dans des eaux cristallines, observation des oiseaux marins. Matériel et guide inclus. Durée 3h.', 20000, 'Dakar', 'https://images.unsplash.com/photo-1472745433479-4556f22e32c2?w=600&h=400&fit=crop'),
('Atelier de cuisine sénégalaise', 'Apprenez à préparer le thiéboudienne, le yassa et d''autres plats emblématiques avec un chef local. Marché, préparation et dégustation. Recettes offertes. Cours limité à 8 personnes.', 18000, 'Point E', 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=600&h=400&fit=crop'),
('Match de lutte sénégalaise', 'Assistez à un combat de lutte sénégalaise, le sport national. Ambiance électrique, chants traditionnels, danseurs et mystique. Une expérience culturelle intense et inoubliable.', 10000, 'Stade Demba Diop', 'https://images.unsplash.com/photo-1461896836934-bd45ba48b2cb?w=600&h=400&fit=crop');

-- Avis de démonstration
INSERT INTO avis (utilisateur_id, type, element_id, note, commentaire) VALUES
(1, 'appartement', 1, 5, 'Appartement magnifique avec une vue incroyable ! Très propre et bien situé. Je recommande vivement.'),
(2, 'appartement', 1, 4, 'Très bel endroit, la vue est superbe. Un peu bruyant le weekend mais sinon parfait.'),
(3, 'appartement', 3, 5, 'La villa est un rêve ! Piscine impeccable, jardin magnifique. On s''y sent comme chez soi.'),
(1, 'restaurant', 1, 5, 'Le Lagon est un must à Dakar ! Les fruits de mer sont exceptionnels et la vue est à couper le souffle.'),
(2, 'restaurant', 2, 5, 'Le meilleur thiéboudienne de Dakar, c''est chez Loutcha ! Ambiance familiale et prix raisonnables.'),
(3, 'restaurant', 4, 4, 'Super endroit pour un déjeuner décontracté. Le poisson grillé est délicieux. Service un peu lent parfois.'),
(1, 'activite', 1, 5, 'La visite de Gorée est émouvante et instructive. Le guide était très compétent. À faire absolument !'),
(2, 'activite', 2, 4, 'Super expérience de surf ! Le moniteur est patient et les vagues sont parfaites pour débuter.'),
(3, 'activite', 4, 5, 'Le Lac Rose est encore plus beau en vrai qu''en photo. Journée inoubliable, le déjeuner était excellent.');
