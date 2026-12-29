-- ============================================================
-- MIGRATION 001 : Création de la table services
-- ============================================================

BEGIN;

-- Séquence pour les identifiants personnalisés des services
CREATE SEQUENCE services_code_seq START 1;

-- Création de la table services
CREATE TABLE services (
    id              SMALLINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,

    -- Identifiants
    reference       TEXT NOT NULL UNIQUE,
    code            TEXT NOT NULL UNIQUE,

    -- Contenu en français
    libelle         TEXT NOT NULL,
    description     TEXT,

    -- Contenu en anglais
    libelle_en      TEXT,
    description_en  TEXT,

    -- Paramètres
    ordre           SMALLINT NOT NULL DEFAULT 0,
    actif           BOOLEAN NOT NULL DEFAULT TRUE
);

-- Fonction de génération automatique des références
CREATE OR REPLACE FUNCTION generer_reference()
RETURNS TRIGGER AS $$
BEGIN
    NEW.reference := TG_ARGV[0] ||
                     LPAD(
                         nextval(TG_ARGV[1]::regclass)::TEXT,
                         3,
                         '0'
                     );

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- Trigger : génération automatique de SER001, SER002...
CREATE TRIGGER trg_services_reference
BEFORE INSERT ON services
FOR EACH ROW
EXECUTE FUNCTION generer_reference('SER', 'services_code_seq');

COMMIT;