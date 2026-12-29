-- Seed : premier administrateur (aucun mot de passe dans le dépôt)
-- Usage :
--   psql "$DATABASE_URL" -v admin_email='toi@exemple.com' -v admin_password='...' -v admin_nom='Admin' -f 003_admins.sql
-- Le hash bcrypt est compatible avec password_verify() en PHP.
CREATE EXTENSION IF NOT EXISTS pgcrypto;

INSERT INTO admins (email, mot_de_passe, nom)
SELECT :'admin_email', crypt(:'admin_password', gen_salt('bf', 12)), :'admin_nom'
WHERE NOT EXISTS (SELECT 1 FROM admins WHERE lower(email) = lower(:'admin_email'));
