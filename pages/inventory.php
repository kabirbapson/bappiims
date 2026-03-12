<section>
  <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;">
    <div>
      <h1 class="page-title">Inventory Management</h1>
      <p class="page-subtitle">Track and manage stock levels</p>
    </div>
    <button class="btn primary" data-open-modal="inventoryModal"><i class="fa-solid fa-plus"></i> Add Inventory Stock</button>
  </div>

  <section class="data-table">
    <table>
      <thead><tr><th>Product</th><th>Current Stock</th><th>Stock Added</th><th>Supplier</th><th>Date</th><th>Branch</th></tr></thead>
      <tbody>
      <tr><td>Coca Cola 50cl</td><td><span class="badge success">450 units</span></td><td>+200</td><td>NBC Bottling</td><td>3/10/2026</td><td>Kano - Bata</td></tr>
      <tr><td>Fanta 50cl</td><td><span class="badge success">380 units</span></td><td>+150</td><td>NBC Bottling</td><td>3/10/2026</td><td>Kano - Bata</td></tr>
      <tr><td>Sprite 50cl</td><td><span class="badge success">350 units</span></td><td>+100</td><td>NBC Bottling</td><td>3/9/2026</td><td>Kano - Bata</td></tr>
      </tbody>
    </table>
  </section>
</section>

<div id="inventoryModal" class="modal hidden">
  <div class="modal-header">
    <h3>Add Inventory Stock</h3>
    <button class="close-modal" data-close-modal>&times;</button>
  </div>
  <div class="form-grid" style="margin-top:8px">
    <div class="form-group full"><label>Product</label><input class="input"></div>
    <div class="form-group full"><label>Stock to Add</label><input class="input" value="100"></div>
    <div class="form-group full"><label>Supplier</label><input class="input" placeholder="e.g., NBC Bottling"></div>
    <div class="form-group full"><label>Branch</label><input class="input"></div>
  </div>
  <div class="form-actions">
    <button class="btn primary">Add Stock</button>
    <button class="btn" data-close-modal>Cancel</button>
  </div>
</div>
