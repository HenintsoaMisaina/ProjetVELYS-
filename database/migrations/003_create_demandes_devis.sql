
-- Séquence pour les références des demandes de devis
CREATE SEQUENCE demandes_devis_code_seq START 1;

-- Création de la table demandes_devis
CREATE TABLE demandes_devis (
    id              BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    reference       TEXT NOT NULL UNIQUE,
    nom_complet     TEXT NOT NULL,
    email           TEXT NOT NULL,
    telephone       TEXT NOT NULL,

    type_voyage     TEXT NOT NULL
        CHECK (type_voyage IN (
            'solo', 'couple', 'amis',
            'famille', 'groupe', 'entreprise'
        )),

    destination     TEXT,
    periode         TEXT,

    nb_adultes      SMALLINT NOT NULL CHECK (nb_adultes >= 1),
    nb_enfants      SMALLINT NOT NULL DEFAULT 0 CHECK (nb_enfants >= 0),

    budget_id       SMALLINT REFERENCES budget_tranches(id),

    message         TEXT,
    source          TEXT,

    statut          TEXT NOT NULL DEFAULT 'nouvelle'
        CHECK (statut IN (
            'nouvelle', 'contactee', 'devis_envoye',
            'confirmee', 'perdue'
        )),

    note_interne    TEXT,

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
