# Image Optimization - Quick Start

## 🚀 Quick Steps

### 1. Install Dependencies
```bash
composer require intervention/image
```

### 2. Run Optimization
```bash
# Windows
optimize-images.bat

# OR manually
php optimize-images.php

# OR via Artisan
php artisan images:optimize
```

### 3. Verify
Check WebP files created in:
- `public/images/*.webp`
- `storage/app/public/news/*.webp`

### 4. Deploy
Upload WebP files to server alongside originals.

### 5. Test
Run Lighthouse audit - should show:
- ✅ Modern image formats (WebP)
- ✅ Properly sized images
- ✅ Reduced file sizes (55-65% savings)

## 📊 Expected Improvements

| Metric | Before | After | Improvement |
|--------|--------|-------|-------------|
| News Image | 869.6 KiB | ~300-400 KiB | 55-60% |
| Default Image | 117.5 KiB | ~40-50 KiB | 60-65% |
| LCP Time | ~4s | <2.5s | 35-40% |
| Performance Score | 70-80 | 90-100 | +15-25 pts |

## 🔧 Manual Optimization (Alternative)

If automated script fails, use online tools:

1. **TinyPNG** - https://tinypng.com/
   - Upload images
   - Download compressed versions
   
2. **Squoosh** - https://squoosh.app/
   - Choose WebP format
   - Adjust quality (80-85%)
   - Download

3. **ImageOptim** (Mac) - https://imageoptim.com/
4. **RIOT** (Windows) - https://riot-optimizer.com/

## ⚠️ Important Notes

- **Backup**: Script creates `.backup` files automatically
- **Quality**: Default 85% (good balance of size/quality)
- **WebP**: Fallback to JPEG/PNG for old browsers
- **Dimensions**: Width/height attributes prevent layout shift

## 🆘 Troubleshooting

**WebP not created?**
→ Check GD extension: `php -m | findstr gd`
→ Enable in php.ini: `extension=gd`

**Images not loading?**
→ Clear browser cache (Ctrl+Shift+Del)
→ Hard reload (Ctrl+F5)

**Still showing warnings?**
→ Check image was actually optimized
→ Verify WebP uploaded to server
→ Check browser DevTools Network tab

## 📝 For Production

```bash
# On server
cd /path/to/app
composer require intervention/image
php artisan images:optimize
php artisan optimize
```

Done! 🎉
