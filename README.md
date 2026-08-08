# ELIAKIM — Plateforme de gestion des candidatures

Application Laravel full-stack : site public de recrutement, espace RH, pipeline candidatures, tableau de bord analytique.

---

## Programme à suivre

Voir **[ROADMAP.md](ROADMAP.md)** (phases conformité, auth, CI, déploiement).  
Guide prod : **[DEPLOY.md](DEPLOY.md)**.

## Demo en ligne (le site web)

**Le site public est en ligne ici :**  
**[https://exauce09.github.io/eliakim/](https://exauce09.github.io/eliakim/)**

Vous pouvez y voir l’accueil animé, filtrer les offres, ouvrir un détail et simuler une candidature.

| | Lien |
|---|------|
| **Site web (demo)** | **[https://exauce09.github.io/eliakim/](https://exauce09.github.io/eliakim/)** |
| **Code source** | [https://github.com/Exauce09/eliakim](https://github.com/Exauce09/eliakim) |

> La version GitHub Pages est le **site public** (HTML). L’espace RH complet (dashboard, pipeline, upload réel) tourne en local avec Laravel : [http://127.0.0.1:8000](http://127.0.0.1:8000) · login `recruteur@example.com` / `password`

---

## Liens locaux (apres installation)

| Ressource | Lien |
|-----------|------|
| **Site public** | http://127.0.0.1:8000 |
| **Connexion RH** | http://127.0.0.1:8000/login |
| **Tableau de bord** | http://127.0.0.1:8000/dashboard |

## Prérequis

- PHP 8.3+
- Composer
- Node.js 20+
- MySQL 8+ (ou SQLite pour le développement)

## Installation

```bash
# Cloner et installer les dépendances
composer install
cp .env.example .env
php artisan key:generate

# Configurer la base de données dans .env
# Pour MySQL :
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=eliakim
# DB_USERNAME=root
# DB_PASSWORD=

# Migrations et données de démonstration
php artisan migrate --seed

# Ou réinitialiser avec la démo complète (offres, candidats, pipeline, CV)
php artisan demo:install --force

# Assets frontend
npm install
npm run build

# Lancer le serveur
php artisan serve
```

### File d'attente (notifications email)

Les notifications sont mises en file d'attente. En développement :

```bash
php artisan queue:work
```

Les emails sont écrits dans les logs (`MAIL_MAILER=log` par défaut).

## Comptes de démonstration

| Acteur | Rôle code | Email | Mot de passe |
|--------|-----------|-------|--------------|
| Personne qui recrute | `admin` | admin@example.com | password |
| RH | `recruteur` | recruteur@example.com | password |
| Manager | `manager` | manager@example.com | password |
| Lecteur (consultation) | `lecteur` | lecteur@example.com | password |

### Les 4 acteurs

| Acteur | Rôle code | Responsabilités | Entrée |
|--------|-----------|-----------------|--------|
| **Candidat** | public / token | Offres, candidature, suivi `/suivi/{token}` | Site public |
| **RH** | `recruteur` | Pipeline, sourcing, saisie, notes, archives, offres | `/dashboard` |
| **Manager** | `manager` | Fiches de poste, feedback entretien, **décision finale** | `/mes-recrutements` |
| **Personne qui recrute** | `admin` | Vue globale, users, paramètres, purge RGPD | `/dashboard` |

Le rôle `lecteur` est un mode consultation seule (pas un acteur métier). Détail des écrans : [ACTORS.md](ACTORS.md). Programme fiabilité / matching : [PROGRAMME.md](PROGRAMME.md).

## Parcours de démonstration

### 1. Site public (sans connexion)

| Page | URL | Contenu démo |
|------|-----|--------------|
| Accueil | `/` | 7 offres ouvertes, filtres, animations |
| Détail offre | `/offres/1` | Description complète + bouton postuler |
| Candidature | `/offres/1/postuler` | Formulaire avec upload CV |

### 2. Espace RH (recruteur@example.com)

| Page | URL | Contenu démo |
|------|-----|--------------|
| Tableau de bord | `/dashboard` | KPIs, graphiques, 18 candidatures |
| Candidatures | `/applications` | Pipeline complet (reçue → embauché) |
| Détail candidature | `/applications/1` | Historique, notes, changement de statut |
| Offres | `/job-postings` | 8 offres (7 ouvertes, 1 fermée) |
| Candidats | `/candidates` | 18 profils avec CV téléchargeables |
| Archives | `/archives` | 1 candidature archivée |

### 3. Manager (manager@example.com)

| Page | URL |
|------|-----|
| Mes recrutements | `/mes-recrutements` |

### 4. Personne qui recrute (admin@example.com)

| Page | URL |
|------|-----|
| Gestion utilisateurs | `/admin/users` |
| Paramètres | `/admin/settings` |

### Données incluses dans la démo

- **8 offres** d'emploi (7 ouvertes, 1 fermée)
- **18 candidats** avec CV PDF
- **18 candidatures** réparties sur 6 mois
- **Historique** de statuts et **notes** recruteur
- **2 embauches**, **3 refus**, **1 archive**

## Fonctionnalités

- **Authentification** : connexion sécurisée (Breeze + Inertia Vue)
- **Rôles** : admin, recruteur, manager, lecteur (Spatie Permission)
- **Offres d'emploi** : CRUD, filtres par département et statut
- **Candidatures** : création avec upload CV (PDF/DOC/DOCX, max 5 Mo)
- **Tri et recherche** : par statut, offre, recruteur, date, nom, compétences
- **Pipeline** : 6 étapes (reçue → présélection → entretien → offre → embauché → refusé)
- **Matching local** : score compétences + lettre + texte CV (PDF/DOCX) ↔ offre (sans API), visible RH/Manager
- **Historique** : journal horodaté des changements de statut
- **Notes** : notes internes des recruteurs
- **Archivage** : archivage et restauration des candidatures et CV
- **Notifications** : email sur nouvelle candidature et changement de statut
- **Tableau de bord** : KPIs et graphiques (Chart.js)

## Tests

```bash
php artisan test
```

## Structure

```
app/
├── Http/Controllers/     # Contrôleurs (candidatures, offres, archives, admin)
├── Models/               # Modèles Eloquent
├── Policies/             # Autorisations par rôle
├── Services/             # Logique métier (CV, statuts, archivage)
└── Notifications/        # Notifications email
resources/js/Pages/       # Pages Vue/Inertia
```

## Licence

MIT
