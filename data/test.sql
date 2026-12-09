-- =====================================================================
-- VELYS Travel : schéma PostgreSQL
-- Partie 1 : ce qu'il faut dès la mise en ligne (formulaire + newsletter)
-- Partie 2 : à ajouter quand le site devient dynamique
-- Usage : psql -U velys_admin -d velys -f velys_schema.sql
-- =====================================================================

-- ---------------------------------------------------------------------
-- PARTIE 1 : site vitrine + formulaire de devis
-- ---------------------------------------------------------------------

-- Les 7 services de la page « Nos services ».
-- Sert aussi aux cases « Services souhaités » du formulaire.
CREATE TABLE services (
    id          SMALLINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    code        TEXT NOT NULL UNIQUE,          -- ex. 'hebergement'
    libelle     TEXT NOT NULL,                 -- ex. 'Hébergements et hôtels'
    description TEXT,
    ordre       SMALLINT NOT NULL DEFAULT 0,
    actif       BOOLEAN NOT NULL DEFAULT TRUE
);

-- Tranches de budget par personne (liste « à définir » dans le document).
-- En table plutôt qu'en dur : on les change sans toucher au code.
CREATE TABLE budget_tranches (
    id      SMALLINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    libelle TEXT NOT NULL,                     -- ex. 'Moins de 2 000 000 Ar'
    min_ar  BIGINT,
    max_ar  BIGINT,
    ordre   SMALLINT NOT NULL DEFAULT 0
);

-- Une ligne = une demande de devis envoyée par le formulaire.
CREATE TABLE demandes_devis (
    id              BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nom_complet     TEXT NOT NULL,
    email           TEXT NOT NULL,
    telephone       TEXT NOT NULL,
    type_voyage     TEXT NOT NULL
        CHECK (type_voyage IN ('solo','couple','amis','famille','groupe','entreprise')),
    destination     TEXT,                      -- peut être « Je ne sais pas encore »
    periode         TEXT,                      -- texte libre : dates ou « été 2027 »
    nb_adultes      SMALLINT NOT NULL CHECK (nb_adultes >= 1),
    nb_enfants      SMALLINT NOT NULL DEFAULT 0 CHECK (nb_enfants >= 0),
    budget_id       SMALLINT REFERENCES budget_tranches(id),
    message         TEXT,                      -- « Vos envies en quelques mots »
    source          TEXT,                      -- « Comment nous avez-vous connus ? »
    statut          TEXT NOT NULL DEFAULT 'nouvelle'
        CHECK (statut IN ('nouvelle','contactee','devis_envoye','confirmee','perdue')),
    note_interne    TEXT,                      -- pour l'équipe, jamais affiché au client
    cree_le         TIMESTAMPTZ NOT NULL DEFAULT now(),
    modifie_le      TIMESTAMPTZ NOT NULL DEFAULT now()
);
CREATE INDEX idx_demandes_statut ON demandes_devis (statut, cree_le DESC);

-- Cases cochées « Services souhaités » (une demande peut en avoir plusieurs).
CREATE TABLE demande_services (
    demande_id BIGINT   NOT NULL REFERENCES demandes_devis(id) ON DELETE CASCADE,
    service_id SMALLINT NOT NULL REFERENCES services(id),
    PRIMARY KEY (demande_id, service_id)
);

-- Bandeau newsletter du pied de page.
CREATE TABLE newsletter_abonnes (
    id         BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    email      TEXT NOT NULL,
    actif      BOOLEAN NOT NULL DEFAULT TRUE,  -- false = désinscrit
    inscrit_le TIMESTAMPTZ NOT NULL DEFAULT now()
);
CREATE UNIQUE INDEX uq_newsletter_email ON newsletter_abonnes (lower(email));

