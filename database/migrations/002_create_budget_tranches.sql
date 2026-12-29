-- ============================================================
-- MIGRATION 002 : Création de la table budget_tranches
-- ============================================================

BEGIN;

-- Séquence pour les identifiants personnalisés des tranches de budget
CREATE SEQUENCE budget_tranches_code_seq START 1;

-- Création de la table budget_tranches
CREATE TABLE budget_tranches (
    id              SMALLINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,

    -- Identifiant
    reference       TEXT NOT NULL UNIQUE,

    -- Libellé en français
    libelle         TEXT NOT NULL,

    -- Libellé en anglais
    libelle_en      TEXT,

    -- Montants en ariary
    min_ar          BIGINT,
    max_ar          BIGINT,

    -- Ordre d'affichage
    ordre           SMALLINT NOT NULL DEFAULT 0,

    -- Contraintes de validation
    CONSTRAINT chk_budget_min
        CHECK (min_ar IS NULL OR min_ar >= 0),

    CONSTRAINT chk_budget_max
        CHECK (max_ar IS NULL OR max_ar >= 0),

    CONSTRAINT chk_budget_intervalle
        CHECK (
            min_ar IS NULL
            OR max_ar IS NULL
            OR max_ar >= min_ar
        )
);

-- Trigger : génération automatique de BUD001, BUD002...
CREATE TRIGGER trg_budget_tranches_reference
BEFORE INSERT ON budget_tranches
FOR EACH ROW
EXECUTE FUNCTION generer_reference('BUD', 'budget_tranches_code_seq');

COMMIT;