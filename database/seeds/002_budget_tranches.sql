-- Seed : tranches de budget par personne. Relançable (clé : ordre)
BEGIN;

CREATE TEMP TABLE s_budget (
    libelle TEXT, libelle_en TEXT, min_ar BIGINT, max_ar BIGINT, ordre SMALLINT
) ON COMMIT DROP;

INSERT INTO s_budget VALUES
('Moins de 1 000 000 Ar',    'Under 1,000,000 Ar',       0,       1000000, 1),
('1 000 000 – 3 000 000 Ar', '1,000,000 – 3,000,000 Ar', 1000000, 3000000, 2),
('3 000 000 – 6 000 000 Ar', '3,000,000 – 6,000,000 Ar', 3000000, 6000000, 3),
('Plus de 6 000 000 Ar',     'Over 6,000,000 Ar',        6000000, NULL,    4),
('Je ne sais pas encore',    'I don''t know yet',        NULL,    NULL,    5);

UPDATE budget_tranches b
SET libelle = s.libelle, libelle_en = s.libelle_en, min_ar = s.min_ar, max_ar = s.max_ar
FROM s_budget s WHERE b.ordre = s.ordre;

INSERT INTO budget_tranches (libelle, libelle_en, min_ar, max_ar, ordre)
SELECT libelle, libelle_en, min_ar, max_ar, ordre FROM s_budget s
WHERE NOT EXISTS (SELECT 1 FROM budget_tranches b WHERE b.ordre = s.ordre)
ORDER BY ordre;

COMMIT;
