# Espaces acteurs ELIAKIM — écart vs vision

## Mapping vocabulaire ↔ code

| Vous dites | Rôle code | Espace |
|------------|-----------|--------|
| **Candidat** | public / token | Site + `/suivi/{token}` |
| **RH** | `recruteur` | Dashboard, pipeline, candidatures, archives |
| **Manager** | `manager` | `/mes-recrutements`, fiches de poste, décisions |
| **Personne qui recrute** | `admin` | Users, paramètres, purge RGPD, vue globale |

Le rôle `lecteur` reste un **mode consultation** (pas un 5ᵉ acteur métier).

## Légende
- **HAVE** : déjà en place
- **PARTIAL** : partiel
- **MISSING** : absent
- **IA** : nécessite validation (non implémenté)

---

## 1. Candidat — Portail Self-Service

| Écran | Statut | Notes |
|-------|--------|-------|
| Offres + filtres + recherche | HAVE | `/` |
| Détail offre | HAVE | `/offres/{id}` |
| Candidature CV + consentement | HAVE | |
| Lettre de motivation | HAVE | Champ dédié + affichage RH |
| Suivi statut (lien token) | HAVE | `/suivi/{token}` + historique |
| Questionnaire présélection | MISSING | Plus tard |
| Compte candidat (login) | MISSING | Suivi via token pour l’instant |
| Messagerie intégrée | MISSING | Plus tard |
| Calendrier / visioconférence | MISSING | Plus tard |
| Tests en ligne | MISSING | Plus tard |
| Alertes emploi | MISSING | Plus tard |
| RGPD suppression | PARTIAL | Page confidentialité + purge admin |

## 2. RH (`recruteur`)

| Écran | Statut | Notes |
|-------|--------|-------|
| Dashboard KPI | HAVE | |
| Pipeline kanban | HAVE | `/pipeline` |
| CRUD offres + Hiring Manager | HAVE | Assignation HM sur l’offre |
| Liste + fiche candidatures | HAVE | Notes, statut, CV, lettre |
| Saisie manuelle | HAVE | |
| Archives | HAVE | |
| Score matching local | HAVE | Compétences / mots-clés (sans API) |
| Multicanal LinkedIn/Indeed | MISSING | Plus tard |
| Calendrier / messagerie / templates | MISSING | Plus tard |
| Rapports export Excel/PDF | PARTIAL | Dashboard Chart.js seulement |

## 3. Manager (`manager`)

| Écran | Statut | Notes |
|-------|--------|-------|
| Mes recrutements | HAVE | `/mes-recrutements` (entrée post-login) |
| Décisions en attente | HAVE | Alertes préselection / entretien / offre |
| Fiche + notes entretien | HAVE | |
| Changement de statut | HAVE | |
| Création / édition fiches de poste | HAVE | |
| Synthèse / scoring IA | **IA** | Bloqué |
| Comparaison candidats | MISSING | Plus tard |
| Calendrier / offre e-sign / onboarding | MISSING | Plus tard |

## 4. Personne qui recrute (`admin`)

| Écran | Statut | Notes |
|-------|--------|-------|
| Users / rôles | HAVE | |
| Console paramétrage | HAVE | `/admin/settings` |
| Lecture workflows (statuts) | HAVE | |
| Purge RGPD manuelle | HAVE | |
| Config matching | HAVE | Matching local actif dans Paramètres |
| Config IA générative | **IA** | Parsing PDF / API — hors scope |
| Workflows custom éditables | PARTIAL | Seedés, pas d’éditeur |
| Intégrations HRIS / SSO / calendrier | MISSING | Plus tard |
| Audit trail complet | PARTIAL | Historique statuts + notes |

## Matching local (actif)

Score compétences / mots-clés offre ↔ candidat — sans API externe. Visible RH / Manager ; **jamais** affiché au candidat sur `/suivi/{token}`.

Parsing PDF, modèles génératifs, auto-décision — **hors scope** (accord futur).

## Parcours à tester

1. **Candidat** — Site public → postuler avec lettre → page merci → lien `/suivi/{token}`
2. **RH** — Login → Dashboard → Pipeline kanban → fiche candidat
3. **Manager** — Login → Mes recrutements → décisions → notes + statut
4. **Personne qui recrute (admin)** — Paramètres → rôles / RGPD (sans activer l’IA)
