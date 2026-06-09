# HS Code Agent

AI-powered HS Code lookup web application built with PHP MVC.

## Tech Stack
- **Backend**: PHP 7.4+ (MVC pattern)
- **Database**: MySQL 8.x with FULLTEXT search
- **Frontend**: Tailwind CSS v3 (CDN) + Vanilla JavaScript
- **AI / RAG**: Qwen (mock → Ollama → cloud API)
- **Fonts**: Inter (Google Fonts)

---

## Project Structure

```
project/
├── app/
│   ├── controllers/     # HomeController, HscodeController
│   ├── models/          # Database (PDO), HscodeModel
│   ├── services/        # SearchService (SQL), RagService (RAG/AI)
│   └── views/           # PHP templates
│       ├── layouts/     # main.php (shared layout)
│       ├── home/        # Landing page
│       └── hscode/      # Search UI
├── config/
│   ├── app.php          # App & AI settings
│   ├── database.php     # DB credentials
│   └── routes.php       # URL routing
├── database/
│   └── schema.sql       # DB schema + 25 seed rows + import guide
├── webcore/
│   ├── css/app.css      # Custom animations & styles
│   ├── js/app.js        # SQL search handler
│   └── js/rag.js        # RAG search handler
├── data/
│   └── hscode_documents/  # Upload .txt (converted from PDF) here
├── storage/
│   └── embeddings/        # Embedding cache (future use)
├── public/index.php     # Front controller (entry point)
└── .htaccess            # Apache URL rewrite
```

---

## Setup Instructions

### 1. Configure Database
Edit `config/database.php`:
```php
'host'     => 'localhost',
'database' => 'hscode_db',
'username' => 'root',
'password' => 'your_password',
```

### 2. Create Database
In **Navicat** or **phpMyAdmin**, run:
```sql
-- Import the full schema:
database/schema.sql
```

### 3. Import Your 300k+ Row Data
See the LOAD DATA INFILE template at the bottom of `database/schema.sql`.

**Steps:**
1. Export your Excel file to CSV (UTF-8, comma-separated)
2. Ensure column order: `hs_code, description, base_uom, material_type, division, unit`
3. Run LOAD DATA INFILE (fastest for 300k rows)
4. Rebuild FULLTEXT index after import:
   ```sql
   OPTIMIZE TABLE hs_codes;
   ```

### 4. Configure Web Server
**Apache (XAMPP/WAMP):**
- Set document root to `d:/project-ss/` (or use a VirtualHost)
- Enable `mod_rewrite`

**Quick test with PHP built-in server:**
```bash
cd d:\project-ss
php -S localhost:8000 -t public
```
Then visit: http://localhost:8000/

### 5. Add HS Code Documents for RAG
1. Place your bilingual PDF files in `data/hscode_documents/`
2. Convert PDFs to TXT using any tool (e.g., `pdftotext` or Adobe Acrobat)
3. Save as `.txt` files in the same directory

### 6. Configure AI Provider (when ready)
Edit `config/app.php`:
```php
'ai' => [
    'provider' => 'ollama',            // or 'qwen_api'
    'model'    => 'qwen2.5:7b',
    'api_url'  => 'http://localhost:11434/api/generate',
    'api_key'  => '',                  // for cloud API
],
```

---

## API Endpoints

| Method | URL                    | Description                     |
|--------|------------------------|---------------------------------|
| GET    | `/`                    | Landing page                    |
| GET    | `/hscode`              | Search page                     |
| POST   | `/hscode/search`       | SQL search (returns JSON)       |
| POST   | `/hscode/rag-search`   | RAG AI search (returns JSON)    |

### POST /hscode/search
**Request:**
```
Content-Type: application/x-www-form-urlencoded
query=laptop portable computer
```

**Response:**
```json
{
  "success": true,
  "data": {
    "results": [
      {
        "hs_code": "8471.30",
        "description": "Portable digital automatic data-processing machines...",
        "score": 92.5,
        "badge": { "label": "High Match", "color": "green" },
        "unit": "u",
        "division": "Machinery & Mechanical Appliances"
      }
    ],
    "total": 1,
    "source": "sql"
  }
}
```

### POST /hscode/rag-search
**Response:**
```json
{
  "success": true,
  "data": {
    "suggestions": [
      {
        "hs_code": "8471.30",
        "description": "...",
        "confidence": 85,
        "reasoning": "Based on the classification notes..."
      }
    ],
    "reasoning": "Overall reasoning...",
    "source": "rag"
  }
}
```

---

## Score Interpretation

| Score      | Badge       | Meaning                              |
|------------|-------------|--------------------------------------|
| 80–100%    | 🟢 High Match  | Strong similarity, likely correct    |
| 50–79%     | 🟡 Moderate    | Partial match, review carefully      |
| 0–49%      | 🔴 Low Match   | Weak match, use RAG for better result|

---

## License
Internal use only.
