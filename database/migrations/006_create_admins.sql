-- ============================================================
-- MIGRATION 006 : Création de la table admins
-- ============================================================

BEGIN;

-- Séquence pour les références des administrateurs
CREATE SEQUENCE admins_code_seq START 1;

-- Création de la table admins
CREATE TABLE admins (
    id              BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    reference       TEXT NOT NULL UNIQUE,

    email           TEXT NOT NULL,

    -- Mot de passe obligatoirement stocké sous forme de hash
    mot_de_passe    TEXT NOT NULL,

    nom             TEXT,

    cree_le         TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- Index unique insensible aux majuscules/minuscules
CREATE UNIQUE INDEX uq_admins_email
ON admins (LOWER(email));

-- Génération automatique de ADM001, ADM002...
CREATE TRIGGER trg_admins_reference
BEFORE INSERT ON admins
FOR EACH ROW
EXECUTE FUNCTION generer_reference('ADM', 'admins_code_seq');

COMMIT;