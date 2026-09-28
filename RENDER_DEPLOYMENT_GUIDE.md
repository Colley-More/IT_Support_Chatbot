# Deploying IT_Support_Chatbot to Render

This repository is fully configured for deployment on [Render](https://render.com) using Docker and Render Blueprints (`render.yaml`).

---

## 🚀 Quick Deployment via Render Blueprint (Recommended)

1. **Log in to Render**:
   - Go to [dashboard.render.com](https://dashboard.render.com).
   - If not already registered, sign up and connect your GitHub account.

2. **Create New Blueprint Instance**:
   - In the Render dashboard, click the **"New +"** button in the top right.
   - Select **"Blueprint"**.
   - Connect your GitHub repository: `Colley-More/IT_Support_Chatbot`.
   - Render will detect the `render.yaml` file automatically.

3. **Configure Environment Variables**:
   Render will ask you to supply values for secrets marked with `sync: false`:
   - `APP_KEY`: Paste your Laravel App Key (e.g. `base64:e5QrDAVofoEfUeFt+fhC9hK1CTwjwcsJYfgsfOJ/VgI=`).
   - `GEMINI_API_KEY`: Your Google Gemini API key.
   - `GROQ_API_KEY`: Your Groq API key.

4. **Click "Apply"**:
   - Render will provision:
     1. A **PostgreSQL database** (`it-support-db`) on the free tier.
     2. A **Web Service** (`it-support-chatbot`) running the Docker container.
   - The build process will:
     - Compile frontend assets using Node/Vite.
     - Build the PHP 8.2 container with Apache.
     - Run migrations (`php artisan migrate --force`).
     - Seed initial admin account (`admin1@itsupport.com` / `12345678`).
     - Start the web server.

---

## 🛠️ Alternative: Manual Web Service Setup on Render

If you prefer to configure the Web Service manually:

1. In Render Dashboard, click **New +** -> **Web Service**.
2. Connect `Colley-More/IT_Support_Chatbot`.
3. Choose **Docker** as the Runtime (Render detects the `Dockerfile` automatically).
4. Instance Type: **Free**.
5. Add the following **Environment Variables**:
   - `APP_NAME`: `IT Support Chatbot`
   - `APP_ENV`: `production`
   - `APP_DEBUG`: `false`
   - `APP_KEY`: `base64:e5QrDAVofoEfUeFt+fhC9hK1CTwjwcsJYfgsfOJ/VgI=`
   - `APP_URL`: `https://your-service-name.onrender.com` (update after service is created)
   - `LOG_CHANNEL`: `stderr`
   - `DB_CONNECTION`: `pgsql` (or `mysql` if using external MySQL)
   - `DATABASE_URL`: Your PostgreSQL or MySQL connection string
   - `RUN_SEEDERS`: `true`
   - `GEMINI_API_KEY`: `<your_gemini_key>`
   - `GROQ_API_KEY`: `<your_groq_key>`
6. Health Check Path: `/up`.
7. Click **Create Web Service**.

---

## 🔑 Default Administrator Credentials
- **Email**: `admin1@itsupport.com`
- **Password**: `12345678`