<section>
  <h1 class="page-title">Point of Sale</h1>
  <div class="toolbar" style="margin-top:10px; margin-bottom:24px;">
    <input class="input" placeholder="Customer (Optional for Credit Sales)">
    <button class="btn success"><i class="fa-regular fa-user"></i> New Customer</button>
  </div>

  <section class="pos-layout">
    <div class="products-grid">
      <article class="product-card" data-open-modal="cartModal"><div class="product-emoji">🥤</div><div class="product-name">Coca Cola</div><div class="product-price">₦200</div></article>
      <article class="product-card" data-open-modal="cartModal"><div class="product-emoji">🥤</div><div class="product-name">Fanta</div><div class="product-price">₦200</div></article>
      <article class="product-card" data-open-modal="cartModal"><div class="product-emoji">🥤</div><div class="product-name">Sprite</div><div class="product-price">₦200</div></article>
      <article class="product-card" data-open-modal="cartModal"><div class="product-emoji">🥤</div><div class="product-name">Limca</div><div class="product-price">₦180</div></article>
      <article class="product-card" data-open-modal="cartModal"><div class="product-emoji">🥤</div><div class="product-name">Pepsi</div><div class="product-price">₦200</div></article>
      <article class="product-card" data-open-modal="cartModal"><div class="product-emoji">💧</div><div class="product-name">Bottled Water</div><div class="product-price">₦120</div></article>
    </div>

    <aside class="order-summary">
      <h3 style="font-size:48px;margin:8px 0 16px">Current Order</h3>
      <div class="summary-row"><span>Subtotal</span><strong>₦0</strong></div>
      <div class="summary-row"><span>Discount</span><input class="input" style="width:130px;padding:6px 8px" value="0"></div>
      <div class="summary-row total"><span>Total Amount</span><strong>₦0</strong></div>
      <hr style="border:none;border-top:1px solid #e2e8f0">
      <div class="form-group"><label>Payment Method</label><input class="input"></div>
      <div class="form-group"><label>Amount Paid (₦)</label><input class="input" value="0"></div>
      <button class="btn primary" style="width:100%;margin-top:10px" data-open-modal="receiptModal">Complete Sale</button>
    </aside>
  </section>
</section>

<div id="cartModal" class="modal hidden">
  <div class="modal-header"><h3>Add to Cart</h3><button class="close-modal" data-close-modal>&times;</button></div>
  <div class="form-group full"><label>Quantity</label><input class="input" value="100"></div>
  <p style="font-size:28px;color:#6b7280">Total: ₦20,000</p>
  <div class="form-actions"><button class="btn" data-close-modal>Cancel</button><button class="btn primary" data-close-modal>Add to Cart</button></div>
</div>

<div id="receiptModal" class="modal hidden">
  <div style="text-align:center">
    <div class="logo-box" style="margin:0 auto 12px"><i class="fa-regular fa-window-restore"></i></div>
    <h3 style="font-size:44px;margin:0">Bappi Stores Kano</h3>
    <p style="margin:6px 0;color:#6b7280;font-size:26px">Receipt #RCP-9832</p>
    <p style="margin:0 0 14px;color:#6b7280;font-size:26px">Sprite x100 • 3/11/2026, 11:53 PM</p>
  </div>
  <hr style="border:none;border-top:1px solid #e5e7eb">
  <div class="summary-row"><span>Subtotal</span><strong>₦20,000</strong></div>
  <div class="summary-row total"><span>Total Amount</span><strong>₦20,000</strong></div>
  <div class="summary-row"><span style="color:#16a34a">Amount Paid</span><strong style="color:#16a34a">₦20,000</strong></div>
  <div class="summary-row"><span>Payment Method</span><span>Cash</span></div>
  <div class="form-actions"><button class="btn primary">Print Receipt</button><button class="btn" data-close-modal>Close</button></div>
</div>
