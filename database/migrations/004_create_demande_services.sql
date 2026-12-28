-- Création de la table de liaison demande_services
create table demande_services (
   demande_id bigint not null
      references demandes_devis ( id )
         on delete cascade,
   service_id smallint not null
      references services ( id ),
   primary key ( demande_id,
                 service_id )
);

-- Index pour retrouver rapidement les services d'une demande
create index idx_demande_services_service on
   demande_services (
      service_id
   );