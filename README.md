# AutoMate — AI-Powered Vehicle Maintenance & Diagnostic Platform

AutoMate is a full-stack automotive maintenance ledger and intelligent diagnostic system built as a Final Year Project (FYP). It combines **13-point vehicle telemetry** with **natural-language symptom extraction** and **three specialist multi-output Decision Tree classifiers** to generate itemized Malaysian Ringgit (RM) maintenance roadmaps in real time.

---

## Key Features

- **1-Click Live Demo Mode**: Instant portfolio access (`Try Live Demo`) pre-seeded with 3 Malaysian vehicles (*Honda City, Proton Savvy, Perodua Kancil*), service histories, and incident records.
- **Digital Garage & Telemetry Ledger**: Track odometer readings, engine displacement/noise, check-engine & battery warning lamps, brake effectiveness, tyre tread, chronological service logs, and accident histories.
- **3-Tree Specialist AI Diagnostic Engine (`FastAPI` + `scikit-learn`)**:
  - **Scheduler Tree (`99.77%` accuracy)** — Routine *Engine Oil* & *Oil Filter* intervals.
  - **Wear & Tear Tree (`98.73%` accuracy)** — *Brake Pad* & *Tyre* safety replacements.
  - **Doctor Diagnostic Tree (`99.83%` accuracy)** — 10 targeted fault predictions (*Battery, Transmission Fluid, A/C Gas Topup, Timing Belt, A/C Belt, Alternator Belt, Engine Oil Cap, Lower Control Arm, Stabilizer Link, Windshield Washer Motor*).
- **Interactive AI Architecture Showcase (`/how-ai-works`)**: Public breakdown of the 17,710-row dataset pipeline, 19-feature vector, and exported Decision Tree split diagrams.
- **Role-Based Admin Control Center**: User provisioning, account management, and cross-fleet vehicle inspection.

---

## Ecosystem Repositories

| Repository | Description |
| :--- | :--- |
| **[`automate`](https://github.com/hazeeqnajmuddin/automate)** *(this repo)* | Laravel 12 web platform + bundled `ai_service/` FastAPI inference engine & all-in-one Docker deployment. |
| **[`automate_dt_ai`](https://github.com/hazeeqnajmuddin/automate_dt_ai)** | Jupyter ML research pipeline: multi-source dataset merging (17,710 rows), 500x rare-symptom balancing, EDA, training, and evaluation notebooks. |
| **[`automate-ai-api`](https://github.com/hazeeqnajmuddin/automate-ai-api)** | Standalone FastAPI inference microservice repository originally deployed on Railway. |

---

## Running Locally

### Prerequisites
- PHP 8.2+ & Composer
- MySQL (e.g. XAMPP) or SQLite
- Node.js 18+ & npm
- Python 3.11+ (for the FastAPI AI engine)

### 1. Setup Laravel Web App
```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

### 2. Start the FastAPI AI Engine (Port 8001)
```bash
pip install -r ai_service/requirements.txt
uvicorn main:app --app-dir ai_service --host 127.0.0.1 --port 8001
```

Open `http://127.0.0.1:8000` and click **Try Live Demo**, or sign in with:
- **Demo Car Owner**: `demo` / `demo1234`
- **Admin**: `admin` / `admin` *(override via `ADMIN_INITIAL_PASSWORD` in production)*

---

## Free Public Cloud Deployment (\$0 / Month)

This repository includes an all-in-one [`Dockerfile`](Dockerfile) that runs **both Laravel and the FastAPI Decision Tree service** inside a single container—eliminating cross-service cold starts and paid multi-service fees.

### Option A: Render.com (Free Blueprint Deploy — No Cost)
1. Push your latest changes to GitHub (`hazeeqnajmuddin/automate`).
2. On [Render](https://dashboard.render.com/), click **New + -> Blueprint** (or **Web Service**) and select your `automate` repository.
3. Render automatically reads [`render.yaml`](render.yaml), builds the Docker image, seeds the 3-vehicle demo garage (using zero-config SQLite by default), and launches both FastAPI + Laravel for **\$0/month**.

### Option B: Hugging Face Spaces (Free Docker Space — 16 GB RAM, No Credit Card)
1. Create a new Space on [Hugging Face Spaces](https://huggingface.co/new-space) and select **Docker** (Blank template, **Free CPU Basic — 2 vCPU / 16 GB RAM**).
2. Add aSpace metadata header to `README.md` (or push this repo to your Space git remote); the container automatically listens on port `7860`, boots FastAPI on `127.0.0.1:8001`, seeds the demo garage, and serves the full app publicly.

### Optional: Persistent Free MySQL Database (TiDB Cloud Serverless)
By default, the Docker container uses an automatic SQLite database pre-seeded with the demo garage on boot. If you want user registrations and new vehicles to persist across container restarts for free:
1. Create a free Forever cluster on [TiDB Cloud Serverless](https://tidbcloud.com/).
2. Set these environment variables in Render / Hugging Face Spaces:
   - `DB_CONNECTION=mysql`
   - `DB_HOST=<your-tidb-host>`
   - `DB_PORT=4000`
   - `DB_DATABASE=automate`
   - `DB_USERNAME=<your-tidb-user>`
   - `DB_PASSWORD=<your-tidb-password>`
   - `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt`
   - `ADMIN_INITIAL_PASSWORD=<strong-secret-password>`
