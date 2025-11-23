

function verifierFormulaire() {
    var nom = document.getElementById("nom").value;
    var email = document.getElementById("email").value;
    var tel = document.getElementById("tel").value;
    var adresse = document.getElementById("adresse").value;
    var produit = document.getElementById("produit").value;

    if (nom == "") {
        alert("Veuillez entrer votre nom complet.");
        return false;
    }

    if (email == "" || email.indexOf("@") == -1) {
        alert("Veuillez entrer un email valide.");
        return false;
    }

    if (tel == "" || isNaN(tel)) {
        alert("Veuillez entrer un numéro de téléphone valide.");
        return false;
    }

    if (adresse == "") {
        alert("Veuillez entrer votre adresse complète.");
        return false;
    }

    if (produit == "") {
        alert("Veuillez choisir un produit.");
        return false;
    }

    alert("Commande envoyée avec succès !");
    return true;
}

