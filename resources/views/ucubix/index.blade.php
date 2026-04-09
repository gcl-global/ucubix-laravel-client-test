<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>UCubix Laravel Client Test</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f5f5; color: #333; display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 420px; min-width: 420px; background: #fff; border-right: 1px solid #ddd; overflow-y: auto; padding: 20px; }
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .toolbar { background: #1a1a2e; color: #fff; padding: 10px 20px; display: flex; align-items: center; gap: 15px; font-size: 0.85em; }
        .toolbar .endpoint-tag { background: #0f3460; padding: 4px 10px; border-radius: 4px; font-family: monospace; }
        .toolbar .type-tag { color: #8be9fd; font-family: monospace; }
        .toolbar .rate-limit { margin-left: auto; color: #aaa; }
        .result-area { flex: 1; overflow: auto; padding: 0; }
        .result-box { background: #1e1e1e; color: #d4d4d4; padding: 20px; font-family: 'Fira Code', Consolas, monospace; font-size: 0.85em; line-height: 1.6; white-space: pre-wrap; word-break: break-word; min-height: 100%; }
        .result-box .key { color: #9cdcfe; }
        .result-box .str { color: #ce9178; }
        .result-box .num { color: #b5cea8; }
        .result-box .bool { color: #569cd6; }
        .result-box .null { color: #569cd6; }
        .empty-state { display: flex; align-items: center; justify-content: center; height: 100%; color: #888; font-size: 1.1em; }
        .error-box { background: #2d1b1b; color: #f5c6cb; padding: 20px; min-height: 100%; font-family: monospace; font-size: 0.9em; line-height: 1.6; }
        .error-box .error-type { color: #ff6b6b; font-weight: bold; font-size: 1.1em; margin-bottom: 10px; }
        .loading { display: none; align-items: center; justify-content: center; height: 100%; color: #888; }
        .loading.active { display: flex; }
        .spinner { border: 3px solid #333; border-top: 3px solid #0f3460; border-radius: 50%; width: 30px; height: 30px; animation: spin 0.8s linear infinite; margin-right: 10px; }
        @keyframes spin { to { transform: rotate(360deg); } }

        h1 { font-size: 1.3em; color: #1a1a2e; margin-bottom: 15px; }
        h2 { font-size: 1em; color: #16213e; border-bottom: 2px solid #0f3460; padding-bottom: 4px; margin: 20px 0 8px; }
        h3 { font-size: 0.9em; color: #333; margin: 10px 0 6px; }
        .section { background: #f9f9f9; border: 1px solid #eee; border-radius: 6px; padding: 12px; margin-bottom: 8px; }
        .section:hover { border-color: #0f3460; }
        form { display: flex; flex-wrap: wrap; gap: 6px; align-items: flex-end; }
        .field { display: flex; flex-direction: column; }
        label { font-size: 0.75em; color: #666; margin-bottom: 2px; }
        input[type="text"], input[type="number"], textarea, select {
            padding: 5px 8px; border: 1px solid #ddd; border-radius: 3px; font-size: 0.82em; min-width: 120px;
        }
        input:focus, textarea:focus { outline: none; border-color: #0f3460; }
        textarea { min-height: 60px; font-family: monospace; font-size: 0.8em; }
        button {
            padding: 5px 14px; background: #0f3460; color: #fff; border: none; border-radius: 3px;
            cursor: pointer; font-size: 0.82em; white-space: nowrap;
        }
        button:hover { background: #16213e; }
        button:disabled { background: #999; cursor: wait; }
        .btn-danger { background: #c0392b; }
        .btn-danger:hover { background: #96281b; }
        .btn-warning { background: #d4a017; }
        .btn-warning:hover { background: #b8860b; }
        .hint { font-size: 0.7em; color: #aaa; margin-top: 1px; }
        .sub-row { display: flex; flex-wrap: wrap; gap: 6px; align-items: flex-end; margin-bottom: 6px; padding: 6px; background: #fff; border-radius: 4px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h1>UCubix API Explorer</h1>

    {{-- General Info --}}
    <h2>General Info</h2>
    <div class="section">
        <form data-url="/api/organisation" data-method="GET">
            <button type="submit">Get Organisation</button>
        </form>
    </div>

    {{-- Products --}}
    <h2>Products</h2>
    <div class="section">
        <h3>List Products</h3>
        <form data-url="/api/products" data-method="GET">
            <div class="field">
                <label>filter[search]</label>
                <input type="text" name="filter_search" placeholder="keyword">
                <div class="hint">Search by name</div>
            </div>
            <div class="field">
                <label>filter[category]</label>
                <input type="text" name="filter_category" placeholder="category uuid">
            </div>
            <div class="field">
                <label>filter[publisher]</label>
                <input type="text" name="filter_publisher" placeholder="publisher uuid">
            </div>
            <div class="field">
                <label>filter[developer]</label>
                <input type="text" name="filter_developer" placeholder="developer uuid">
            </div>
            <div class="field">
                <label>filter[franchise]</label>
                <input type="text" name="filter_franchise" placeholder="franchise uuid">
            </div>
            <div class="field">
                <label>filter[platform]</label>
                <input type="text" name="filter_platform" placeholder="platform uuid">
            </div>
            <div class="field">
                <label>page</label>
                <input type="number" name="page" value="1" min="1" style="width:55px;">
            </div>
            <div class="field">
                <label>per_page</label>
                <input type="number" name="per_page" value="15" min="1" max="100" style="width:55px;">
            </div>
            <div class="field">
                <label>sort</label>
                <input type="text" name="sort" placeholder="name, -created_at" style="width:100px;">
            </div>
            <button type="submit">Send</button>
        </form>
    </div>

    <div class="section">
        <h3>Single Product</h3>
        <form data-url="/api/product" data-method="GET">
            <div class="field">
                <label>Product UUID *</label>
                <input type="text" name="id" required placeholder="uuid" style="width:220px;">
            </div>
            <button type="submit">Send</button>
        </form>
    </div>

    <div class="section">
        <h3>Product Sub-resources</h3>
        @foreach([
            ['/api/product-photos', 'Photos'],
            ['/api/product-screenshots', 'Screenshots'],
            ['/api/product-categories', 'Categories'],
            ['/api/product-publishers', 'Publishers'],
            ['/api/product-platforms', 'Platforms'],
            ['/api/product-franchises', 'Franchises'],
            ['/api/product-developers', 'Developers'],
        ] as [$url, $label])
        <form data-url="{{ $url }}" data-method="GET" class="sub-row">
            <div class="field">
                <label>Product UUID *</label>
                <input type="text" name="id" required placeholder="uuid" style="width:140px;">
            </div>
            <div class="field">
                <label>pg</label>
                <input type="number" name="page" value="1" min="1" style="width:45px;">
            </div>
            <div class="field">
                <label>pp</label>
                <input type="number" name="per_page" value="15" min="1" max="100" style="width:45px;">
            </div>
            <button type="submit">{{ $label }}</button>
        </form>
        @endforeach
    </div>

    {{-- Orders --}}
    <h2>Orders</h2>
    <div class="section">
        <h3>List Orders</h3>
        <form data-url="/api/orders" data-method="GET">
            <div class="field">
                <label>filter[code]</label>
                <input type="text" name="filter_code" placeholder="order code">
            </div>
            <div class="field">
                <label>filter[ext_ref]</label>
                <input type="text" name="filter_external_reference" placeholder="external ref">
            </div>
            <div class="field">
                <label>page</label>
                <input type="number" name="page" value="1" min="1" style="width:60px;">
            </div>
            <div class="field">
                <label>per_page</label>
                <input type="number" name="per_page" value="15" min="1" max="100" style="width:60px;">
            </div>
            <div class="field">
                <label>sort</label>
                <input type="text" name="sort" value="-order_date" style="width:100px;">
            </div>
            <button type="submit">Send</button>
        </form>
    </div>

    <div class="section">
        <h3>Single Order</h3>
        <form data-url="/api/order" data-method="GET">
            <div class="field">
                <label>Order UUID *</label>
                <input type="text" name="id" required placeholder="uuid" style="width:220px;">
            </div>
            <button type="submit">Send</button>
        </form>
    </div>

    <div class="section">
        <h3>Order Items</h3>
        <form data-url="/api/order-items" data-method="GET">
            <div class="field">
                <label>Order UUID *</label>
                <input type="text" name="order_id" required placeholder="uuid" style="width:180px;">
            </div>
            <div class="field">
                <label>pg</label>
                <input type="number" name="page" value="1" min="1" style="width:45px;">
            </div>
            <div class="field">
                <label>pp</label>
                <input type="number" name="per_page" value="15" min="1" max="100" style="width:45px;">
            </div>
            <button type="submit">Send</button>
        </form>
    </div>

    <div class="section">
        <h3>Create Order</h3>
        <form data-url="/api/create-order" data-method="POST">
            <div class="field">
                <label>Product UUID *</label>
                <input type="text" name="product_uuid" required placeholder="uuid" style="width:160px;">
            </div>
            <div class="field">
                <label>Qty *</label>
                <input type="number" name="quantity" value="1" min="1" style="width:50px;">
            </div>
            <div class="field">
                <label>Region *</label>
                <input type="text" name="region_code" required placeholder="EU, NA" style="width:70px;">
                <div class="hint">EU, NA, LATAM, GLOBAL</div>
            </div>
            <div class="field">
                <label>Country</label>
                <input type="text" name="country_code" placeholder="DE, US" style="width:55px;">
                <div class="hint">ISO alpha-2</div>
            </div>
            <button type="submit" class="btn-warning">Create</button>
        </form>
    </div>

    <div class="section">
        <h3>Update Order</h3>
        <form data-url="/api/update-order" data-method="POST">
            <div class="field">
                <label>Order UUID *</label>
                <input type="text" name="id" required placeholder="uuid" style="width:200px;">
            </div>
            <div class="field">
                <label>Qty *</label>
                <input type="number" name="quantity" required min="1" style="width:60px;">
            </div>
            <button type="submit" class="btn-warning">Update</button>
        </form>
    </div>

    <div class="section">
        <h3>Cancel Order</h3>
        <form data-url="/api/cancel-order" data-method="POST">
            <div class="field">
                <label>Order UUID *</label>
                <input type="text" name="id" required placeholder="uuid" style="width:220px;">
            </div>
            <button type="submit" class="btn-danger">Cancel</button>
        </form>
    </div>

    {{-- License Keys --}}
    <h2>License Keys</h2>
    <div class="section">
        <h3>Single License Key</h3>
        <form data-url="/api/license-key" data-method="GET">
            <div class="field">
                <label>License Key UUID *</label>
                <input type="text" name="id" required placeholder="uuid" style="width:220px;">
            </div>
            <button type="submit">Send</button>
        </form>
    </div>

    <div class="section">
        <h3>Bulk License Keys</h3>
        <form data-url="/api/bulk-license-keys" data-method="POST">
            <div class="field" style="flex:1;">
                <label>UUIDs * (one per line, max 1000)</label>
                <textarea name="ids" required placeholder="uuid-1&#10;uuid-2&#10;uuid-3"></textarea>
            </div>
            <button type="submit">Send</button>
        </form>
    </div>

    {{-- Dictionaries --}}
    <h2>Catalog Dictionaries</h2>
    @foreach([
        ['/api/categories', 'Categories'],
        ['/api/publishers', 'Publishers'],
        ['/api/platforms', 'Platforms'],
        ['/api/developers', 'Developers'],
        ['/api/franchises', 'Franchises'],
    ] as [$url, $label])
    <div class="section">
        <form data-url="{{ $url }}" data-method="GET">
            <div class="field">
                <label>page</label>
                <input type="number" name="page" value="1" min="1" style="width:55px;">
            </div>
            <div class="field">
                <label>per_page</label>
                <input type="number" name="per_page" value="15" min="1" max="100" style="width:55px;">
            </div>
            <div class="field">
                <label>sort</label>
                <input type="text" name="sort" placeholder="name, -name" style="width:100px;">
            </div>
            <button type="submit">{{ $label }}</button>
        </form>
    </div>
    @endforeach

    {{-- Rate Limit Testing --}}
    <h2>Rate Limit Testing</h2>
    <p style="font-size:0.8em; color:#888; margin-bottom:8px;">All settings apply within one request (in-process). Each form submit = fresh client.</p>

    <div class="section">
        <h3>Burst Test</h3>
        <form data-url="/api/rate-limit/burst" data-method="POST">
            <div class="field">
                <label>Requests *</label>
                <input type="number" name="count" value="5" min="1" max="200" style="width:55px;">
                <div class="hint">1-200 real API calls</div>
            </div>
            <div class="field">
                <label>RPM override</label>
                <input type="number" name="rpm" placeholder="100" min="0" max="1000" style="width:65px;">
                <div class="hint">Empty=default(100), 0=off</div>
            </div>
            <div class="field">
                <label>Max 429 retry</label>
                <input type="number" name="max_retry" placeholder="3" min="0" max="10" style="width:50px;">
                <div class="hint">Empty=default(3)</div>
            </div>
            <button type="submit" class="btn-warning">Run Burst</button>
        </form>
        <div class="hint" style="margin-top:4px;">Shows: config applied, timing per request, throttle delays, server remaining, window state</div>
    </div>
</div>

<div class="main">
    <div class="toolbar" id="toolbar">
        <span>Response</span>
        <span class="endpoint-tag" id="tb-endpoint">-</span>
        <span class="type-tag" id="tb-type"></span>
        <span class="rate-limit" id="tb-rate"></span>
    </div>
    <div class="result-area" id="result-area">
        <div class="empty-state" id="empty-state">Select an endpoint from the sidebar to begin</div>
        <div class="loading" id="loading"><div class="spinner"></div> Loading...</div>
        <div class="result-box" id="result-box" style="display:none;"></div>
        <div class="error-box" id="error-box" style="display:none;"></div>
    </div>
</div>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function syntaxHighlight(json) {
    if (typeof json !== 'string') json = JSON.stringify(json, null, 2);
    json = json.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    return json.replace(
        /("(\\u[a-fA-F0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g,
        function (match) {
            let cls = 'num';
            if (/^"/.test(match)) {
                cls = /:$/.test(match) ? 'key' : 'str';
            } else if (/true|false/.test(match)) {
                cls = 'bool';
            } else if (/null/.test(match)) {
                cls = 'null';
            }
            return '<span class="' + cls + '">' + match + '</span>';
        }
    );
}

function showLoading() {
    document.getElementById('empty-state').style.display = 'none';
    document.getElementById('result-box').style.display = 'none';
    document.getElementById('error-box').style.display = 'none';
    document.getElementById('loading').classList.add('active');
}

function showResult(data) {
    document.getElementById('loading').classList.remove('active');
    document.getElementById('tb-endpoint').textContent = 'Ucubix::' + data.endpoint;
    document.getElementById('tb-type').textContent = data.type || '';

    if (data.rate_limit && data.rate_limit.remaining !== null) {
        document.getElementById('tb-rate').textContent = 'Rate: ' + data.rate_limit.remaining + '/' + data.rate_limit.limit;
    } else {
        document.getElementById('tb-rate').textContent = '';
    }

    const box = document.getElementById('result-box');
    box.innerHTML = syntaxHighlight(data.data);
    box.style.display = 'block';
}

function showError(data) {
    document.getElementById('loading').classList.remove('active');
    document.getElementById('tb-endpoint').textContent = 'Ucubix::' + (data.endpoint || '?');
    document.getElementById('tb-type').textContent = '';
    document.getElementById('tb-rate').textContent = '';

    const box = document.getElementById('error-box');
    box.innerHTML = '<div class="error-type">' + (data.error_type || 'Error') + '</div>'
        + '<div>' + (data.error_message || 'Unknown error') + '</div>'
        + (data.error_detail ? '<div style="margin-top:10px;opacity:0.7;">Detail: ' + data.error_detail + '</div>' : '');
    box.style.display = 'block';
}

document.querySelectorAll('form[data-url]').forEach(form => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const url = form.dataset.url;
        const method = form.dataset.method;
        const formData = new FormData(form);
        const btn = form.querySelector('button[type="submit"]');

        btn.disabled = true;
        showLoading();

        try {
            let response;
            if (method === 'GET') {
                const params = new URLSearchParams();
                formData.forEach((v, k) => { if (v) params.append(k, v); });
                response = await fetch(url + '?' + params.toString(), {
                    headers: { 'Accept': 'application/json' },
                });
            } else {
                response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(Object.fromEntries(formData)),
                });
            }

            const data = await response.json();

            if (data.success) {
                showResult(data);
            } else {
                showError(data);
            }
        } catch (err) {
            showError({ error_type: 'Network Error', error_message: err.message });
        } finally {
            btn.disabled = false;
        }
    });
});
</script>
</body>
</html>
