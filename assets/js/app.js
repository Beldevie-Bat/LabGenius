

// 
// Au chargement  onvérifie le mode sombre direct
// --
(function() {
    // je regarde si le mode sombre était activé avant
    let theme = localStorage.getItem('labgenius_theme');
    if (theme === 'sombre') {
        document.body.classList.add('mode-sombre');
    }
})();


// Quand tout le HTML est chargé

document.addEventListener('DOMContentLoaded', function() {
    // active les icones lucide (merci la librairie)
    if (window.lucide) {
        lucide.createIcons();
    }
    
    // pour les animations de page
    document.body.classList.add('page-chargee');
});

// les bases de l'ADN donnee (A T G C)

const BASES = ['A', 'T', 'G', 'C']; // j'aurais pu mettre en maj mais bon

// tableau pour trouver le complément (A=T, G=C)
const COMPL = {
    A: 'T',
    T: 'A',
    G: 'C',
    C: 'G'
};

// pour les couleurs elle sont donness par le css
const COULEURS = {
    A: 'base-A',
    T: 'base-T',
    G: 'base-G',
    C: 'base-C'
};


//ca verifie si la séquence est valide (sulementA T G C)
// retourne true ou false

function estValide(seq) {
    // si c'est vide, c'est pas bon
    if (!seq || seq.trim() === '') {
        return false;
    }
    
    // on regarde chaque lettre
    for (let i = 0; i < seq.length; i++) {
        let lettre = seq[i].toUpperCase();
        // si la lettre est pas dans BASES, erreur !
        if (!BASES.includes(lettre)) {
            return false;
        }
    }
    return true;
}


// affiche les petits carrés colorés

function afficherADN(seq, idConteneur) {
    let conteneur = document.getElementById(idConteneur);
    if (!conteneur) {
        console.log("conteneur pas trouvé : " + idConteneur);
        return;
    }
    
    // si la séquence est pasok , on met un message
    if (!estValide(seq)) {
        conteneur.innerHTML = '<span class="adn-placeholder">séquence invalide...</span>';
        return;
    }
    
    let html = '';
    
    // on parcourt la séquence
    for (let i = 0; i < seq.length; i++) {
        // tous les 3 caractères on met un petit point 
        if (i > 0 && i % 3 === 0) {
            html += '<span class="adn-sep">·</span>';
        }
        
        let base = seq[i].toUpperCase();
        let classe = COULEURS[base];
        
        html += '<div class="base ' + classe + '">' + base + '</div>';
    }
    
    conteneur.innerHTML = html;
}


//  le c alcule le brin complémentaire (A=T, T=A, G=C, C=G)
function complement(seq) {
    let seqMaj = seq.toUpperCase();
    let res = '';
    
    for (let i = 0; i < seqMaj.length; i++) {
        let base = seqMaj[i];
        let c = COMPL[base];
        if (c === undefined) {
            res += '?'; // si y a une lettre bizarre
        } else {
            res += c;
        }
    }
    
    return res;
}


// transcription ADN en ARN (T = U)

function transcrire(seq) {
    let seqMaj = seq.toUpperCase();
    let res = '';
    
    for (let i = 0; i < seqMaj.length; i++) {
        if (seqMaj[i] === 'T') {
            res += 'U';
        } else {
            res += seqMaj[i];
        }
    }
    
    return res;
}


// mutation  change une lettre au hasard

function muter(seq) {
    let longueur = seq.length;
    let pos = Math.floor(Math.random() * longueur);
    
    let ancienne = seq[pos].toUpperCase();
    
    // liste des bases possibles SAUF celle déjà là
    let autres = [];
    for (let i = 0; i < BASES.length; i++) {
        if (BASES[i] !== ancienne) {
            autres.push(BASES[i]);
        }
    }
    
    // on choisit une nouvelle base au hasard
    let idx = Math.floor(Math.random() * autres.length);
    let nouvelle = autres[idx];
    
    // on reconstruit la séquence
    let debut = seq.substring(0, pos);
    let fin = seq.substring(pos + 1);
    let nouvelleSeq = debut + nouvelle + fin;
    
    return {
        sequence: nouvelleSeq,
        position: pos + 1,  // +1 pour l'affichage (les humains comptent à partir de 1)
        avant: ancienne,
        apres: nouvelle
    };
}


// le calcule du pourcentage de chaque base %GC)

