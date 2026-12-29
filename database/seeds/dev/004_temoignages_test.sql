-- DEV UNIQUEMENT : faux témoignages pour tester le mini-admin.
-- Ne pas exécuter en production. Non visibles par défaut.
insert into temoignages (
   prenom,
   type_voyage,
   texte,
   texte_en,
   accord_client,
   visible
)
   select v.*
     from ( values
      ( '[TEST] A',
        'solo',
        'Texte de test pour un voyage en solo.',
        'Test text for a solo trip.',
        false,
        false ),
      ( '[TEST] B',
        'famille',
        'Texte de test pour un voyage en famille.',
        'Test text for a family trip.',
        false,
        false ),
      ( '[TEST] C',
        'amis',
        'Texte de test pour un voyage entre amis.',
        'Test text for a friends trip.',
        true,
        false )
   ) as v ( prenom,type_voyage,texte,texte_en,accord_client,visible )
    where not exists (
      select 1
        from temoignages t
       where t.prenom = v.prenom
   );