-- Comptes de l'équipe qui consulteront les demandes (back-office).
CREATE TABLE admins (
    id            BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    email         TEXT NOT NULL,
    mot_de_passe  TEXT NOT NULL,               -- hash (password_hash en PHP), jamais en clair
    nom           TEXT,
    cree_le       TIMESTAMPTZ NOT NULL DEFAULT now()
);
CREATE UNIQUE INDEX uq_admins_email ON admins (lower(email));

-- Met à jour modifie_le automatiquement.
CREATE FUNCTION maj_modifie_le() RETURNS trigger AS $$
BEGIN
    NEW.modifie_le := now();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_demandes_modifie
    BEFORE UPDATE ON demandes_devis
    FOR EACH ROW EXECUTE FUNCTION maj_modifie_le();

-- Données de départ
INSERT INTO services (code, libelle, ordre) VALUES
    ('sur_mesure',   'Voyages sur mesure',                     1),
    ('groupe',       'Voyages et escapades en groupe',         2),
    ('hebergement',  'Hébergements et hôtels',                 3),
    ('transferts',   'Transferts et déplacements',             4),
    ('excursions',   'Excursions et activités',                5),
    ('restaurants',  'Restaurants et expériences culinaires',  6),
    ('circuits',     'Programmes et circuits personnalisés',   7);

-- À ajuster avec l'agence
INSERT INTO budget_tranches (libelle, min_ar, max_ar, ordre) VALUES
    ('Moins de 1 000 000 Ar',          0,        1000000, 1),
    ('1 000 000 – 3 000 000 Ar',       1000000,  3000000, 2),
    ('3 000 000 – 6 000 000 Ar',       3000000,  6000000, 3),
    ('Plus de 6 000 000 Ar',           6000000,  NULL,    4),
    ('Je ne sais pas encore',          NULL,     NULL,    5);


-- ---------------------------------------------------------------------
-- PARTIE 2 : site dynamique (à lancer plus tard, quand vous en avez besoin)
-- ---------------------------------------------------------------------

-- Destinations proposées
CREATE TABLE destinations (
    id          BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    slug        TEXT NOT NULL UNIQUE,          -- pour l'URL : /destinations/nosy-be
    nom         TEXT NOT NULL,
    pays        TEXT,
    description TEXT,
    image_url   TEXT,
    visible     BOOLEAN NOT NULL DEFAULT TRUE
);

-- Voyages / formules affichés sur le site (« Vos voyages »)
CREATE TABLE voyages (
    id             BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    slug           TEXT NOT NULL UNIQUE,
    titre          TEXT NOT NULL,
    destination_id BIGINT REFERENCES destinations(id),
    profil         TEXT CHECK (profil IN ('solo','amis','famille','groupe')),
    duree_jours    SMALLINT,
    prix_a_partir_ar BIGINT,
    description    TEXT,
    image_url      TEXT,
    visible        BOOLEAN NOT NULL DEFAULT TRUE
);

-- Départs de groupe aux dates fixées (« dates à préciser » dans le document)
CREATE TABLE departs_groupe (
    id            BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    voyage_id     BIGINT NOT NULL REFERENCES voyages(id) ON DELETE CASCADE,
    date_depart   DATE NOT NULL,
    date_retour   DATE NOT NULL,
    places_total  SMALLINT NOT NULL,
    places_prises SMALLINT NOT NULL DEFAULT 0,
    CHECK (date_retour >= date_depart),
    CHECK (places_prises <= places_total)
);

-- Témoignages (affichés seulement après accord du client)
CREATE TABLE temoignages (
    id          BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    prenom      TEXT NOT NULL,
    type_voyage TEXT,
    texte       TEXT NOT NULL,
    accord_client BOOLEAN NOT NULL DEFAULT FALSE,
    visible     BOOLEAN NOT NULL DEFAULT FALSE,
    cree_le     TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- FAQ modifiable sans toucher au code
CREATE TABLE faq (
    id       SMALLINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    question TEXT NOT NULL,
    reponse  TEXT NOT NULL,
    ordre    SMALLINT NOT NULL DEFAULT 0,
    visible  BOOLEAN NOT NULL DEFAULT TRUE
);
