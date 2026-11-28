MYCOURS - INSTALLATION

Prérequis
- PHP 8.0 ou supérieur
- MySQL 5.7+ / MariaDB
- Extensions PHP PDO MySQL, fileinfo
- Serveur Apache ou équivalent

Installation locale (XAMPP)
1. Décompressez le dossier MyCours dans htdocs.
2. Démarrez Apache et MySQL depuis XAMPP.
3. Ouvrez phpMyAdmin (http://localhost/phpmyadmin).
4. Importez database.sql.
5. Ouvrez config.php et adaptez DB_HOST, DB_NAME, DB_USER et DB_PASS.
6. Vérifiez que le dossier uploads est accessible en écriture par PHP.
7. Visitez http://localhost/MyCours/install.php.
8. Créez votre compte administrateur.
9. Connectez-vous sur http://localhost/MyCours/login.php.
10. Pour la sécurité, supprimez install.php après création du compte.

Fonctionnalités incluses
- Connexion / déconnexion avec mots de passe hachés
- Tableau de bord et statistiques
- Ajout de cours avec matières et description
- Téléchargement des documents
- Recherche et filtre par matière
- Favoris et suppression
- Interface responsive téléphone / ordinateur
- Contrôle d'accès par utilisateur et jeton CSRF

Limites de cette première version
- Taille maximale d'un fichier : 20 Mo (à ajuster aussi dans php.ini si nécessaire).
- Formats autorisés : PDF, Word, PowerPoint, Excel, TXT et images.
- Les documents sont stockés sur le serveur dans uploads ; prévoir des sauvegardes régulières.
- Pour une mise en production, activer HTTPS, configurer les sauvegardes, limiter l'accès au dossier uploads et régler les limites PHP du serveur.
