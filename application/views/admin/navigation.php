<?php $user = $this->db->get_where('users', array('id' => $this->session->userdata('user_id')))->row_array(); ?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="<?php echo base_url('assets/dist/img/AdminLTELogo.png') ?>" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?php echo base_url('assets/dist/img/avatar5.png') ?>" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo $user['name'] ?></a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="<?php echo base_url('admin/room') ?>" class="nav-link">
              <i class="nav-icon fa fa-house-user"></i>
              <p>
                Phòng
                <span class="badge badge-info right">11</span>
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('admin/admin') ?>" class="nav-link">
              <i class="nav-icon fa fa-user"></i>
              <p>
                Admin
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('admin/user') ?>" class="nav-link">
              <i class="nav-icon fa fa-users"></i>
              <p>
                Người dùng
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('admin/contract') ?>" class="nav-link">
              <i class="nav-icon fa fa-file-contract"></i>
              <p>
                Hợp đồng
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('admin/invoices') ?>" class="nav-link">
              <i class="nav-icon fa fa-file-contract"></i>
              <p>
                Quản lý hóa đơn
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('admin/electrical') ?>" class="nav-link">
              <i class="nav-icon fa fa-bolt"></i>
              <p>
                Quản lý điện
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('admin/water') ?>" class="nav-link">
              <i class="nav-icon fa fa-water"></i>
              <p>
                Quản lý nước
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('admin/profile') ?>" class="nav-link">
              <i class="nav-icon fa fa-user"></i>
              <p>
                Thông tin cá nhân
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('admin/settings') ?>" class="nav-link">
              <i class="nav-icon fa fa-cog"></i>
              <p>
                Cài đặt
              </p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>