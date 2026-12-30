// Recherche dans la liste des abonnés
const champ = document.getElementById('recherche');
champ?.addEventListener('input', () => {
    const q = champ.value.trim().toLowerCase();
    let trouves = 0;
    document.querySelectorAll('#abonnes tr').forEach(tr => {
        tr.hidden = !tr.textContent.toLowerCase().includes(q);
        if (!tr.hidden) trouves++;
    });
    const vide = document.getElementById('vide');
    if (vide) vide.hidden = trouves > 0;
});

// Salutation selon l'heure à Antananarivo
const salut = document.getElementById('salut');
if (salut) {
    const h = +new Intl.DateTimeFormat('fr-FR', { hour: 'numeric', hourCycle: 'h23', timeZone: 'Indian/Antananarivo' }).format(new Date()).slice(0, 2);
    salut.textContent = (h >= 18 || h < 4 ? 'Bonsoir' : 'Bonjour') + ', heureux de vous revoir.';
}

// Afficher / Masquer le mot de passe
const toggleMdp = document.getElementById('toggle-mdp');
const inputMdp = document.getElementById('mdp');
toggleMdp?.addEventListener('click', () => {
    const estMasque = inputMdp.type === 'password';
    inputMdp.type = estMasque ? 'text' : 'password';
    toggleMdp.textContent = estMasque ? 'Masquer le mot de passe' : 'Afficher le mot de passe';
    toggleMdp.setAttribute('aria-pressed', String(estMasque));
});