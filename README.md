# R-FIL - Annuaire de contacts PHP/SQL

Application fil rouge du parcours CP8 « Documenter le déploiement d'une application dynamique web ou web mobile ». Elle est dérivée de l'exemple `apache-php` de docker/awesome-compose (commit `2fee7d3`) et lui ajoute une base MariaDB et une table de contacts fictifs.

Toutes les données sont fictives. Les mots de passe ne sont pas dans ce dépôt : ils sont fixés localement dans un fichier `.env`, à créer à partir de `.env.example`.

## Contenu

| Chemin | Rôle |
|---|---|
| `compose.yaml` | Description des services `web` (PHP et Apache) et `db` (MariaDB) |
| `.env.example` | Modèle des paramètres à recopier dans `.env` |
| `app/Dockerfile` | Construction de l'image de l'application |
| `app/src/index.php` | Liste des contacts lus en base |
| `app/src/recherche.php` | Recherche par nom (contient une faille étudiée au fichier 18) |
| `app/src/sante.php` | Point de contrôle : `OK` et code 200 si la base répond, `KO` et code 503 sinon |
| `app/src/inc/connexion.php` | Connexion PDO et fonctions communes |
| `db/init/` | Scripts SQL exécutés au premier démarrage de la base |

La procédure de déploiement de cette application n'est pas fournie : c'est vous qui la rédigerez au fil du parcours.
