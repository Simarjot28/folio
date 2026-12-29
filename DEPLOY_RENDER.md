# Deploy the Laravel API on Render

The `render.yaml` Blueprint creates a free Docker web service and a free PostgreSQL database. On startup, the service runs migrations and inserts the five fruits if they are missing.

1. From this `folio` directory, push the project to a GitHub repository. The existing `.gitignore` excludes `.env` and `vendor`.
2. Run `php artisan key:generate --show` locally. Save the complete `base64:...` value. Do not commit it.
3. In Render, choose **New → Blueprint** and connect the GitHub repository containing `render.yaml`.
4. Select the free plans and enter the `APP_KEY` value when Render requests it. The Blueprint sets the database connection automatically.
5. When the deployment is live, open `https://<your-service>.onrender.com/api/products`. Use that URL in the Flutter app.

The free PostgreSQL database expires after 30 days. Save any data you need before it expires. To start again, create a replacement database and update the service's `DB_URL` to its new internal connection string. The next service start runs migrations and adds the five fruits again. Other data requires your own backup and restore.