function stats(seq) {
    let compteur = { A: 0, T: 0, G: 0, C: 0 };
    let longueur = seq.length;
    
    for (let i = 0; i < longueur; i++) {
        let base = seq[i].toUpperCase();
        if (compteur[base] !== undefined) {
            compteur[base]++;
        }
    }
    
    let resultat = {};
    
    for (let base in compteur) {
        resultat[base] = {
            nb: compteur[base],
            pourc: Math.round((compteur[base] / longueur) * 100)
        };
    }
    
    // pourcentage GC
    let totalGC = compteur.G + compteur.C;
    resultat.GC = Math.round((totalGC / longueur) * 100);
    
    return resultat;
}

// les favoris

function saveFavori(nom, seq) {
    try {
        let favs = getFavoris();
        
        // vérifier si déjà présent
        for (let i = 0; i < favs.length; i++) {
            if (favs[i].sequence === seq) {
                return; // déjà là, on fait rien
            }
        }
        
        let aujourdhui = new Date().toLocaleDateString('fr-FR');
        favs.push({
            nom: nom,
            sequence: seq,
            date: aujourdhui
        });
        
        localStorage.setItem('labgenius_favoris', JSON.stringify(favs));
    } catch (e) {
        console.error('erreur save favori :', e);
    }
}

function getFavoris() {
    try {
        let data = localStorage.getItem('labgenius_favoris');
        if (data) {
            return JSON.parse(data);
        } else {
            return [];
        }
    } catch (e) {
        return [];
    }
}

function delFavori(seq) {
    try {
        let favs = getFavoris();
        let nouveaux = [];
        
        for (let i = 0; i < favs.length; i++) {
            if (favs[i].sequence !== seq) {
                nouveaux.push(favs[i]);
            }
        }
        
        localStorage.setItem('labgenius_favoris', JSON.stringify(nouveaux));
    } catch (e) {
        console.error('erreur suppression :', e);
    }
}


// le CARNET Du LABO

function saveCarnet(adn, arn) {
    try {
        let aujourdhui = new Date().toLocaleDateString('fr-FR');
        let entree = { adn: adn, arn: arn, date: aujourdhui };
        
        let carnet = JSON.parse(localStorage.getItem('labgenius_carnet') || '[]');
        
        // ajoute au début (le plus récent en premier)
        carnet.unshift(entree);
        
        // garde seulement les 20 derniers (pour pas saturer)
        if (carnet.length > 20) {
            carnet = carnet.slice(0, 20);
        }
        
        localStorage.setItem('labgenius_carnet', JSON.stringify(carnet));
    } catch (e) {
        console.error('erreur carnet :', e);
    }
}

//  la machine de synthèse


function lancerSynth() {
    // récupération des éléments HTML
    let input = document.getElementById('inputSynth');
    let barre = document.getElementById('progressFill');
    let rapport = document.getElementById('rapportBoite');
    let msgAttente = document.getElementById('msgAttenteRapport');
    let btn = document.getElementById('btnLancer');
    let etape = document.getElementById('progressEtape');
    let pct = document.getElementById('progressPct');
    let msgErr = document.getElementById('msgErrSynth');
    
    if (!input || !barre) return;
    
    let seq = input.value.toUpperCase().trim();
    
    if (!estValide(seq)) {
        if (msgErr) msgErr.style.display = 'flex';
        return;
    }
    if (msgErr) msgErr.style.display = 'none';
    
    // aperçu ADN
    afficherADN(seq, 'adnBoiteSynth');
    
    if (btn) btn.disabled = true;
    barre.style.width = '0%';
    if (rapport) rapport.style.display = 'none';
    if (msgAttente) msgAttente.textContent = 'synthèse en cours...';
    
    // fausses étapes pour la barre de progression
    let etapes = [
        { label: 'initialisation...', pct: 15 },
        { label: 'lecture du brin...', pct: 35 },
        { label: 'appariement...', pct: 60 },
        { label: 'assemblage...', pct: 80 },
        { label: 'vérification...', pct: 95 },
        { label: 'terminé !', pct: 100 }
    ];
    
    let idxEtape = 0;
    let prog = 0;
    
    let timer = setInterval(function() {
        prog++;
        barre.style.width = prog + '%';
        if (pct) pct.textContent = prog + '%';
        
        if (idxEtape < etapes.length - 1 && prog >= etapes[idxEtape].pct) {
            idxEtape++;
        }
        if (etape) etape.textContent = etapes[idxEtape].label;
        
        if (prog >= 100) {
            clearInterval(timer);
            finSynth(seq);
            if (btn) btn.disabled = false;
        }
    }, 25);
}

