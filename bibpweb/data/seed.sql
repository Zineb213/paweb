DROP DATABASE IF EXISTS bibpweb;
CREATE DATABASE bibpweb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibpweb;

CREATE TABLE games (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    genre VARCHAR(50) NOT NULL,
    file_size VARCHAR(20) NOT NULL,
    release_year SMALLINT UNSIGNED NOT NULL,
    platform VARCHAR(80) NOT NULL,
    developer VARCHAR(100) NOT NULL,
    publisher VARCHAR(100) NOT NULL,
    cover_url VARCHAR(255) NOT NULL,
    download_url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO games (title, description, genre, file_size, release_year, platform, developer, publisher, cover_url, download_url)
VALUES
('Elden Ring', 'Un action-RPG en monde ouvert signé FromSoftware offrant quêtes épiques, combats exigeants et exploration libre des Terres Interdites.', 'Action-RPG', 'Moyen', 2022, 'PC', 'FromSoftware', 'Bandai Namco', '../assets/img/EldenRing.jpg', 'https://datanodes.to/vgjtls2uedww/ELDEN_RING_NIGHTREIGN_--_fitgirl-repacks.site_--_.part01.rar'),


('Stardew Valley', 'Simulateur de ferme relaxant mêlant agriculture, artisanat, relations sociales et exploration de mines générées procéduralement.', 'Simulation', 'Petit', 2016, 'PC', 'ConcernedApe', 'ConcernedApe', '../assets/img/StardewV.jpg', 'https://datanodes.to/3pcm5fmhsym7/Stardew_Valley_--_fitgirl-repacks.site_--_.rar'),


('The Witcher 3: Wild Hunt', 'RPG narratif réputé pour son monde ouvert dense, ses quêtes écrites et ses combats au sabre de sorceleur.', 'RPG', 'Grand', 2015, 'PC', 'CD Projekt Red', 'CD Projekt', '../assets/img/ththwh.jpg', 'https://datanodes.to/fhbhuyh8will/The_Witcher_3_CE_--_fitgirl-repacks.site_--_.part01.rar'),


('Forza Horizon 5', 'Jeu de course arcade en monde ouvert situé au Mexique, proposants des centaines de véhicules et événements multijoueur.', 'Course', 'Grand', 2021, 'PC', 'Playground Games', 'Xbox Game Studios', '../assets/img/fh5.jpg', 'https://datanodes.to/5akdn6ajo8tt/FH5_--_fitgirl-repacks.site_--_.part001.rar'),


('Hollow Knight', 'Metroidvania atmosphérique rempli de secrets, avec combats précis et direction artistique soignée.', 'Metroidvania', 'Petit', 2017, 'PC', 'Team Cherry', 'Team Cherry', '../assets/img/hollowKnight.jpg', 'https://datanodes.to/nb0zle27ypds/Hollow_Knight_--_fitgirl-repacks.site_--_.part1.rar'),


('Grand Theft Auto V / GTA 5', 'Action-aventure dans l’État fictif de San Andreas, avec mode histoire et GTA Online', 'Action-adventure', 'Grand', 2022, 'PC', 'Rockstar North', 'Rockstar Games', '../assets/img/gtav.jpg', 'https://datanodes.to/7sfqwd1n7e4o/GTA5_--_fitgirl-repacks.site_--_.part001.rar'),

('Red Dead Redemption 2: Ultimate Edition', 'Western narratif en monde ouvert, inclut contenu solo et bonus multijoueur.', 'Action-adventure, Open world', 'Grand', 2018, 'PC', 'Rockstar Studios', 'Rockstar Games', '../assets/img/rdr2.jpg', 'https://datanodes.to/l0ux8t7qvtm3/RDR2_Updated_Setup_Files.part1.rar'),

('SILENT HILL f: Digital Deluxe Edition', 'Survival horror dans un Japon des années 1960, héroïne Hinako face à des monstres.', 'Survival horror', 'Grand', 2025, 'PC', 'NeoBards Entertainment', 'Konami', '../assets/img/SilentHill.jpg', 'https://datanodes.to/030wopr5ew4t/SILENT_HILL_f_--_fitgirl-repacks.site_--_.part01.rar'),

('Hollow Knight: Silksong', 'Suite de Hollow Knight, aventure Metroidvania avec Hornet dans Pharloom.', 'Metroidvania', 'Petit', 2025, 'PC', 'Team Cherry', 'Team Cherry', '../assets/img/HKSilksong.jpg', 'https://datanodes.to/y1ipd5ig4xvn/Hollow_Knight_Silksong_--_fitgirl-repacks.site_--_.part1.rar'),
 
('Call of Duty: Modern Warfare 3', 'FPS militaire, suite directe de MW2, campagne et multijoueur.', 'FPS', 'Grand', 2011, 'PC','Infinity Ward & Sledgehammer Games', 'Activision','../assets/img/cod3.jpg', 'https://datanodes.to/njcyil8hkn1k/CoD_MW3_--_fitgirl-repacks.site_--_.part01.rar'),

('Forza Horizon 4: Ultimate Edition', 'Jeu de course en monde ouvert en Grande-Bretagne, avec saisons dynamiques.', 'Racing', 'Grand', 2018, 'PC', 'Playground Games', 'Microsoft Studios', '../assets/img/fh4.jpg', 'https://datanodes.to/41uz5h0e9l2v/Forza_Horizon_4_--_fitgirl-repacks.site_--_.part001.rar'),

('The Legend of Zelda: Tears of the Kingdom', 'Suite de BOTW, exploration d’Hyrule et des îles célestes.', 'Action-adventure', 'Moyen', 2023, 'PC', 'Nintendo EPD', 'Nintendo', '../assets/img/zelda.jpg', 'https://datanodes.to/mckj32vg0wea/The_Legend_of_Zelda_-_TotK_--_fitgirl-repacks.site_--_.part01.rar'),

('Horizon Forbidden West', 'Action-RPG en monde ouvert, Aloy explore l’Ouest américain.', 'Action RPG', 'Grand', 2022, 'PC', 'Guerrilla Games', 'Sony Interactive Entertainment', '../assets/img/Horizon.gif', 'https://datanodes.to/ic9vgvst7jhk/Horizon_Forbidden_West_CE_--_fitgirl-repacks.site_--_.part001.rar'),

('NARUTO X BORUTO: Ultimate Ninja STORM CONNECTIONS', 'Jeu de combat avec plus de 130 personnages, best-of de la saga.', 'Fighting', 'Moyen', 2023, 'PC', 'CyberConnect2', 'Bandai Namco Entertainment', '../assets/img/naroutoBoruto.jpg', 'https://datanodes.to/h5hbrpkb7d1d/NARUTO_X_BORUTO_-_UNSC_--_fitgirl-repacks.site_--.part01.rar'),
 
('Marvel’s Spider-Man 2: Digital Deluxe Edition', 'Peter Parker et Miles Morales affrontent Venom et de nouveaux ennemis avec des pouvoirs symbiotiques. Inclut tenues exclusives et bonus.', 'Action-adventure', 'Grand', 2025, 'PC', 'Insomniac Games / Nixxes Software', 'Sony Interactive Entertainment', '../assets/img/SM2.jpg', 'https://datanodes.to/pmd0fy4esmte/Marvels_Spider-Man_2_--_fitgirl-repacks.site_--_.part001.rar'),

('The Last of Us: Part I – Digital Deluxe Edition', 'Remake complet avec graphismes modernisés, histoire principale + Left Behind, bonus d’armes et filtres.', 'Action-adventure, Survival', 'Grand', 2023, 'PC', 'Naughty Dog / Nixxes Software', 'Sony Interactive Entertainment', '../assets/img/tlou1.jpg', 'https://datanodes.to/li9t1xryrmsi/The_Last_of_Us_-_Part_I_--_fitgirl-repacks.site_--_.part01.rar'),

('The Last of Us: Part II – Remastered', 'Version remasterisée avec graphismes améliorés, modes supplémentaires dont No Return, suit l’histoire d’Ellie et Abby.', 'Action-adventure, Survival horror', 'Grand', 2025, 'PC', 'Naughty Dog / Nixxes Software / Iron Galaxy Studios', 'Sony Interactive Entertainment', '../assets/img/tlou2.jpg', 'https://datanodes.to/swipez5yzfkv/The_Last_of_Us_Part_II_Remastered_--_fitgirl-repacks.site_--_.part001.rar'),

('The Talos Principle', 'Jeu de puzzle philosophique en vue subjective, incarnant une IA explorant des ruines et résolvant plus de 120 énigmes.', 'Puzzle, Adventure', 'Moyen', 2014, 'PC', 'Croteam', 'Devolver Digital', '../assets/img/talos1.avif', 'https://store.steampowered.com/app/257510/The_Talos_Principle/'),

('The Talos Principle 2', 'Suite directe, puzzle philosophique en vue subjective avec environnements plus vastes et thèmes narratifs sur l’humanité et l’IA.', 'Puzzle, Adventure', 'Moyen', 2023, 'PC', 'Croteam', 'Devolver Digital', '../assets/img/talos2.jpg', 'https://store.steampowered.com/app/835960/The_Talos_Principle_2/');

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, password_hash) VALUES
('Demo Player', 'demo@bibpweb.local', '$2y$10$hHLsl01h8n3uI7hP5BLes.gCZFI96a53Wx/W/J2fqabHppIRT9h1S');

