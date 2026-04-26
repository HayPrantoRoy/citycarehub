/**
 * CityCareHub client-side image auto-resize.
 * Resizes any <input type="file" accept="image/*"> selection to a
 * max 800x800 JPEG and compresses it below ~100KB before form submit.
 *
 * Drop this file in and it "just works" for every file input with
 * accept starting with "image/".
 */
(function () {
  'use strict';

  const MAX_WIDTH  = 800;
  const MAX_HEIGHT = 800;
  const TARGET_KB  = 100;

  function compressImage(file) {
    return new Promise((resolve, reject) => {
      if (!file || !file.type.startsWith('image/')) { resolve(file); return; }
      // Skip already-small files (< 60KB) to save CPU.
      if (file.size < 60 * 1024) { resolve(file); return; }

      const reader = new FileReader();
      reader.onerror = () => reject(reader.error);
      reader.onload = (e) => {
        const img = new Image();
        img.onerror = () => reject(new Error('Image decode failed.'));
        img.onload = () => {
          let w = img.width, h = img.height;
          if (w > h && w > MAX_WIDTH)       { h *= MAX_WIDTH / w; w = MAX_WIDTH; }
          else if (h > MAX_HEIGHT)          { w *= MAX_HEIGHT / h; h = MAX_HEIGHT; }

          const canvas = document.createElement('canvas');
          canvas.width  = Math.round(w);
          canvas.height = Math.round(h);
          const ctx = canvas.getContext('2d');
          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

          let quality = 0.9;
          let dataUrl = canvas.toDataURL('image/jpeg', quality);
          while (dataUrl.length / 1024 > TARGET_KB && quality > 0.1) {
            quality -= 0.05;
            dataUrl = canvas.toDataURL('image/jpeg', quality);
          }
          fetch(dataUrl)
            .then(r => r.blob())
            .then(blob => {
              const clean = (file.name || 'upload').replace(/\.[^.]+$/, '') + '.jpg';
              resolve(new File([blob], clean, { type: 'image/jpeg', lastModified: Date.now() }));
            })
            .catch(reject);
        };
        img.src = e.target.result;
      };
      reader.readAsDataURL(file);
    });
  }

  function attachPreview(input) {
    const wrap = document.createElement('div');
    wrap.className = 'img-auto-preview';
    wrap.style.cssText = 'margin-top:6px;display:none;';
    wrap.innerHTML = '<img style="max-width:120px;max-height:120px;border-radius:8px;border:1px solid #e5e7eb;">' +
      '<div class="img-auto-info" style="font-size:11px;color:#6b7280;margin-top:2px;"></div>';
    input.insertAdjacentElement('afterend', wrap);
    input._previewWrap = wrap;
  }

  function showPreview(input, file) {
    if (!input._previewWrap) return;
    const reader = new FileReader();
    reader.onload = e => {
      input._previewWrap.querySelector('img').src = e.target.result;
      input._previewWrap.querySelector('.img-auto-info').textContent =
        'Ready: ' + Math.round(file.size / 1024) + ' KB';
      input._previewWrap.style.display = 'block';
    };
    reader.readAsDataURL(file);
  }

  async function handleChange(ev) {
    const input = ev.target;
    if (!input.files || !input.files[0]) return;
    const orig = input.files[0];
    if (!orig.type.startsWith('image/')) return;

    try {
      const out = await compressImage(orig);
      const dt = new DataTransfer();
      dt.items.add(out);
      input.files = dt.files;
      showPreview(input, out);
    } catch (err) { console.warn('Image compress failed:', err); }
  }

  function init() {
    document.querySelectorAll('input[type="file"]').forEach(inp => {
      const accept = (inp.getAttribute('accept') || '').toLowerCase();
      if (accept && !accept.includes('image')) return;
      if (inp._cchResized) return;
      inp._cchResized = true;
      attachPreview(inp);
      inp.addEventListener('change', handleChange);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
  // Re-scan on dynamic content insertions every 2s (covers modals, etc.)
  setInterval(init, 2000);
})();
