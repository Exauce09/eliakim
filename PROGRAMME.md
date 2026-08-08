# Programme fiabilité ELIAKIM

Plan à suivre pour un site fiable et un matching (scoring local) vérifiable.
Cocher au fur et à mesure. Objectif : **aide à la priorisation humaine**, pas une décision automatique.

## Phase A — Matching fiable

| # | Action | Statut |
|---|--------|--------|
| A1 | Compétences recherchées **obligatoires** sur chaque offre | ✅ |
| A2 | Alerte RH si le CV **n’a pas été lu** (`cv_parsed = false`) | ✅ |
| A3 | Bouton **Recalculer le score** sur la fiche candidature | ✅ |
| A4 | Stats admin : % CV lus / non lus | ✅ |
| A5 | Jeu de tests manuels (3 cas) documenté ci-dessous | ✅ |
| A6 | Tests automatiques PDF + DOCX + CI GitHub Actions | ✅ |

### Tests manuels (A5)

1. **CV aligné** — offre avec `Laravel, Vue, MySQL` ; CV PDF/DOCX contenant ces mots ; compétences formulaire vides → score **élevé** + « CV lu ».
2. **CV hors sujet** — même offre ; CV sans ces mots → score **bas**.
3. **CV illisible** — PDF scanné / image / `.doc` ancien → alerte **CV non lu**, score basé seulement sur compétences/lettre.

Commande de recalcul global :

```bash
php artisan eliakim:recompute-match-scores
```

## Phase B — Site fiable

| # | Action | Statut |
|---|--------|--------|
| B1 | Anti-spam postuler (throttle + honeypot) | ✅ |
| B2 | Script de sauvegarde BDD + CV | ✅ |
| B3 | Logs extraction CV (déjà en place) | ✅ |
| B4 | Message « décision humaine » visible RH | ✅ |
| B5 | Environnement : PHP ≥ 8.3, `scripts/serve.ps1`, Vite | ✅ |
| B6 | Suivi candidat par **code** (sans coller l’URL) | ✅ |

### Sauvegarde (B2)

```powershell
powershell -File scripts/backup.ps1
```

Archive dans `storage/backups/yyyy-mm-dd_HH-mm/`.

## Phase C — Hors scope (plus tard)

- OCR pour CV scannés
- API IA générative (coût / RGPD)
- Décision d’embauche automatisée

## Vérification rapide

```bash
php artisan test --filter=MatchingTest
php artisan test
```

Puis push GitHub + CI verte.
