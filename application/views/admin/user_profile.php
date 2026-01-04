<div class="wrapper">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
          </div>
          <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url('admin/user')  ?>">Người dùng</a></li>
              <li class="breadcrumb-item active">hồ sơ</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-6 offset-md-3">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Hồ sơ người dùng</h3>
                </div>
                <div class="card-body">
                    <strong><i class="fas fa-user mr-1"></i> Tên</strong>
                    <p class="text-muted">
                    <?php echo $user_info['name']; ?>
                    </p>
                    <hr>

                    <strong><i class="fas fa-phone mr-1"></i> Số điện thoại</strong>
                    <p class="text-muted">
                    <?php echo $user_info['phone']; ?>
                    </p>
                    <hr>

                    <strong><i class="fas fa-envelope mr-1"></i> Email</strong>
                    <p class="text-muted">
                    <?php echo $user_info['email']; ?>
                    </p>
                    <hr>
                    
                    <strong><i class="fas fa-id-card mr-1"></i> Số CMT/CCCD</strong>
                    <p class="text-muted">
                    <?php echo $user_info['id_number']; ?>
                    </p>
                </div>
                <div class="card-footer">
                  <a href="<?php echo base_url('admin/user_form/update/'.$user_info['id']) ?>" class="btn btn-primary">Cập nhật</a>
                  <a href="<?php echo base_url('admin/user_form/password/'.$user_info['id']) ?>" class="btn btn-primary">Đặt lại mật khẩu</a>
                </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>