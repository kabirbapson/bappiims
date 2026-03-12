<section>
  <h1 class="page-title">Stock Transfer</h1>
  <p class="page-subtitle">Manage inventory transfers between branches</p>

  <div class="stats-grid cols-3">
    <article class="section-card stat-card"><div class="stat-head"><span class="stat-icon" style="background:#3b82f6"><i class="fa-solid fa-cube"></i></span> Total Transfers</div><div class="stat-value">3</div></article>
    <article class="section-card stat-card"><div class="stat-head"><span class="stat-icon" style="background:#f97316"><i class="fa-solid fa-arrow-right"></i></span> Pending</div><div class="stat-value">1</div></article>
    <article class="section-card stat-card"><div class="stat-head"><span class="stat-icon" style="background:#eab308"><i class="fa-solid fa-arrow-right"></i></span> In Transit</div><div class="stat-value">1</div></article>
  </div>

  <div class="toolbar" style="margin-top:18px;">
    <input class="input" placeholder="Search transfers by product, branch, or ID...">
    <button class="btn primary" data-open-modal="createTransferModal"><i class="fa-solid fa-plus"></i> New Transfer</button>
  </div>

  <section class="section-card data-table">
    <table>
      <thead><tr><th>Transfer ID</th><th>Product</th><th>From Branch</th><th>To Branch</th><th>Quantity</th><th>Date</th><th>Status</th></tr></thead>
      <tbody>
        <tr><td>TRF-001</td><td>Coca Cola 50cl</td><td>Kano - Bata</td><td>Lagos - Ikeja</td><td>200 units</td><td>Mar 10, 2026</td><td><span class="badge success">Completed</span></td></tr>
        <tr><td>TRF-002</td><td>Fanta 50cl</td><td>Abuja - Wuse</td><td>Kano - Hauwa Marshal</td><td>150 units</td><td>Mar 11, 2026</td><td><span class="badge warning">In Transit</span></td></tr>
      </tbody>
    </table>
  </section>
</section>

<div id="createTransferModal" class="modal hidden">
  <div class="modal-header"><h3>Create Stock Transfer</h3><button class="close-modal" data-close-modal>&times;</button></div>
  <div class="form-group"><label>Product</label><input class="input"></div>
  <div class="form-group"><label>From Branch</label><input class="input"></div>
  <div class="form-group"><label>To Branch</label><input class="input"></div>
  <div class="form-group"><label>Quantity</label><input class="input" placeholder="Enter quantity"></div>
  <div class="form-group"><label>Transfer Date</label><input class="input"></div>
  <div class="form-actions"><button class="btn" data-close-modal>Cancel</button><button class="btn primary">Create Transfer</button></div>
</div>
