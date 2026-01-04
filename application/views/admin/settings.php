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
              <li class="breadcrumb-item"><a href="<?php echo base_url('admin/dashboard')  ?>">Admin</a></li>
              <li class="breadcrumb-item active">Cài đặt chung</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-6 offset-md-3">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Cập nhật người dùng</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="<?php echo base_url('admin/settings/edit') ?>" method="post">
                <div class="card-body">
                  <div class="form-group">
                    <label for="name">Giá điện(đ/kwh)</label>
                    <input type="number" class="form-control" id="electrical_price" name="electrical_price" value="<?php echo get_setting('electrical_price'); ?>">
                  </div>
                  <div class="form-group">
                    <label for="email">Giá nước(đ/m3)</label>
                    <input type="number" class="form-control" id="water_price" name="water_price" value="<?php echo get_setting('water_price'); ?>">
                  </div>
                  <div class="form-group">
                    <label for="bank_name">Tên ngân hàng</label>
                    <input type="text" class="form-control" id="bank_name" name="bank_name" value="<?php echo get_setting('bank_name'); ?>">
                  </div>
                  <div class="form-group">
                    <label for="bank_number">Số tài khoản</label>
                    <input type="text" class="form-control" id="bank_number" name="bank_number" value="<?php echo get_setting('bank_number'); ?>">
                  </div>
                  <div class="form-group">
                    <label for="bank_owner">Chủ tài khoản</label>
                    <input type="text" class="form-control" id="bank_owner" name="bank_owner" value="<?php echo get_setting('bank_owner'); ?>">
                  </div>
                </div>
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Cập nhật</button>
                </div>
              </form>
            </div>

          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>