<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GM Furnitures - Admin Panel</title>
    <script type="module" src="https://cdn.jsdelivr.net/npm/@google/model-viewer@2.1.1/dist/model-viewer.min.js"></script>
    <style>
        :root {
            --primary: #8B4513;
            --secondary: #D2691E;
            --light: #F5F5DC;
            --dark: #3E2723;
            --white: #FFFFFF;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: var(--light);
            color: var(--dark);
        }
        
        .admin-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        
        .sidebar {
            background: var(--dark);
            color: var(--white);
            padding: 20px;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 2rem;
            color: var(--primary);
        }
        
        .main-content {
            padding: 30px;
        }
        
        .upload-area {
            border: 3px dashed #ccc;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            margin: 20px 0;
            background: var(--white);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            background: var(--primary);
            color: var(--white);
        }
        
        .file-preview {
            margin: 20px 0;
            padding: 15px;
            background: #e8f4fd;
            border-radius: 8px;
        }
        /* model-viewer styles for admin previews */
        model-viewer.admin-thumb {
            width: 100%;
            height: 250px;
            border-radius: 8px;
            background: #f5f5f5;
            display: block;
        }
        model-viewer.admin-large {
            width: 100%;
            height: 480px;
            border-radius: 8px;
            background: #f5f5f5;
            display: block;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <div class="logo">GM Furnitures Admin</div>
            <div>📦 Model Management</div>
            <div>📊 Analytics</div>
            <div>👥 Users</div>
        </div>
        
        <div class="main-content">
            <h1>3D Model Management</h1>
            <p>Upload and manage furniture 3D models for AR preview</p>
            
            <div class="upload-area">
                <h3>Upload 3D Model</h3>
                <p>Supported formats: GLB, GLTF, OBJ, FBX (Max 50MB)</p>
                <div style="display:flex;gap:12px;align-items:flex-start;flex-wrap:wrap;">
                    <div style="min-width:220px;">
                        <label style="display:block;font-weight:600;margin-bottom:6px;">Model (GLB/GLTF/OBJ/FBX)</label>
                        <input type="file" id="modelFile" accept=".glb,.gltf,.obj,.fbx">
                    </div>
                    <div style="min-width:220px;">
                        <label style="display:block;font-weight:600;margin-bottom:6px;">USDZ (iPhone Quick Look)</label>
                        <input type="file" id="usdzFile" accept=".usdz">
                        <div style="font-size:0.85rem;color:#555;margin-top:6px;">You can upload a USDZ now, or leave empty to auto-convert from GLB.</div>
                    </div>
                </div>
                <div id="uploadProgress" style="display:none;margin-top:12px;">
                    <progress id="progressBar" value="0" max="100" style="width:100%;"></progress>
                    <div id="progressText" style="margin-top:6px;font-size:0.95rem;color:#333"></div>
                </div>
                <div id="uploadErrors" style="color:#b00020;margin-top:8px;display:none"></div>
            </div>
            
            <div class="file-preview" id="filePreview" style="display: none;">
                <h4>Selected File: <span id="fileName"></span></h4>
                <div id="uploadStatus"></div>
            </div>
            
            <form id="modelForm">
                <div class="form-group">
                    <label>Model Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea class="form-control" name="description" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Category</label>
                    <select class="form-control" name="category_id" required>
                        <option value="">Select Category</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Price ($)</label>
                    <input type="number" class="form-control" name="price" step="0.01" required>
                </div>

                <div class="form-group" style="margin-top:10px;">
                    <label style="display:flex;align-items:center;gap:8px;"><input type="checkbox" id="autoConvert" checked> <span>Auto-convert missing USDZ (allow saving without USDZ)</span></label>
                </div>

                <button type="submit" class="btn" id="saveBtn" disabled>Save Model</button>
            </form>
            
            <!-- Recently added models -->
            <section style="margin-top:32px;">
                <h3>Recently Added Models</h3>
                <div id="recentModels" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-top:12px;"></div>
            </section>
            
            <!-- Edit modal -->
            <div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;">
                    <div style="background:#fff;padding:16px;border-radius:8px;max-width:720px;width:95%;">
                        <h3 id="editTitle">Edit Model</h3>
                        <div id="editPreview" style="margin-bottom:12px;"></div>
                        <form id="editForm">
                        <input type="hidden" name="id">
                        <div class="form-group">
                            <label>Name</label>
                            <input class="form-control" name="name">
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select class="form-control" name="category_id"></select>
                        </div>
                        <div class="form-group">
                            <label>Price</label>
                            <input class="form-control" type="number" step="0.01" name="price">
                        </div>
                        <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:8px;">
                            <button type="button" id="cancelEdit" class="btn" style="background:#777">Cancel</button>
                            <button type="submit" class="btn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const API_BASE = '../api';
        let uploadedFileData = null;
        const MAX_SIZE = 50 * 1024 * 1024; // 50MB
        const ALLOWED_TYPES = ['model/gltf-binary','model/gltf+json','application/octet-stream','text/plain','application/x-tgif'];
        
        // File upload handling
        const modelInput = document.getElementById('modelFile');
        const usdzInput = document.getElementById('usdzFile');
        modelInput.addEventListener('change', handleFileSelect);
        // show selected USDZ name when chosen (no immediate upload until model selected)
        usdzInput && usdzInput.addEventListener('change', function() {
            const fn = usdzInput.files && usdzInput.files[0] ? usdzInput.files[0].name : '';
            if (fn) {
                const fileNameEl = document.getElementById('fileName');
                if (fileNameEl && fileNameEl.textContent) {
                    fileNameEl.textContent = fileNameEl.textContent + ' (USDZ: ' + fn + ')';
                }
            }
        });
        
        function handleFileSelect(e) {
            const file = e.target.files[0];
            const errorsEl = document.getElementById('uploadErrors');
            errorsEl.style.display = 'none';
            errorsEl.textContent = '';
            if (!file) return;

            // Basic client-side validation
            if (file.size > MAX_SIZE) {
                errorsEl.style.display = 'block';
                errorsEl.textContent = 'File is too large. Maximum allowed size is 50MB.';
                e.target.value = '';
                return;
            }

            // Show preview
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('filePreview').style.display = 'block';

            // Upload file with progress
            uploadFile(file);
        }
        
        function uploadFile(file) {
            const xhr = new XMLHttpRequest();
            const progressContainer = document.getElementById('uploadProgress');
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            const statusEl = document.getElementById('uploadStatus');
            const errorsEl = document.getElementById('uploadErrors');

            progressContainer.style.display = 'block';
            progressBar.value = 0;
            progressText.textContent = 'Starting upload...';
            statusEl.innerHTML = '';
            errorsEl.style.display = 'none';

            xhr.open('POST', API_BASE + '/upload.php', true);
            // Authorization kept but should be dynamic in production
            xhr.setRequestHeader('Authorization', 'Bearer demo-token-123');

            xhr.upload.onprogress = function(e) {
                if (e.lengthComputable) {
                    const percent = Math.round((e.loaded / e.total) * 100);
                    progressBar.value = percent;
                    progressText.textContent = percent + '% uploaded';
                }
            };

            xhr.onload = function() {
                progressText.textContent = 'Upload finished';
                let resp = null;
                try {
                    resp = JSON.parse(xhr.responseText);
                } catch (err) {
                    errorsEl.style.display = 'block';
                    errorsEl.textContent = 'Server returned unexpected response.';
                    return;
                }

                if (resp && resp.success) {
                    statusEl.innerHTML = '<span style="color: green;">✓ File uploaded successfully!</span>';
                    uploadedFileData = resp.data;
                    document.getElementById('saveBtn').disabled = false;
                } else {
                    errorsEl.style.display = 'block';
                    errorsEl.textContent = resp && resp.message ? resp.message : 'Upload failed on server.';
                    uploadedFileData = null;
                    document.getElementById('saveBtn').disabled = true;
                }
            };

            xhr.onerror = function() {
                errorsEl.style.display = 'block';
                errorsEl.textContent = 'Network error during upload.';
                document.getElementById('saveBtn').disabled = true;
            };

            const fd = new FormData();
            fd.append('model_file', file);
            // include optional USDZ if provided in the upload area so server saves it matching the model base
            if (usdzInput && usdzInput.files && usdzInput.files[0]) {
                fd.append('usdz_file', usdzInput.files[0]);
            }
            xhr.send(fd);
        }
        
        // Form submission
        document.getElementById('modelForm').addEventListener('submit', function(e) {
            e.preventDefault();
            if (!uploadedFileData) {
                alert('Please upload a 3D file first');
                return;
            }

            const formData = new FormData(this);
            const modelData = {
                name: formData.get('name'),
                description: formData.get('description'),
                category_id: formData.get('category_id'),
                model_filename: uploadedFileData.filename,
                model_url: uploadedFileData.url,
                file_format: uploadedFileData.file_format || '',
                file_size: uploadedFileData.file_size || 0,
                price: parseFloat(formData.get('price')) || 0,
                width: 0,
                height: 0,
                depth: 0
            };

            const saveBtn = document.getElementById('saveBtn');
            saveBtn.disabled = true;
            saveBtn.textContent = 'Saving...';

            // Check USDZ requirement / auto-convert setting
            const autoConvertEl = document.getElementById('autoConvert');
            const autoConvert = autoConvertEl ? !!autoConvertEl.checked : true;
            // If admin did not upload a USDZ and auto-convert is disabled, block save
            if (uploadedFileData && !uploadedFileData.usdz_url && !autoConvert) {
                alert('USDZ file is required for iOS Quick Look. Either upload a USDZ or enable Auto-convert.');
                saveBtn.disabled = false;
                saveBtn.textContent = 'Save Model';
                return;
            }

            fetch(API_BASE + '/models.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer demo-token-123'
                },
                body: JSON.stringify(modelData)
            })
            .then(async response => {
                const text = await response.text();
                let data = null;
                try { data = JSON.parse(text); } catch (err) { throw new Error('Invalid server response'); }
                return data;
            })
            .then(async data => {
                if (data.success) {
                    // If no USDZ was provided with the upload, enqueue an automatic conversion job (only if autoConvert enabled)
                    const created = data.data;
                    if (uploadedFileData && !uploadedFileData.usdz_url && created && created.id && autoConvert) {
                        try {
                            await fetch(API_BASE + '/enqueue_conversion.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer demo-token-123' },
                                body: JSON.stringify({ model_id: parseInt(created.id, 10) })
                            });
                        } catch (e) {
                            console.warn('Auto-enqueue failed', e);
                        }
                    }
                    alert('Model saved successfully!');
                    this.reset();
                    document.getElementById('filePreview').style.display = 'none';
                    // clear optional USDZ selection
                    const usdzEl = document.getElementById('usdzFile'); if (usdzEl) usdzEl.value = '';
                    uploadedFileData = null;
                    // Refresh list to show conversion state
                    loadRecentModels();
                } else {
                    alert('Error: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                alert('Failed to save model: ' + (error.message || 'network error'));
            })
            .finally(() => {
                saveBtn.disabled = false;
                saveBtn.textContent = 'Save Model';
            });
        });
        
        // Load categories
        // Load categories with basic error handling
        fetch(API_BASE + '/categories.php')
            .then(async response => {
                const text = await response.text();
                try { return JSON.parse(text); } catch (err) { throw new Error('Invalid categories response'); }
            })
            .then(data => {
                const select = document.querySelector('select[name="category_id"]');
                if (!data || !Array.isArray(data.data)) return;
                data.data.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category.id;
                    option.textContent = category.name;
                    select.appendChild(option);
                });
            })
            .catch(err => {
                console.warn('Failed to load categories:', err.message);
            });

        // Lazy-load model-viewer elements when they enter the viewport
        const MODEL_VIEWER_OBSERVER = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const mv = entry.target;
                const src = mv.getAttribute('data-src');
                if (src && !mv.getAttribute('src')) {
                    mv.setAttribute('src', src);
                    const usdz = mv.getAttribute('data-usdz');
                    if (usdz) {
                        mv.setAttribute('ios-src', usdz);
                        mv.setAttribute('ar-ios-src', usdz);
                    }
                }
                MODEL_VIEWER_OBSERVER.unobserve(mv);
            });
        }, { root: null, rootMargin: '200px 0px', threshold: 0.01 });

        function observeModelViewers(root = document) {
            root.querySelectorAll('model-viewer[data-src]').forEach(mv => {
                if (!mv.getAttribute('src')) MODEL_VIEWER_OBSERVER.observe(mv);
            });
        }

        // Load recent models for admin view
        function loadRecentModels() {
            fetch(API_BASE + '/models.php')
                .then(res => res.json())
                .then(data => {
                    const container = document.getElementById('recentModels');
                    container.innerHTML = '';
                    if (!data || !Array.isArray(data.data)) return;
                    // show the 8 most recent
                    data.data.slice(0,8).forEach(m => {
                        const card = document.createElement('div');
                        card.style.background = '#fff';
                        card.style.border = '1px solid #e6e6e6';
                        card.style.borderRadius = '8px';
                        card.style.padding = '10px';
                        card.style.display = 'flex';
                        card.style.gap = '10px';

                        const thumb = document.createElement('div');
                        thumb.style.width = '250px';
                        thumb.style.height = '250px';
                        thumb.style.background = '#f5f5f5';
                        thumb.style.borderRadius = '6px';
                        thumb.style.overflow = 'hidden';
                        thumb.style.flex = '0 0 250px';
                        // If full model URL exists, show live model-viewer; otherwise fallback to thumbnail image
                        if (m.model_url) {
                            // Spinner wrapper for accessibility and performance
                            const wrapper = document.createElement('div');
                            wrapper.style.position = 'relative';
                            wrapper.style.width = '100%';
                            wrapper.style.height = '100%';
                            // Spinner overlay
                            const spinner = document.createElement('div');
                            spinner.className = 'admin-model-spinner';
                            spinner.setAttribute('aria-live', 'polite');
                            spinner.style.position = 'absolute';
                            spinner.style.left = '0';
                            spinner.style.top = '0';
                            spinner.style.width = '100%';
                            spinner.style.height = '100%';
                            spinner.style.display = 'flex';
                            spinner.style.alignItems = 'center';
                            spinner.style.justifyContent = 'center';
                            spinner.style.zIndex = '2';
                            spinner.style.background = 'rgba(255,255,255,0.7)';
                            spinner.innerHTML = '<span style="width:32px;height:32px;border:4px solid #eee;border-top:4px solid #8B4513;border-radius:50%;display:inline-block;animation:spin 1s linear infinite;"></span><span style="margin-left:8px;">Loading…</span>';
                            // Model-viewer
                            const mv = document.createElement('model-viewer');
                            mv.setAttribute('data-src', m.model_url);
                            mv.setAttribute('alt', (m.name ? m.name + '. ' : '') + '3D model. Use arrow keys to rotate. Press AR button to view in your space.');
                            if (m.thumbnail_url) mv.setAttribute('poster', m.thumbnail_url);
                            mv.setAttribute('camera-controls', '');
                            mv.setAttribute('auto-rotate', '');
                            mv.setAttribute('interaction-prompt', 'auto');
                            mv.setAttribute('ar', 'true');
                            mv.setAttribute('ar-modes', 'webxr scene-viewer quick-look');
                            // iOS Quick Look support if available
                            if (m.usdz_url) {
                                mv.setAttribute('data-usdz', m.usdz_url);
                                mv.setAttribute('ios-src', m.usdz_url);
                                mv.setAttribute('ar-ios-src', m.usdz_url);
                            }
                            mv.className = 'admin-thumb';
                            mv.style.width = '100%';
                            mv.style.height = '100%';
                            mv.style.border = 'none';
                            mv.setAttribute('tabindex', '0');
                            mv.setAttribute('aria-label', (m.name ? m.name + '. ' : '') + '3D preview. Use keyboard to interact.');
                            wrapper.appendChild(spinner);
                            wrapper.appendChild(mv);
                            thumb.appendChild(wrapper);
                        } else if (m.thumbnail_url) {
                            const img = document.createElement('img');
                            img.src = m.thumbnail_url;
                            img.alt = m.name;
                            img.style.width = '100%';
                            img.style.height = '100%';
                            img.style.objectFit = 'cover';
                            thumb.appendChild(img);
                        } else {
                            thumb.textContent = 'No preview';
                            thumb.style.display = 'flex';
                            thumb.style.alignItems = 'center';
                            thumb.style.justifyContent = 'center';
                            thumb.style.color = '#666';
                        }

                        const meta = document.createElement('div');
                        meta.style.flex = '1';
                        meta.innerHTML = '<strong>' + escapeHtml(m.name) + '</strong><br><small>' + (m.category && m.category.name ? escapeHtml(m.category.name) : '') + '</small>';

                        const actions = document.createElement('div');
                        actions.style.display = 'flex';
                        actions.style.flexDirection = 'column';
                        actions.style.gap = '6px';

                        const btns = document.createElement('div');
                        btns.style.display = 'flex';
                        btns.style.flexDirection = 'column';
                        btns.style.gap = '6px';

                        const editBtn = document.createElement('button');
                        editBtn.className = 'btn';
                        editBtn.style.background = '#0a66c2';
                        editBtn.textContent = 'Edit';
                        editBtn.onclick = () => openEditModal(m);

                        const delBtn = document.createElement('button');
                        delBtn.className = 'btn';
                        delBtn.style.background = '#b00020';
                        delBtn.textContent = 'Delete';
                        delBtn.onclick = () => {
                            if (!confirm('Delete "' + m.name + '"? This cannot be undone.')) return;
                            fetch(API_BASE + '/models.php', {
                                method: 'DELETE',
                                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer demo-token-123' },
                                body: JSON.stringify({ id: m.id })
                            })
                            .then(r => r.json())
                            .then(resp => {
                                if (resp.success) {
                                    loadRecentModels();
                                } else alert('Delete failed: ' + (resp.message || 'unknown'));
                            })
                            .catch(err => alert('Delete failed'));
                        };

                        btns.appendChild(editBtn);
                        btns.appendChild(delBtn);

                        // Attach USDZ button
                        const attachBtn = document.createElement('button');
                        attachBtn.className = 'btn';
                        attachBtn.style.background = '#6a1b9a';
                        attachBtn.textContent = m.usdz_url ? 'Replace USDZ' : 'Attach USDZ';
                        attachBtn.onclick = () => attachUsdzForModel(m);
                        btns.appendChild(attachBtn);


                        // Enqueue USDZ conversion (async queue)
                        const queueBtn = document.createElement('button');
                        queueBtn.className = 'btn enqueue-btn';
                        queueBtn.style.background = '#2e7d32';
                        queueBtn.textContent = 'Enqueue USDZ Conversion';
                        queueBtn.setAttribute('data-model-id', m.id);
                        btns.appendChild(queueBtn);

                        // Show latest conversion status
                        const statusDiv = document.createElement('div');
                        statusDiv.style.fontSize = '0.95em';
                        statusDiv.style.marginTop = '6px';
                        statusDiv.textContent = 'Checking conversion status...';
                        btns.appendChild(statusDiv);
                        fetch(API_BASE + '/conversion_status.php?model_id=' + encodeURIComponent(m.id))
                            .then(r => r.json())
                            .then(resp => {
                                if (resp.success && resp.data) {
                                    statusDiv.innerHTML =
                                        '<b>Conversion:</b> ' + resp.data.status +
                                        (resp.data.finished_at ? ' <span style="color:#888">(' + (resp.data.finished_at ? 'done' : 'pending') + ')</span>' : '') +
                                        (resp.data.log ? '<br><span style="color:#555">Log:</span><br><pre style="white-space:pre-wrap;font-size:0.9em;background:#f8f8f8;padding:4px;border-radius:4px;max-width:320px;max-height:80px;overflow:auto;">' + escapeHtml(resp.data.log) + '</pre>' : '');
                                } else {
                                    statusDiv.textContent = 'No conversion jobs.';
                                }
                            })
                            .catch(() => { statusDiv.textContent = 'Status unavailable.'; });

                        actions.appendChild(btns);

                        card.appendChild(thumb);
                        card.appendChild(meta);
                        card.appendChild(actions);

                        container.appendChild(card);
                    });
                    // ensure newly added model-viewers are observed for lazy-loading
                    observeModelViewers(container);
                })
                .catch(err => console.warn('Failed to load models', err));
        }

        function escapeHtml(s) {
            if (!s) return '';
            return s.replace(/[&<>\"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; });
        }

        // initial load
        // Attach USDZ for a model (opens file picker and uploads USDZ to match model filename)
        function attachUsdzForModel(model) {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = '.usdz';
            input.style.display = 'none';
            document.body.appendChild(input);
            input.onchange = function(e) {
                const file = e.target.files[0];
                if (!file) return;
                if (file.size > 100 * 1024 * 1024) { // 100MB
                    alert('USDZ file is too large. Max 100MB');
                    document.body.removeChild(input);
                    return;
                }

                const fd = new FormData();
                fd.append('model_id', model.id);
                fd.append('usdz_file', file);

                fetch(API_BASE + '/attach_usdz.php', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer demo-token-123' },
                    body: fd
                })
                .then(async r => {
                    const text = await r.text();
                    try { return JSON.parse(text); } catch (err) { throw new Error('Invalid server response'); }
                })
                .then(resp => {
                    if (resp.success) {
                        alert('USDZ attached successfully');
                        loadRecentModels();
                    } else {
                        alert('Attach failed: ' + (resp.message || 'unknown'));
                    }
                })
                .catch(err => alert('Attach failed: ' + (err.message || 'network error')))
                .finally(() => {
                    if (input && input.parentElement) document.body.removeChild(input);
                });
            };
            input.click();
        }

        // Auto-convert USDZ using server-side converter (if available)
        function autoConvertForModel(model, btn) {
            if (!confirm('Run server-side conversion for "' + model.name + '"? This may take a while.')) return;
            btn.disabled = true;
            const originalText = btn.textContent;
            btn.textContent = 'Converting...';

            const fd = new FormData();
            fd.append('model_id', model.id);

            fetch(API_BASE + '/convert.php', {
                method: 'POST',
                headers: { 'Authorization': 'Bearer demo-token-123' },
                body: fd
            })
            .then(async r => {
                const txt = await r.text();
                try { return JSON.parse(txt); } catch (err) { throw new Error('Invalid server response'); }
            })
            .then(resp => {
                if (resp.success) {
                    alert('Conversion succeeded');
                    loadRecentModels();
                } else {
                    alert('Conversion failed: ' + (resp.message || 'unknown'));
                }
            })
            .catch(err => alert('Conversion error: ' + (err.message || 'network')))
            .finally(() => {
                btn.disabled = false;
                btn.textContent = originalText;
            });
        }

        // Delegated handler for enqueue buttons
        document.addEventListener('click', function(e) {
            const el = e.target.closest && e.target.closest('.enqueue-btn');
            if (!el) return;
            const modelId = el.getAttribute('data-model-id');
            if (!modelId) return;
            el.disabled = true;
            const prevText = el.textContent;
            el.textContent = 'Enqueuing...';

            fetch(API_BASE + '/enqueue_conversion.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer demo-token-123' },
                body: JSON.stringify({ model_id: parseInt(modelId, 10) })
            })
            .then(r => r.json())
            .then(resp => {
                if (resp.success) {
                    // refresh models to show updated status
                    loadRecentModels();
                } else {
                    alert('Enqueue failed: ' + (resp.message || 'unknown'));
                }
            })
            .catch(err => alert('Enqueue error: ' + (err.message || 'network')))
            .finally(() => {
                el.disabled = false;
                el.textContent = prevText;
            });
        });

        loadRecentModels();
        
        // Edit modal logic
        function openEditModal(model) {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');
            form.reset();
            form.id.value = model.id;
            form.name.value = model.name || '';
            form.description.value = model.description || '';
            form.price.value = model.price || 0;

            // populate categories select
            fetch(API_BASE + '/categories.php')
                .then(r => r.json())
                .then(data => {
                    const sel = form.querySelector('select[name="category_id"]');
                    sel.innerHTML = '';
                    data.data.forEach(c => {
                        const opt = document.createElement('option');
                        opt.value = c.id;
                        opt.textContent = c.name;
                        if (model.category && model.category.id == c.id) opt.selected = true;
                        sel.appendChild(opt);
                    });
                });
            // show large preview
            const preview = document.getElementById('editPreview');
            preview.innerHTML = '';
            if (model.model_url) {
                // Spinner wrapper for modal preview
                const wrapper = document.createElement('div');
                wrapper.style.position = 'relative';
                wrapper.style.width = '100%';
                wrapper.style.height = '480px';
                const spinner = document.createElement('div');
                spinner.className = 'admin-model-spinner';
                spinner.setAttribute('aria-live', 'polite');
                spinner.style.position = 'absolute';
                spinner.style.left = '0';
                spinner.style.top = '0';
                spinner.style.width = '100%';
                spinner.style.height = '100%';
                spinner.style.display = 'flex';
                spinner.style.alignItems = 'center';
                spinner.style.justifyContent = 'center';
                spinner.style.zIndex = '2';
                spinner.style.background = 'rgba(255,255,255,0.7)';
                spinner.innerHTML = '<span style="width:40px;height:40px;border:5px solid #eee;border-top:5px solid #8B4513;border-radius:50%;display:inline-block;animation:spin 1s linear infinite;"></span><span style="margin-left:10px;">Loading…</span>';
                const mv = document.createElement('model-viewer');
                mv.setAttribute('data-src', model.model_url);
                mv.setAttribute('alt', (model.name ? model.name + '. ' : '') + '3D model. Use arrow keys to rotate. Press AR button to view in your space.');
                if (model.thumbnail_url) mv.setAttribute('poster', model.thumbnail_url);
                mv.setAttribute('camera-controls', '');
                mv.setAttribute('auto-rotate', '');
                mv.setAttribute('interaction-prompt', 'auto');
                mv.setAttribute('ar', 'true');
                mv.setAttribute('ar-modes', 'webxr scene-viewer quick-look');
                if (model.usdz_url) {
                    mv.setAttribute('data-usdz', model.usdz_url);
                    mv.setAttribute('ios-src', model.usdz_url);
                    mv.setAttribute('ar-ios-src', model.usdz_url);
                }
                mv.className = 'admin-large';
                mv.style.width = '100%';
                mv.style.height = '100%';
                mv.setAttribute('tabindex', '0');
                mv.setAttribute('aria-label', (model.name ? model.name + '. ' : '') + '3D preview. Use keyboard to interact.');
                wrapper.appendChild(spinner);
                wrapper.appendChild(mv);
                preview.appendChild(wrapper);
                // ensure newly created preview is observed for lazy-loading
                observeModelViewers(preview);
                    // Hide spinner when model-viewer finishes loading (admin)
                    document.addEventListener('DOMContentLoaded', function() {
                        function hideAdminSpinner(e) {
                            const mv = e.target;
                            const spinner = mv.parentElement && mv.parentElement.querySelector('.admin-model-spinner');
                            if (spinner) spinner.style.display = 'none';
                        }
                        document.querySelectorAll('model-viewer').forEach(mv => {
                            mv.addEventListener('load', hideAdminSpinner);
                            mv.addEventListener('error', hideAdminSpinner);
                        });
                        // For dynamically added model-viewers
                        const observer = new MutationObserver(() => {
                            document.querySelectorAll('model-viewer').forEach(mv => {
                                mv.removeEventListener('load', hideAdminSpinner);
                                mv.removeEventListener('error', hideAdminSpinner);
                                mv.addEventListener('load', hideAdminSpinner);
                                mv.addEventListener('error', hideAdminSpinner);
                            });
                        });
                        observer.observe(document.body, { childList: true, subtree: true });
                    });
            } else if (model.thumbnail_url) {
                const img = document.createElement('img');
                img.src = model.thumbnail_url;
                img.alt = model.name;
                img.style.width = '100%';
                preview.appendChild(img);
            }

            modal.style.display = 'flex';
        }

        document.getElementById('cancelEdit').addEventListener('click', function() {
            document.getElementById('editModal').style.display = 'none';
        });

        document.getElementById('editForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const payload = {
                id: parseInt(form.id.value, 10),
                name: form.name.value,
                description: form.description.value,
                category_id: parseInt(form.category_id.value, 10) || null,
                price: parseFloat(form.price.value) || 0
            };

            fetch(API_BASE + '/models.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer demo-token-123' },
                body: JSON.stringify(payload)
            })
            .then(r => r.json())
            .then(resp => {
                if (resp.success) {
                    document.getElementById('editModal').style.display = 'none';
                    loadRecentModels();
                } else {
                    alert('Update failed: ' + (resp.message || 'unknown'));
                }
            })
            .catch(err => alert('Update failed'));
        });
        
        
    </script>
</body>
</html>