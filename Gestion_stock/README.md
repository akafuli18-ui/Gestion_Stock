# Gestion de stock

Application de gestion de stock professionnelle en PHP, MySQL, HTML, CSS et JavaScript.

## Fonctionnalités

- Authentification utilisateur
- Gestion des utilisateurs (CRUD) pour les administrateurs
- Gestion des produits (CRUD)
- Gestion des entrées et sorties de stock
- Facturation avec génération de factures et sortie automatique de stock
- Historique des mouvements de stock
- Tableau de bord avec indicateurs clés et alertes de stock faible
- Interface responsive avec Bootstrap

## Installation

1. Copiez le dossier `Gestion_stock` dans `C:\xampp\htdocs`.
2. Lancez Apache et MySQL dans le panneau de contrôle XAMPP.
3. Importez `database.sql` dans phpMyAdmin ou MySQL.
4. Ouvrez `http://localhost/Gestion_stock/index.php` dans votre navigateur.
5. Identifiants initiaux :
   - Utilisateur : `admin`
   - Mot de passe : `admin123`

> Si le tableau `users` est vide, l’application crée automatiquement un compte administrateur au premier lancement.

## Structure du projet

- `index.php` : page de connexion
- `dashboard.php` : tableau de bord
- `users.php` : gestion des utilisateurs
- `products.php` : gestion des produits et du stock
- `invoices.php` : facturation
- `view_invoice.php` : détail de facture
- `stock.php` : historique des mouvements
- `config.php` : configuration centrale et autoload
- `classes/` : classes PHP pour la base de données, les utilisateurs, les produits, les factures
- `includes/` : header et footer partagés
- `assets/` : CSS, JavaScript et images

## Conseils de livraison

- Vérifiez que `DB_HOST`, `DB_NAME`, `DB_USER` et `DB_PASS` dans `config.php` correspondent à votre environnement.
- Pour une mise en production, utilisez HTTPS et définissez un mot de passe administrateur fort.
- Sécurisez les permissions de fichiers sur le serveur.