function finSynth(seq) {
    let comp = complement(seq);
    let arn = transcrire(seq);
    let statsSeq = stats(seq);
    
    // taux de réussite bidon (basé sur %GC)
    let taux = 70 + Math.round(statsSeq.GC * 0.3);
    if (taux > 99) taux = 99;
    taux = taux + '%';
    
    // petite fonction pour raccourcir
    function $(id) { return document.getElementById(id); }
    
    if ($('rapportSeq')) $('rapportSeq').textContent = comp;
    if ($('rapportLen')) $('rapportLen').textContent = seq.length + ' bases';
    if ($('rapportComplexite')) $('rapportComplexite').textContent = statsSeq.GC + '% GC';
    if ($('rapportTaux')) $('rapportTaux').textContent = taux;
    if ($('rapportResultat')) $('rapportResultat').textContent = '✓ brin complémentaire prêt';
    
    if ($('rapportBoite')) $('rapportBoite').style.display = 'block';
    if ($('msgAttenteRapport')) $('msgAttenteRapport').style.display = 'none';
    
    localStorage.setItem('derniere_sequence', seq);
    saveCarnet(seq, arn);
}

//fonctions pour le séquenceur


function muterSequence() {
    let input = document.getElementById('inputSequence');
    if (!input) return;
    
    let seq = input.value.toUpperCase();
    if (!estValide(seq)) return;
    
    let res = muter(seq);
    input.value = res.sequence;
    afficherADN(res.sequence, 'adnBoite');
    majMeta(res.sequence);
}

function majMeta(seq) {
    let s = stats(seq);
    let metaBases = document.getElementById('metaBases');
    let metaGC = document.getElementById('metaGC');
    let metaNotation = document.getElementById('metaNotation');
    
    if (metaBases) metaBases.textContent = seq.length + ' bases';
    if (metaGC) metaGC.textContent = 'GC : ' + s.GC + '%';
    
    let extrait = transcrire(seq).substring(0, 12);
    if (metaNotation) metaNotation.textContent = 'ARN : ' + extrait + '...';
}

// tout ce qui se lance au chargement





