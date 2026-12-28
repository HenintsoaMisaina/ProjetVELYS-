
-- Séquence pour les références des témoignages
CREATE SEQUENCE temoignages_code_seq START 1;

-- Création de la table temoignages
CREATE TABLE temoignages (
    id              BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    reference       TEXT NOT NULL UNIQUE,
    prenom          TEXT NOT NULL,
    type_voyage     TEXT,
    texte           TEXT NOT NULL,
    accord_client   BOOLEAN NOT NULL DEFAULT FALSE,
    visible         BOOLEAN NOT NULL DEFAULT FALSE,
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
