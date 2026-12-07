// Petites interactions du site (aucune bibliothèque).

// 1. Boutons qui ouvrent une boîte de dialogue : <button data-ouvre="id-du-dialogue">
document.querySelectorAll('[data-ouvre]').forEach(function (bouton) {
    bouton.addEventListener('click', function () {
        document.getElementById(bouton.dataset.ouvre).showModal();
    });
});

// 2. Boutons qui ferment la boîte de dialogue : <button data-ferme>
document.querySelectorAll('[data-ferme]').forEach(function (bouton) {
    bouton.addEventListener('click', function () {
        bouton.closest('dialog').close();
    });
});

// 3. Formulaires ou boutons avec data-confirmer="Message" : demande une confirmation.
document.querySelectorAll('[data-confirmer]').forEach(function (element) {
    var evenement = (element.tagName === 'FORM') ? 'submit' : 'click';
    element.addEventListener(evenement, function (event) {
        if (!confirm(element.dataset.confirmer)) {
            event.preventDefault();
        }
    });
});

// 4. Liste déroulante qui envoie le formulaire dès qu'on la change : <select data-envoi-auto>
document.querySelectorAll('[data-envoi-auto]').forEach(function (liste) {
    liste.addEventListener('change', function () {
        liste.form.submit();
    });
});

// 5. Formulaire de commande : ajoute une ligne "produit + quantité".
var boutonAjout = document.getElementById('ajouter-ligne');
if (boutonAjout) {
    boutonAjout.addEventListener('click', function () {
        var lignes = document.getElementById('lignes-commande');
        var copie = lignes.lastElementChild.cloneNode(true);
        var numero = lignes.children.length;

        // On vide la copie et on change les identifiants pour que les labels restent justes.
        var liste = copie.querySelector('select');
        var quantite = copie.querySelector('input');
        liste.id = 'produit-' + numero;
        liste.value = '';
        quantite.id = 'quantite-' + numero;
        quantite.value = '';
        copie.querySelectorAll('label')[0].htmlFor = liste.id;
        copie.querySelectorAll('label')[1].htmlFor = quantite.id;

        lignes.appendChild(copie);
    });
}
