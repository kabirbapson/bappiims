<section>
  <a class="back-link" href="?page=customers"><i class="fa-solid fa-arrow-left"></i> Back to Customers</a>
  <div class="inline-top">
    <div>
      <h1 class="page-title">Customer Ledger</h1>
      <p class="page-subtitle" style="margin-bottom:0;">Musa Ibrahim - CUST-001</p>
      <p style="margin-top:6px;color:#667085;">+234 803 111 2222</p>
    </div>
    <div style="display:flex; gap:12px; align-items:center;">
      <button class="btn outline"><i class="fa-solid fa-download"></i> Export</button>
      <button class="btn success" data-open-modal="recordPaymentModal">Record Payment</button>
    </div>
  </div>

  <div class="stats-grid cols-3" style="margin-top:20px;">
    <article class="section-card stat-card"><div class="stat-head">Total Purchases (Debit)</div><div class="stat-value">₦43,000</div></article>
    <article class="section-card stat-card"><div class="stat-head">Total Payments (Credit)</div><div class="stat-value" style="color:#00a63e;">₦28,000</div></article>
    <article class="section-card stat-card"><div class="stat-head">Current Balance</div><div class="stat-value" style="color:#f00;">₦15,000</div></article>
  </div>

  <section class="section-card data-table">
    <div style="padding:20px 22px; border-bottom:1px solid #e5e7eb; font-size:22px; font-weight:600;">Transaction History</div>
    <table>
      <thead><tr><th>Date</th><th>Description</th><th>Debit (Purchases)</th><th>Credit (Payments)</th><th>Balance</th></tr></thead>
      <tbody>
        <tr><td>Mar 1, 2026</td><td><span class="badge danger-soft">Purchase</span> Purchase - Invoice #INV-145</td><td style="color:#f00;">₦25,000</td><td style="color:#98a2b3;">-</td><td style="color:#f00;">₦25,000</td></tr>
        <tr><td>Mar 3, 2026</td><td><span class="badge success">Payment</span> Payment Received - Cash</td><td style="color:#98a2b3;">-</td><td style="color:#00a63e;">₦10,000</td><td style="color:#f00;">₦15,000</td></tr>
      </tbody>
    </table>
  </section>
</section>

<div id="recordPaymentModal" class="modal hidden">
  <div class="modal-header"><h3>Record Payment</h3><button class="close-modal" data-close-modal>&times;</button></div>
  <div class="summary-box">
    <div class="summary-line"><span>Customer:</span><strong>Musa Ibrahim</strong></div>
    <div class="summary-line"><span>Current Balance:</span><strong style="color:#f00;">₦15,000</strong></div>
  </div>
  <div class="form-group"><label>Payment Amount (₦)</label><input class="input" value="0"></div>
  <div class="form-group"><label>Payment Method</label><input class="input"></div>
  <div class="form-actions"><button class="btn" data-close-modal>Cancel</button><button class="btn success">Record Payment</button></div>
</div>
