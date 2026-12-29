-- ============================================================
-- MIGRATION 007 : Création de la table temoignages
-- ============================================================

BEGIN;

-- Séquence pour les références des témoignages
CREATE SEQUENCE temoignages_code_seq START 1;

-- Création de la table temoignages
CREATE TABLE temoignages (
    id              BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    reference       TEXT NOT NULL UNIQUE,

    -- Informations du client
    prenom          TEXT NOT NULL,
    type_voyage     TEXT,

    -- Témoignage en français
    texte           TEXT NOT NULL,

    -- Traduction anglaise du témoignage
    texte_en        TEXT,

    -- Autorisation et visibilité
    accord_client   BOOLEAN NOT NULL DEFAULT FALSE,
    visible         BOOLEAN NOT NULL DEFAULT FALSE,

    -- Date de création
    cree_le         TIMESTAMPTZ NOT NULL DEFAULT now(),

    -- Un témoignage ne peut être visible sans l'accord du client
    CONSTRAINT chk_temoignage_accord
        CHECK (visible = FALSE OR accord_client = TRUE)
);

-- Génération automatique de TEM001, TEM002...
CREATE TRIGGER trg_temoignages_reference
BEFORE INSERT ON temoignages
FOR EACH ROW
EXECUTE FUNCTION generer_reference('TEM', 'temoignages_code_seq');

COMMIT;