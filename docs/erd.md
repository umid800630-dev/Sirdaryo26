# Yangiliklar Sayti ERD (Entity Relationship Diagram)

Ushbu hujjat yangiliklar portali uchun ma'lumotlar bazasi tuzilishi, jadvallar o'rtasidagi bog'liqliklar va loyihadagi mavjud kodlar bilan yuzaga keladigan tafovutlar (konfliktlar) tahlilini o'z ichiga oladi.

---

## 1. ERD (Mermaid erDiagram)

```mermaid
erDiagram
    categories ||--o{ posts : "has"
    posts ||--o{ post_tag : "has"
    tags ||--o{ post_tag : "has"

    categories {
        bigint id PK
        string name_uz
        string name_ru
        string slug UK
        string meta_title "nullable"
        string meta_description "nullable"
        string meta_keywords "nullable"
        timestamp created_at
        timestamp updated_at
    }

    posts {
        bigint id PK
        bigint category_id FK
        string title_uz
        string title_ru
        text body_uz
        text body_ru
        string image "nullable"
        string slug UK
        int views "default 0"
        int special "default 0"
        string meta_title "nullable"
        string meta_description "nullable"
        string meta_keywords "nullable"
        timestamp created_at
        timestamp updated_at
    }

    tags {
        bigint id PK
        string name_uz
        string name_ru
        string slug UK
        timestamp created_at
        timestamp updated_at
    }

    messages {
        bigint id PK
        string name
        string email
        string phone
        text message
        string file "nullable"
        boolean read "default false"
        timestamp created_at
        timestamp updated_at
    }

    post_tag {
        bigint id PK
        bigint post_id FK
        bigint tag_id FK
        timestamp created_at
        timestamp updated_at
    }
```

---

## 2. Jadvallar o'rtasidagi munosabatlar (Relations)

1. **`categories` va `posts`**:
   - **Turi:** Birga-ko'p (One-to-Many).
   - **Sababi:** Har bir kategoriya o'z ichiga ko'plab yangiliklarni (postlarni) qamrab olishi mumkin, ammo har bir yangilik faqat bitta asosiy kategoriyaga biriktiriladi.

2. **`posts` va `tags` (`post_tag` orqali)**:
   - **Turi:** Ko'pga-ko'p (Many-to-Many).
   - **Sababi:** Bitta yangilik bir nechta tegga tegishli bo'lishi mumkin va bir vaqtning o'zida bitta teg ko'plab yangiliklarda qayta ishlatilishi mumkin, shuning uchun ular `post_tag` oraliq (pivot) jadvali orqali bog'lanadi.

3. **`messages`**:
   - **Turi:** Mustaqil jadval (Aloqa shaklidan kelib tushadigan murojaat va xabarlar uchun alohida saqlanadi, boshqa jadvallarga bevosita tashqi kalit (FK) orqali bog'lanmaydi).

---

## 3. Mavjud loyiha bilan tafovutlar va konfliktlar (docs/loyiha-xaritasi.md 5-qismiga qiyoslov)

Mavjud loyihadagi holat bilan yangi ERD solishtirilganda quyidagi jiddiy nomutanosibliklar aniqlandi:

### 3.1. Baza migratsiyalari (Migrations)
- **`posts` jadvali:**
  - *Mavjud holat (`2026_10_30_041952_create_posts_table.php`):* `id`, `title`, `body`, `image`, `published_at`, `timestamps`.
  - *Yangi ERD:* `id`, `category_id` (FK), `title_uz`, `title_ru`, `body_uz`, `body_ru`, `image`, `slug`, `views`, `special`, `meta_title`, `meta_description`, `meta_keywords`, `timestamps`.
  - *Konflikt:* `title` va `body` ustunlari o'rniga ko'p tilli `title_uz`/`title_ru` va `body_uz`/`body_ru` kerak; `published_at` yangi ERDda yo'q; `category_id`, `slug`, `views`, `special`, `meta_*` ustunlari esa bazada umuman yo'q.
- **Yetishmayotgan jadvallar:**
  - `categories`, `tags`, `messages` va `post_tag` jadvallari uchun loyihada hali migratsiyalar mavjud emas.

### 3.2. Modellar (Models)
- **`app/Models/Post.php`:**
  - *Mavjud holat:* `$fillable = ['title', 'body', 'image', 'published_at']` va `$casts = ['published_at' => 'datetime']`.
  - *Konflikt:* Yangi maydonlar (`category_id`, `title_uz`, `title_ru`, `body_uz`, `body_ru`, `slug`, `views`, `special`, `meta_*`) modelda belgilanmagan; `category()` (belongsTo) va `tags()` (belongsToMany) munosabatlari yo'q.
- **Yetishmayotgan modellar:**
  - `Category`, `Tag` va `Message` Eloquent modellari hali yaratilmagan.

### 3.3. Kontrollerlar (Controllers)
- **`app/Http/Controllers/PostController.php` (Frontend):**
  - Barcha so'rovlar (`index`, `list`, `show`) `whereNotNull('published_at')` va `orderBy('published_at', 'desc')` bo'yicha ishlayapti. Yangi ERDda `published_at` ustuni yo'qligi sababli SQL xatolik yuzaga keladi.
  - Yangilik sarlavhasi va matni `$post->title` va `$post->body` deb olinmoqda (`title_uz`/`title_ru` emas).
  - Yangilikni ko'rish (`show`) `id` orqali ishlayapti, yangi ERDda esa `slug` bo'yicha Route Model Binding bo'lishi kerak.
- **`app/Http/Controllers/Admin/PostController.php` (Admin):**
  - Validatsiya faqat `title`, `body`, `published_at` bo'yicha yozilgan.
  - `category_id`, `title_uz`, `title_ru`, `body_uz`, `body_ru`, `slug`, `special`, teglar bilan ishlash logikasi yo'q.
- **Yetishmayotgan kontrollerlar:**
  - Kategoriyalar, teglar va xabarlar (messages) uchun admin kontrollerlar mavjud emas.

### 3.4. Ko'rinishlar (Blade Views)
- **Frontend viewlar (`index.blade.php`, `list.blade.php`, `article.blade.php`):**
  - Yangiliklar chiqarishda `$post->title`, `$post->body`, `$post->published_at` chaqirilgan.
  - Kategoriya va teglarni ko'rsatish, ko'rishlar soni (`views`), maxsus yangiliklar (`special`) belgilari ulanmagan.
- **Aloqa sahifasi (`contact.blade.php`):**
  - Shakl (form) `messages` jadvaliga ma'lumot saqlovchi backend kontroller yoki POST marshrutiga ulanmagan.
- **Admin viewlar (`resources/views/admin/posts/*.blade.php`):**
  - `create.blade.php` va `edit.blade.php` formalarida faqat `title`, `body`, `published_at` maydonlari bor. Kategoriya tanlash (select), ikki tildagi maydonlar (`title_uz/ru`, `body_uz/ru`), teglar, `slug`, `special` va `meta_*` kiritish maydonlari mavjud emas.

### 3.5. Boshqa bog'liqliklar
- **`routes/web.php`:**
  - `Route::get('/yangiliklar/{post}', ...)` marshruti `id` bo'yicha bog'langan (`slug` bo'yicha emas).
- **`database/seeders/DatabaseSeeder.php`:**
  - Boshlang'ich test ma'lumotlari eski `posts` tuzilishi (`title`, `body`, `published_at`) asosida yozilgan; kategoriyalar va teglar bilan bog'lanmagan.