document.addEventListener('DOMContentLoaded', function() {
    
    // 1. icônes lucide
    if (window.lucide) lucide.createIcons();
    
    // 2. lien actif dans la navbar
    let chemin = window.location.pathname.split('/');
    let page = chemin[chemin.length - 1] || 'index.php';
    
    let liens = document.querySelectorAll('.navbar-liens a');
    for (let i = 0; i < liens.length; i++) {
        if (liens[i].getAttribute('href') === page) {
            liens[i].classList.add('actif');
        }
    }
    
    // 3. page synthèse
    let btnSynth = document.getElementById('btnLancer');
    if (btnSynth) {
        btnSynth.addEventListener('click', lancerSynth);
    }
    
    // aperçu en temps réel
    let inputSynth = document.getElementById('inputSynth');
    if (inputSynth) {
        inputSynth.addEventListener('input', function() {
            let val = inputSynth.value.toUpperCase().trim();
            if (estValide(val)) {
                afficherADN(val, 'adnBoiteSynth');
            }
        });
    }
    
    // LA page séquenceur



  
    let btnCharger = document.getElementById('btnCharger');
    let btnMuter = document.getElementById('btnMuter');
    let btnComp = document.getElementById('btnComplementaire');
    let btnCopier = document.getElementById('btnCopier');
    let inputSeq = document.getElementById('inputSequence');
    let msgErrSeq = document.getElementById('msgErreur');
    
    function chargerSeq() {
        if (!inputSeq) return;
        
        let seq = inputSeq.value.toUpperCase().trim();
        
        if (!estValide(seq)) {
            if (msgErrSeq) msgErrSeq.style.display = 'flex';
            if (btnMuter) btnMuter.disabled = true;
            if (btnComp) btnComp.disabled = true;
            if (btnCopier) btnCopier.disabled = true;
            return;
        }
        
        if (msgErrSeq) msgErrSeq.style.display = 'none';
        
        afficherADN(seq, 'adnBoite');
        majMeta(seq);
        
        if (btnMuter) btnMuter.disabled = false;
        if (btnComp) btnComp.disabled = false;
        if (btnCopier) btnCopier.disabled = false;
    }
    
    if (btnCharger) {
        btnCharger.addEventListener('click', chargerSeq);
    }
    
    if (inputSeq) {
        inputSeq.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') chargerSeq();
        });
    }
    
    if (btnMuter) {
        btnMuter.addEventListener('click', function() {
            muterSequence();
            if (inputSeq) majMeta(inputSeq.value.toUpperCase());
        });
    }
    
    if (btnComp) {
        btnComp.addEventListener('click', function() {
            if (!inputSeq) return;
            let comp = complement(inputSeq.value.toUpperCase());
            afficherADN(comp, 'adnBoite');
            majMeta(comp);
        });
    }
    
    if (btnCopier) {
        btnCopier.addEventListener('click', function() {
            if (!inputSeq) return;
            let texte = inputSeq.value.toUpperCase();
            navigator.clipboard.writeText(texte)
                .then(() => alert('copié !'))
                .catch(() => alert('impossible de copier'));
        });
    }
    
    // 5. bibliothèque
    let genes = document.querySelectorAll('.gene-item');
    for (let i = 0; i < genes.length; i++) {
        let item = genes[i];
        
        item.addEventListener('click', function(e) {
            let seq = this.dataset.sequence;
            let nom = this.dataset.nom;
            let panneau = document.getElementById('panneauDetail');
            
            if (!panneau) return;
            
            let s = stats(seq);
            
            let html = '';
            html += '<h3 style="margin-bottom:1rem;">' + nom + '</h3>';
            html += '<div class="adn-affichage" id="adnBiblio"></div>';
            html += '<div class="rapport-boite" style="margin-top:1rem;">';
            html += '  <div class="rapport-ligne"><span class="rapport-cle">longueur</span><span class="rapport-val">' + seq.length + ' bases</span></div>';
            html += '  <div class="rapport-ligne"><span class="rapport-cle">GC</span><span class="rapport-val">' + s.GC + '%</span></div>';
            html += '  <div class="rapport-ligne"><span class="rapport-cle">complémentaire</span><span class="rapport-val" style="font-family:var(--police-mono); font-size:0.8rem;">' + complement(seq) + '</span></div>';
            html += '  <div class="rapport-ligne"><span class="rapport-cle">ARN</span><span class="rapport-val" style="font-family:var(--police-mono); font-size:0.8rem;">' + transcrire(seq) + '</span></div>';
            html += '</div>';
            html += '<button class="btn btn-primaire" style="margin-top:1rem; width:100%; justify-content:center;" onclick="localStorage.setItem(\'derniere_sequence\',\'' + seq + '\'); window.location.href=\'sequenceur.php\'">';
            html += '  <i data-lucide="external-link"></i> ouvrir dans le séquenceur';
            html += '</button>';
            
            panneau.innerHTML = html;
            
            if (window.lucide) lucide.createIcons();
            afficherADN(seq, 'adnBiblio');
            
            for (let j = 0; j < genes.length; j++) {
                genes[j].classList.remove('selectionne');
            }
            this.classList.add('selectionne');
        });
        
        // LEbouton copier
        let cop = item.querySelector('.btn-copier');
        if (cop) {
            cop.addEventListener('click', function(e) {
                e.stopPropagation();
                let parent = this.closest('.gene-item');
                let seq = parent.dataset.sequence;
                navigator.clipboard.writeText(seq)
                    .then(() => alert('copié !'));
            });
        }
        
        // bouton favori
        let etoile = item.querySelector('.btn-etoile');
        if (etoile) {
            etoile.addEventListener('click', function(e) {
                e.stopPropagation();
                let parent = this.closest('.gene-item');
                let nom = parent.dataset.nom;
                let seq = parent.dataset.sequence;
                
                saveFavori(nom, seq);
                
                this.style.color = '#f59e0b';
                this.title = 'retiré des favoris';
            });
        }
    }
    
    //  Dans Le dash dernière séquence
    let derniere = localStorage.getItem('derniere_sequence');
    let dash = document.getElementById('adnDashboard');
    
    if (derniere && dash) {
        dash.innerHTML = '';
        afficherADN(derniere, 'adnDashboard');
    }
    
    // le mode sombre
    let toggle = document.getElementById('themeToggle');
    if (toggle) {
        let theme = localStorage.getItem('labgenius_theme');
        if (theme === 'sombre') {
            document.body.classList.add('mode-sombre');
            toggle.innerHTML = '<i data-lucide="sun"></i>';
            if (window.lucide) lucide.createIcons();
        }
        
        toggle.addEventListener('click', function() {
            let sombre = document.body.classList.contains('mode-sombre');
            
            if (sombre) {
                document.body.classList.remove('mode-sombre');
                localStorage.setItem('labgenius_theme', 'clair');
                toggle.innerHTML = '<i data-lucide="moon"></i>';
            } else {
                document.body.classList.add('mode-sombre');
                localStorage.setItem('labgenius_theme', 'sombre');
                toggle.innerHTML = '<i data-lucide="sun"></i>';
            }
            
            if (window.lucide) lucide.createIcons();
        });
    }
    
});