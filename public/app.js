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

// 4 bis. Recherche textuelle : envoie le formulaire 500 ms après la dernière frappe
// (et non à chaque lettre). Sans JavaScript, le bouton de recherche ou Entrée fonctionne.
document.querySelectorAll('[data-recherche-auto]').forEach(function (champ) {
    var minuteur = null;
    var derniereValeur = champ.value;
    // Après le rechargement, on redonne le focus au champ, curseur à la fin.
    if (sessionStorage.getItem('focus-recherche') === champ.id) {
        sessionStorage.removeItem('focus-recherche');
        champ.focus();
        champ.setSelectionRange(champ.value.length, champ.value.length);
    }
    champ.addEventListener('input', function () {
        clearTimeout(minuteur);
        minuteur = setTimeout(function () {
            if (champ.value !== derniereValeur) {
                sessionStorage.setItem('focus-recherche', champ.id);
                champ.form.submit();
            }
        }, 500);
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

// 6. Icône "œil" : affiche ou masque le mot de passe tapé.
document.querySelectorAll('[data-oeil]').forEach(function (bouton) {
    bouton.addEventListener('click', function () {
        var champ = document.getElementById(bouton.dataset.oeil);
        var visible = (champ.type === 'password');
        champ.type = visible ? 'text' : 'password';
        bouton.setAttribute('aria-pressed', visible ? 'true' : 'false');
        bouton.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
        champ.focus();
    });
});

// 7. Validation en direct : quand on quitte un champ, on affiche l'erreur ou une coche.
document.querySelectorAll('form').forEach(function (formulaire) {
    formulaire.querySelectorAll('input[required], input[type=email], input[type=number], select[required], textarea').forEach(function (champ) {
        champ.addEventListener('blur', function () {
            var bloc = champ.closest('.champ');
            if (!bloc) {
                return;
            }
            // On enlève l'ancien message de validation en direct.
            bloc.querySelectorAll('.erreur-direct, .coche').forEach(function (m) { m.remove(); });
            bloc.classList.remove('champ-erreur', 'champ-valide');
            // Un champ vide n'est pas vérifié ici : le navigateur le signale à l'envoi.
            if (champ.value === '') {
                return;
            }

            var message = document.createElement('p');
            if (champ.checkValidity()) {
                bloc.classList.add('champ-valide');
                message.className = 'coche';
                message.textContent = '✓ Correct';
            } else {
                bloc.classList.add('champ-erreur');
                message.className = 'erreur erreur-direct';
                message.textContent = '✕ ' + champ.validationMessage;
            }
            bloc.appendChild(message);
        });
    });

    // 8. À l'envoi : le bouton est désactivé et affiche son texte d'attente.
    // Seuls les boutons qui ont un attribut data-attente="Texte…" sont concernés.
    formulaire.addEventListener('submit', function (event) {
        if (event.defaultPrevented) {
            return;
        }
        if (formulaire.dataset.soumissionEnCours === 'oui') {
            event.preventDefault();
            return;
        }
        formulaire.dataset.soumissionEnCours = 'oui';
        var bouton = formulaire.querySelector('button[type=submit][data-attente]');
        if (bouton) {
            // setTimeout : on laisse d'abord partir le formulaire.
            setTimeout(function () {
                bouton.disabled = true;
                bouton.textContent = bouton.dataset.attente;
            }, 0);
        }
    });
});

// Après une réponse de validation, place le focus sur le message d'erreur global.
var erreurAFocaliser = document.querySelector('[data-focus-erreur]');
if (erreurAFocaliser) {
    erreurAFocaliser.focus();
}

// 9. Bouton "copier" : <button data-copier="id-de-l-element"> copie le texte de l'élément.
document.querySelectorAll('[data-copier]').forEach(function (bouton) {
    bouton.addEventListener('click', function () {
        var source = document.getElementById(bouton.dataset.copier);
        var texte = source.textContent.trim();
        var etat = document.getElementById('copie-etat');

        function termine() {
            bouton.classList.add('copie');
            if (etat) { etat.textContent = '✓ Code copié dans le presse-papiers.'; }
            setTimeout(function () { bouton.classList.remove('copie'); }, 2000);
        }

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(texte).then(termine);
        } else {
            // Secours pour un site en http hors localhost : on sélectionne puis on copie.
            var zone = document.createElement('textarea');
            zone.value = texte;
            document.body.appendChild(zone);
            zone.select();
            document.execCommand('copy');
            zone.remove();
            termine();
        }
    });
});

// 10. Perte de connexion : <form data-reseau> est envoyé avec fetch pour que la page (et la saisie)
// reste là si le réseau tombe. Le bandeau #reseau explique le problème et propose « Réessayer ».
// Un nouvel essai renvoie le MÊME formulaire, donc le même jeton unique : le serveur ne crée pas de doublon.
(function () {
    var zone = document.getElementById('reseau');
    if (!zone || !window.fetch || !window.FormData) {
        return; // navigateur ancien : l'envoi normal du formulaire reste en place
    }
    var texte = zone.querySelector('[data-texte]');
    var boutonEssai = zone.querySelector('[data-reessayer]');
    var dernierFormulaire = null;
    var delaiMax = 15000; // au-delà, le serveur est considéré comme trop lent
    var minuteurMasquage = null;

    function afficher(message, avecBouton, classe) {
        clearTimeout(minuteurMasquage);
        zone.hidden = false;
        zone.className = 'reseau alerte ' + classe;
        texte.textContent = message;
        boutonEssai.hidden = !avecBouton;
    }

    function masquer() {
        zone.hidden = true;
    }

    function libererBouton(formulaire) {
        formulaire.dataset.envoiEnCours = '';
        var bouton = formulaire.querySelector('button[type=submit]');
        if (bouton && bouton.dataset.texteInitial !== undefined) {
            bouton.disabled = false;
            bouton.textContent = bouton.dataset.texteInitial;
        }
    }

    function envoyer(formulaire, bouton) {
        dernierFormulaire = formulaire;

        // Hors connexion : on n'envoie rien, la saisie reste dans la page.
        if (!navigator.onLine) {
            afficher(zone.dataset.horsLigne, true, 'alerte-erreur');
            return;
        }
        // Un seul envoi à la fois (double clic, ou « Réessayer » pendant un envoi).
        if (formulaire.dataset.envoiEnCours === 'oui') {
            return;
        }
        formulaire.dataset.envoiEnCours = 'oui';

        var envoi = formulaire.querySelector('button[type=submit]');
        if (envoi) {
            envoi.dataset.texteInitial = envoi.dataset.texteInitial !== undefined ? envoi.dataset.texteInitial : envoi.textContent;
            envoi.disabled = true;
            envoi.textContent = zone.dataset.envoi;
        }
        masquer();

        var donnees = new FormData(formulaire);
        if (bouton && bouton.name) {
            donnees.append(bouton.name, bouton.value);
        }
        var controle = window.AbortController ? new AbortController() : null;
        var minuteur = setTimeout(function () {
            if (controle) { controle.abort(); }
        }, delaiMax);

        fetch(formulaire.action, {
            method: 'POST',
            body: donnees,
            credentials: 'same-origin',
            signal: controle ? controle.signal : undefined
        }).then(function (reponse) {
            clearTimeout(minuteur);
            return reponse.text().then(function (html) {
                // Même effet qu'un envoi normal : on affiche la page reçue (redirection suivie ou page d'erreur de saisie).
                // On ne recharge pas l'adresse : un deuxième chargement consommerait le message « flash » de la page.
                if (reponse.url) {
                    history.replaceState(null, '', reponse.url);
                }
                document.open();
                document.write(html);
                document.close();
            });
        }).catch(function (erreur) {
            clearTimeout(minuteur);
            libererBouton(formulaire);
            var tropLent = erreur && erreur.name === 'AbortError';
            afficher(tropLent ? zone.dataset.lent : zone.dataset.echec, true, 'alerte-erreur');
        });
    }

    // En phase de capture : on passe avant les autres écouteurs d'envoi (section 8) pour décider nous-mêmes.
    document.addEventListener('submit', function (evenement) {
        var formulaire = evenement.target;
        if (!formulaire.hasAttribute || !formulaire.hasAttribute('data-reseau')) {
            return;
        }
        evenement.preventDefault();
        evenement.stopPropagation();
        envoyer(formulaire, evenement.submitter);
    }, true);

    boutonEssai.addEventListener('click', function () {
        if (dernierFormulaire) {
            envoyer(dernierFormulaire, null);
        }
    });

    // Détection de l'état de la connexion.
    window.addEventListener('offline', function () {
        afficher(zone.dataset.horsLigne, !!dernierFormulaire, 'alerte-erreur');
    });
    window.addEventListener('online', function () {
        afficher(zone.dataset.retour, !!dernierFormulaire, 'alerte-succes');
        minuteurMasquage = setTimeout(masquer, 6000);
    });
    if (!navigator.onLine) {
        afficher(zone.dataset.horsLigne, false, 'alerte-erreur');
    }
}());
