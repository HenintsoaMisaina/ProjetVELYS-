BEGIN;

CREATE TABLE tentatives_connexion (
    id      BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    email   TEXT NOT NULL,
    ip      TEXT NOT NULL,
    cree_le TIMESTAMPTZ NOT NULL DEFAULT now()
);

CREATE INDEX idx_tentatives_email_ip
ON tentatives_connexion (lower(email), ip, cree_le);

COMMIT;