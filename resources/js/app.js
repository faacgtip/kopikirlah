import {
    filterCatalogJson,
    calculateCartJson,
    evaluateCuppingJson,
} from './scala/main.js';

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function initCatalogScala() {
    const root = document.getElementById('catalog-scala-root');
    const dataEl = document.getElementById('catalog-scala-data');
    const form = document.getElementById('catalog-filter-form');
    const grid = document.getElementById('catalog-product-grid');
    const countLabel = document.getElementById('catalog-count-label');

    if (!root || !dataEl || !form || !grid) return;

    const products = JSON.parse(dataEl.textContent || '[]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const cartAddUrl = root.dataset.cartAddUrl || '/cart/add';
    const fallbackImg = root.dataset.fallbackImg || '/assets/images/products/kopikirlah-product-mockup.jpg';

    const readCriteria = () => ({
        q: form.querySelector('[name="q"]')?.value || '',
        origin: form.querySelector('[name="origin"]')?.value || '',
        region_id: form.querySelector('[name="region_id"]')?.value || '',
        grade: form.querySelector('[name="grade"]')?.value || '',
        roast: form.querySelector('[name="roast"]')?.value || '',
        sort: form.querySelector('[name="sort"]')?.value || 'cupping_desc',
    });

    const renderCatalog = () => {
        const criteria = readCriteria();
        const filtered = JSON.parse(filterCatalogJson(JSON.stringify(products), JSON.stringify(criteria)));

        if (countLabel) {
            countLabel.textContent = `Ditemukan ${filtered.length} Produk`;
        }

        if (filtered.length === 0) {
            grid.className = '';
            grid.innerHTML = `
                <div style="background:var(--white); padding:50px; text-align:center; border-radius:var(--radius-md); border:1.5px solid var(--cream);">
                    <i class="fas fa-coffee" style="font-size:3rem; color:var(--cream); margin-bottom:14px;"></i>
                    <h3 style="color:var(--primary); margin-bottom:8px;">Kopi Tidak Ditemukan</h3>
                    <p style="color:var(--slate); font-size:0.9rem;">Coba ubah kata kunci pencarian atau reset filter yang dipilih.</p>
                </div>
            `;
            return;
        }

        grid.className = 'product-grid';
        grid.innerHTML = filtered.map((p) => `
            <div class="product-card">
                <a href="${escapeHtml(p.detail_url)}" class="card-img-wrap" style="display:block;">
                    <span class="badge-grade grade-${escapeHtml(p.grade)}">${escapeHtml(p.grade)}</span>
                    <img src="${escapeHtml(p.image_url)}" alt="${escapeHtml(p.name)}" class="card-img" onerror="this.src='${escapeHtml(fallbackImg)}'">
                </a>
                <div class="card-body">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:6px; flex-wrap:wrap; margin-bottom:4px;">
                        <span class="card-origin"><i class="fas fa-map-marker-alt"></i> ${escapeHtml(p.origin)}</span>
                        ${p.has_ig ? `<span class="badge-ig" title="${escapeHtml(p.idg_number)}"><i class="fas fa-certificate"></i> IG</span>` : ''}
                    </div>
                    <h3 class="card-title"><a href="${escapeHtml(p.detail_url)}">${escapeHtml(p.name)}</a></h3>
                    <div class="card-meta">
                        <span>Roast: <strong>${escapeHtml(p.roast_level)}</strong></span> &bull;
                        <span>Cupping: <strong>${escapeHtml(p.cupping_score)}</strong> pts</span>
                        ${p.region_name ? `<div style="font-size:0.76rem; color:var(--slate); margin-top:2px;">${escapeHtml(p.coffee_type)} &bull; ${escapeHtml(p.province)}</div>` : ''}
                    </div>
                    <p style="font-size:0.83rem; color:var(--medium-brown); margin-bottom:14px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                        ${escapeHtml(p.description)}
                    </p>
                    <div class="card-price-row">
                        <div>
                            <span class="price-val">${escapeHtml(p.price_formatted)}</span>
                            <div class="stock-badge">
                                ${p.stock > 0 ? `Stok: ${p.stock} pcs (${p.size_gram}g)` : '<span style="color:#C0392B;">Stok Habis</span>'}
                            </div>
                        </div>
                        <div style="display:flex; gap:6px; align-items:center;">
                            <a href="${escapeHtml(p.detail_url)}" class="btn btn-outline btn-sm" title="Detail Produk"><i class="fas fa-eye"></i></a>
                            <form action="${escapeHtml(cartAddUrl)}" method="POST" style="margin:0;">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                <input type="hidden" name="product_id" value="${p.id}">
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" class="btn btn-primary btn-sm" ${p.stock <= 0 ? 'disabled' : ''}>
                                    <i class="fas fa-plus"></i> ${p.stock <= 0 ? 'Habis' : 'Keranjang'}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    };

    form.querySelectorAll('input, select').forEach((el) => {
        el.addEventListener('input', renderCatalog);
        el.addEventListener('change', renderCatalog);
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        renderCatalog();
    });

    const resetBtn = document.getElementById('catalog-reset-btn');
    if (resetBtn) {
        resetBtn.addEventListener('click', (e) => {
            e.preventDefault();
            form.reset();
            form.querySelector('[name="q"]').value = '';
            form.querySelector('[name="origin"]').value = '';
            form.querySelector('[name="region_id"]').value = '';
            form.querySelector('[name="grade"]').value = '';
            form.querySelector('[name="roast"]').value = '';
            form.querySelector('[name="sort"]').value = 'cupping_desc';
            renderCatalog();
        });
    }
}

function initCartScala() {
    const dataEl = document.getElementById('cart-scala-data');
    if (!dataEl) return;

    const config = JSON.parse(dataEl.textContent || '{}');
    const zoneSelect = document.getElementById('shipping_zone');
    const couponInput = document.getElementById('coupon_input');

    const recalculate = () => {
        const items = (config.items || []).map((item) => {
            const qtyEl = document.querySelector(`input[name="qty[${item.product_id}]"]`);
            const qty = qtyEl ? Math.max(0, parseInt(qtyEl.value || '0', 10) || 0) : item.qty;
            return { ...item, qty };
        });

        const zone = zoneSelect ? zoneSelect.value : config.shipping_zone;
        const rate = (config.shipping_rates && config.shipping_rates[zone]) || 15000;
        const couponCode = couponInput ? couponInput.value : '';

        const result = JSON.parse(calculateCartJson(JSON.stringify({
            items,
            coupons: config.coupons || [],
            coupon_code: couponCode,
            shipping_rate_per_kg: rate,
        })));

        const setText = (id, text) => {
            const el = document.getElementById(id);
            if (el) el.textContent = text;
        };

        setText('summary-subtotal', result.subtotal_formatted);
        setText('summary-shipping-label', `Ongkir (${result.total_weight_kg} kg - ${zone})`);
        setText('summary-shipping-val', result.shipping_cost_formatted);
        setText('summary-tax-val', result.tax_amount_formatted);
        setText('summary-grand-total', result.grand_total_formatted);

        const discRow = document.getElementById('summary-discount-row');
        if (discRow) {
            if (result.discount > 0) {
                discRow.style.display = 'flex';
                setText('summary-discount-label', `Diskon (${couponCode.trim().toUpperCase()})`);
                setText('summary-discount-val', `- ${result.discount_formatted}`);
            } else {
                discRow.style.display = 'none';
            }
        }

        const feedback = document.getElementById('coupon-scala-feedback');
        if (feedback) {
            if (result.coupon_error) {
                feedback.style.display = 'block';
                feedback.style.color = '#C0392B';
                feedback.textContent = result.coupon_error;
            } else if (result.coupon_message) {
                feedback.style.display = 'block';
                feedback.style.color = '#27AE60';
                feedback.textContent = result.coupon_message;
            } else {
                feedback.style.display = 'none';
                feedback.textContent = '';
            }
        }
    };

    document.querySelectorAll('input[name^="qty["]').forEach((el) => {
        el.addEventListener('input', recalculate);
        el.addEventListener('change', recalculate);
    });

    if (couponInput) {
        couponInput.addEventListener('input', recalculate);
    }

    if (zoneSelect) {
        zoneSelect.addEventListener('change', recalculate);
    }
}

function initCuppingSimulatorScala() {
    const root = document.getElementById('cupping-scala-simulator');
    if (!root) return;

    const fields = ['aroma', 'flavor', 'aftertaste', 'acidity', 'body', 'balance'];

    const evaluate = () => {
        const payload = {};
        fields.forEach((f) => {
            const el = document.getElementById(`sim-${f}`);
            payload[f] = el ? parseFloat(el.value || '0') : 0;
        });

        const res = JSON.parse(evaluateCuppingJson(JSON.stringify(payload)));
        const errBox = document.getElementById('sim-error-box');
        const scoreEl = document.getElementById('sim-total-score');
        const gradeEl = document.getElementById('sim-grade-badge');
        const noteEl = document.getElementById('sim-standard-note');
        const strongEl = document.getElementById('sim-strongest-attr');

        if (!res.ok) {
            if (errBox) {
                errBox.style.display = 'block';
                errBox.textContent = res.error;
            }
            if (scoreEl) scoreEl.textContent = '-';
            if (gradeEl) {
                gradeEl.textContent = 'Invalid';
                gradeEl.className = 'badge-grade';
            }
            return;
        }

        if (errBox) errBox.style.display = 'none';
        if (scoreEl) scoreEl.textContent = res.total_score.toFixed(1);
        if (gradeEl) {
            gradeEl.textContent = res.grade;
            gradeEl.className = `badge-grade grade-${res.grade}`;
        }
        if (noteEl) noteEl.textContent = res.standard_note;
        if (strongEl) strongEl.textContent = res.strongest_attribute;
    };

    fields.forEach((f) => {
        const el = document.getElementById(`sim-${f}`);
        if (el) {
            el.addEventListener('input', evaluate);
        }
    });

    evaluate();
}

document.addEventListener('DOMContentLoaded', () => {
    initCatalogScala();
    initCartScala();
    initCuppingSimulatorScala();
});
