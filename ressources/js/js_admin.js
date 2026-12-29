// Recherche dans la liste des abonnés
const recherche = document.querySelector('#recherche');
if (recherche) {
    const lignes = document.querySelectorAll('#abonnes tr');
    recherche.addEventListener('input', () => {
        const q = recherche.value.trim().toLowerCase();
        let trouves = 0;
        lignes.forEach(ligne => {
            ligne.hidden = !ligne.cells[1].textContent.toLowerCase().includes(q);
            if (!ligne.hidden) trouves++;
        });
        document.querySelector('#vide').hidden = trouves > 0;
    });
}
