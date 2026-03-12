<section>
  <h1 class="page-title">Customers Management</h1>
  <p class="page-subtitle">Manage customer information and credit accounts</p>

  <div class="stats-grid cols-3">
    <article class="section-card stat-card">
      <div class="stat-head"><span class="stat-icon" style="background:#3b82f6"><i class="fa-solid fa-phone"></i></span> Total Customers</div>
      <div class="stat-value">5</div>
    </article>
    <article class="section-card stat-card">
      <div class="stat-head"><span class="stat-icon" style="background:#f43f5e"><i class="fa-solid fa-dollar-sign"></i></span> Total Outstanding</div>
      <div class="stat-value">₦50,700</div>
    </article>
    <article class="section-card stat-card">
      <div class="stat-head"><span class="stat-icon" style="background:#f97316"><i class="fa-solid fa-money-bill"></i></span> Customers with Debt</div>
      <div class="stat-value">4</div>
    </article>
  </div>

  <div class="toolbar" style="margin-top:18px;">
    <input class="input" placeholder="Search customers by name, phone, or ID...">
    <button class="btn primary" data-open-modal="addCustomerModal"><i class="fa-solid fa-plus"></i> Add Customer</button>
  </div>

  <section class="section-card data-table">
    <table>
      <thead>
        <tr>
          <th>Customer ID</th><th>Customer Name</th><th>Phone Number</th><th>Address</th><th>Outstanding Balance</th><th>Credit Limit</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>CUST-001</td><td>Musa Ibrahim</td><td>+234 803 111 2222</td><td>No. 12 Kofar Ruwa, Kano</td><td style="color:#f00;">₦15,000</td><td>₦50,000</td>
          <td><div class="actions"><a class="action-btn" href="?page=customer_ledger"><i class="fa-regular fa-eye"></i> Ledger</a><button class="action-btn gray"><i class="fa-regular fa-pen-to-square"></i> Edit</button><button class="action-btn success" data-open-modal="recordPaymentModal"><i class="fa-regular fa-credit-card"></i> Pay</button></div></td>
        </tr>
        <tr>
          <td>CUST-002</td><td>Fatima Yusuf</td><td>+234 805 333 4444</td><td>No. 45 France Road, Sabon Gari, Kano</td><td style="color:#f00;">₦8,500</td><td>₦30,000</td>
          <td><div class="actions"><a class="action-btn" href="?page=customer_ledger"><i class="fa-regular fa-eye"></i> Ledger</a><button class="action-btn gray"><i class="fa-regular fa-pen-to-square"></i> Edit</button><button class="action-btn success" data-open-modal="recordPaymentModal"><i class="fa-regular fa-credit-card"></i> Pay</button></div></td>
        </tr>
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
  <div class="form-group"><label>Payment Amount (₦)</label><input class="input" value="1000"></div>
  <div class="form-group"><label>Payment Method</label><input class="input"></div>
  <div class="summary-box" style="margin-top:12px;color:#1e3a8a;border-color:#bfd4ff;background:#eff6ff;">New Balance: <strong>₦14,000</strong></div>
  <div class="form-actions"><button class="btn" data-close-modal>Cancel</button><button class="btn success">Record Payment</button></div>
</div>

<div id="addCustomerModal" class="modal hidden">
  <div class="modal-header"><h3>Add New Customer</h3><button class="close-modal" data-close-modal>&times;</button></div>
  <div class="form-group"><label>Customer Name</label><input class="input" placeholder="Enter customer name"></div>
  <div class="form-group"><label>Phone Number</label><input class="input" placeholder="+234 800 000 0000"></div>
  <div class="form-group"><label>Address</label><textarea class="input" rows="3" placeholder="Enter customer address"></textarea></div>
  <div class="form-group"><label>Credit Limit (₦)</label><input class="input" value="0"></div>
  <div class="form-actions"><button class="btn" data-close-modal>Cancel</button><button class="btn primary">Add Customer</button></div>
</div>
