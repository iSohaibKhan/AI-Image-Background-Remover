# Image Background Remover – WordPress Plugin

A lightweight WordPress plugin that removes backgrounds from images using AI. Supports **single image upload**, **bulk upload** (up to 5 images), and **URL-based** processing (up to 10 URLs) — all from the front end via a simple shortcode.

---

## 📌 Description

**Image Background Remover** is a WordPress plugin that lets your website visitors remove backgrounds from images directly on the front end — no design tools or manual editing required. It connects to an external AI-powered background removal API and handles everything automatically.

Users simply upload an image (or paste a URL), and the plugin sends it to the API, which uses AI/ML models to detect the subject, separate it from the background, and return a clean transparent PNG. The entire process takes just a few seconds.

The plugin provides **three flexible modes** to fit different workflows:

- **Single Upload** — Perfect for quick, one-off edits. Upload a single image file and get the background-free result instantly.
- **Bulk Upload** — Ideal for batch processing. Upload up to 5 images at once, and all are processed in parallel with results displayed together.
- **URL Processing** — Great for working with images already hosted online. Paste up to 10 image URLs, and the plugin fetches and processes them remotely — no file download/upload needed on the user's end.

All processing is handled via **AJAX**, so results appear inline without any page reloads. Each result includes a preview of the background-removed image along with options to **open it in a new tab** or **download it directly** as a PNG file.

To use the plugin, site admins simply add the `[bg_remover]` shortcode to any WordPress page or post. The tool renders a clean, responsive, card-based interface that works on both desktop and mobile devices.

---

## ✨ Features

- **Single Image Upload** — Upload one image (≤ 5 MB) and get the background removed instantly.
- **Bulk Image Upload** — Upload up to 5 images at once (each ≤ 5 MB) for batch processing.
- **URL-Based Processing** — Paste up to 10 image URLs (one per line) to process remote images without uploading.
- **AJAX-Powered** — All processing happens asynchronously; no page reload required.
- **Instant Preview** — Results are displayed inline with links to open or download the processed image.
- **Shortcode Ready** — Drop `[bg_remover]` on any page or post to render the tool.
- **Responsive UI** — Clean, card-based grid layout that adapts to any screen size.

---

## 📋 Requirements

- WordPress 5.0+
- PHP 7.4+ with cURL enabled
- A running instance of the background removal API (default: `https://bgremover.sellercave.com`)

---

## 🚀 Installation

1. Download or clone this repository into your WordPress `wp-content/plugins/` directory:
   ```bash
   cd wp-content/plugins/
   git clone https://github.com/YOUR_USERNAME/ai-bg-remover.git
   ```
2. Activate the plugin from **WordPress Admin → Plugins**.
3. Open `config.php` and set your API base URL and API key:
   ```php
   define('BGREMOVER_BASE_URL', 'https://your-api-domain.com');
   define('BGREMOVER_API_KEY', 'your-api-key-here');
   ```
4. Add the shortcode `[bg_remover]` to any WordPress page or post.

---

## 🛠️ How It Works

### Architecture Overview

```
ai-bg-remover/
├── ai-bg-remover.php    # Main plugin entry point (registers shortcode & assets)
├── config.php           # API configuration (base URL, API key, URL helpers)
├── process.php          # Server-side handler for all three processing modes
├── download.php         # Proxy for force-downloading result images
├── assets/
│   └── styles.css       # Front-end styles (responsive grid, cards, buttons)
└── templates/
    └── index.php        # Shortcode template (forms + AJAX JavaScript)
```

### Processing Flow

1. **User submits a form** — The shortcode renders three cards (Single, Bulk, URLs). The user picks a mode and submits.
2. **AJAX request** — JavaScript intercepts the form submission, sends a `POST` request with `FormData` to `process.php`.
3. **Server-side processing** — `process.php` validates the input, then calls the external AI API:
   - **Single / Bulk** → Uploads file(s) to `/v2/api` (multipart file upload).
   - **URLs** → Sends a JSON payload to `/v2/api/url` with an `X-API-KEY` header.
4. **Response mapping** — The API returns paths for the result image, mask, and thumbnail. `process.php` converts these into public HTTP URLs and responds with JSON.
5. **Front-end preview** — JavaScript renders the result images inline with "Open" and "Download" links.
6. **Download** — The "Download" link points to `download.php`, which streams the remote image as a forced download.

### Processing Modes

| Mode | Input | Limit | API Endpoint |
|------|-------|-------|-------------|
| `single` | One image file | 5 MB | `/v2/api` |
| `bulk` | Multiple image files | 5 files, 5 MB each | `/v2/api` |
| `urls` | Newline-separated image URLs | 10 URLs | `/v2/api/url` |

---

## 🔧 Configuration

All configuration is managed in **`config.php`**:

| Constant | Description |
|----------|-------------|
| `BGREMOVER_BASE_URL` | Base URL of your background removal API |
| `BGREMOVER_API_KEY` | API key used for the URL-based endpoint (`/v2/api/url`) |

Helper functions in the config file construct the full URLs for API endpoints, result images, thumbnails, and masks.

---

## 📖 Usage

1. Create or edit a WordPress page.
2. Add the shortcode:
   ```
   [bg_remover]
   ```
3. Publish the page and visit it. You'll see three cards:
   - **Single image** — Choose one file and click *Process*.
   - **Bulk images** — Select up to 5 files and click *Process*.
   - **Process by URLs** — Paste image URLs (one per line) and click *Process*.
4. After processing, the result images appear below the forms with options to **open** or **download** each result.

---

## 📁 File Details

| File | Purpose |
|------|---------|
| `ai-bg-remover.php` | Registers the `[bg_remover]` shortcode, enqueues CSS, includes config |
| `config.php` | Defines API base URL, API key, and helper functions for URL construction |
| `process.php` | Handles form submissions — validates input, calls the AI API via cURL, returns JSON |
| `download.php` | Proxy endpoint that force-downloads a remote result image to the user's browser |
| `templates/index.php` | Front-end template with three upload forms and AJAX JavaScript |
| `assets/styles.css` | Responsive CSS with CSS custom properties, card-based grid layout |

---

## 🔒 Security

- Direct file access is blocked (`ABSPATH` check in the main plugin file).
- URL validation is applied before proxying downloads.
- File size limits are enforced server-side (5 MB per file).
- The API key is only sent with URL-based requests via the `X-API-KEY` header.

---

## 📝 Changelog

### v1.0.2
- Initial public release with single, bulk, and URL-based background removal.

---

## 👤 Author

**Sohaib S. Khan**
- Website: [isohaibkhan.github.io](https://isohaibkhan.github.io/)
- Plugin URI: [sellercave.com/image-editor](https://sellercave.com/image-editor/)

---

## 📄 License

This project is open-source. Feel free to use, modify, and distribute.
