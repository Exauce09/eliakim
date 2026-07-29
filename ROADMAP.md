# Programme ELIAKIM — suite des travaux

Objectif : passer de **démo portfolio** à **produit déployable**.

> **Intégration IA** : non démarrée. Voir section 8 — à valider avec vous avant toute implémentation.

---

## Phase 1 — Qualité données & conformité

| # | Tâche | Statut |
|---|--------|--------|
| 1.1 | Dédoublonnage candidat par email | Fait |
| 1.2 | Bloquer double candidature même offre | Fait |
| 1.3 | Consentement RGPD + horodatage | Fait |
| 1.4 | Page confidentialité + durée conservation | Fait (`/confidentialite`) |
| 1.5 | Commande purge CV / candidats expirés | Fait (`eliakim:purge-expired`) |

## Phase 2 — Auth & sécurité

| # | Tâche | Statut |
|---|--------|--------|
| 2.1 | Activer `MustVerifyEmail` | Fait |
| 2.2 | Comptes démo pré-vérifiés | Fait |

## Phase 3 — Fiabilité

| # | Tâche | Statut |
|---|--------|--------|
| 3.1 | Tests dédoublonnage / double apply / consentement | Fait |
| 3.2 | CI GitHub Actions (`php artisan test`) | Fait |

## Phase 4 — Mise en production (hors code local)

| # | Tâche | Statut |
|---|--------|--------|
| 4.1 | Guide déploiement (`DEPLOY.md`) | Fait |
| 4.2 | Hébergeur PHP + domaine + SMTP | **À faire avec vous** |
| 4.3 | Lien About GitHub → Pages | **Manuel** |

## Phase 5 — Polish (optionnel)

| # | Tâche | Statut |
|---|--------|--------|
| 5.1 | Logo / assets de marque locaux | Plus tard |
| 5.2 | Permissions Spatie fines | Plus tard |

## Phase 8 — Intégration IA (bloquée sans accord)

Exemples possibles (**non implémentés**) :

- Scoring / résumé automatique de CV
- Matching offre ↔ candidat
- Assistant chat sur le site public
- Génération de messages recruteur

**Signal** : dès qu’on arrive à ce sujet, on s’arrête et on demande validation (modèle, coût API, données personnelles).

---

## Commandes utiles

```bash
php artisan migrate
php artisan demo:install --force
php artisan eliakim:purge-expired --dry-run
php artisan test
```
