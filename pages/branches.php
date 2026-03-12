<section>
  <h1 class="page-title">Branch Management</h1>
  <p class="page-subtitle">Manage all store branches across Nigeria</p>

  <div class="stats-grid cols-3">
    <article class="section-card stat-card">
      <div class="stat-head">
        <span class="stat-icon" style="background:#3b82f6">
          <i class="fa-regular fa-building"></i>
        </span>
        Total Branches
      </div>
      <div class="stat-value">5</div>
    </article>

    <article class="section-card stat-card">
      <div class="stat-head">
        <span class="stat-icon" style="background:#22c55e">
          <i class="fa-regular fa-building"></i>
        </span>
        Active Branches
      </div>
      <div class="stat-value">4</div>
    </article>

    <article class="section-card stat-card">
      <div class="stat-head">
        <span class="stat-icon" style="background:#f97316">
          <i class="fa-solid fa-location-dot"></i>
        </span>
        Cities
      </div>
      <div class="stat-value">4</div>
    </article>
  </div>

  <div class="toolbar" style="margin-top:18px;">
    <input class="input" placeholder="Search branches by name, city, or ID...">
    <button class="btn primary" data-open-modal="addBranchModal">
      <i class="fa-solid fa-plus"></i> Add Branch
    </button>
  </div>

  <section class="section-card data-table">
    <table>
      <thead>
        <tr>
          <th>Branch ID</th>
          <th>Branch Name</th>
          <th>City</th>
          <th>Address</th>
          <th>Manager</th>
          <th>Status</th>
        </tr>
      </thead>

      <tbody>
        <tr>
          <td>BR-001</td>
          <td>Bappi Stores Kano - Bata</td>
          <td><i class="fa-solid fa-location-dot" style="color:#98a2b3;"></i> Kano</td>
          <td>No. 4 Nakowa Plaza, Behind Glo Office</td>
          <td>Aliyu Mahmoud</td>
          <td><span class="badge success">Active</span></td>
        </tr>

        <tr>
          <td>BR-002</td>
          <td>Bappi Stores Kano - Hauwa Marshal</td>
          <td><i class="fa-solid fa-location-dot" style="color:#98a2b3;"></i> Kano</td>
          <td>No. 80 Hauwa Marshal Behind Mallam Qato</td>
          <td>Fatima Yusuf</td>
          <td><span class="badge success">Active</span></td>
        </tr>
      </tbody>
    </table>
  </section>
</section>

<div id="addBranchModal" class="modal hidden">
  <div class="modal-header">
    <h3>Add New Branch</h3>
    <button class="close-modal" data-close-modal>&times;</button>
  </div>

  <div class="form-group">
    <label>Branch Name</label>
    <input class="input" placeholder="e.g., Bappi Stores Kaduna - Central">
  </div>

  <div class="form-group">
    <label>City</label>
    <input class="input" placeholder="e.g., Kaduna">
  </div>

  <div class="form-group">
    <label>Address</label>
    <textarea rows="3" class="input" placeholder="Enter branch address"></textarea>
  </div>

  <div class="form-group">
    <label>Manager Name</label>
    <input class="input" placeholder="Enter manager name">
  </div>

  <div class="form-group">
    <label>Phone Number</label>
    <input class="input" placeholder="+234 800 000 0000">
  </div>

  <div class="form-group">
    <label>Status</label>
    <input class="input">
  </div>

  <div class="form-actions">
    <button class="btn" data-close-modal>Cancel</button>
    <button class="btn primary">Add Branch</button>
  </div>
</div>