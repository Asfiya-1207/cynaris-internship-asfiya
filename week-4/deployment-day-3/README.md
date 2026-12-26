## Deployment Checklist

- [x] Configure production settings in `.env.example`.
- [x] Run Laravel optimization using `php artisan optimize`.
- [ ] Configure production environment variables on the hosting server.
- [ ] Upload the Laravel application to the hosting server using FTP or SSH.
- [ ] Configure database credentials and permissions.
- [ ] Test the live application and API routes.
- [ ] Verify the deployment URL.

**Note:** Live deployment is pending until hosting is configured.

### Production File Permissions

On the Linux hosting server, configure permissions as follows:

- Directories: `755`
- Files: `644`
- `storage/` and `bootstrap/cache/`: writable by the web server.
- Keep `.env` private and never expose it publicly.
- Set `APP_ENV=production` and `APP_DEBUG=false` on the hosting server.

### Deployment Status

Local Laravel optimization and API CRUD tests completed. Live hosting deployment remains pending until hosting access is available.