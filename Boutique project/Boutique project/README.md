# BoutiqueXO — Boutique en Ligne PHP/MySQL

## Structure du projet

```
boutique/
├── config/
│   └── database.php          ← Connexion PDO
├── includes/
│   ├── header.php             ← En-tête + navbar
│   ├── footer.php             ← Pied de page
│   ├── cart.php               ← Classe Cart (session + cookie)
│   ├── auth.php               ← Classe Auth (login/register)
│   └── promo.php              ← Codes promo
├── pages/
│   ├── catalogue.php          ← Catalogue avec filtres
│   ├── panier.php             ← Panier AJAX
│   ├── checkout.php           ← Passage de commande
│   ├── compte.php             ← Historique commandes
│   ├── facture.php            ← Facture imprimable (PDF)
│   ├── login.php              ← Connexion
│   ├── register.php           ← Inscription
│   └── logout.php             ← Déconnexion
├── api/
│   └── cart.php               ← Endpoint AJAX panier
├── css/
│   └── style.css
├── js/
│   └── main.js                ← Interactions AJAX
├── uploads/                   ← Images produits (créer ce dossier)
├── setup.sql                  ← Script DB + données exemples
└── index.php                  ← Page d'accueil
```

## Installation

1. **Importer la base de données**
   ```bash
   mysql -u root -p < setup.sql
   ```

2. **Configurer la connexion** dans `config/database.php`
   ```php
   define('DB_USER', 'root');   // votre utilisateur MySQL
   define('DB_PASS', '');       // votre mot de passe
   ```

3. **Créer le dossier uploads**
   ```bash
   mkdir boutique/uploads
   chmod 755 boutique/uploads
   ```

4. **Accéder au site** via `http://localhost/boutique/`

## Compte de test
- Email : `ahmed@example.com`
- Mot de passe : `password123`

## Codes promo actifs
| Code         | Réduction |
|--------------|-----------|
| BIENVENUE10  | 10%       |
| ETE20        | 20%       |
| FIDELITE15   | 15%       |
| FLASH5       | 5%        |

## Fonctionnalités implémentées
- ✅ Panier persistant (session PHP + cookie 30 jours)
- ✅ Ajout/modification/suppression via AJAX (sans rechargement)
- ✅ Catalogue avec filtres (catégorie, prix, recherche)
- ✅ Inscription / Connexion client (mot de passe hashé)
- ✅ Historique des commandes avec détail
- ✅ Gestion des stocks (vérification + décrément atomique)
- ✅ Codes promo (réduction en %)
- ✅ Facture HTML imprimable (→ PDF via Ctrl+P)
- ✅ Design responsive (Bootstrap 5 + CSS custom)
