-- Utilisateurs
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('USER', 'ADMIN') DEFAULT 'USER',
    avatar VARCHAR(255) DEFAULT NULL,
    bio TEXT DEFAULT NULL,
    -- Inscription
    sign_token TEXT DEFAULT NULL,
    sign_at DATETIME DEFAULT NULL,
    -- Mot de passe oublié
    reset_token TEXT DEFAULT NULL,
    reset_at DATETIME DEFAULT NULL,
    -- Changement d'email
    new_email VARCHAR(255) DEFAULT NULL,
    -- Contact
    message_at DATETIME DEFAULT NULL, -- Temps a attendre pour un envoyer plus de 2 messages
    ip VARCHAR(255) DEFAULT NULL,
    date_ip DATE DEFAULT NULL,
    delete_at DATETIME DEFAULT NULL, -- Supprimer compte
    locked_until DATETIME DEFAULT NULL -- Temps jusqu'auquel le compte est bloqué
);

-- Tentatives Connexion
CREATE TABLE login_attempts (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    attempt_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_login_attempts_affilier
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Article
CREATE TABLE post (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, -- UNSIGNED veut dire qu'il ne peut pas être négatif
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    content TEXT(65000) NOT NULL,
    created_at DATETIME NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    video VARCHAR(255) DEFAULT NULL
);

-- Categorie
CREATE TABLE category (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL
);

-- Ici on n'est dans une relation n/n, donc on crée cette table intermédiaire
CREATE TABLE post_category (
    post_id INT UNSIGNED NOT NULL, -- Ce champ permet d'indiquer a quelle article sera associé ma categorie - Aussi il faut que la definition soit la même avec le champ auquel il fait reference (INT UNSIGNED NOT NULL)
    category_id INT UNSIGNED NOT NULL, -- Ce champ permet d'indiquer a quelle categorie sera associé mon article
    PRIMARY KEY (post_id, category_id), -- Les deux champs sont des clés primaire de cette table
    CONSTRAINT fk_post
        FOREIGN KEY (post_id) -- Je lui précise que post_id est une clé étrangère
        REFERENCES post (id) -- Il fait réference a clé id de la table post 
        ON DELETE CASCADE -- Une contrainte, si je supprime un article, les catégories associé seront aussi supprimé
        ON UPDATE RESTRICT, -- Fais la suppression si la clé existe
    CONSTRAINT fk_category
        FOREIGN KEY (category_id)
        REFERENCES category (id)
        ON DELETE CASCADE
        ON UPDATE RESTRICT
);

-- Select
CREATE TABLE regions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE departements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    region_id INT NOT NULL,
    FOREIGN KEY (region_id) REFERENCES regions(id)
);

CREATE TABLE villes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    departement_id INT NOT NULL,
    FOREIGN KEY (departement_id) REFERENCES departements(id)
);

-- Préférences utilisateurs
CREATE TABLE user_settings (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    language VARCHAR(10) DEFAULT 'fr',
    dark_mode BOOLEAN DEFAULT 0,
    notifications BOOLEAN DEFAULT 1,
    privacy_mode ENUM('public', 'private') DEFAULT 'public',
    CONSTRAINT fk_user_settings
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Index
    -- Users
    CREATE INDEX idx_users_username ON users(username);
    CREATE INDEX idx_users_email ON users(email);
    CREATE INDEX idx_users_role ON users(role);