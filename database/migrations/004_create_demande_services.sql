-- ============================================================
-- MIGRATION 004 : Création de la table demande_services
-- ============================================================

BEGIN;

-- Création de la table de liaison demande_services
CREATE TABLE demande_services (
    demande_id BIGINT NOT NULL
        REFERENCES demandes_devis(id)
        ON DELETE CASCADE,

    service_id SMALLINT NOT NULL
        REFERENCES services(id),

    -- Une même demande ne peut pas avoir deux fois le même service
    PRIMARY KEY (demande_id, service_id)
);

-- Index pour retrouver rapidement les services associés
-- à une demande
CREATE INDEX idx_demande_services_service
ON demande_services(service_id);

COMMIT;