# HS Code Agent – Implementation Plan

## Mô tả hệ thống
Ứng dụng web PHP (MVC) hỗ trợ tra cứu mã HS Code theo mô tả hàng hóa. Luồng xử lý gồm 2 bước:
1. **SQL Search**: So khớp description với database, trả về kết quả kèm điểm tương đồng (score).
2. **RAG Document Search** (nếu SQL không đủ): Người dùng bấm nút để thực hiện tìm kiếm trong tài liệu chú giải HS Code, dùng kỹ thuật RAG (Retrieval-Augmented Generation) để gợi ý mã HS Code.

---

## Cấu trúc thư mục

```
d:\project-ss\
├── app/
│   ├── controllers/
│   │   ├── HomeController.php
│   │   └── HscodeController.php
│   ├── models/
│   │   ├── Database.php
│   │   └── HscodeModel.php
│   ├── views/
│   │   ├── layouts/
│   │   │   └── main.php
│   │   ├── home/
│   │   │   └── index.php
│   │   └── hscode/
│   │       ├── search.php
│   │       └── results.php
│   └── services/
│       ├── SearchService.php       ← SQL full-text + scoring logic
│       └── RagService.php          ← RAG document search (gọi API LLM)
├── webcore/
│   ├── css/
│   │   └── app.css                 ← Tailwind build output + custom styles
│   ├── js/
│   │   ├── app.js                  ← Main JS logic
│   │   └── rag.js                  ← RAG search handler
│   ├── img/
│   │   └── logo.png
│   └── fonts/
├── config/
│   ├── database.php                ← DB connection config
│   ├── app.php                     ← App settings, API keys
│   └── routes.php                  ← URL routing table
├── public/
│   └── index.php                   ← Front controller (entry point)
├── data/
│   └── hscode_documents/           ← Chứa file PDF/TXT chú giải HS Code
├── storage/
│   └── embeddings/                 ← Cache vector embeddings
├── vendor/                         ← Composer dependencies
├── .htaccess
├── composer.json
└── README.md
```

---

## Chi tiết các component

### 1. Database Schema (SQL)

```sql
CREATE TABLE hs_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hs_code VARCHAR(20) NOT NULL,
    description TEXT NOT NULL,
    description_en TEXT,
    chapter VARCHAR(10),
    section VARCHAR(10),
    unit VARCHAR(50),
    notes TEXT,
    FULLTEXT INDEX ft_desc (description, description_en)
);
```

### 2. Search Flow

**SQL Search (SearchService.php)**:
- Sử dụng MySQL FULLTEXT MATCH...AGAINST để tìm kiếm
- Tính điểm score bằng MySQL relevance score
- Fallback sang LIKE query nếu FULLTEXT không khả dụng
- Trả về top 10 kết quả kèm score (0-100%)

**RAG Search (RagService.php)**:
- Đọc document từ `data/hscode_documents/`
- Chunking văn bản theo đoạn (chunk size ~500 tokens)
- Tính vector embedding (OpenAI API hoặc local)
- Tìm top-k chunks liên quan nhất (cosine similarity)
- Gửi context + query vào LLM để tổng hợp kết quả HS Code

### 3. Controllers

**HscodeController.php**:
- `search()` – Nhận POST description, gọi SearchService, render results
- `ragSearch()` – API endpoint AJAX, gọi RagService, trả JSON
- `index()` – Render trang tìm kiếm chính

### 4. Views (Tailwind CSS)

- **Trang chính**: Form nhập description, nút Search
- **Kết quả SQL**: Bảng/card hiển thị HS Code + score dạng progress bar
- **RAG trigger**: Nút "Tìm trong tài liệu" xuất hiện sau khi có kết quả SQL
- **RAG results**: Panel hiển thị kết quả AI suggestion + lý giải

---

## Open Questions

> [!IMPORTANT]
> **1. Database**: Bạn đã có sẵn database SQL với dữ liệu HS Code chưa? Nếu có, cấu trúc bảng như thế nào (tên bảng, các cột)?

> [!IMPORTANT]
> **2. RAG / LLM**: Bạn muốn dùng API nào cho phần RAG và embedding?
> - OpenAI API (GPT-4 + text-embedding-ada)
> - Gemini API
> - Local model (Ollama, LM Studio)
> - Chỉ cần tìm kiếm keyword trong document (không cần AI thực sự)

> [!IMPORTANT]
> **3. Tài liệu HS Code**: Tài liệu chú giải hiện có dạng gì?
> - File PDF
> - File TXT/Word
> - Website/URL

> [!WARNING]
> **4. PHP version**: Phiên bản PHP đang dùng? Có Composer không? Có thể cài thêm extension không?

> [!NOTE]
> **5. Ngôn ngữ tìm kiếm**: Description đầu vào là Tiếng Việt, Tiếng Anh hay cả hai?

---

## Proposed Changes

### Config Layer
#### [NEW] config/database.php
#### [NEW] config/app.php
#### [NEW] config/routes.php

---

### Core / Models
#### [NEW] app/models/Database.php – PDO singleton connection
#### [NEW] app/models/HscodeModel.php – CRUD + FULLTEXT query

---

### Services
#### [NEW] app/services/SearchService.php – SQL scoring logic
#### [NEW] app/services/RagService.php – RAG pipeline

---

### Controllers
#### [NEW] app/controllers/HomeController.php
#### [NEW] app/controllers/HscodeController.php

---

### Views
#### [NEW] app/views/layouts/main.php – Base layout với Tailwind CDN
#### [NEW] app/views/home/index.php
#### [NEW] app/views/hscode/search.php – Search form
#### [NEW] app/views/hscode/results.php – Results display

---

### Frontend Assets (webcore/)
#### [NEW] webcore/js/app.js – Search form handler, score animation
#### [NEW] webcore/js/rag.js – AJAX RAG search trigger
#### [NEW] webcore/css/app.css – Custom styles + Tailwind directives

---

### Entry Point
#### [NEW] public/index.php – Front controller
#### [NEW] .htaccess – URL rewrite rules

---

## Verification Plan

### Manual Verification
1. Nhập description → kiểm tra kết quả SQL + score hiển thị đúng
2. Bấm nút RAG → kiểm tra AJAX call và kết quả trả về
3. Kiểm tra responsive layout trên mobile/desktop
4. Test với description không có kết quả → hiển thị empty state đúng
