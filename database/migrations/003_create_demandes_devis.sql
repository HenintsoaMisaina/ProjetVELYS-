-- ============================================================
-- MIGRATION 003 : Création de la table demandes_devis
-- ============================================================

BEGIN;

-- Séquence pour les références des demandes de devis
CREATE SEQUENCE demandes_devis_code_seq START 1;

-- Création de la table demandes_devis
CREATE TABLE demandes_devis (
    id              BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    reference       TEXT NOT NULL UNIQUE,

    -- Informations du client
    nom_complet     TEXT NOT NULL,
    email           TEXT NOT NULL,
    telephone       TEXT NOT NULL,

    -- Type de voyage
    type_voyage     TEXT NOT NULL
        CHECK (type_voyage IN (
            'solo', 'couple', 'amis',
            'famille', 'groupe', 'entreprise'
        )),

    -- Informations sur le voyage
    destination     TEXT,
    periode         TEXT,

    -- Nombre de voyageurs
    nb_adultes      SMALLINT NOT NULL CHECK (nb_adultes >= 1),
    nb_enfants      SMALLINT NOT NULL DEFAULT 0 CHECK (nb_enfants >= 0),

    -- Budget
    budget_id       SMALLINT REFERENCES budget_tranches(id),

    -- Message en français et en anglais
    message         TEXT,
    message_en      TEXT,

    source          TEXT,

    -- Langue utilisée lors de la soumission du formulaire
    langue          VARCHAR(5) NOT NULL DEFAULT 'fr'
        CHECK (langue IN ('fr', 'en')),

    -- Statut de la demande
    statut          TEXT NOT NULL DEFAULT 'nouvelle'
        CHECK (statut IN (
            'nouvelle', 'contactee', 'devis_envoye',
            'confirmee', 'perdue'
        )),

    -- Notes internes
    note_interne    TEXT,

    -- Dates
    cree_le         TIMESTAMPTZ NOT NULL DEFAULT now(),
    modifie_le      TIMESTAMPTZ NOT NULL DEFAULT now()
);

-- Génération automatique de DEV001, DEV002...
CREATE TRIGGER trg_demandes_reference
BEFORE INSERT ON demandes_devis
FOR EACH ROW
EXECUTE FUNCTION generer_reference('DEV', 'demandes_devis_code_seq');

-- Index pour filtrer les demandes par statut et date
CREATE INDEX idx_demandes_statut_cree_le
ON demandes_devis (statut, cree_le DESC);

-- Index pour filtrer les demandes par langue
CREATE INDEX idx_demandes_devis_langue
ON demandes_devis (langue);

-- Fonction de mise à jour automatique de modifie_le
CREATE OR REPLACE FUNCTION maj_modifie_le()
RETURNS TRIGGER AS $$
BEGIN
    NEW.modifie_le := now();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- Trigger de mise à jour automatique
CREATE TRIGGER trg_demandes_modifie
BEFORE UPDATE ON demandes_devis
FOR EACH ROW
EXECUTE FUNCTION maj_modifie_le();

COMMIT;