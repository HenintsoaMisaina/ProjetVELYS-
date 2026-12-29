-- ============================================================
-- MIGRATION 005 : Création de la table newsletter_abonnes
-- ============================================================

BEGIN;

-- Séquence pour les références des abonnés
CREATE SEQUENCE newsletter_abonnes_code_seq START 1;

-- Création de la table newsletter_abonnes
CREATE TABLE newsletter_abonnes (
    id          BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    reference   TEXT NOT NULL UNIQUE,

    email       TEXT NOT NULL,

    -- Langue choisie lors de l'inscription
    langue      VARCHAR(5) NOT NULL DEFAULT 'fr'
        CHECK (langue IN ('fr', 'en')),

    actif       BOOLEAN NOT NULL DEFAULT TRUE,
    inscrit_le  TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- Index unique insensible aux majuscules/minuscules
CREATE UNIQUE INDEX uq_newsletter_email
ON newsletter_abonnes (LOWER(email));

-- Index pour filtrer les abonnés par langue
CREATE INDEX idx_newsletter_abonnes_langue
ON newsletter_abonnes (langue);

-- Génération automatique de NEW001, NEW002...
CREATE TRIGGER trg_newsletter_reference
BEFORE INSERT ON newsletter_abonnes
FOR EACH ROW
EXECUTE FUNCTION generer_reference('NEW', 'newsletter_abonnes_code_seq');

COMMIT;