<?php $user = $this->db->get_where('users', array('id' => $this->session->userdata('user_id')))->row_array(); ?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?php echo base_url('user') ?>" class="brand-link">
      <img src="<?php echo base_url('assets/dist/img/AdminLTELogo.png') ?>" alt="userLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">126 HQV</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="info">
          <a href="<?php echo base_url('user') ?>" class="d-block"><?php echo $user['name'] ?></a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="<?php echo base_url('user/general') ?>" class="nav-link">
              <i class="nav-icon fa fa-house-user"></i>
              <p>
                Quy định chung
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('user/guide') ?>" class="nav-link">
              <i class="nav-icon fa fa-book"></i>
              <p>
                Hướng dẫn chung
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('user/member') ?>" class="nav-link">
              <i class="nav-icon fa fa-users"></i>
              <p>
                Thành viên
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('user/invoice') ?>" class="nav-link">
              <i class="nav-icon fa fa-receipt"></i>
              <p>
                Hóa đơn
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('user/contract') ?>" class="nav-link">
              <i class="nav-icon fa fa-file-contract"></i>
              <p>
                Hợp đồng
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('user/account') ?>" class="nav-link">
              <i class="nav-icon fa fa-user"></i>
              <p>
                Thông tin tài khoản
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('home/logout') ?>" class="nav-link">
              <i class="nav-icon fa fa-cog"></i>
              <p>
                Đăng xuất
              </p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>