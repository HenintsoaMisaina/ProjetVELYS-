-- ============================================================
-- MIGRATION 008 : Configuration du support bilingue
-- ============================================================

BEGIN;

-- Index pour filtrer les demandes de devis par langue
CREATE INDEX IF NOT EXISTS idx_demandes_devis_langue
ON demandes_devis (langue);

-- Index pour filtrer les abonnés à la newsletter par langue
CREATE INDEX IF NOT EXISTS idx_newsletter_abonnes_langue
ON newsletter_abonnes (langue);

COMMIT;