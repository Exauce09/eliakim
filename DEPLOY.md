# Déploiement production ELIAKIM

GitHub Pages héberge uniquement le **site public statique**.  
L’application Laravel (candidatures, RH, CV) nécessite un hébergeur **PHP 8.3 + MySQL**.

## Options recommandées

| Hébergeur | Niveau | Notes |
|-----------|--------|-------|
| [Laravel Cloud](https://cloud.laravel.com) / Forge | Simple | Idéal Laravel |
| Railway / Render | Moyen | Docker ou Nixpacks |
| Hostinger / o2switch | Classique | Shared hosting PHP |

## Checklist

1. Créer une base MySQL
2. Cloner le dépôt sur le serveur
3. `composer install --no-dev --optimize-autoloader`
4. `npm ci && npm run build`
5. Copier `.env` production :

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votredomaine.fr

DB_CONNECTION=mysql
DB_HOST=...
DB_DATABASE=eliakim
DB_USERNAME=...
DB_PASSWORD=...

MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS=rh@votredomaine.fr

CV_RETENTION_MONTHS=24
QUEUE_CONNECTION=database
```

6. `php artisan key:generate`
7. `php artisan migrate --force`
8. `php artisan demo:install --force` **uniquement** pour une démo (sinon seed minimal sans DemoSeeder)
9. `php artisan storage:link` (si besoin public)
10. Lancer un worker : `php artisan queue:work`
11. Planifier la purge RGPD (cron quotidien) :

```cron
0 3 * * * cd /chemin/vers/eliakim && php artisan eliakim:purge-expired --force
```

## Ce que je ne peux pas faire sans vous

- Créer le compte hébergeur / payer l’abonnement
- Pointer le DNS du domaine
- Fournir les identifiants SMTP

Dès que vous avez un hébergeur + domaine, indiquez-les et on finalise la mise en ligne.
